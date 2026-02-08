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


//default
$IdInvHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdInvHd']));
$KdCoaInvDt = mysqli_real_escape_string($koneksi, trim($_POST['a_KdCoaInvDt']));
$NmInvDt = ucwords(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['a_NmInvDt']))));
$IdMsItemSat = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMsItemSat']));

$QtyInvDtKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_QtyInvDt']));
$QtyInvDtKotor1 = trim(preg_replace("/[^0-9,]/", "", $QtyInvDtKotor), ".,");
$QtyInvDt = trim(preg_replace("/[,]/", ".", $QtyInvDtKotor1), ".,");

$UnitPriceInvDtKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_UnitPriceInvDt']));
$UnitPriceInvDtKotor1 = trim(preg_replace("/[^0-9,]/", "", $UnitPriceInvDtKotor), ".,");
$UnitPriceInvDt_cek = trim(preg_replace("/[,]/", ".", $UnitPriceInvDtKotor1), ".,");

$SubtotalInvDtKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_SubtotalInvDt']));
$SubtotalInvDtKotor1 = trim(preg_replace("/[^0-9,]/", "", $SubtotalInvDtKotor), ".,");
$SubtotalInvDt_cek = trim(preg_replace("/[,]/", ".", $SubtotalInvDtKotor1), ".,");

$PlusMinus = mysqli_real_escape_string($koneksi, trim($_POST['a_PlusMinus']));
$NoKontrak = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['a_NoKontrak'])));



if ($PlusMinus == 'Plus') {
    $UnitPriceInvDt = $UnitPriceInvDt_cek;
    $SubtotalInvDt = $SubtotalInvDt_cek;
} else {
    $UnitPriceInvDt = (0 - $UnitPriceInvDt_cek);
    $SubtotalInvDt = (0 - $SubtotalInvDt_cek);
}

//echo 'PlusMinus = ' . $PlusMinus . '<br>';
//echo 'UnitPriceInvDt = ' . $UnitPriceInvDt . '<br>';
//echo 'SubtotalInvDt = ' . $SubtotalInvDt . '<br>';


if ($KdCoaInvDt != 'null' and $IdInvHd != '' and $NmInvDt != '' and $IdMsItemSat != 'null' and $QtyInvDt > 0 and $UnitPriceInvDt != 0 and $SubtotalInvDt != 0 and $PlusMinus != '') {
    //cek status tr_inv_hd == a
    $q1 = mysqli_query($koneksi, "SELECT
                                    StatusInvHd
                                FROM
                                    tr_inv_hd
                                where
                                    IdInvHd = '$IdInvHd'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusInvHd = $data_q1['StatusInvHd'];

    if ($StatusInvHd == 'a') {
        $q2 = mysqli_query($koneksi, "INSERT INTO
                                            tr_inv_dt
                                            (IdInvHd, KdCoaInvDt, NmInvDt, IdMsItemSat, QtyInvDt, UnitPriceInvDt, SubtotalInvDt, NoKontrak)
                                            VALUES
                                            ('$IdInvHd', '$KdCoaInvDt', '$NmInvDt', '$IdMsItemSat', '$QtyInvDt', '$UnitPriceInvDt', '$SubtotalInvDt', '$NoKontrak')
                                    ");
        if ($q2 == true) {
            echo 'true';
        } else {
            echo 'false';
        }
    } else {
        echo 'StatusBerubah';
    }
} else {
    echo 'Kosong';
}
