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
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));
$IdSpkSewaHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSpkSewaHd']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['a_AsalTransaksi']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHd']));

//content
$IdAlatReturHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdAlatReturHd']));
$IdAlatReturPayment = mysqli_real_escape_string($koneksi, trim($_POST['a_IdAlatReturPayment']));
$InvReturNo = mysqli_real_escape_string($koneksi, trim($_POST['a_InvReturNo']));

if ($IdAlatReturHd) {
    $q00 = mysqli_query($koneksi, "SELECT 
                                        tr_alatretur_payment.StatusAlatReturPayment
                                    FROM
                                        tr_alatretur_payment
                                    WHERE
                                        tr_alatretur_payment.IdAlatReturPayment   = '$IdAlatReturPayment' AND
                                        StatusAlatReturPayment != 'v'
                                ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusAlatReturPayment = $data_q00['StatusAlatReturPayment'];

    if ($StatusAlatReturPayment == 'a') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "DELETE FROM
                                                tr_tax_hd
                                            WHERE
                                                NoFaktur = '0' AND
                                                NoDoc = '$InvReturNo' AND
                                                NoReferensi = '$IdSpkSewaHd' AND
                                                StatusTaxHd = 'a' AND
                                                Dpp <0
                                        ");

            $q2 = mysqli_query($koneksi, "DELETE FROM
                                                tr_alatretur_payment
                                            WHERE
                                                IdAlatReturPayment  = '$IdAlatReturPayment' AND
                                                StatusAlatReturPayment = 'a'
                                        ");

            $q3 = mysqli_query($koneksi, "UPDATE 
                                                tr_alat_retur_hd
                                            SET
                                                StatusAlatReturHd = 'b'
                                            WHERE
                                                StatusAlatReturHd = 'c' AND
                                                IdAlatReturHd = '$IdAlatReturHd' 
                                        ");

            if ($q1 && $q2 && $q3) {
                mysqli_commit($koneksi);

                ob_start();
                include "../View_MonitoringSewa.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Transaction has been deleted successfully',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed because the data status has changed. <br> 交易失败，因为数据状态已更改。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
    );
}

echo json_encode($response);
