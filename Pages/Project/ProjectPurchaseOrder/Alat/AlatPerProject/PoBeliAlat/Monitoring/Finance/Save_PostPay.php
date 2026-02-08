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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/NotifTelegramVuk.php');
include('../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../Function/MixFuncAll.php');

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormPostPay']));
$IdSpkAlatbeliHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormPostPay']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormPostPay']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormPostPay'])); //fotm
$IdTaskHdAsal_FormPostPay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdAsal_FormPostPay'])); //task asal

//konten
$TotalTagihan_FormPostPay = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormPostPay']));
$IdPayment_FormPostPay = mysqli_real_escape_string($koneksi, trim($_POST['IdPayment_FormPostPay']));
$NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormPostPay']));

$TelegramNotif_FormPostPay  = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormPostPay']));

$TipePembayaran = mysqli_real_escape_string($koneksi, trim($_POST['a_TipePembayaran']));
$InvNo = mysqli_real_escape_string($koneksi, trim($_POST['a_InvNo']));



//DOWN PAYMENT and CICILAN RTETMIN
if ($TipePembayaran == 1 or $TipePembayaran == 3) {
    if ($IdTaskHd == $IdTaskHdAsal_FormPostPay) {
        if ($IdProjectDefault != '' and  $IdSpkAlatbeliHd != '' and $AsalTransaksi != '' and $IdTaskHd != '' and $TotalTagihan_FormPostPay != '' and $IdPayment_FormPostPay != '') {
            //cek status tr_sewaalat_payment == a
            $q1 = mysqli_query($koneksi, "SELECT
                                            StatusSewaPay
                                        FROM
                                            tr_sewaalat_payment
                                        WHERE
                                            IdSpkSewaHd = '" . $IdSpkAlatbeliHd . "' AND
                                            IdSewaPayment  = '" . $IdPayment_FormPostPay . "'
                                        ");
            $data_q1 = mysqli_fetch_array($q1);
            $StatusUpahPay = $data_q1['StatusSewaPay'];

            if ($StatusUpahPay == 'a') {
                //update tr_sewaalat_payment
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                mysqli_begin_transaction($koneksi);
                try {
                    $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_sewaalat_payment
                                            SET
                                                StatusSewaPay = 'b',
                                                PostBy = '" . $UserId . "',
                                                PostDate = now()
                                            WHERE
                                                IdSpkSewaHd = '" . $IdSpkAlatbeliHd . "' AND
                                                IdSewaPayment  = '" . $IdPayment_FormPostPay . "'  AND
                                                StatusSewaPay = 'a'
                                            ");
                    if ($q2) {
                        mysqli_commit($koneksi);

                        ob_start();
                        include "../View_MonitoringBeli.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                            Posting Pembayaran untuk ' . $IdSpkAlatbeliHd . ' sebesar ' . $TotalTagihan_FormPostPay . ' berhasil, Nofifikasi sudah dikirim via telegram channel',
                            'html' => $html
                        );
                    } else {
                        mysqli_rollback($koneksi);
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
                        );
                    }
                } catch (Exception $e) {
                    mysqli_rollback($koneksi);
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Posting gagal karena status sudah berubah !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Task is not match !',
        );
    }
}

//MATCHING and SINGLE PAYUMENT
else if ($TipePembayaran == 100 or $TipePembayaran == 2) {
    //cek apa ini mengandung pajak
    $q4 = mysqli_query($koneksi, "SELECT
                                        tr_tax_hd.IdTaxHd
                                    FROM
                                        tr_tax_hd,
                                        ms_tax
                                    WHERE
                                        tr_tax_hd.NoDoc = '$InvNo' AND
                                        tr_tax_hd.NoReferensi = '$IdSpkAlatbeliHd' AND
                                        tr_tax_hd.IdTax = ms_tax.IdTax AND
                                        ms_tax.NmTax = 'PPN' 
                                    ");
    $ada_q4 = mysqli_num_rows($q4);

    if ($ada_q4 == 0) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);
        try {
            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_sewaalat_payment
                                            SET
                                                StatusSewaPay = 'b',
                                                PostBy = '" . $UserId . "',
                                                PostDate = now()
                                            WHERE
                                                IdSpkSewaHd = '" . $IdSpkAlatbeliHd . "' AND
                                                IdSewaPayment  = '" . $IdPayment_FormPostPay . "'  AND
                                                StatusSewaPay = 'a'
                                            ");

            if ($q2) {
                mysqli_commit($koneksi);

                ob_start();
                include "../View_MonitoringBeli.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Payment matching posted successfully. <br> 付款匹配已成功过账',
                    'html' => $html
                );
            } else {
                mysqli_rollback($koneksi);
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
                );
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
            );
        }
    } else {
        //harus pajak
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PO ini terdapat unsur pajak, hanya divisi tax yang dapat posting !',
        );
    }
}


echo json_encode($response);
