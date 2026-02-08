<?php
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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$NmProject  = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProject']));
$IdTaskHd = 0;
$TabWindow = 5;

//kontent
$IdLogSet = mysqli_real_escape_string($koneksi, trim($_POST['a_IdLogSet']));
$KetPersHd = mysqli_real_escape_string($koneksi, trim($_POST['a_KetPersHd']));
$PersDateHd = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_PersDateHd'])));


if (!empty($IdLogSet) && $IdLogSet != 'null' && $PersDateHd != '--') {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    mysqli_begin_transaction($koneksi);

    try {
        $q1 = mysqli_query($koneksi, "INSERT INTO
                                            tr_persediaan_hd
                                            (PersDateHd, IdLogSet, StatusPersHd, KetPersHd, LastUpdateBy, LastUpdateDate, IdProject)
                                            VALUES
                                            ('$PersDateHd', '$IdLogSet', 'a', '$KetPersHd', '$UserId', now(), '$IdProject')
                                    ");
        if ($q1) {
            $IdHd = mysqli_insert_id($koneksi);
            mysqli_commit($koneksi);

            $a = ('detail_1=' . $IdProject . '&detail_2=' . $TabWindow . '&detail_3=' . $IdHd);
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
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
