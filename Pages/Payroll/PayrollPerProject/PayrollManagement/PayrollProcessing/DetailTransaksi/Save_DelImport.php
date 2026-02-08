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


if ($LastIdPay) {
    $q00 = mysqli_query($koneksi, "SELECT 
                                        tr_payroll_hd.StatusHd, 
                                        tr_payroll_hd.Periode 
                                    FROM 
                                        tr_payroll_hd 
                                    WHERE 
                                        IdPayroll = '$LastIdPay'
                                    ");

    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusHd = $data_q00['StatusHd'];

    if ($StatusHd == 'a') {
        mysqli_begin_transaction($koneksi);

        try {
            $q01 = mysqli_query($koneksi, "DELETE FROM
                                                tr_payroll_dt
                                            WHERE
                                                IdPayroll = '$LastIdPay'
                                        ");


            $q02 = mysqli_query($koneksi, "UPDATE
                                                tr_payroll_hd
                                            SET
                                                FileAsli = NULL
                                            WHERE
                                                IdPayroll = '$LastIdPay' AND
                                                StatusHd = 'a' AND
                                                IdProject = '$IdProjectDefault'
                                        ");

            if ($q01 && $q02) {
                //SUKSES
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
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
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
        $response = [
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> No file uploaded or upload error.'
        ];
    }
}

echo json_encode($response);
