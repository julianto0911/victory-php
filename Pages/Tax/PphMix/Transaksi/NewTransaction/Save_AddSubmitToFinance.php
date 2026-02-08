<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


//mengambil session login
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

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/NotifTelegramVuk.php');
include('../../../../../Function/CompressImage.php');

//default
$TabWindow = 4;
$IdTaxPphHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaxPphHd']));

//content
$IdBilling = mysqli_real_escape_string($koneksi, trim($_POST['a_IdBilling']));
$FotoIdBilling = $_FILES['a_FotoIdBilling']['name'];

$TotalPajakKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_TotalPajak']));
$TotalPajakKotor1 = trim(preg_replace("/[^0-9,]/", "", $TotalPajakKotor), ".,");
$TotalPajak = trim(preg_replace("/[,]/", ".", $TotalPajakKotor1), ".,"); //harga koma

//SETTOING
$IdSupplier = '1110'; //penerimaan negara
$KodeTagihan = 'PPH';
$DateNow = date('Y-m-d');

if ($IdTaxPphHd != '' and $TotalPajak > 0  and $IdBilling != '' and  $FotoIdBilling != '') {

    //====> UPLOAD DOCUMENT
    $uploadPath = "../../../../../UploadFile/Tax/IdBilling/";
    $RandomDate_doc = date('dmYHis');

    $fileName_1 = basename($_FILES["a_FotoIdBilling"]["name"]);
    $fileName = $RandomDate_doc . '-' . $fileName_1;
    $imageUploadPath = $uploadPath . $fileName;
    $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);

    $imageTemp = $_FILES["a_FotoIdBilling"]["tmp_name"];

    if ($fileType == 'pdf' or $fileType == 'PDF') {
        $UploadPdf = move_uploaded_file($imageTemp, $imageUploadPath);

        if ($UploadPdf) {
            $lanjut = 'Lanjut';
        } else {
            $FileHapus = $uploadPath . $fileName;
            unlink($FileHapus);
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transakai gagal, Silahkan ulangi kembali1 !',
            );
        }
    } else {
        // Tipe format yang diperbolehkan 
        $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'JPG', 'PNG', 'JPEG', 'GIF');
        if (in_array($fileType, $allowTypes)) {

            // Ukuran Kompresi 75 (bisa diganti dengan yang lain)
            $compressedImage = compressImage($imageTemp, $imageUploadPath, 25);

            if ($compressedImage) {
                $lanjut = 'Lanjut';
            } else {
                $FileHapus = $uploadPath . $fileName;
                unlink($FileHapus);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transakai gagal, Silahkan ulangi kembali2 !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Maaf, hanya JPG, JPEG, PNG, & GIF yang diperbolehkan. !',
            );
        }
    }

    if ($lanjut == 'Lanjut') {
        $q1 = mysqli_query($koneksi, "UPDATE
                                            tr_tax_pph_hd
                                        SET
                                            IdBilling = '$IdBilling',
                                            FotoIdBilling = '$fileName',
                                            StatusTaxPphHd = 'c',
                                            LastUpdateBy = '$UserId',
                                            LastUpdateDate = now()
                                        WHERE
                                            IdTaxPphHd = '$IdTaxPphHd' AND
                                            StatusTaxPphHd = 'b'
                                    ");

        if ($q1 == true) {
            $q2 = mysqli_query($koneksi, "INSERT INTO
                                                tr_finance_invtagihan
                                                (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, InputBy, InputDate, ApproveBy, ApproveDate, IdTaskHd, IdSupplier, IdProject, TypeTransaksiFinInvTag)
                                                VALUES
                                                ('$IdTaxPphHd', '$IdBilling', '$DateNow', '$DateNow', '$DateNow', '$TotalPajak', 'b', '$UserId', now(), '$UserId', now(), 0, '$IdSupplier', 0, '$KodeTagihan')
                                        ");

            if ($q2 == true) {
                ob_start();
                include "AddNew_View.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            ' . $IdGrHd . ' berhasil disimpan',
                    'html' => $html
                );
            } else {
                $gagal_q1 = mysqli_query($koneksi, "UPDATE
                                                    tr_tax_pph_hd
                                                SET
                                                    IdBilling = null,
                                                    FotoIdBilling = null,
                                                    StatusTaxPphHd = 'b',
                                                    LastUpdateBy = '$UserId',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    IdTaxPphHd = '$IdTaxPphHd' AND
                                                    StatusTaxPphHd = 'c'
                                            ");

                $FileHapus = $uploadPath . $fileName;
                unlink($FileHapus);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali 2!',
                );
            }
        } else {
            $gagal_q1 = mysqli_query($koneksi, "UPDATE
                                                    tr_tax_pph_hd
                                                SET
                                                    IdBilling = null,
                                                    FotoIdBilling = null,
                                                    StatusTaxPphHd = 'b',
                                                    LastUpdateBy = '$UserId',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    IdTaxPphHd = '$IdTaxPphHd' AND
                                                    StatusTaxPphHd = 'c'
                                            ");

            $FileHapus = $uploadPath . $fileName;
            unlink($FileHapus);

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
            );
        }
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi semua data yang diperlukan !',
    );
}

echo json_encode($response);
