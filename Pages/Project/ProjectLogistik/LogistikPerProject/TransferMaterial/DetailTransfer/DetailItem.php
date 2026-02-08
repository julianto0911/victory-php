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



$IdMsMerek_Detail = mysqli_real_escape_string($koneksi, trim($_POST['IdMsMerek_Detail']));


echo "<option value=''>Pilih Barang</option>";

$query = "SELECT
                ms_inventory_barang.IdBarang,
                ms_inventory_barang.NmBarang
            FROM
                ms_inventory_barang
            WHERE
                IdMsMerek = ? AND
                StatusBarang = 'y'
            ";

$dewan1 = $koneksi->prepare($query);
$dewan1->bind_param("i", $IdMsMerek_Detail);
$dewan1->execute();
$res1 = $dewan1->get_result();
while ($row = $res1->fetch_assoc()) {
    $IdBarang = $row['IdBarang'];
    $NmBarang = $row['NmBarang'];

    echo "<option value='" . $IdBarang . "'>" . $IdBarang . ' - ' . $NmBarang . " </option>";
}
