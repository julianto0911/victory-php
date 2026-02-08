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

$IdProjectAccess = $_SESSION['IdProjectAccess'];
$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


$Gt_All_Lama = mysqli_real_escape_string($koneksi, trim($_POST['Gt_All_Lama']));
$Gt_All_Pgt = mysqli_real_escape_string($koneksi, trim($_POST['Gt_All_Pgt']));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_submit']));

if ($Gt_All_Lama != $Gt_All_Pgt) {
    echo "<script>window.alert ('Jumlah revisi dan jumlah awal tidak sama !'); window.history.go(-1)</script>";
} else {
    //jumlah sudah seuai
    //tr_prelim_1 x --> z
    $IdPrelim1_Lama = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelim1_Lama']));
    $IdPrelim1_Pgt = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelim1_Pgt']));


    //Update old  tr_prelim_1 x --> z
    $q1 = mysqli_query($koneksi, "UPDATE
                                        tr_prelim_1
                                    SET
                                        StatusPrelim1 = 'z'
                                    WHERE
                                        StatusPrelim1 = 'x' AND
                                        IdPrelim1  = '" . $IdPrelim1_Lama . "' AND
                                        IdProject =  '" . $IdProject . "'
                                ");

    //Update new  tr_prelim_1 n --> a
    $q2 = mysqli_query($koneksi, "UPDATE
                                        tr_prelim_1
                                    SET
                                        StatusPrelim1 = 'a'
                                    WHERE
                                        StatusPrelim1 = 'n' AND
                                        IdPrelim1  = '" . $IdPrelim1_Pgt . "' AND
                                        IdProject =  '" . $IdProject . "'
                                ");

    //update OLD tr_prelim_request_dt a --> z
    $q3 = mysqli_query($koneksi, "UPDATE
                                        tr_prelim_request_dt
                                    SET
                                        StatusPrelimReq = 'z'
                                    WHERE
                                        StatusPrelimReq = 'a' AND
                                        IdPrelim1  = '" . $IdPrelim1_Lama . "' AND
                                        IdProject =  '" . $IdProject . "'
                                    ");

    //update NEW tr_prelim_request_dt a --> z
    $q4 = mysqli_query($koneksi, "UPDATE
                                        tr_prelim_request_dt
                                    SET
                                        StatusPrelimReq = 'a'
                                    WHERE
                                        StatusPrelimReq = 'n' AND
                                        IdPrelim1  = '" . $IdPrelim1_Pgt . "' AND
                                        IdProject =  '" . $IdProject . "'
                                    ");

    if ($q1 and $q2 and $q3 and $q4) {
        $a = ('detail_1=' . $IdProject);
        echo "<script>window.alert ('Revisi berhasil'); document.location.href='../../../../../../media?page=c233&$a'; </script>";
    } else {
        echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali !'); window.history.go(-1)</script>";
    }
}
