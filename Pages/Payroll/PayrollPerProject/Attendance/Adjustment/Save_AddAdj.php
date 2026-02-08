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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


//dedfault
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));

//content
$AdjDate = mysqli_real_escape_string($koneksi, trim($_POST['a_TglHariIni']));
$TipeAdj = mysqli_real_escape_string($koneksi, trim($_POST['a_TipeAdj']));

$q0 = mysqli_query($koneksi, "SELECT
                                        IdHd As IdHd_Dba
                                    FROM
                                        tr_payroll_adjustment
                                    WHERE
                                        IdProject = '$IdProjectDefault' AND
                                        TipePayrollAdj = '$TipeAdj' AND
                                        TglPayrollAdj = '$AdjDate'
                                ");
$ada_q0 = mysqli_num_rows($q0);

if ($IdProjectDefault && $AdjDate && $TipeAdj) {
    //cek jgn samapei ada tuipe yang sama 2x
    $q0 = mysqli_query($koneksi, "SELECT
                                        IdHd As IdHd_Dba
                                    FROM
                                        tr_payroll_adjustment
                                    WHERE
                                        IdProject = '$IdProjectDefault' AND
                                        TipePayrollAdj = '$TipeAdj' AND
                                        TglPayrollAdj = '$AdjDate'
                                ");
    $ada_q0 = mysqli_num_rows($q0);

    if ($ada_q0 == 0) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            //AUTO NYUMBER
            $q1 = mysqli_query($koneksi, "INSERT INTO 
                                            tr_payroll_adjustment
                                            (IdProject, TglPayrollAdj, TipePayrollAdj, StatuslPayrollAdj, LastUpdateBy, LastUpdateDate, InputSite)
                                            VALUES
                                            ('$IdProjectDefault','$AdjDate','$TipeAdj','a','$UserId',now(),'L')
                                    ");

            if ($q1) {
                $IdHd = mysqli_insert_id($koneksi);  // Ambil ID auto-increment terakhir
                $a = ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdHd . '&detail_3=Attendance');

                mysqli_commit($koneksi);

                $response = array(
                    'status' => 'sukses',
                    'pesan' => $a
                );
            } else {
                mysqli_rollback($koneksi);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 1. <br> 交易失败。请重试',
                );
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again 2. <br> 交易失败。请重试',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> An adjustment of the same type already exists for today. Please edit the existing entry instead',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
