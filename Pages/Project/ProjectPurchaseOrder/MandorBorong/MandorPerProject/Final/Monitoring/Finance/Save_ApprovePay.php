<?php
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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include '../../../../../../../../Function/NotifTelegramVuk.php';

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormApprovePay']));
$IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormApprovePay']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormApprovePay']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormApprovePay']));

//konten
$TotalTagihan_FormApprovePayKotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormApprovePay']));
$TotalTagihan_FormApprovePayKotor1 = trim(preg_replace("/[^0-9,]/", "", $TotalTagihan_FormApprovePayKotor), ".,");
$TotalTagihan_FormApprovePay = trim(preg_replace("/[,]/", ".", $TotalTagihan_FormApprovePayKotor1), ".,");

$IdPayment_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdPayment_FormApprovePay']));
$IdSupplier_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdMandor_FormApprovePay']));


$NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormApprovePay']));
$TelegramNotif_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormApprovePay']));
$InvNo_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['a_InvNo']));
$TipePembayaran_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['a_TipePembayaran']));


if ($IdProjectDefault != '' and  $IdSpkUpahHd != '' and $AsalTransaksi != '' and $IdTaskHd != '' and $IdPayment_FormApprovePay != '' and $IdSupplier_FormApprovePay != '') {
    //cek status tr_upah_payment == b
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusUpahPay
                                    FROM
                                        tr_upah_payment
                                    WHERE
                                        IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                        IdUpahPayment = '" . $IdPayment_FormApprovePay . "'
                                    ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusUpahPay = $data_q1['StatusUpahPay'];

    if ($StatusUpahPay == 'b') {
        //update tr_upah_payment
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_upah_payment
                                        SET
                                            StatusUpahPay = 'c'
                                        WHERE
                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                            IdUpahPayment = '" . $IdPayment_FormApprovePay . "'  AND
                                            StatusUpahPay = 'b'
                                        ");

        if ($q2) {
            $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_finance_invtagihan
                                            SET
                                                StatusFinInvTag = 'b',
                                                ApproveBy = '$UserId',
                                                ApproveDate = now()
                                            WHERE
                                                StatusFinInvTag = 'a' AND
                                                IdTransaksi = '$IdSpkUpahHd' AND
                                                IdTaskHd = '$IdTaskHd' AND
                                                IdSupplier = '$IdSupplier_FormApprovePay' AND
                                                IdProject = '$IdProjectDefault' AND
                                                InvNo = '$InvNo_FormApprovePay'
                                        ");
            if ($q3 == true) {
                include 'AccJournal/JournalFromAddPay.php';
            } else {
                $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                            tr_finance_invtagihan
                                                        SET
                                                            StatusFinInvTag = 'a',
                                                            ApproveBy = null,
                                                            ApproveDate = null
                                                        WHERE
                                                            StatusFinInvTag = 'b' AND
                                                            IdTransaksi = '$IdSpkUpahHd' AND
                                                            IdTaskHd = '$IdTaskHd' AND
                                                            IdSupplier = '$IdSupplier_FormApprovePay' AND
                                                            IdProject = '$IdProjectDefault' AND
                                                            InvNo = '$InvNo_FormApprovePay'
                                                    ");

                $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                        tr_upah_payment
                                                    SET
                                                        StatusUpahPay = 'b'
                                                    WHERE
                                                        IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                        IdUpahPayment = '" . $IdPayment_FormApprovePay . "'  AND
                                                        StatusUpahPay = 'c'
                                                    ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal silahkan ulangi kembali !',
                );
            }
        } else {
            $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                        tr_upah_payment
                                                    SET
                                                        StatusUpahPay = 'b'
                                                    WHERE
                                                        IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                        IdUpahPayment = '" . $IdPayment_FormApprovePay . "'  AND
                                                        StatusUpahPay = 'c'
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

echo json_encode($response);
