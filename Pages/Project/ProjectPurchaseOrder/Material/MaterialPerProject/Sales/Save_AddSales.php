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
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));
$TabWindow = 6;

//content
$IdCustomer = mysqli_real_escape_string($koneksi, trim($_POST['a_IdCustomer']));

if ($IdCustomer != 'null' && $IdProject) {

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    mysqli_begin_transaction($koneksi);
    try {
        $q1 = mysqli_query($koneksi, "INSERT INTO
                                            tr_material_sales_hd
                                            (IdProject, IdCustomer, StatusSalesHd, LastUpdateBy, LastUpdateDate)
                                            VALUES
                                            ('$IdProject', '$IdCustomer', 'a', '$UserId', now())
                                    ");
        if ($q1) {
            $IdDraftHd = mysqli_insert_id($koneksi);
            mysqli_commit($koneksi);

            $Linkenk = ('detail_1=' . $IdDraftHd . '&detail_2=' . $TabWindow . '&detail_3=' . $PakaiRap);

            $response = array(
                'status' => 'sukses',
                'pesan' => $Linkenk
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields.',
    );
}



echo json_encode($response);
