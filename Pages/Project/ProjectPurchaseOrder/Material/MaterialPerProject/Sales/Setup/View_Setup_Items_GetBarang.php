<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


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

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include('../../../../../../../Function/DateTigaDigit.php');


if (isset($_POST['id_merek'])) {
    $id_merek = mysqli_real_escape_string($koneksi, $_POST['id_merek']);
    $result = mysqli_query($koneksi, "SELECT IdBarang, NmBarang 
                                        FROM ms_inventory_barang 
                                        WHERE StatusBarang = 'y' AND IdMsMerek = '$id_merek'
                                    ");

    echo '<option value="" hidden disabled selected>Select Item</option>';
    while ($row = mysqli_fetch_assoc($result)) {
        $IdBarang = $row['IdBarang'];
        $NmBarang = $row['NmBarang'];

        echo "<option value='$IdBarang'>$IdBarang - $NmBarang</option>";
    }
}
