<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/CompressImage.php');

//default
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['a_TabWindow']));
$IdMvb = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMvb']));

//content
$IdReturBillHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdReturBillHd']));

if ($IdMvb && $IdReturBillHd) {
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_returbill_hd.StatusReturBill
                                    FROM
                                        tr_returbill_hd
                                    WHERE
                                        tr_returbill_hd.IdMvb = '$IdMvb' AND
                                        tr_returbill_hd.IdReturBillHd  = '$IdReturBillHd'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusReturBill = $data_q1['StatusReturBill'];

    if ($StatusReturBill == 'a') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);
        try {
            $q1 = mysqli_query($koneksi, "DELETE FROM
                                            tr_returbill_dt
                                        WHERE
                                            IdReturBillHd = '$IdReturBillHd'
                                    ");

            $q2 = mysqli_query($koneksi, "DELETE FROM
                                            tr_returbill_hd
                                        WHERE
                                            IdReturBillHd = '$IdReturBillHd' and
                                            StatusReturBill = 'a'
                                    ");

            if ($q1 && $q2) {
                mysqli_commit($koneksi);

                ob_start();
                include "../View_DetailTransaksi.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Transaction has been saved successfully. <br> 交易已成功保存。',
                    'html' => $html
                );
            } else {
                mysqli_rollback($koneksi);
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed because the data status has changed. <br> 交易失败，因为数据状态已更改。',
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
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
