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
$IdProjectAccess = $_SESSION['IdProjectAccess'];

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


$IdPrelim1_viewDelGambar = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelim1_viewDelGambar']));
$IdProject_viewDelGambar = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_viewDelGambar']));
$TglDoc_viewDelGambar = mysqli_real_escape_string($koneksi, trim($_POST['TglDoc_viewDelGambar']));

//echo 'IdPrelim1_viewDelGambar = '.$IdPrelim1_viewDelGambar.'<br>';
//echo 'IdProject_viewDelGambar = '.$IdProject_viewDelGambar.'<br>';
//echo 'TglDoc_viewDelGambar = '.$TglDoc_viewDelGambar.'<br>';

$a = ('detail_1=' . $IdProject_viewDelGambar . '&detail_2=' . $TglDoc_viewDelGambar);

echo 'a = ' . $a . '<br>';


if (isset($_POST) && !empty($IdPrelim1_viewDelGambar) && !empty($IdProject_viewDelGambar) && !empty($TglDoc_viewDelGambar)) {
    //cek status tanggal tr_prelim == a
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusTrPrelim
                                    FROM
                                        tr_prelim
                                    WHERE
                                        TglDoc = '" . $TglDoc_viewDelGambar . "' AND
                                        IdProject = '" . $IdProject_viewDelGambar . "' 
                                    ");

    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusTrPrelim = $data_q1['StatusTrPrelim'];

    if ($StatusTrPrelim == 'a') {
        //cek status tr_prelim_1 status == a
        $q2 = mysqli_query($koneksi, "SELECT
                                                StatusPrelim1
                                            FROM
                                                tr_prelim_1
                                            WHERE
                                                IdPrelim1 = '" . $IdPrelim1_viewDelGambar . "' AND
                                                TglDoc = '" . $TglDoc_viewDelGambar . "'
                                        ");
        $data_q2 = mysqli_fetch_assoc($q2);
        $StatusPrelim1 = $data_q2['StatusPrelim1'];

        if ($StatusPrelim1 == 'a') {
            //delete from  tr_prelim_1




            echo 'StatusPrelim1 = ' . $StatusPrelim1 . '<br>';
        } else {
            $_SESSION['error'] = 'Delete bukti gagal karena status sudah berubah ..';
            header("Location: ../../../../../../media?page=c234&$a");
        }
    } else {
    }
} else {
    $_SESSION['error'] = 'Data tidak boleh kosong ..';
    header("Location: ../../../../../../media?page=c234&$a");
}
