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


//default
$IdInvHd = mysqli_real_escape_string($koneksi, trim($_POST['c_IdInvHd']));

//conternt
$IdInvDt = mysqli_real_escape_string($koneksi, trim($_POST['c_IdInvDt']));


if ($IdInvHd != '' and $IdInvDt != '') {
    //cek status tr_inv_hd == a
    $q1 = mysqli_query($koneksi, "SELECT
                                    StatusInvHd
                                FROM
                                    tr_inv_hd
                                where
                                    IdInvHd = '$IdInvHd'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusInvHd = $data_q1['StatusInvHd'];

    if ($StatusInvHd == 'a') {
        $q2 = mysqli_query($koneksi, "DELETE FROM
                                        tr_inv_dt
                                    WHERE
                                        IdInvDt = '" . $IdInvDt . "' AND
                                        IdInvHd = '" . $IdInvHd . "'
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
