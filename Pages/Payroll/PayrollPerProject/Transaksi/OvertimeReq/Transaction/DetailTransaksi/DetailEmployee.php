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

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include('../../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


$NilaiValidasiEmp  = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasiEmp']));
$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['IdEmployee']));

//echo 'NilaiValidasiEmp = ' . $NilaiValidasiEmp;

if ($NilaiValidasiEmp == 1) {
    //mengabil data
    $q800 = mysqli_query($koneksi, "SELECT
                                        NmFile,
                                        FileLokasi
                                    FROM
                                        tr_transaksi_upload
                                    WHERE
                                        DocNumber = '$IdEmployee' AND
                                        TypeTransaksi = 'EMP' AND
                                        IdMsDoc in ('29') 
                                ");
    echo "<div class = 'row'>";
    while ($data_q800 = mysqli_fetch_assoc($q800)) {
        $NmFile = $data_q800['NmFile'];
        $FileLokasi = $data_q800['FileLokasi'];

        echo "
                <div class='col-sm'>
                    <img src='$FileLokasi$NmFile' class='img-fluid'>
                </div>
        ";
    }
    echo "</div>";
}
