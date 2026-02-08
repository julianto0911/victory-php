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

//DETAIL BARANG
include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


if (isset($_POST['c_IdStockoutDt'])) {
    //default
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['c_IdProject']));
    $TabWindow = 2;
    $IdTaskHd = 0;
    $IdProjectStockOut = mysqli_real_escape_string($koneksi, trim($_POST['c_IdProjectStockOut']));

    //content
    $IdStockoutDt = mysqli_real_escape_string($koneksi, trim($_POST['c_IdStockoutDt']));

    //cek status tr_stockout_hd == a
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusStockOut
                                    FROM
                                        tr_stockout_hd
                                    WHERE
                                        IdProjectStockOut = '" . $IdProjectStockOut . "'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusStockOut = $data_q1['StatusStockOut'];

    if ($StatusStockOut == 'a') {
        //delete tr_stockout_dt
        $q2 = mysqli_query($koneksi, "DELETE FROM
                                            tr_stockout_dt
                                        WHERE
                                            IdStockoutDt = '" . $IdStockoutDt . "'
                                    ");
        if ($q2) {
            echo 'true';
        } else {
            echo 'false';
        }
    } else {
        echo 'StatusHdBerubah';
    }
}
