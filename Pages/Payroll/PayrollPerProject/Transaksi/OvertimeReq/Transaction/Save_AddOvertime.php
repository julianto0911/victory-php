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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


//dedfault
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProject']));
$TabWindow = '2';

//content
$IdJobdescMain = mysqli_real_escape_string($koneksi, trim($_POST['a_IdJobdescMain']));
$OvertimeDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_OvertimeDate'])));
$IdMandor = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMandor']));



if ($IdProjectDefault &&  $IdJobdescMain != 'null' &&  $OvertimeDate != '--' &&  $IdMandor  != 'null') {
    mysqli_begin_transaction($koneksi);

    try {
        $q1 = mysqli_query($koneksi, "INSERT INTO
                                            tr_overtime_hd
                                            (IdProjectOvertimeHd, OvertimeDate, IdMandor, IdJobdescMain, StatusOvertimeHd, LastUpdateBy, LastUpdateDate)
                                            VALUES
                                            ('$IdProjectDefault', '$OvertimeDate', '$IdMandor', '$IdJobdescMain', 'a', '$UserId', now())
                                    ");

        if ($q1) {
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
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}
echo json_encode($response);

/*
echo 'IdProjectDefault = ' . $IdProjectDefault . '<br>';
echo 'NmProject = ' . $NmProject . '<br>';
echo 'TabWindow = ' . $TabWindow . '<br>';

echo 'IdJobdescMain = ' . $IdJobdescMain . '<br>';
echo 'OvertimeDate = ' . $OvertimeDate . '<br>';
echo 'IdMandor = ' . $IdMandor . '<br>';
*/

/*
$a = ('detail_1=' . $IdProjectDefault . '&detail_2=' . $TabWindow . '&detail_3=' . $Id);

$response = array(
    'status' => 'sukses',
    'pesan' => $a
);
*/
