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

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include('../../../../../../../Function/DateTigaDigit.php');

if (isset($_POST['id_barang'])) {
    $IdBarang = mysqli_real_escape_string($koneksi, $_POST['id_barang']);
    $IdProjectDefault = mysqli_real_escape_string($koneksi, $_POST['id_project']); // kalau kamu kirim id_project juga


    $q = mysqli_query($koneksi, "SELECT 
                                    COALESCE(SUM(rpt_stockcard.Qty), 0) AS Qoh
                                FROM 
                                    rpt_stockcard
                                WHERE 
                                    rpt_stockcard.IdBarang = '$IdBarang'
                                    AND rpt_stockcard.IdOwner = '$IdProjectDefault'
                                    AND rpt_stockcard.IdProject = '$IdProjectDefault'
                            ");

    $data = mysqli_fetch_assoc($q);
    echo $data['Qoh'];
}
