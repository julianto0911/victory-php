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
include('../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

//dedfault
$IdFinInvTag = mysqli_real_escape_string($koneksi, trim($_POST['c_NoDetailTrans']));
$IdNcbHd = mysqli_real_escape_string($koneksi, trim($_POST['c_IdNcbHd']));
$TipeTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['c_TipeTrans']));
$IdNcbDt = mysqli_real_escape_string($koneksi, trim($_POST['c_IdNcbDt']));

/*
echo 'IdFinInvTag = ' . $IdFinInvTag . '<br>';
echo 'IdNcbHd = ' . $IdNcbHd . '<br>';
echo 'TipeTransaksi = ' . $TipeTransaksi . '<br>';
echo 'IdNcbDt = ' . $IdNcbDt . '<br>';
*/


if ($IdFinInvTag != '' and $IdNcbHd != '' and $TipeTransaksi != ''  and $IdNcbDt != '') {
    //cek status tr_ncb_hd == a
    $q5 = mysqli_query($koneksi, "SELECT
                                        StatusNcbHd
                                    FROM
                                        tr_ncb_hd
                                    WHERE
                                        IdNcbHd  = '$IdNcbHd'
                                ");
    $data_q5 = mysqli_fetch_assoc($q5);
    $StatusNcbHd = $data_q5['StatusNcbHd'];

    //echo 'StatusNcbHd = ' . $StatusNcbHd . '<br>';

    if ($StatusNcbHd == 'a' or $StatusNcbHd == 'g') {

        //EXPENSES
        if ($TipeTransaksi == 'O') {
            //delete tr_ncb_dt
            $q4 = mysqli_query($koneksi, "DELETE FROM
                                                tr_ncb_dt
                                            WHERE
                                                IdNcbDt  = '$IdNcbDt'
                                            ");
            if ($q4 == true) {
                echo 'true';
            } else {
                echo 'false';
            }
        }
    } else {
        echo 'StatusHdBerubah';
    }
} else {
    echo 'kosong';
}
