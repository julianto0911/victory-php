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

date_default_timezone_set('Asia/Jakarta');


//default
$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['a_IdEmp']));
$NmEmployee = mysqli_real_escape_string($koneksi, trim($_POST['a_NmTax']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$TabWindow = 3;
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProject']));

//kontent
$IdMsEmpDtDummy = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMsEmpDtDummy']));
$KetEmpDt = mysqli_real_escape_string($koneksi, trim($_POST['a_KetEmpDt']));
$StatusEmpDtDummy = mysqli_real_escape_string($koneksi, trim($_POST['a_StatusEmpDtDummy']));


if ($IdMsEmpDtDummy) {
    $q00 = mysqli_query($koneksi, "SELECT
                                        Utama AS AsDefaultCek
                                    FROM
                                        payroll_ms_employee_dt
                                    WHERE
                                        IdMsEmpDt = '$IdMsEmpDtDummy'
                                ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $AsDefaultCek = $data_q00['AsDefaultCek'];

    if ($AsDefaultCek == 'N') {

        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "UPDATE
                                            payroll_ms_employee_dt
                                        SET
                                            StatusEmpDt = '$StatusEmpDtDummy',
                                            KetEmpDt = '$KetEmpDt'
                                        WHERE
                                            IdMsEmpDt = '$IdMsEmpDtDummy' 
                                    ");
            if ($q1) {
                mysqli_commit($koneksi);
                ob_start();
                include "../View_DetailEmp.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Transaction has been updated successfully.',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> You can not edit default data. Please contact your administrator',
        );
    }
}

echo json_encode($response);
