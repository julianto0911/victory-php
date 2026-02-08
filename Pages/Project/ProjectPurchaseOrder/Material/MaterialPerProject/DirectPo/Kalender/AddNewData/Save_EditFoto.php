<?php
session_start();
$UserId = $_SESSION['UserId'];
$UserName = $_SESSION['UserName'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$IdSysUserLoc = $_SESSION['IdSysUserLoc'];

$IdMenu = $_SESSION['IdMenu'];
$ValidasiAccess = $_SESSION['ValidasiAccess'];
$ValidasiInput = $_SESSION['ValidasiInput'];
$ValidasiPost = $_SESSION['ValidasiPost'];
$ValidasiApprove = $_SESSION['ValidasiApprove'];
$ValidasiApprove = $_SESSION['ValidasiApprove'];
$IdProjectAccess = $_SESSION['IdProjectAccess'];

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/CompressImage.php');


date_default_timezone_set('Asia/Jakarta');


//default
$IdPrelim1 = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelim1']));
$TglDoc = mysqli_real_escape_string($koneksi, trim($_POST['a_TglDoc']));
$IdProject  = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$IdPrelimTgl = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelimTgl']));

//content
$NmPenerima = mysqli_real_escape_string($koneksi, trim($_POST['a_NmPenerima'])); //id supplier
$FotoLama = mysqli_real_escape_string($koneksi, trim($_POST['a_FotoLama']));
$FotoBaruName = mysqli_real_escape_string($koneksi, trim($_POST['c_FotoBaru']));

//tr_prelim_1 status  == a
$q3 = mysqli_query($koneksi, "SELECT
                                    StatusDpo2
                                FROM
                                    tr_dpo_2
                                WHERE
                                    IdDpo2  = '" . $IdPrelim1 . "' AND
                                    IdProject = '" . $IdProject . "'
                            ");

$data_q3 = mysqli_fetch_assoc($q3);
$StatusPrelim1 = $data_q3['StatusDpo2'];

if ($StatusPrelim1 == 'a') {
    //cek status tr_prelim == a
    $q2 = mysqli_query($koneksi, "SELECT
                                    StatusDpo1
                                FROM
                                    tr_dpo_1
                                WHERE
                                    IdDpo1  = '" . $IdPrelimTgl . "' AND
                                    IdProject = '" . $IdProject . "'
                            ");

    $data_q2 = mysqli_fetch_assoc($q2);
    $StatusTrPrelim = $data_q2['StatusDpo1'];

    if ($StatusTrPrelim == 'a') {
        if ($FotoBaruName == '') {
            //foto tidak diganti
            //update database  tr_dpo_2
            $q1 = mysqli_query($koneksi, "UPDATE
                                        tr_dpo_2
                                    SET
                                        IdSupplier = '" . $NmPenerima . "'
                                    WHERE
                                        IdDpo2 = '" . $IdPrelim1 . "' AND
                                        IdDpo1 = '" . $IdPrelimTgl . "' AND
                                        StatusDpo2 = 'a' AND
                                        IdProject = '" . $IdProject . "' 
                                    ");
            if ($q1) {
                $Lanjut2 = 'oke';
            } else {
                $Lanjut2 = 'NotOke';
            }
        } else {
            //foto diganti
            $uploadPath = "../../../../../../../../UploadFile/Project/Material/Dpo/$IdProject/";

            $fileName_dba = $_FILES['a_FotoBaru']['name'];
            $RandomDate_doc = date('dmYHis');
            $fileName = $RandomDate_doc . '-' . $fileName_dba;

            $imageUploadPath = $uploadPath . $fileName;
            $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);
            $imageTemp = $_FILES["a_FotoBaru"]["tmp_name"];

            if ($fileType == 'pdf' or $fileType == 'PDF') {
                $UploadPdf = move_uploaded_file($imageTemp, $imageUploadPath);

                if ($UploadPdf) {
                    $lanjut = 'Lanjut';
                } else {
                    $lanjut = 'No pdf';
                }
            } else {
                $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'JPG', 'PNG', 'JPEG', 'GIF');
                if (in_array($fileType, $allowTypes)) {

                    // Ukuran Kompresi 75 (bisa diganti dengan yang lain)
                    $compressedImage = compressImage($imageTemp, $imageUploadPath, 25);

                    if ($compressedImage) {
                        $lanjut = 'Lanjut';
                    } else {
                        $lanjut = 'No img';
                    }
                } else {
                    $lanjut = 'beda type image';
                }
            }

            if ($lanjut == 'Lanjut') {
                //menghapus filelama
                $file_Foto = $uploadPath . $FotoLama;
                unlink($file_Foto);

                //update database  tr_prelim_1
                $q1 = mysqli_query($koneksi, "UPDATE
                                                    tr_dpo_2
                                                SET
                                                    FotoDpo2 = '" . $fileName . "',
                                                    IdSupplier = '" . $NmPenerima . "'
                                                WHERE
                                                    IdDpo2 = '" . $IdPrelim1 . "' AND
                                                    IdDpo1 = '" . $IdPrelimTgl . "' AND
                                                    StatusDpo2 = 'a' AND
                                                    IdProject = '" . $IdProject . "' 
                                                ");
                if ($q1) {
                    $Lanjut2 = 'oke';
                } else {
                    $Lanjut2 = 'NotOke';
                }
            }
        }

        if ($Lanjut2 = 'oke') {
            ob_start();
            include "View_AddHarian.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            Picture ID #' . $IdPrelim1 . ' berhasil diupdate',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagl, silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status tanggal sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status foto sudah berubah !',
    );
}

echo json_encode($response);
