<?php
ini_set('session.cookie_lifetime', 0);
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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$TabWindow = 1;

//content
$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['a_IdEmployee']));

if ($IdProjectDefault && $IdEmployee) {
    $q1 = mysqli_query($koneksi, "SELECT
                                        payroll_ms_employee.StatusInputan
                                    from
                                        payroll_ms_employee
                                    where
                                        payroll_ms_employee.IdEmployee = '$IdEmployee' 
                                ");

    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusInputan = $data_q1['StatusInputan'];

    if ($StatusInputan == 'd') {
        mysqli_begin_transaction($koneksi);

        try {
            $q2 = mysqli_query($koneksi, "DELETE FROM
                                                tr_transaksi_upload
                                            WHERE
                                                TypeTransaksi = 'EMP' AND
                                                KetUpload = '$IdEmployee'
                                        ");

            $q3 = mysqli_query($koneksi, "DELETE FROM
                                                payroll_ms_employee_tax
                                            WHERE
                                                IdEmployee = '$IdEmployee'
                                        ");

            $q4 = mysqli_query($koneksi, "DELETE FROM
                                                payroll_ms_employee_salary
                                            WHERE
                                                IdEmployee = '$IdEmployee'
                                        ");

            $q5 = mysqli_query($koneksi, "DELETE FROM
                                                payroll_ms_employee_job
                                            WHERE
                                                IdEmployee = '$IdEmployee'
                                        ");

            $q6 = mysqli_query($koneksi, "DELETE FROM
                                                payroll_ms_employee_contact
                                            WHERE
                                                IdEmployee = '$IdEmployee'
                                            ");

            $q7 = mysqli_query($koneksi, "DELETE FROM
                                                payroll_ms_employee_bank
                                            WHERE
                                                IdEmployee = '$IdEmployee'
                                            ");

            $q8 = mysqli_query($koneksi, "DELETE FROM
                                                payroll_ms_employee
                                            WHERE
                                                IdEmployee = '$IdEmployee'
                                            ");

            if ($q2 && $q3 && $q4 && $q5 && $q6 && $q7 && $q8) {
                //SUKSES
                mysqli_commit($koneksi);

                ob_start();
                include "View_MasterData.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'The draft was successfully deleted. <br>草稿数据已成功删除。',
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
