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

date_default_timezone_set('Asia/Jakarta');


$IdPaymentTerm = mysqli_real_escape_string($koneksi, trim($_POST['IdPaymentTerm']));

if ($IdPaymentTerm == 1) {
    //tempo
?>
    <div class='row'>
        <div class='col-sm'>
            <label for="TermPaymentPersen" class="text-muted small">Jumlah</label>
            <input type="number" id="TermPaymentPersen" class="form-control form-control-sm bg-secondary text-gray" placeholder="%" value="0" disabled>
        </div>
        <div class='col-sm'>
            <label for="TermPaymentHari" class="text-muted small">Hari</label>
            <input type="number" id="TermPaymentHari" class="form-control form-control-sm" placeholder="Hari">
        </div>
    </div>
<?php
} else if ($IdPaymentTerm == 2) {
    //Cash before delivery
?>
    <div class='row'>
        <div class='col-sm'>
            <label for="TermPaymentPersen" class="text-muted small">Jumlah</label>
            <input type="number" id="TermPaymentPersen" class="form-control form-control-sm bg-secondary text-gray" placeholder="%" value="0" disabled>
        </div>
        <div class='col-sm'>
            <label for="TermPaymentHari" class="text-muted small">Hari</label>
            <input type="number" id="TermPaymentHari" class="form-control form-control-sm bg-secondary text-gray" placeholder="Hari" value="0" disabled>
        </div>
    </div>
<?php
} else if ($IdPaymentTerm == 3) {
    //Pembayaran sebagian
?>
    <div class='row'>
        <div class='col-sm'>
            <label for="TermPaymentPersen" class="text-muted small">Jumlah</label>
            <input type="number" id="TermPaymentPersen" class="form-control form-control-sm" placeholder="%">
        </div>
        <div class='col-sm'>
            <label for="TermPaymentHari" class="text-muted small">Hari</label>
            <input type="number" id="TermPaymentHari" class="form-control form-control-sm" placeholder="Sisa Tagihan">
        </div>
    </div>

<?php
}

?>

<!--  remove arrowinput number -->
<style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
</style>