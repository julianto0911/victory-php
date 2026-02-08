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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


$Gt_All_Lama = mysqli_real_escape_string($koneksi, trim($_POST['Gt_All_Lama']));
$Gt_All_Pgt = mysqli_real_escape_string($koneksi, trim($_POST['Gt_All_Pgt']));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_submit']));
$IdPrelimTgl_submit = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimTgl_submit']));


//jumlah sudah seuai
//tr_prelim_1 x --> z
$IdPrelim1_Lama = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelim1_Lama']));
$IdPrelim1_Pgt = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelim1_Pgt']));


//Update old  tr_prelim_1 x --> z
$q1 = mysqli_query($koneksi, "UPDATE
                                        tr_dpo_2
                                    SET
                                        StatusDpo2 = 'z'
                                    WHERE
                                        StatusDpo2 = 'x' AND
                                        IdDpo2  = '" . $IdPrelim1_Lama . "' AND
                                        IdProject =  '" . $IdProject . "'
                                ");

//Update new  tr_prelim_1 n --> a
$q2 = mysqli_query($koneksi, "UPDATE
                                        tr_dpo_2
                                    SET
                                        StatusDpo2 = 'a'
                                    WHERE
                                        StatusDpo2 = 'n' AND
                                        IdDpo2   = '" . $IdPrelim1_Pgt . "' AND
                                        IdProject =  '" . $IdProject . "'
                                ");

//update OLD tr_prelim_request_dt a --> z
$q3 = mysqli_query($koneksi, "UPDATE
                                        tr_dpo_3
                                    SET
                                        StatusDpo3 = 'z'
                                    WHERE
                                        StatusDpo3 = 'a' AND
                                        IdDpo2  = '" . $IdPrelim1_Lama . "' AND
                                        IdProject =  '" . $IdProject . "'
                                    ");

//update NEW tr_prelim_request_dt a --> z
$q4 = mysqli_query($koneksi, "UPDATE
                                        tr_dpo_3
                                    SET
                                        StatusDpo3 = 'a'
                                    WHERE
                                        StatusDpo3 = 'n' AND
                                        IdDpo2  = '" . $IdPrelim1_Pgt . "' AND
                                        IdProject =  '" . $IdProject . "'
                                    ");



//menghitung jumlah
$q5 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_dpo_3.Totalkeluar) AS TotalKeluar
                                    FROM
                                        tr_dpo_3,
                                        tr_dpo_2,
                                        tr_dpo_1
                                    WHERE
                                        tr_dpo_1.IdDpo1 = tr_dpo_2.IdDpo1 AND
                                        tr_dpo_2.IdDpo2  = tr_dpo_3.IdDpo2 AND
                                        tr_dpo_3.IdProject = '$IdProject' AND
                                        tr_dpo_1.IdDpo1  = '$IdPrelimTgl_submit' AND
                                        tr_dpo_3.StatusDpo3 = 'a'
                                ");

$data_q5 = mysqli_fetch_assoc($q5);
$TotalKeluar = $data_q5['TotalKeluar'];

//update tr_dpo_1 dengan $TotalKeluar 
$q6 = mysqli_query($koneksi, "UPDATE
                                        tr_dpo_1
                                    SET
                                        Total = '$TotalKeluar',
                                        LastUpdateBy = '$UserId',
                                        lastUpdateDate = now()
                                    WHERE
                                        IdDpo1  = '$IdPrelimTgl_submit' AND
                                        IdProject = '$IdProject' AND
                                        StatusDpo1 = 'c'
                                ");


if ($q1 and $q2 and $q3 and $q4 and $q6) {
    $a = ('detail_1=' . $IdProject . '&detail_2=5&detail_3=4');
    echo "<script>window.alert ('Revisi berhasil'); document.location.href='../../../../../../../../media?page=J001&$a'; </script>";
} else {
    echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali !'); window.history.go(-1)</script>";
}
