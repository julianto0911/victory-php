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

$TypePilihan = mysqli_real_escape_string($koneksi, trim($_POST['d_TypePilihan']));
$TglAwalFilter = mysqli_real_escape_string($koneksi, trim($_POST['d_TglAwalFilter']));
$TglAkhirFilter = mysqli_real_escape_string($koneksi, trim($_POST['d_TglAkhirFilter']));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['d_IdProject']));
$IdOwner = mysqli_real_escape_string($koneksi, trim($_POST['d_IdOwner']));


if ($TypePilihan != '' and $TglAwalFilter != '' and $TglAkhirFilter != '' and $IdProject != '' ) {
    echo 'true';
} else {
    echo 'false';
}
