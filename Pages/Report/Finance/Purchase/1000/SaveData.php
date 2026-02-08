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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/DateTigaDigit.php');
include('../../../../../Function/MixFuncAll.php');

$Keywords = mysqli_real_escape_string($koneksi, trim($_POST['d_Keywords']));
$TglAwal = mysqli_real_escape_string($koneksi, trim($_POST['d_TglAwal']));
$TglAkhir = mysqli_real_escape_string($koneksi, trim($_POST['d_TglAkhir']));
$TabSet = mysqli_real_escape_string($koneksi, trim($_POST['d_TabSet']));

if (!$Keywords && !$TglAwal && !$TglAkhir) {
    echo 'KosongSemua';
} else if (!$Keywords && !$TglAwal && $TglAkhir) {
    echo 'TglPincang';
} else if (!$Keywords && $TglAwal && !$TglAkhir) {
    echo 'TglPincang';
} else if (!$Keywords && $TglAwal && $TglAkhir) {
    if ($TglAwal > $TglAkhir) {
        echo 'TglKebalik';
    } else {
        echo 'true';
    }
} else if ($Keywords) {
    echo 'true';
} else {
    echo 'false';
}
