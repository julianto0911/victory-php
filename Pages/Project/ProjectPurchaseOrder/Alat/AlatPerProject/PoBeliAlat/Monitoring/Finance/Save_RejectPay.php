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
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormApprovePay']));
$IdSpkAlatbeliHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormApprovePay']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormApprovePay']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormApprovePay']));  //fotm
$IdTaskHdAsal_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdAsal_FormApprovePay']));  //task asal


$IdPayment_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdPayment_FormApprovePay']));
$IdSupplier_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdMandor_FormApprovePay']));

$NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormApprovePay']));

$TipePembayaran_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['TipePembayaran_FormApprovePay']));
$InvNo_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['InvNo_FormApprovePay']));
$Dpp_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['a_Dpp']));

if ($IdTaskHd == $IdTaskHdAsal_FormApprovePay) {
    if ($IdProjectDefault != '' and  $IdSpkAlatbeliHd != '' and $AsalTransaksi != '' and $IdTaskHd != '' and $IdPayment_FormApprovePay != '' and $IdSupplier_FormApprovePay != '') {
        //cek status tr_sewaalat_payment == b
        $q1 = mysqli_query($koneksi, "SELECT
                                            StatusSewaPay
                                        FROM
                                            tr_sewaalat_payment
                                        WHERE
                                            IdSpkSewaHd = '" . $IdSpkAlatbeliHd . "' AND
                                            IdSewaPayment = '" . $IdPayment_FormApprovePay . "'
                                        ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusUpahPay = $data_q1['StatusSewaPay'];

        if ($StatusUpahPay == 'b') {
            //update tr_sewaalat_payment b --> a
            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_sewaalat_payment
                                            SET
                                                StatusSewaPay = 'a'
                                            WHERE
                                                IdSpkSewaHd = '" . $IdSpkAlatbeliHd . "' AND
                                                IdSewaPayment = '" . $IdPayment_FormApprovePay . "'  AND
                                                StatusSewaPay = 'b'
                                            ");

            if ($q2) {
                $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_tax_hd
                                            SET
                                                StatusTaxHd = 'a'
                                            WHERE
                                                NoDoc = '$InvNo_FormApprovePay' AND
                                                StatusTaxHd = 'b' AND
                                                Dpp = '$Dpp_FormApprovePay' AND
                                                IdTaskHd = '$IdTaskHd'
                                        ");

                if ($q3) {
                    ob_start();
                    include "../View_MonitoringBeli.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                            Approval Pembayaran untuk ' . $IdSpkAlatbeliHd . ' sebesar ' . $TotalTagihan_FormApprovePay . ' berhasil direject.',
                        'html' => $html
                    );
                } else {
                    $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                            tr_tax_hd
                                                        SET
                                                            StatusTaxHd = 'b'
                                                        WHERE
                                                            NoDoc = '$InvNo_FormApprovePay' AND
                                                            StatusTaxHd = 'a' AND
                                                            Dpp = '$Dpp_FormApprovePay' AND
                                                            IdTaskHd = '$IdTaskHd'
                                                    ");

                    $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                            tr_sewaalat_payment
                                                        SET
                                                            StatusSewaPay = 'b'
                                                        WHERE
                                                            IdSpkSewaHd = '" . $IdSpkAlatbeliHd . "' AND
                                                            IdSewaPayment = '" . $IdPayment_FormApprovePay . "'  AND
                                                            StatusSewaPay = 'a'
                                                        ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal silahkan ulangi kembali !',
                    );
                }
            } else {
                $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                            tr_sewaalat_payment
                                                        SET
                                                            StatusSewaPay = 'b'
                                                        WHERE
                                                            IdSpkSewaHd = '" . $IdSpkAlatbeliHd . "' AND
                                                            IdSewaPayment = '" . $IdPayment_FormApprovePay . "'  AND
                                                            StatusSewaPay = 'a'
                                                        ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal silahkan ulangi kembali !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal karena status sudah berubah !',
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

echo json_encode($response);
