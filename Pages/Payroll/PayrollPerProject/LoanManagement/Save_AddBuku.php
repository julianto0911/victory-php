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
include('../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


//dedfault
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));
$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['a_IdEmployee']));

if ($IdProjectDefault && $IdEmployee != 'null') {
    $q0 = mysqli_query($koneksi, "SELECT
                                        IdEmpLoan 
                                    FROM
                                        tr_employee_loan 
                                    WHERE
                                        IdEmployee = '$IdEmployee'
                                ");
    $ada_q0 = mysqli_num_rows($q0);

    if ($ada_q0 == 0) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);


        try {
            $q1 = mysqli_query($koneksi, "INSERT INTO 
                                            tr_employee_loan
                                            (IdEmployee, StatusEmpLoan, LastUpdateBy, LastUpdateDate)
                                            VALUES
                                            ('$IdEmployee','a', '$UserId', now())
                                        ");
            if ($q1) {
                $IdEmpLoan = mysqli_insert_id($koneksi);
                mysqli_commit($koneksi);

                $a = ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdEmpLoan);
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> This employee already has a debt record. Please refer to the list below. <br> 员工已有借款记录，请在下方列表中查找',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}
echo json_encode($response);
