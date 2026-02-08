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
include('../../../../../../../Function/NotifTelegramVuk.php');

$JenisAsset = mysqli_real_escape_string($koneksi, trim($_POST['JenisAsset']));


//create auto numbner document dari tr_asset_project
$query = mysqli_query($koneksi, "SELECT MAX(IdAssetProject) as maxid FROM  tr_asset_project WHERE IdAssetProject LIKE '$JenisAsset-%'");
$result = mysqli_fetch_array($query);
$maxid = $result['maxid'];
$no_urut = substr($maxid, -8);
if ($no_urut == "") {
    $new_urut = 1;
} else {
    $new_urut = $no_urut + 1;
}
$KdAlat_FromTrAssetProject = $JenisAsset . "-" . sprintf("%08s", $new_urut);

//create auto numbner document dari tr_spk_alatbeli_dt
$query1 = mysqli_query($koneksi, "SELECT MAX(IdAssetProject) as maxid1 FROM  tr_spk_alatbeli_dt WHERE IdAssetProject LIKE '$JenisAsset-%'");
$result1 = mysqli_fetch_array($query1);
$maxid1 = $result1['maxid1'];
$no_urut1 = substr($maxid1, -8);
if ($no_urut1 == "") {
    $new_urut1 = 1;
} else {
    $new_urut1 = $no_urut1 + 1;
}
$KdAlat_FromTrBeliAlat = $JenisAsset . "-" . sprintf("%08s", $new_urut1);

$KdAlat = max($KdAlat_FromTrAssetProject, $KdAlat_FromTrBeliAlat);

?>



<div class="form-group">
    <input type="text" id="KdItem_FormAddItem" class="form-control form-control-sm" placeholder="isi kode asset (Kode asset tidak dapat dirubah)" value="<?php echo $KdAlat; ?>" readonly>
</div>