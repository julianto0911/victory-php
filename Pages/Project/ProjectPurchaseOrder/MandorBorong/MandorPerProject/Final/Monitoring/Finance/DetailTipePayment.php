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
$MyIdJabatan  = $IdUserLevel;

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


$TipePembayaran_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['TipePembayaran_FormAddPay']));
$IdSpkUpahHd_FormAddPayDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormAddPayDetail']));
$IdProjectDefault_FormAddPayDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddPayDetail']));
$IdTaskHd_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddPay']));

$IdPpn_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdPpn_FormAddPay']));
$IdPph_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdPph_FormAddPay']));

//uang muka ====> done
if ($TipePembayaran_FormAddPay == 1) {
    include 'UangMuka/index.php';
}




//pembayaran opname ====> done
else if ($TipePembayaran_FormAddPay == 2) {
    include 'Progress/index.php';
}






//pembayaran kasbon ====> done
else if ($TipePembayaran_FormAddPay == 3) {
    include 'Kasbon/index.php';
}






//pembayaran retensi
else if ($TipePembayaran_FormAddPay == 4) {
    include 'Retensi/index.php';
}
