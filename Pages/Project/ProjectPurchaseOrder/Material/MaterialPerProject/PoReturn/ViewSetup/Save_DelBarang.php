<?php
ini_set('session.cookie_lifetime', 0);
session_start();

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

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['c_IdProject']));
$IdPoReturHd = mysqli_real_escape_string($koneksi, trim($_POST['c_IdPoReturHd']));
$TabWindow = 4;

//content
$IdBarang = mysqli_real_escape_string($koneksi, trim($_POST['c_IdBarang']));
$IdPoReturDt = mysqli_real_escape_string($koneksi, trim($_POST['c_IdPoReturDt']));


$q1 = mysqli_query($koneksi, "SELECT
                                        StatusPoReturHd
                                    FROM
                                        tr_po_retur_hd
                                    WHERE
                                        IdPoReturHd = '" . $IdPoReturHd . "' 
                                ");
$data_q1 = mysqli_fetch_assoc($q1);
$StatusPoReturHd = $data_q1['StatusPoReturHd'];

if ($StatusPoReturHd == 'a') {
    //delete tr_po_retur_dt
    $q2 = mysqli_query($koneksi, "DELETE FROM
                                        tr_po_retur_dt
                                    WHERE
                                        IdPoReturDt = '" . $IdPoReturDt . "' AND
                                        StatusReturDt = 'a' 
                                    ");
    if ($q2) {
        echo 'true';
    } else {
        echo 'false';
    }
} else {
    echo 'StatusBerubah';
}
