<?php
ini_set('session.cookie_lifetime', 0);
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

date_default_timezone_set('Asia/Jakarta');


$BaseAmountOption = mysqli_real_escape_string($koneksi, trim($_POST['e_BaseAmountOption']));
if ($BaseAmountOption == 'CUSTOM') {
    echo '
        <div class="row">
            <label for="BaseAmount_FormAddAdditional" class="col-sm col-form-label text-muted">&nbsp;</label>
            <div class="col-sm-8">
                <input type="text" class="form-control form-control-sm" id="BaseAmount_FormAddAdditional" placeholder="Insert Custom Amount">
            </div>
        </div>
    ';
} else {
    echo '<input type="text" id="BaseAmount_FormAddAdditional" value="0" readonly hidden>';
}

?>
<!-- BaseAmount_FormAddAdditional custom -->
<script type="text/javascript">
    var rupiahBA = document.getElementById('BaseAmount_FormAddAdditional');
    rupiahBA.addEventListener('keyup', function(e) {
        rupiahBA.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiahBA = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiahBA += separator + ribuan.join('.');
        }

        rupiahBA = split[1] != undefined ? rupiahBA + ',' + split[1] : rupiahBA;
        return prefix == undefined ? rupiahBA : (rupiahBA ? '' + rupiahBA : '');
    }
</script>