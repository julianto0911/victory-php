<?php
ini_set('session.cookie_lifetime', 0);
session_start();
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
$MyIdJabatan = $IdUserLevel;

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['IdEmployee']));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject']));

$qb1 = mysqli_query($koneksi, "SELECT
                                    FileLokasi AS FileLokasiEmployee,
                                    NmFile AS FotoEmployee
                                FROM
                                    tr_transaksi_upload
                                WHERE
                                    DocNumber = '" . $IdEmployee . "' AND
                                    TypeTransaksi = 'EMP' AND
                                    IdMsDoc = 29
                            ");
$data_qb1 = mysqli_fetch_assoc($qb1);
$FileLokasiEmployee = $data_qb1['FileLokasiEmployee'];
$FotoEmployee = $data_qb1['FotoEmployee'];

$imageUploadPath_2 = $FileLokasiEmployee . $FotoEmployee;
$fileType_2 = pathinfo($imageUploadPath_2, PATHINFO_EXTENSION);


if ($fileType_2 == 'pdf' or $fileType_2 == 'PDF') {
?>
    <embed type="application/pdf" src="<?php echo $FileLokasiEmployee; ?>/<?php echo $FotoEmployee; ?>" class="col-sm" height="400px"></embed>
<?php
} else {
?>
    <img src="<?php echo $FileLokasiEmployee; ?>/<?php echo $FotoEmployee; ?>" width="100%">
<?php
}
?>

<!-- sembunyikan file cek foto -->
<script type="text/javascript">
    $(document).ready(function() {
        //menampilkan data saat load
        $("#FotoDiv").hide();
    })
</script>