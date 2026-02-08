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


//default
$TabWindow = 2;
$IdTrRekonHd = mysqli_real_escape_string($koneksi, trim($_POST['c_IdTrRekonHd']));

//conternt
$TglGlNew = mysqli_real_escape_string($koneksi, trim($_POST['c_TglNew']));
$IdGlDt = mysqli_real_escape_string($koneksi, trim($_POST['c_IdGlDt']));
$IdGlHd = mysqli_real_escape_string($koneksi, trim($_POST['c_IdGlHd']));

if ($TglGlNew != '') {
    //cek status tr_rekon_hd 
    $q1 = mysqli_query($koneksi, "SELECT
                                    StatusRekonHd
                                FROM
                                    tr_rekon_hd
                                WHERE
                                    IdTrRekonHd = '$IdTrRekonHd'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusRekonHd = $data_q1['StatusRekonHd'];

    if ($StatusRekonHd == 'b') {
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_gl_hd
                                        SET
                                            TglGlHd = '$TglGlNew'
                                        WHERE
                                            IdGlHd  = '$IdGlHd' AND
                                            StatusGlHd = 'c'
                                    ");
        if ($q2 == true) {
            echo '<i class="fa-solid fa-square-check text-success"></i> Saved, ' . DateToIndo($TglGlNew);
        } else {
            echo '<i class="fa-solid fa-square-xmark text-danger"></i> Gagal';
        }
    } else {
        echo '<i class="fa-solid fa-square-xmark text-danger"></i> Gagal. Status berubah';
    }
} else {
    echo '<i class="fa-solid fa-square-xmark text-danger"></i> Gagal. Empty Date';
}
