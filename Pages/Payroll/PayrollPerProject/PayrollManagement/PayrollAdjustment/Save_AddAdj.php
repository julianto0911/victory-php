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
include('../../../../../Function/TglMysql_ThnBln.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


//dedfault
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProject']));
$TabWindow = '5';

//content
$Periode = TglMysql_ThnBln(mysqli_real_escape_string($koneksi, trim($_POST['a_Periode'])));
$KetHd = mysqli_real_escape_string($koneksi, trim($_POST['a_KetPayrollAdj']));

$TipePayrollAdj = mysqli_real_escape_string($koneksi, trim($_POST['a_TipePayrollAdj']));
$InputSite = mysqli_real_escape_string($koneksi, trim($_POST['a_InputSite']));

if ($Periode != '--01' && $InputSite  != '') {
    $q0 = mysqli_query($koneksi, "SELECT
                                        tr_payroll_adjustment.IdHd 
                                    FROM
                                        tr_payroll_adjustment
                                    WHERE
                                        tr_payroll_adjustment.TglPayrollAdj = '$Periode' AND
                                        tr_payroll_adjustment.TipePayrollAdj = '$TipePayrollAdj'
                                ");
    $ada_q0 = mysqli_fetch_assoc($q0);

    if ($ada_q0 <= 0) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "INSERT INTO
                                                tr_payroll_adjustment
                                                (IdProject, TglPayrollAdj, TipePayrollAdj, StatuslPayrollAdj, LastUpdateBy, LastUpdateDate, InputSite, KetPayrollAdj)
                                                VALUES
                                                ('$IdProjectDefault', '$Periode', '$TipePayrollAdj', 'a', '$UserId', now(), '$InputSite', '$KetHd')
                                        ");
            if ($q1) {
                $IdHd = mysqli_insert_id($koneksi);  // Ambil ID auto-increment terakhir
                $a = ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdHd . '&detail_3=PayrollManagement');

                mysqli_commit($koneksi);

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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Tipe adjustment untuk bulan yang sama sudah ada.',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}
echo json_encode($response);
