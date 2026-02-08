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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/NotifTelegramVuk.php');
include('../../../../../../Function/TglBulanTahun.php');
include('../../../../../../Function/formatBulanTahun.php');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));
$IdHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdHd']));
$AsalBack = mysqli_real_escape_string($koneksi, trim($_POST['a_AsalBack']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProjectDefault']));

if ($IdProjectDefault && $IdHd && $NmProject) {
    $q0 = mysqli_query($koneksi, "SELECT
                                        tr_payroll_adjustment.StatuslPayrollAdj
                                    FROM
                                        tr_payroll_adjustment
                                    WHERE
                                        tr_payroll_adjustment.IdHd = '$IdHd'
                                ");
    $data_q0 = mysqli_fetch_assoc($q0);
    $StatuslPayrollAdj = $data_q0['StatuslPayrollAdj'];

    if ($StatuslPayrollAdj == 'a') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $Berhasilq2 = true;

            //cek total per kategory
            $q1 = mysqli_query($koneksi, "SELECT
                                            tr_payroll_adjustment_hd.IdKatHd,
                                            SUM(tr_payroll_adjustment_dt.TotalAdjDt) AS TotalAdjDt
                                        FROM
                                            tr_payroll_adjustment_dt
                                            JOIN tr_payroll_adjustment_hd ON tr_payroll_adjustment_dt.IdKatHd = tr_payroll_adjustment_hd.IdKatHd
                                        WHERE
                                            tr_payroll_adjustment_hd.IdHd = '$IdHd'
                                        GROUP BY
                                            tr_payroll_adjustment_hd.IdKatHd
                                    ");

            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $IdKatHd = $data_q1['IdKatHd'];
                $TotalAdjDt = $data_q1['TotalAdjDt'];

                $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_payroll_adjustment_hd
                                                SET
                                                    TotalPerKategory = '$TotalAdjDt'
                                                WHERE
                                                    IdKatHd  = '$IdKatHd' AND
                                                    IdHd = '$IdHd'
                                            ");

                if (!$q2) {
                    $Berhasilq2 = false;
                    break; // Stop jika ada gagal
                }
            }

            $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_payroll_adjustment
                                            SET
                                                StatuslPayrollAdj = 'b',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now()
                                            WHERE
                                                StatuslPayrollAdj = 'a' AND
                                                IdHd  = '$IdHd' 
                                        ");

            if ($q3 && $Berhasilq2) {
                mysqli_commit($koneksi);

                ob_start();
                include "view_AdjustmentDetail.php";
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
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}


echo json_encode($response);
