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


//content
$IdCriteria = mysqli_real_escape_string($koneksi, trim($_POST['a_IdCriteria']));

if ($IdProjectDefault && $IdHd && $AsalBack && $IdCriteria) {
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
        $q01 = mysqli_query($koneksi, "SELECT
                                            tr_payroll_adjustment_hd.IdKatHd
                                        FROM
                                            tr_payroll_adjustment_hd
                                        WHERE
                                            tr_payroll_adjustment_hd.IdHd = '$IdHd' AND
                                            tr_payroll_adjustment_hd.IdMsKatAdj = '$IdCriteria'
                                        ");
        $Ada_q01 = mysqli_num_rows($q01);

        if ($Ada_q01 <= 0) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                $q1 = mysqli_query($koneksi, "INSERT INTO
                                            tr_payroll_adjustment_hd
                                            (IdHd, IdMsKatAdj)
                                            VALUES
                                            ('$IdHd', '$IdCriteria')
                                        ");

                if ($q1) {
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> This transaction already contains an entry with the same category',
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
