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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/DateTigaDigit.php');
include('../../../../../../Function/TglFinger.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/TglBulanTahun.php');
include('../../../../../../Function/hitungPeriodeGaji.php');

// Get POST data
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['b_IdProject']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['b_TabWindow']));
$LastIdPay = mysqli_real_escape_string($koneksi, trim($_POST['b_LastIdPay']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['b_NmProject']));

//coenten
$IdResultRslt = mysqli_real_escape_string($koneksi, trim($_POST['a_IdResultRslt']));

if ($IdResultRslt) {
    $q2000 = mysqli_query($koneksi, "SELECT
                                            tr_payroll_hd.StatusHd AS StatusRst_cek
                                        FROM
                                            tr_payroll_hd
                                        WHERE
                                            tr_payroll_hd.IdPayroll = '$LastIdPay'
                                    ");
    $data_q2000 = mysqli_fetch_assoc($q2000);
    $StatusRst_cek = $data_q2000['StatusRst_cek'];

    if ($StatusRst_cek == 'b') {
        mysqli_begin_transaction($koneksi);

        try {
            $q2001 = mysqli_query($koneksi, "DELETE 
                                                FROM
                                                    tr_payroll_result
                                                WHERE
                                                    tr_payroll_result.IdPayroll = '$LastIdPay' AND
                                                    tr_payroll_result.IdResult = '$IdResultRslt'
                                            ");
            if ($q2001) {
                mysqli_commit($koneksi);

                ob_start();
                include "view_DetailPayroll.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = [
                    'status' => 'sukses',
                    'pesan' => 'Transaction has been saved successfully.',
                    'html' => $html
                ];
            } else {
                mysqli_rollback($koneksi);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 2. <br> 交易失败。请重试 ',
                );
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 1. <br> 交易失败。请重试',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The transaction could not be completed as the request status has been updated. <br> 由于请求状态已发生变更，交易无法完成。',
        );
    }
}
echo json_encode($response);
