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


if ($IdJaminan && $IdEmployee && $BaseAmountOption != 'null') {

    //cek data
    $q00 = mysqli_query($koneksi, "SELECT
                                        IdEmpJaminan
                                    FROM
                                        payroll_ms_employee_salary_jaminan
                                    WHERE
                                        StatusEmpJaminan = 'Y' AND
                                        IdEmployee = '$IdEmployee' AND
                                        IdJaminan = '$IdJaminan'
                                    ");
    $JumlahData_q00 = mysqli_num_rows($q00);

    if ($JumlahData_q00 == 0) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q10 = mysqli_query($koneksi, "INSERT INTO
                                                    payroll_ms_employee_salary_jaminan
                                                    (IdEmployee, IdJaminan, BaseAmountOption, StatusEmpJaminan, KetEmpJaminan)
                                                    VALUES
                                                    ('$IdEmployee', '$IdJaminan', '$BaseAmountOption', 'Y', '$KetEmpJaminan')
                                            ");

            if ($q10) {
                mysqli_commit($koneksi);

                ob_start();
                include "../View_DetailEmp.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Additional Salary has been saved successfully.',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The type of benefit is already recorded in this employee"s data',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please select benefits and base amount',
    );
}


echo json_encode($response);
