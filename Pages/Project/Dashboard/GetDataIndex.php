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

include('../../../Connection/DbaConnection.php');
include('../../../Library/inc.session.php');
include('../../../Function/DateToIndo.php');
include('../../../Function/TglMysql_Vuk.php');
include('../../../Function/Enkripsi/function.php');
include('../../../Function/DatePendek.php');

$IdProjectIndex = mysqli_real_escape_string($koneksi, trim($_POST['c_IdProjectIndex']));

if ($IdProjectIndex != '') {
?>
    <!-- 1000 --->
    <div class="row">
        <div class="col-sm">
            <?php include 'Rap/1000/Rap1000Index.php';
            ?>
        </div>
    </div>

    <!-- 2000 --->
    <div class="row">
        <div class="col-sm">
            <?php include 'Rap/2000/Rap2000Index.php';
            ?>
        </div>
    </div>


    <!-- 3000 --->
    <div class="row">
        <div class="col-sm">
            <?php include 'Rap/3000/Rap3000Index.php'; ?>
        </div>
    </div>














    <script>
        //$("#loaderIcon-Broker").hide();
    </script>

<?php
}
