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

include('../../../Connection/DbaConnection.php');
include('../../../Library/inc.session.php');
include('../../../Function/DateToIndo.php');
include('../../../Function/TglMysql_Vuk.php');
include('../../../Function/Enkripsi/function.php');
include('../../../Function/DatePendek.php');
include('../../../Function/CompressImage.php');



date_default_timezone_set('Asia/Jakarta');


//default
$IdGlDt = mysqli_real_escape_string($koneksi, trim($_POST['c_IdGlDt']));
$IdGlHd = mysqli_real_escape_string($koneksi, trim($_POST['c_IdGlHd']));

//cek no gl masih satatus a
$q1 = mysqli_query($koneksi, "SELECT
                                    StatusGlHd
                                FROM
                                    tr_gl_hd
                                WHERE
                                    tr_gl_hd.IdGlHd = '$IdGlHd'
                                ");

$data_q1 = mysqli_fetch_assoc($q1);
$StatusGlHd = $data_q1['StatusGlHd'];

if ($StatusGlHd = 'a' or $StatusGlHd == 'b') {
    $q2 = mysqli_query($koneksi, "DELETE FROM
                                        tr_gl_dt
                                    WHERE
                                        IdGlDt = '$IdGlDt' AND
                                        IdGlHd = '$IdGlHd'
                                ");
    if ($q2 == true) {
        echo 'true';
    } else {
        echo 'false';
    }
} else {
    echo 'StatusBerubah';
}
