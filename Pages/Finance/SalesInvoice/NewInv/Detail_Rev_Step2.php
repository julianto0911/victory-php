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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/CompressImage.php');



date_default_timezone_set('Asia/Jakarta');


//default
$NilaiValidasiStep2 = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasiStep2']));
$totalSubtotalInput  = mysqli_real_escape_string($koneksi, trim($_POST['totalSubtotalInput']));
$RevKePakai = mysqli_real_escape_string($koneksi, trim($_POST['RevKePakai_FormAddRev']));

if ($NilaiValidasiStep2 == 1) {
?>

    <div class="row form-group">
        <div class="col-sm-5"></div>
        <div class="col-sm">
            <label for="totalSubtotalInput" class="col-sm col-form-label text-muted">DPP</label>
        </div>
        <div class="col-sm">
            <label class="text-muted text-xs">Nilai Lain</label>
            <input type="text" class="form-control form-control-sm text-right" id="DppNilaiLain" value="0">
        </div>
        <div class="col-sm">
            <label class="text-muted text-xs">Dpp Full</label>
            <input type="text" class="form-control form-control-sm text-right" id="totalSubtotalInput" value="<?php echo $totalSubtotalInput; ?>" readonly>
        </div>
    </div>

    <div class="row form-group">
        <div class="col-sm-5"></div>
        <div class="col-sm">
            <label for="IdPpn" class="col-sm col-form-label text-muted">PPN</label>
        </div>
        <div class="col-sm">
            <select name="IdPpnRev" id="IdPpnRev" class="form-control form-control-sm" required onchange="kalkulatorPpn()">
                <option value="" selected disabled>税</option>
                <?php
                $qPpn = mysqli_query($koneksi, "SELECT 
                                                    IdTax as IdPpn,
                                                    KetTax AS KetPpn,
                                                    NilaiTax as PersenPpn,
                                                    KoefDpp 
                                                FROM 
                                                    ms_tax 
                                                WHERE 
                                                    StatusTax = 'y' AND
                                                    NmTax = 'PPN'
                                                ORDER BY 
                                                    NmTax
                                                ");

                while ($data_qPpn = mysqli_fetch_array($qPpn)) {
                    $IdPpn = $data_qPpn['IdPpn'];
                    $PersenPpn = $data_qPpn['PersenPpn'];
                    $KetPpn = $data_qPpn['KetPpn'];
                    $KoefDpp = $data_qPpn['KoefDpp'];

                    echo "<option value='$IdPpn,$PersenPpn,$KoefDpp'>$KetPpn</option>";
                }
                ?>

            </select>
        </div>
        <div class="col-sm">
            <input type="text" class="form-control form-control-sm text-right" id="NilaiPpn">
        </div>
    </div>

    <div class="row form-group">
        <div class="col-sm-5"></div>
        <div class="col-sm">
            <label for="IdPph" class="col-sm col-form-label text-muted">PPH</label>
        </div>
        <div class="col-sm">
            <select name="IdPph" id="IdPph" class="form-control form-control-sm" required onchange="kalkulatorPph()">
                <option value="" selected disabled>税</option>
                <?php
                $qPph = mysqli_query($koneksi, "SELECT 
                                                    IdTax as IdPph,
                                                    KetTax AS KetPph,
                                                    NilaiTax as PersenPph
                                                FROM 
                                                    ms_tax 
                                                WHERE 
                                                    StatusTax = 'y' AND
                                                    NmTax = 'PPH'
                                                ORDER BY 
                                                    NmTax
                                                ");

                while ($data_qPph = mysqli_fetch_array($qPph)) {
                    $IdPph = $data_qPph['IdPph'];
                    $PersenPph = $data_qPph['PersenPph'];
                    $KetPph = $data_qPph['KetPph'];

                    echo "<option value='$IdPph,$PersenPph'>$KetPph</option>";
                }
                ?>

            </select>
        </div>
        <div class="col-sm">
            <input type="text" class="form-control form-control-sm text-right" id="NilaiPph">
        </div>
    </div>

    <div class="row form-group">
        <div class="col-sm-5"></div>
        <div class="col-sm">
            <label for="GrandTotal" class="col-sm col-form-label text-muted">GRAND TOTAL</label>
        </div>
        <div class="col-sm">
        </div>
        <div class="col-sm">
            <input type="text" class="form-control form-control-sm text-right" id="GrandTotal" readonly>
        </div>
    </div>

    <div class="row form-group">
        <div class="col-sm-5"></div>
        <div class="col-sm">
            <label for="TaxInvDateRev" class="col-sm col-form-label text-muted">Tax Invoice Date</label>
        </div>
        <div class="col-sm">
        </div>
        <div class="col-sm">
            <div class="input-group date" id="TaxInvDateRev" data-target-input="nearest">
                <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TaxInvDateRev" id="TaxInvDateRev_Form" />
                <div class="input-group-append" data-target="#TaxInvDateRev" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row form-group">
        <div class="col-sm-5"></div>
        <div class="col-sm">
            <label for="StatusRev" class="col-sm col-form-label text-muted">Faktur Pengganti Ke</label>
        </div>
        <div class="col-sm">
        </div>
        <div class="col-sm">
            <input type="number" id="StatusCode" value="<?php echo $RevKePakai; ?>" class="form-control form-control-sm">
        </div>
    </div>

    <div class="row form-group">
        <div class="col-sm-5"></div>
        <div class="col-sm">
            <label for="TaxAlloRev" class="col-sm col-form-label text-muted">Tax Allocation</label>
        </div>
        <div class="col-sm">
        </div>
        <div class="col-sm">
            <div class="input-group date" id="TaxAlloRev" data-target-input="nearest">
                <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TaxAlloRev" id="TaxAlloRev_Form" />
                <div class="input-group-append" data-target="#TaxAlloRev" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                </div>
            </div>
        </div>
    </div>


    <!-- fungsi calculator Ppn -->
    <script>
        function kalkulatorPpn() {
            var totalSubtotalInput = parseFloat(document.getElementById('totalSubtotalInput').value.replace(/\./g, '').replace(',', '.')) || 0;
            var IdPpnMix = document.getElementById('IdPpnRev').value;

            var IdPpn = IdPpnMix.split(',')[0];
            var PersenPpn = parseFloat(IdPpnMix.split(',')[1]) || 0;
            var KoefDpp = parseFloat(IdPpnMix.split(',')[2]) || 0;

            var NilaiPpnRaw = (totalSubtotalInput * PersenPpn) / 100;
            var NilaiPpn = Math.round(NilaiPpnRaw); // ini pembulatan sesuai permintaan

            var DppNilaiLainRaw = (totalSubtotalInput * KoefDpp);
            var DppNilaiLain = Math.round(DppNilaiLainRaw); // ini pembulatan sesuai permintaan

            document.getElementById('NilaiPpn').value = NilaiPpn.toLocaleString('id-ID');
            document.getElementById('DppNilaiLain').value = DppNilaiLain.toLocaleString('id-ID');
            updateGrandTotal(); // Tambahkan ini
        }
    </script>

    <!-- fungsi calculator Pph -->
    <script>
        function kalkulatorPph() {
            var totalSubtotalInput = parseFloat(document.getElementById('totalSubtotalInput').value.replace(/\./g, '').replace(',', '.')) || 0;
            var IdPphMix = document.getElementById('IdPph').value;

            var IdPph = IdPphMix.split(',')[0];
            var PersenPph = parseFloat(IdPphMix.split(',')[1]) || 0;

            var NilaiPphRaw = (totalSubtotalInput * PersenPph) / 100;
            var NilaiPph = 0 - Math.round(NilaiPphRaw);

            document.getElementById('NilaiPph').value = NilaiPph.toLocaleString('id-ID');
            updateGrandTotal(); // Tambahkan ini
        }
    </script>

    <!-- grand tiotal -->
    <script>
        function updateGrandTotal() {
            var totalSubtotalInput = parseFloat(document.getElementById('totalSubtotalInput').value.replace(/\./g, '').replace(',', '.')) || 0;

            var NilaiPpn = parseFloat(document.getElementById('NilaiPpn').value.replace(/\./g, '').replace(',', '.')) || 0;
            var NilaiPph = parseFloat(document.getElementById('NilaiPph').value.replace(/\./g, '').replace(',', '.')) || 0;

            var GrandTotal = totalSubtotalInput + NilaiPpn + NilaiPph;

            document.getElementById('GrandTotal').value = Math.round(GrandTotal).toLocaleString('id-ID');
        }
    </script>


    <!-- DATETIME -->
    <script>
        $(document).ready(function() {
            const TaxAlloRev = new tempusDominus.TempusDominus(document.getElementById('TaxAlloRev'), {
                localization: {
                    dateFormats: {
                        L: 'MM-yyyy'
                    },
                    ordinal: (n) => n,
                    format: 'L'
                },
                display: {
                    viewMode: 'calendar', // Tampilkan hanya kalender
                    buttons: {
                        today: true,
                    },
                    components: {
                        decades: false, // Nonaktifkan tampilan dekade (opsional)
                        year: true,
                        month: true,
                        date: false,
                        clock: false // Nonaktifkan jam
                    }
                }
            });

            const TaxInvDateRev = new tempusDominus.TempusDominus(document.getElementById('TaxInvDateRev'), {
                localization: {
                    dateFormats: {
                        L: 'dd-MM-yyyy'
                    },
                    ordinal: (n) => n,
                    format: 'L'
                },
                display: {
                    viewMode: 'calendar', // Tampilkan hanya kalender
                    buttons: {
                        today: true,
                    },
                    components: {
                        decades: false, // Nonaktifkan tampilan dekade (opsional)
                        year: true,
                        month: true,
                        date: true,
                        clock: false // Nonaktifkan jam
                    }
                }
            });
        });
    </script>


<?php
}
