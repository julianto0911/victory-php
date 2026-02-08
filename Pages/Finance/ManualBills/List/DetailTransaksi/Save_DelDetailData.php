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


date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

//default
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['c_TabWindow']));
$IdMvb = mysqli_real_escape_string($koneksi, trim($_POST['c_IdMvb']));

//content
$IdMvbDt  = mysqli_real_escape_string($koneksi, trim($_POST['c_IdMvbDt']));

if ($IdMvb != '' and $IdMvbDt != '') {
    //cek status tramnsalsoi
    $q1 = mysqli_query($koneksi, "SELECT
                                    StatusMvb
                                FROM
                                    tr_manualbill
                                WHERE
                                    IdMvb = '$IdMvb'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusMvb = $data_q1['StatusMvb'];

    if ($StatusMvb == 'a') {
        $q2 = mysqli_query($koneksi, "DELETE FROM
                                            tr_manualbill_dt
                                        WHERE
                                            IdMvbDt  = '$IdMvbDt'
                                    ");
        if ($q2 == true) {
            echo 'true';
        } else {
            echo 'false';
        }
    } else {
        echo 'StatusBerubah';
    }
} else {
    echo 'kosong';
}
