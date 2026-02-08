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

//DETAIL BARANG

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/Enkripsi/function.php');


date_default_timezone_set('Asia/Jakarta');





if (isset($_POST['BttnDelAll'])) {
    $IdMacHd_DelAll = mysqli_real_escape_string($koneksi, trim($_POST['IdMacHd_DelAll']));
    $IdProject_DelAll = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_DelAll']));


    $a = ('detail_1=' . $IdProject_DelAll . '&detail_2=4&detail_5=0');

    //cek status tr_mac_hd == a
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusMacHd
                                        from
                                        tr_mac_hd
                                        WHERE
                                        IdMacHd  = '" . $IdMacHd_DelAll . "'
                                    ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusMacHd = $data_q1['StatusMacHd'];

    if ($StatusMacHd == 'a') {
        //delete tr_mac_dt status = a
        $q2 = mysqli_query($koneksi, "DELETE FROM
                                                tr_mac_dt
                                            WHERE
                                                IdMacHd = '" . $IdMacHd_DelAll . "' AND
                                                StatusMacDt = 'a'
                                        ");
        if ($q2) {
            //delete tr_mac_dt status = a
            $q3 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_mac_hd
                                                WHERE
                                                    IdMacHd = '" . $IdMacHd_DelAll . "' AND
                                                    StatusMacHd = 'a'
                                            ");
            if ($q3) {
                echo "<script>window.alert ('Document berhasil dihapus'); document.location.href='../../../../../../media?page=c225&$a';</script>";
            } else {
                echo "<script>window.alert ('Delete gagal, silahkan ulangi kembali !'); window.history.go(-1)</script>";
            }
        } else {
            echo "<script>window.alert ('Delete gagal, silahkan ulangi kembali !'); window.history.go(-1)</script>";
        }
    } else {
        echo "<script>window.alert ('Delete gagal karena status sudah berubah !'); window.history.go(-1)</script>";
    }
}
