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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/NotifTelegramVuk.php');
include('../../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../../Function/MixFuncAll.php');

$TipePembayaran_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['TipePembayaran_FormAddPay']));
$IdProjectDefault_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddPay']));
$IdSpkUpahHd_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormAddPay']));
$IdTaskHd_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddPay']));

//UANG MUKA and pembayran termin/cicilan
if ($TipePembayaran_FormAddPay == 1 or $TipePembayaran_FormAddPay == 3) {
    include 'UangMuka/index.php';
}

//Single payment
else if ($TipePembayaran_FormAddPay == 2) {
    include 'SinglePayment/index.php';
}


//echo 'TipePembayaran_FormAddPay = ' . $TipePembayaran_FormAddPay . '<br>';
//echo 'IdProjectDefault_FormAddPay = ' . $IdProjectDefault_FormAddPay . '<br>';
//echo 'IdSpkUpahHd_FormAddPay = ' . $IdSpkUpahHd_FormAddPay . '<br>';
//echo 'IdTaskHd_FormAddPay = ' . $IdTaskHd_FormAddPay . '<br>';
