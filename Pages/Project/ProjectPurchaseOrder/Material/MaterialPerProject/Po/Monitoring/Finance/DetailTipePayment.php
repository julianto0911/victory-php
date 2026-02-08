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
$MyIdJabatan = $IdUserLevel;

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');


date_default_timezone_set('Asia/Jakarta');


$TipePembayaran_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['TipePembayaran_FormAddPay']));
$IdProjectDefault_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddPay']));
$IdSpkUpahHd_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormAddPay']));
$IdTaskHd_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddPay']));

$IdPpn = mysqli_real_escape_string($koneksi, trim($_POST['IdPpn_FormAddPay']));
$IdPph = mysqli_real_escape_string($koneksi, trim($_POST['IdPph_FormAddPay']));



//echo 'IdPpn = ' . $IdPpn . '<br>';
//echo 'IdPph = ' . $IdPph . '<br>';

//UANG MUKA
if ($TipePembayaran_FormAddPay == 2) {
    include 'UangMuka/index.php';
}
//SINGLE PAYMENT
else if ($TipePembayaran_FormAddPay == 1) {
    include 'SinglePayment/index.php';
}





/*
echo 'TipePembayaran_FormAddPay = ' . $TipePembayaran_FormAddPay . '<br>';
echo 'IdProjectDefault_FormAddPay = ' . $IdProjectDefault_FormAddPay . '<br>';
echo 'IdSpkUpahHd_FormAddPay = ' . $IdSpkUpahHd_FormAddPay . '<br>';
echo 'IdTaskHd_FormAddPay = ' . $IdTaskHd_FormAddPay . '<br>';
*/
