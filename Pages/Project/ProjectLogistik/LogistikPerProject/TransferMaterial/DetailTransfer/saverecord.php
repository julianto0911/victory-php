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



if (isset($_POST['QohMinta_Detail'])) {
    $IdMsMerek_Detail = $_POST['IdMsMerek_Detail'];
    $IdProjectAsalBarang = $_POST['IdProjectAsalBarang'];
    $IdProjectTujuanBarang = $_POST['IdProjectTujuanBarang'];
    $IdBarang_Detail = $_POST['IdBarang_Detail'];
    $IdSatuan_Detail = $_POST['IdSatuan_Detail'];
    $Qoh_Detail = $_POST['Qoh_Detail'];
    $QohMinta_Detail = $_POST['QohMinta_Detail'];
    $IdMacHd_Detail = $_POST['IdMacHd_Detail'];
    $IdOwnerAsalBarang = $_POST['a_IdOwnerAsalBarang'];


    if ($IdMsMerek_Detail != '' && $IdProjectAsalBarang != '' && $IdProjectTujuanBarang != '' && $IdBarang_Detail != '' && $IdSatuan_Detail != '' && $Qoh_Detail != '' && $QohMinta_Detail != '' && $IdMacHd_Detail != '' && $IdOwnerAsalBarang != '') {
        //save data
        $q1 = mysqli_query($koneksi, "SELECT
                                            StatusMacHd
                                        FROM
                                            tr_mac_hd
                                        WHERE
                                            IdMacHd = '" . $IdMacHd_Detail . "'
                                    ");
        $data_q1 = mysqli_fetch_assoc($q1);
        $StatusMacHd = $data_q1['StatusMacHd'];

        if ($StatusMacHd == 'a') {
            //cek apa barang yang sama sudah pernah diinput
            $q3 = mysqli_query($koneksi, "SELECT
                                                    IdMacDt
                                                FROM
                                                    tr_mac_dt
                                                WHERE
                                                    IdBarang = '" . $IdBarang_Detail . "' AND
                                                    StatusMacDt = 'a' AND
                                                    IdOwner = '$IdOwnerAsalBarang'
                                            ");
            $ada_q3 = mysqli_num_rows($q3);

            if ($ada_q3 <= 0) {
                //cek max 20 barang dalam 1 document
                $q4 = mysqli_query($koneksi, "SELECT
                                                    IdMacDt
                                                FROM
                                                    tr_mac_dt
                                                WHERE
                                                    IdMacHd = '" . $IdMacHd_Detail . "'
                                                ");
                $JumlahDataPerDoc = mysqli_num_rows($q4);

                if ($JumlahDataPerDoc <= 20) {
                    //add data ke tr_mac_dt
                    $q2 = mysqli_query($koneksi, "INSERT INTO
                                                            tr_mac_dt
                                                            (IdMacHd, IdBarang, IdMsItemSat, Qty, StatusMacDt, InputBy, InputDate, IdOwner)
                                                            VALUES
                                                            ('$IdMacHd_Detail', '$IdBarang_Detail', '$IdSatuan_Detail', '$QohMinta_Detail', 'a', '$UserId', now(), '$IdOwnerAsalBarang')
                                                    ");
                    if ($q2) {
                        echo 'true';
                    } else {
                        $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_mac_dt
                                                                WHERE
                                                                    IdMacHd = '" . $IdMacHd_Detail . "' AND
                                                                    IdBarang = '" . $IdBarang_Detail . "' AND
                                                                    IdMsItemSat = '" . $IdSatuan_Detail . "' AND
                                                                    Qty = '" . $QohMinta_Detail . "' AND
                                                                    StatusMacDt = 'a' AND
                                                                    InputBy = '" . $UserId . "'
                                                                ");
                        echo 'false';
                    }
                } else {
                    echo 'false2';
                }
            } else {
                echo 'false1';
            }
        } else {
            echo 'false';
        }
    } else {
        echo 'false';
    }
}
