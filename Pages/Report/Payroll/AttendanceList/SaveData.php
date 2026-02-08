<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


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

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');

//$TglAkhirFilter = mysqli_real_escape_string($koneksi, trim($_POST['d_TglAkhirFilter'])) ?? '';
//$IdProjectFilter = mysqli_real_escape_string($koneksi, trim($_POST['d_IdProjectFilter'])) ?? [];

$TglAwalFilter = $_POST['d_TglAwalFilter'] ?? '';
$TglAkhirFilter = $_POST['d_TglAkhirFilter'] ?? '';
$IdProjectFilter = $_POST['d_IdProjectFilter'] ?? [];

if ($TglAkhirFilter == '' || empty($IdProjectFilter) || $TglAwalFilter == '') {
    echo 'false';
    exit;
}
echo 'true';
