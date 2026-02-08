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
$TabWindow = '4';

//content
$Periode = TglMysql_ThnBln(mysqli_real_escape_string($koneksi, trim($_POST['a_Periode'])));
$KetHd = mysqli_real_escape_string($koneksi, trim($_POST['a_KetHd']));
$FullDay = mysqli_real_escape_string($koneksi, trim($_POST['a_FullDay']));

if ($Periode != '--01' and $FullDay >= 1) {
    //cek apa sudah ada tgl yg sama
    $q00 = mysqli_query($koneksi, "SELECT
                                        IdPayroll
                                    FROM
                                        tr_payroll_hd
                                    WHERE
                                        IdProject = '$IdProjectDefault' AND
                                        Periode = '$Periode'
                                ");
    $Ada_q00 = mysqli_num_rows($q00);

    if ($Ada_q00 <= 0) {

        mysqli_begin_transaction($koneksi);

        try {
            $q01 = mysqli_query($koneksi, "INSERT INTO 
                                            tr_payroll_hd 
                                            (IdProject, Periode, KetHd, StatusHd, FullDay)
                                            VALUES 
                                            ('$IdProjectDefault', '$Periode', '$KetHd', 'a', '$FullDay')
                                            ");
            if ($q01) {
                $LastId = mysqli_insert_id($koneksi);
                mysqli_commit($koneksi);

                $a = ('detail_1=' . $IdProjectDefault . '&detail_2=' . $TabWindow . '&detail_3=' . $LastId);

                $response = array(
                    'status' => 'sukses',
                    'pesan' => $a
                );
            } else {
                mysqli_rollback($koneksi);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again1. <br> 交易失败。请重试',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Payroll period for this project already exists. <br> 项目的薪资期间已存在。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}
echo json_encode($response);
