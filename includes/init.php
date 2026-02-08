<?php 
// Set session ini settings only if session hasn't started yet
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_lifetime', 7200);
    session_start();
}

if(empty($_SESSION['UserId'])) {
    echo "<script>alert('Access denied !');</script>";
    echo "<meta http-equiv='refresh' content='0;url=home.php?page=auth'>";
    exit;
}
if(empty($_SESSION['UserName'])) {
    echo "<script>alert('Access denied !');</script>";
    echo "<meta http-equiv='refresh' content='0;url=home.php?page=auth'>";
    exit;
}
if(empty($_SESSION['IdUserLevel'])) {
    echo "<script>alert('Access denied !');</script>";
    echo "<meta http-equiv='refresh' content='0;url=home.php?page=auth'>";
    exit;
}
if(empty($_SESSION['IdMenu'])) {
    echo "<script>alert('Access denied !');</script>";
    echo "<meta http-equiv='refresh' content='0;url=home.php?page=auth'>";
    exit;
} 

//mengambil session login
$UserId         = $_SESSION['UserId'];
$UserName       = $_SESSION['UserName'];
$IdUserLevel    = $_SESSION['IdUserLevel'];
$IdSysUserLoc   = $_SESSION['IdSysUserLoc'];

$IdMenu         = $_SESSION['IdMenu'];
$ValidasiAccess = $_SESSION['ValidasiAccess'];
$ValidasiInput  = $_SESSION['ValidasiInput'];
$ValidasiPost   = $_SESSION['ValidasiPost'];
$ValidasiApprove= $_SESSION['ValidasiApprove'];

$IdProjectAccess= $_SESSION['IdProjectAccess']; 
$MyIdDivision   = $_SESSION['MyIdDivision'];
$token          = $_SESSION['api_token'];
$MyIdJabatan    = $IdUserLevel;

//setting waktu jakarta
date_default_timezone_set('Asia/Jakarta');

//koneki database
include_once('Connection/DbaConnection.php');

//file enkripsi link
include_once('Function/Enkripsi/function.php');

//file enkripsi 2
include_once('Function/enkripsi.php');

//date to indo
include_once('Function/DateToIndo.php');
include_once('Function/DateTigaDigit.php');
include_once('Function/MixFuncAll.php');

// Application Version - Update this after each migration completion
$APP_VERSION = '1.19.2';

// AdminLTE3 Library Base Path - Updated for v1.19.2 (moved to public folder)
define('ADMINLTE3_BASE_PATH', 'public/AdminLte3Library');

// Images Base Path - Updated for v1.19.2 (moved Image/Tools to public/images)
define('IMAGES_BASE_PATH', 'public/images');

//re-extend session expiration by writing session data
$_SESSION['last_activity'] = time();
$_SESSION['UserId'] = $UserId;
$_SESSION['UserName'] = $UserName;
$_SESSION['IdUserLevel'] = $IdUserLevel;
$_SESSION['IdSysUserLoc'] = $IdSysUserLoc;
$_SESSION['IdMenu'] = $IdMenu;
$_SESSION['ValidasiAccess'] = $ValidasiAccess;
$_SESSION['ValidasiInput'] = $ValidasiInput;
$_SESSION['ValidasiPost'] = $ValidasiPost;
$_SESSION['ValidasiApprove'] = $ValidasiApprove;
$_SESSION['IdProjectAccess'] = $IdProjectAccess;
$_SESSION['MyIdDivision'] = $MyIdDivision;
$_SESSION['api_token'] = $token;