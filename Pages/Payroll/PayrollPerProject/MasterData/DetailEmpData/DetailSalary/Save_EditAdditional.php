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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/CompressImage.php');


date_default_timezone_set('Asia/Jakarta');


//default
$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['a_IdEmployee']));
$NmEmployee = mysqli_real_escape_string($koneksi, trim($_POST['a_NmEmployee']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$TabWindow = 8;

//content
$IdJaminan = mysqli_real_escape_string($koneksi, trim($_POST['a_IdJaminan']));
$BaseAmountOption = mysqli_real_escape_string($koneksi, trim($_POST['a_BaseAmountOption']));
$KetEmpJaminan = mysqli_real_escape_string($koneksi, trim($_POST['a_KetEmpJaminan']));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$IdEmpJaminan = mysqli_real_escape_string($koneksi, trim($_POST['a_IdEmpJaminan']));
$StatusEmpJaminan = mysqli_real_escape_string($koneksi, trim($_POST['a_StatusEmpJaminan']));

if ($IdJaminan && $IdEmployee && $BaseAmountOption != 'null') {

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    mysqli_begin_transaction($koneksi);

    try {
        $q1 = mysqli_query($koneksi, "UPDATE
                                            payroll_ms_employee_salary_jaminan
                                        SET
                                            IdJaminan = '$IdJaminan',
                                            BaseAmountOption = '$BaseAmountOption',
                                            StatusEmpJaminan = '$StatusEmpJaminan',
                                            KetEmpJaminan = '$KetEmpJaminan'
                                        WHERE
                                            IdEmpJaminan  = '$IdEmpJaminan' AND
                                            IdEmployee = '$IdEmployee'
                                    ");

        if ($q1) {
            mysqli_commit($koneksi);

            ob_start();
            include "../View_DetailEmp.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => 'Additional Salary has been updated successfully.',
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
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please select benefits and base amount',
    );
}


echo json_encode($response);
