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
$IdProjectAccess = $_SESSION['IdProjectAccess'];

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


//defaulat
$IdPrelim1_Rev = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelim1Lama'])); //lama
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));

//content
$IdMsPrelim = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMsPrelim']));
$IdPrelim1Pgt = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelim1Pgt']));

$NilaiDpp_Kotor = mysqli_real_escape_string($koneksi, trim($_POST['a_NilaiDpp']));
$NilaiDpp = preg_replace('/\D/', '', $NilaiDpp_Kotor);

$Qty_Kotor = mysqli_real_escape_string($koneksi, trim($_POST['a_Qty']));
$Qty = preg_replace('/\D/', '', $Qty_Kotor);

//PPN
$IdPpn_cek = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPpn']));
$PecahPpn = explode(",", $IdPpn_cek);
$IdPpn = $PecahPpn[0];
$PersenPpn = $PecahPpn[1];

//pph
$IdPph_cek = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPph']));
$PecahPph = explode(",", $IdPph_cek);
$IdPph = $PecahPph[0];
$PersenPph = $PecahPph[1];


$KetPrelimReq = mysqli_real_escape_string($koneksi, trim($_POST['a_KetPrelimReq']));

$FotoBarangKanan = mysqli_real_escape_string($koneksi, trim($_POST['a_FotoBarangKanan']));
$FileFotoBarangKanan = $_FILES['a_FotoBarangKanan']['name'];

if ($IdProject != '' and $IdPrelim1_Rev != '' and $NilaiDpp > 0 and $IdPph != '' and $IdPpn != '' and $IdMsPrelim != 'null'  and $IdPrelim1Pgt != '' and $Qty > 0) {
    $SubtotalDpp = $Qty * $NilaiDpp;
    $JumlahPpn =  ($SubtotalDpp * $PersenPpn) / 100;
    $JumlahPph = 0 - (($SubtotalDpp * $PersenPph) / 100);
    $JumlahBayar = $SubtotalDpp + $JumlahPpn + $JumlahPph;

    //===CEK STATUS tr_prelim_1 
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusDpo2
                                    FROM
                                        tr_dpo_2
                                    WHERE
                                        IdDpo2  = '" . $IdPrelim1Pgt . "' AND
                                        IdDpo2_Induk = '" . $IdPrelim1_Rev . "' AND
                                        IdProject = '" . $IdProject . "' 
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusPrelim1 = $data_q1['StatusDpo2'];

    if ($StatusPrelim1 == 'n') {
        //cfek item sama
        $q3 = mysqli_query($koneksi, "SELECT
                                            IdDpo3 
                                        FROM
                                            tr_dpo_3
                                        WHERE
                                            IdDpo2 = '$IdPrelim1Pgt' AND
                                            IdProject = '$IdProject' AND
                                            IdBarang  = '$IdMsPrelim' AND
                                            StatusDpo3 = 'n'
                                    ");
        $ada_q3 = mysqli_num_rows($q3);

        if ($ada_q3 == 0) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                //upload foto
                if ($FileFotoBarangKanan) {
                    if ((file_exists("../../../../../../../../UploadFile/Project/Material/Dpo/FotoBarang/$IdProject")) && (is_dir("../../../../../../../../UploadFile/Project/Material/Dpo/FotoBarang/$IdProject"))) {
                        //folder sudah ada
                        $BuatFolder = true;
                    } else {
                        $BuatFolder = mkdir("../../../../../../../../UploadFile/Project/Material/Dpo/FotoBarang/$IdProject", 0777, true);
                    }

                    $uploadPath = "../../../../../../../../UploadFile/Project/Material/Dpo/FotoBarang/$IdProject/";
                    $RandomDate_doc = date('dmYHis');

                    // File info 

                    $fileName_1 = basename($FileFotoBarangKanan);
                    $fileName = $RandomDate_doc . '-' . $fileName_1;
                    $imageUploadPath = $uploadPath . $fileName;
                    $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);


                    $imageTemp = $_FILES["a_FotoBarangKanan"]["tmp_name"];

                    $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'JPG', 'PNG', 'JPEG', 'GIF');
                    if (in_array($fileType, $allowTypes)) {

                        // Ukuran Kompresi 75 (bisa diganti dengan yang lain)
                        $compressedImage = compressImage($imageTemp, $imageUploadPath, 25);

                        if ($compressedImage) {
                            $q4 = true;
                        } else {
                            $FileHapus = $uploadPath . $fileName;
                            unlink($FileHapus);

                            $q4 = false;
                        }
                    } else {
                        $q4 = false;
                    }
                } else {
                    $q4 = true;
                }

                //insert tr_dpo_3 == n
                $q2 = mysqli_query($koneksi, "INSERT INTO
                                            tr_dpo_3
                                            (IdDpo2, IdProject, IdBarang, KdMsCoaProjectHd, Totalkeluar, KetDpo3, StatusDpo3, LastUpdateBy, LastUpdateDate, NilaiDpp, IdPpn, IdPph, NilaiPpn, NilaiPph, Qty, SubtotalDpp, FotoBarang)
                                            VALUES
                                            ('" . $IdPrelim1Pgt . "', '" . $IdProject . "', '" . $IdMsPrelim . "', 2, '" . $JumlahBayar . "', '" . $KetPrelimReq . "', 'n', '" . $UserId . "', now(), '" . $NilaiDpp . "', '" . $IdPpn . "', '" . $IdPph . "', '" . $JumlahPpn . "', '" . $JumlahPph . "', '" . $Qty . "', '" . $SubtotalDpp . "', '$fileName')
                                    ");
                if ($q2 && $q4) {
                    mysqli_commit($koneksi);

                    ob_start();
                    include "View_Revision.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            ' . $IdMsPrelim . ' berhasil disimpan',
                        'html' => $html
                    );
                } else {
                    //gagal q2
                    mysqli_rollback($koneksi);

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal disimpan, Silahkan ulangi kembali !',
                    );
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Barang double input !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status bukti sudah berubah, Silahkan refresh browser anda !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}


echo json_encode($response);
