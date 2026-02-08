<?php
ini_set('session.cookie_lifetime', 0);
session_start();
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

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/CompressImage.php');
include('../../../../../Function/DateTigaDigit.php');

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

//default
$TabWindow = 2;
$KeluarMasuk = 'K';
$IdNcbHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdNcbHd']));
$StatusNcbHd_Index = mysqli_real_escape_string($koneksi, trim($_POST['a_StatusNcbHd']));
$CashBank_Index = mysqli_real_escape_string($koneksi, trim($_POST['a_CashBank_Index']));
$IdCashBankDetail_Index = mysqli_real_escape_string($koneksi, trim($_POST['a_IdCashBankDetail']));
$TipeTransHd = mysqli_real_escape_string($koneksi, trim($_POST['a_TipeTransHd']));

$TotalNcbHdKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_TotalNcbHd']));
$TotalNcbHdKotor1 = trim(preg_replace("/[^0-9,]/", "", $TotalNcbHdKotor), ".,");
$TotalNcbHd = trim(preg_replace("/[,]/", ".", $TotalNcbHdKotor1), ".,");
$TotalNcbHd_Index = $TotalNcbHd; //for default

//content
$IdMsVoucher = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMsVoucher']));
$PayDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_PayDate'])));
$NoRef = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['a_NoRef'])));
$FotoBukti = $_FILES['a_FotoBukti']['name'];

$TotalPaidBeforeKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_TotalPaidBefore'])); //total pembayaran parsial
$TotalPaidBeforeKotor1 = trim(preg_replace("/[^0-9,]/", "", $TotalPaidBeforeKotor), ".,");
$TotalPaidBefore = trim(preg_replace("/[,]/", ".", $TotalPaidBeforeKotor1), ".,");

$TotalPaidNowKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_TotalPaidNow']));
$TotalPaidNowKotor1 = trim(preg_replace("/[^0-9,]/", "", $TotalPaidNowKotor), ".,");
$TotalPaidNow = trim(preg_replace("/[,]/", ".", $TotalPaidNowKotor1), ".,");

$BiayaBankKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_BiayaBank']));
$BiayaBankKotor1 = trim(preg_replace("/[^0-9,]/", "", $BiayaBankKotor), ".,");
$BiayaBank = trim(preg_replace("/[,]/", ".", $BiayaBankKotor1), ".,");


//new
$TipeSelisihKurs = mysqli_real_escape_string($koneksi, trim($_POST['a_TipeSelisihKurs']));
$NilaiSelisihKursKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_NilaiSelisihKurs']));
$NilaiSelisihKursKotor1 = trim(preg_replace("/[^0-9,]/", "", $NilaiSelisihKursKotor), ".,");
$NilaiSelisihKurs = trim(preg_replace("/[,]/", ".", $NilaiSelisihKursKotor1), ".,");



$TipePembulatan = mysqli_real_escape_string($koneksi, trim($_POST['a_TipePembulatan']));
$NilaiPembulatanKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_NilaiPembulatan']));
$NilaiPembulatanKotor1 = trim(preg_replace("/[^0-9,]/", "", $NilaiPembulatanKotor), ".,");
$NilaiPembulatan = trim(preg_replace("/[,]/", ".", $NilaiPembulatanKotor1), ".,");

$MaxPayment = $TotalNcbHd - $TotalPaidBefore;

if ($IdNcbHd != '' and  $IdMsVoucher != '' and  $TotalNcbHd > 0 and  $TotalPaidBefore != '' and  $TotalPaidNow > 0 and  $BiayaBank != '' and  $PayDate != '--' and  $NoRef != '' and  $NilaiSelisihKurs != '' and  $NilaiPembulatan != '') {
    //cek status tr_ncb_hd == c
    $q1 = mysqli_query($koneksi, "SELECT 
                                        tr_ncb_hd.StatusNcbHd
                                    from
                                        tr_ncb_hd
                                    WHERE
                                        IdNcbHd  = '$IdNcbHd' 
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusNcbHd = $data_q1['StatusNcbHd'];

    if ($StatusNcbHd == 'c' or $StatusNcbHd == 'd') {
        //UPLOAD FILES
        $uploadPath = "../../../../../UploadFile/Finance/BuktiTransfer/";
        $RandomDate_doc = date('dmYHis');

        // File info 
        $fileName_1 = basename($_FILES["a_FotoBukti"]["name"]);
        $fileName = $RandomDate_doc . '-' . $fileName_1;
        $imageUploadPath = $uploadPath . $fileName;
        $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);

        // Image temp source 
        $imageTemp = $_FILES["a_FotoBukti"]["tmp_name"];

        if ($fileType == 'pdf' or $fileType == 'PDF') {
            $UploadPdf = move_uploaded_file($imageTemp, $imageUploadPath);

            if ($UploadPdf) {
                $lanjut = 'Lanjut';
            } else {
                $FileHapus = $uploadPath . $fileName;
                unlink($FileHapus);
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transakai gagal, Silahkan ulangi kembali !',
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
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transakai gagal, Silahkan ulangi kembali !',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Maaf, hanya JPG, JPEG, PNG, & GIF yang diperbolehkan. !',
                );
            }
        }

        if ($lanjut = 'Lanjut') {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                $q2 = mysqli_query($koneksi, "INSERT INTO
                                            tr_ncb_payment
                                            (IdNcbHd, TglBayar, TotalBayar, BiayaBank, NoReff, FotoBukti, StatusNcbPayment, InputBy, InputDate, TypeKurs, NilaiKurs, TypePembulatan, NilaiPembulatan)
                                            VALUES
                                            ('$IdNcbHd', '$PayDate', '$TotalPaidNow', '$BiayaBank', '$NoRef', '$fileName', 'a', '$UserId', now(), '$TipeSelisihKurs', '$NilaiSelisihKurs', '$TipePembulatan', '$NilaiPembulatan')
                                        ");

                //UPDATE STATYUS tr_ncb_hd
                $q3 = mysqli_query($koneksi, "UPDATE
                                                        tr_ncb_hd
                                                    SET
                                                        StatusNcbHd = 'd'
                                                    WHERE
                                                        IdNcbHd  = '$IdNcbHd' AND
                                                        StatusNcbHd ='c'
                                                ");

                if ($q2 && $q3) {
                    mysqli_commit($koneksi);

                    ob_start();
                    include "../AddNewOutflow_View.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => 'Payment has been saved successfully',
                        'html' => $html
                    );
                } else {
                    mysqli_rollback($koneksi);
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali ',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan ',
    );
}

echo json_encode($response);
