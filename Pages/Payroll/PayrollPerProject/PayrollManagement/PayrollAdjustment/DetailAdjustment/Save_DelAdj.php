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

if ($IdProjectDefault && $IdHd && $AsalBack && $NmProject) {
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
            $berhasil_q2 = true;
            $q1 = mysqli_query($koneksi, "SELECT
                                                IdKatHd
                                            FROM
                                                tr_payroll_adjustment_hd
                                            WHERE
                                                IdHd = '$IdHd'
                                        ");
            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $IdKatHd = $data_q1['IdKatHd'];

                $q2 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_payroll_adjustment_dt
                                                WHERE
                                                    IdKatHd = '$IdKatHd'
                                            ");

                if (!$q2) {
                    $berhasil_q2 = false;
                    break;
                }
            }

            $q2 = mysqli_query($koneksi, "DELETE FROM
                                                tr_payroll_adjustment_hd
                                            WHERE
                                                IdHd = '$IdHd'
                                        ");

            $q3 = mysqli_query($koneksi, "DELETE FROM
                                                tr_payroll_adjustment
                                            WHERE
                                                IdHd = '$IdHd' AND
                                                StatuslPayrollAdj = 'a'
                                        ");

            if ($berhasil_q2 && $q2 && $q3) {
                mysqli_commit($koneksi);

                $a = ('detail_1=' . $IdProjectDefault . '&detail_2=5');

                $response = array(
                    'status' => 'sukses',
                    'pesan' => $a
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The transaction could not be completed as the request status has been updated. <br> 由于请求状态已发生变更，交易无法完成。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
