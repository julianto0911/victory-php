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

$IdSumberDana = mysqli_real_escape_string($koneksi, trim($_POST['c_IdSumberDana']));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['c_IdProject']));

echo "<option value='' disabled selected>To</option>";

//ms_kas
if ($IdSumberDana == 'cash') {
    $q1 = "SELECT
                IdMsKas AS IdSumberDanaFilter,
                NmMsKas AS NmSumberDanaFilter
            FROM
                ms_kas
            WHERE
                IdProject = ? AND
                StatusMsKas = 'y'
        ";
}

//bank
else if ($IdSumberDana == 'bank') {
    $q1 = "SELECT
                IdMsBank AS IdSumberDanaFilter,
                KetMsBank AS NmSumberDanaFilter
            FROM
                ms_bank
            WHERE
                IdProject = ? AND
                StatusMsBank = 'y'
        ";
}

$dewan1 = $koneksi->prepare($q1);
$dewan1->bind_param("i", $IdProject);
$dewan1->execute();
$res1 = $dewan1->get_result();
while ($row = $res1->fetch_assoc()) {
    echo "<option value='" . $row['IdSumberDanaFilter'] . "'>" . $row['NmSumberDanaFilter'] . "</option>";
}
