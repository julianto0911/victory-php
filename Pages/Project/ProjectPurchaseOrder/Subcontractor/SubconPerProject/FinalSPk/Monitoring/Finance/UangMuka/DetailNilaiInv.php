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

include('../../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../../Library/inc.session.php');
include('../../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


$IdTrUpload_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdTrUpload_FormAddPay']));
$IdSpkUpahHd_FormAddPayDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormAddPayDetail']));
$IdProject_FormAddPayDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAddPayDetail']));
$DocToPay_FormAddPayDetail  = mysqli_real_escape_string($koneksi, trim($_POST['DocToPay_FormAddPayDetail']));

$IdPayTerm_FormAddPay  = mysqli_real_escape_string($koneksi, trim($_POST['IdPayTerm_FormAddPay']));
$PecahPersen = explode(",", $IdPayTerm_FormAddPay);
$NilaiPersen = $PecahPersen[1];

//mengambil nilai  tr_spk_subkon_hd
$q105 = mysqli_query($koneksi, "SELECT
                                        TotalDpp AS TotalDpp_Dp,
                                        TotalPpn AS TotalPpn_Dp,
                                        TotalPph AS TotalPph_Dp
                                    FROM
                                        tr_spk_subkon_hd
                                    WHERE
                                        IdSpkSubkonHd = '" . $IdSpkUpahHd_FormAddPayDetail . "' AND
                                        IdProject = '" . $IdProject_FormAddPayDetail . "'
                                ");
$data_q105 = mysqli_fetch_assoc($q105);
$TotalDpp_Dp = $data_q105['TotalDpp_Dp'];
$TotalPpn_Dp = $data_q105['TotalPpn_Dp'];
$TotalPph_Dp = $data_q105['TotalPph_Dp'];

$InvDpp = floor(($TotalDpp_Dp * $NilaiPersen) / 100); //nilai protate dari prosentase
$InvPpn = round(($TotalPpn_Dp * $NilaiPersen) / 100); //nilai protate dari prosentase
$InvPph = round(($TotalPph_Dp * $NilaiPersen) / 100); //nilai protate dari prosentase

$InvTotal = $InvDpp + $InvPpn + $InvPph;

//echo 'NilaiPersen = '.$NilaiPersen.'<br>';
//echo 'InvDpp = '.$InvDpp.'<br>';
//echo 'InvPpn = '.$InvPpn.'<br>';
//echo 'InvPph = '.$InvPph.'<br>';

?>

<div class="row">
    <div class="col-sm">
        <div class="form-group text-center">
            <label class="text-muted">Dpp Full</label>
            <input type="text" id="DppTagihan_FormAddPay" class="form-control form-control-sm text-right" value="<?php echo number_format($InvDpp, 0, ',', '.'); ?>" onkeyup="kalkulator()">
        </div>
    </div>
    <div class="col-sm">
        <div class="form-group text-center">
            <label class="text-muted ">Ppn</label>
            <input type="text" id="TagihanPpn_FormAddPay" class="form-control form-control-sm text-right" value="<?php echo number_format($InvPpn, 0, ',', '.'); ?>" onkeyup="kalkulator()">
        </div>
    </div>
    <div class="col-sm">
        <div class="form-group text-center">
            <label class="text-muted">Pph</label>
            <input type="text" id="TagihanPph_FormAddPay" class="form-control form-control-sm text-right" value="<?php echo number_format(0 - $InvPph, 0, ',', '.'); ?>" onkeyup="kalkulator()">
        </div>
    </div>
    <div class="col-sm">
        <div class="form-group text-center">
            <label class="text-muted">Total Invoice</label>
            <input type="text" id="TotalTagihan_FormAddPay" class="form-control form-control-sm text-right border-success" value="<?php echo number_format($InvTotal, 0, ',', '.'); ?>" readonly>
        </div>
    </div>
</div>





<!-- DppTagihan_FormAddPay -->
<script type="text/javascript">
    var rupiah = document.getElementById('DppTagihan_FormAddPay');
    rupiah.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiah.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? '' + rupiah : '');
    }
</script>

<!-- Inv_FormPay -->
<script type="text/javascript">
    var rupiah1 = document.getElementById('TagihanPpn_FormAddPay');
    rupiah1.addEventListener('keyup', function(e) {
        rupiah1.value = formatRupiah(this.value, '');
    });

    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah1 = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah1 += separator + ribuan.join('.');
        }

        rupiah1 = split[1] != undefined ? rupiah1 + ',' + split[1] : rupiah1;
        return prefix == undefined ? rupiah1 : (rupiah1 ? '' + rupiah1 : '');
    }
</script>

<!-- TagihanPph_FormAddPay -->
<script type="text/javascript">
    var rupiah2 = document.getElementById('TagihanPph_FormAddPay');
    rupiah2.addEventListener('keyup', function(e) {
        rupiah2.value = formatRupiah(this.value, '');
    });

    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah2 = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah2 += separator + ribuan.join('.');
        }

        rupiah2 = split[1] != undefined ? rupiah2 + ',' + split[1] : rupiah2;
        return prefix == undefined ? rupiah2 : (rupiah2 ? '' + rupiah2 : '');
    }
</script>


<!-- TotalTagihan_FormAddPay -->
<script>
    function kalkulator() {
        var DppTagihan_FormAddPay = document.getElementById('DppTagihan_FormAddPay').value;
        var TagihanPpn_FormAddPay = document.getElementById('TagihanPpn_FormAddPay').value;
        var TagihanPph_FormAddPay = document.getElementById('TagihanPph_FormAddPay').value;

        var DppTagihan_FormAddPay_Clean = DppTagihan_FormAddPay.replace(/\D/g, '');
        var TagihanPpn_FormAddPay_Clean = TagihanPpn_FormAddPay.replace(/\D/g, '');
        var TagihanPph_FormAddPay_Clean = TagihanPph_FormAddPay.replace(/\D/g, '');


        SubtotalRapDetail = parseInt(DppTagihan_FormAddPay_Clean) + parseInt(TagihanPpn_FormAddPay_Clean) - parseInt(TagihanPph_FormAddPay_Clean);
        var number_string = SubtotalRapDetail.toString(),
            sisa = number_string.length % 3,
            rupiah4 = number_string.substr(0, sisa),
            ribuan = number_string.substr(sisa).match(/\d{3}/g);

        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah4 += separator + ribuan.join('.');
        }

        document.getElementById('TotalTagihan_FormAddPay').value = rupiah4;

    }
</script>