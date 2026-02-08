<?php session_start(); ?>
<div id="DetailPay_Div">
    <script src="../../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <?php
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

    $StaffAccess = $_SESSION['StaffAccess'];
    $ManagerAccess = $_SESSION['ManagerAccess'];
    $DirectorAccess = $_SESSION['DirectorAccess'];

    include('../../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../../Function/DatePendek.php');
    include('../../../../../../../../../Function/DateTigaDigit.php');
    include('../../../../../../../../../Function/MixFuncAll.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi']));

    if ($NilaiValidasi == 1) {
        $IdPoHd_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormAddPay']));
        $IdProjectDefault_FormAddPay  = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddPay']));

    ?>
        <input type="text" id="IdPoHd_View" value="<?php echo $IdPoHd_FormAddPay; ?>" readonly hidden>
        <?php

        //mengambil data dari tr_spk_subkon_hd
        $q1 = mysqli_query($koneksi, "SELECT
                                            tr_po_hd.TotalDpp,
                                            NilaiPpn,
                                            NilaiPph,
                                            tr_po_hd.GrandTotalPoHd,
                                            Ppn AS IdPpn,
                                            PphId AS IdPph,
                                            TotalCost,
                                            sys_currency.NmCurrency,
                                            sys_currency.KetCurrency,
                                            tr_po_hd.IdPaymentTerm
                                        FROM
                                            tr_po_hd,
                                            sys_currency
                                        WHERE
                                            IdPoHd = '" . $IdPoHd_FormAddPay . "' and
                                            IdProject = '" . $IdProjectDefault_FormAddPay . "'  AND
                                            tr_po_hd.IdCurrency = sys_currency.IdCurrency
                                        ");

        $data_q1 = mysqli_fetch_array($q1);
        $TotalDpp = $data_q1['TotalDpp'];
        $NilaiPpn = $data_q1['NilaiPpn'];
        $NilaiPph = $data_q1['NilaiPph'];
        $GrandTotalPoHd = $data_q1['GrandTotalPoHd'];
        $TotalCost = $data_q1['TotalCost'];
        $NmCurrency = $data_q1['NmCurrency'];
        $KetCurrency = $data_q1['KetCurrency'];
        $IdPaymentTerm = $data_q1['IdPaymentTerm'];



        //PPN
        $IdPpn = $data_q1['IdPpn'];
        $q6 = mysqli_query($koneksi, "SELECT
                                            NilaiTax AS PersenPpn,
                                            KetTax AS KetPpn,
                                            KoefDpp
                                        FROM
                                            ms_tax
                                        WHERE
                                            IdTax = '" . $IdPpn . "'
                                        ");
        $data_q6 = mysqli_fetch_assoc($q6);
        $KetPpn = $data_q6['KetPpn'];
        $KoefDpp =  $data_q6['KoefDpp'];

        //PPH
        $IdPph = $data_q1['IdPph'];
        $q7 = mysqli_query($koneksi, "SELECT
                                            NilaiTax AS PersenPph,
                                            KetTax AS KetPph
                                        FROM
                                            ms_tax
                                        WHERE
                                            IdTax = '" . $IdPph . "'
                                        ");
        $data_q7 = mysqli_fetch_array($q7);
        $KetPph = $data_q7['KetPph'];

        //cek pembayaran sebelumbnya dari spk ini
        $q2 = mysqli_query($koneksi, "SELECT
                                            IdMaterialPayment
                                        FROM
                                            tr_material_payment
                                        WHERE
                                            IdPoHd = '" . $IdPoHd_FormAddPay . "' 
                                        ");
        $Ada_q2 = mysqli_num_rows($q2);

        $TotalPoMaterial = $TotalDpp + $NilaiPpn + $NilaiPph;

        //OTHER COST ITEMS
        $q8 = mysqli_query($koneksi, "SELECT
                                            SUM(tr_po_cost_dt.JumlahKotor) AS DppOthCost,
                                            SUM(tr_po_cost_dt.JumlahTax) AS PpnOthCost,
                                            SUM(tr_po_cost_dt.JumlahPph) AS PphOthCost,
                                            SUM(tr_po_cost_dt.JumlahBersih) AS TotalOthCost
                                        FROM
                                            tr_po_cost_dt
                                        WHERE
                                            tr_po_cost_dt.IdPoHd = '" . $IdPoHd_FormAddPay . "'
                                    ");
        $BarisOtherCost = mysqli_num_rows($q8);

        $data_q8 = mysqli_fetch_assoc($q8);
        $DppOthCost = $data_q8['DppOthCost'];
        $PpnOthCost = $data_q8['PpnOthCost'];
        $PphOthCost = $data_q8['PphOthCost'];
        $TotalOthCost = $data_q8['TotalOthCost'];





        $DppItemLain = $TotalDpp * $KoefDpp;
        $DppCostLain = $DppOthCost * $KoefDpp;


        //echo 'KoefDpp = ' . $KoefDpp . '<br>';
        //echo 'DppOthCost = ' . $DppOthCost . '<br>';

        ?>
        <!-- Purchase Order Document -->
        <div class="card card-danger">
            <div class="card-header">
                <h3 class="card-title text-sm">Purchase Order Document</h3>
            </div>
            <div class="card-body">



                <div class="row">
                    <div class="col-sm">
                        <quote class="text-warning"><i><?php echo $NmCurrency . ' - ' . $KetCurrency; ?></i></quote>
                    </div>
                </div>

                <br>

                <div class="row">
                    <div class="col-sm">
                        <div class="row border border-danger">
                            <div class="col-sm">
                                <b>Material Items</b> <br>
                                DPP Full <br>
                                DPP Atas PPN <br>
                                <?php echo $KetPpn; ?><br>
                                <?php
                                if ($KetPph != '') {
                                    echo $KetPph;
                                } else {
                                    echo 'PPH';
                                }
                                ?><br>
                                Total Material Purchase <br>
                            </div>
                            <div class="col-sm text-right">
                                <br>
                                <?php echo number_format($TotalDpp, 2, ',', '.'); ?> <br>
                                <?php echo number_format($DppItemLain, 2, ',', '.'); ?> <br>
                                <?php echo number_format($NilaiPpn, 2, ',', '.'); ?> <br>
                                <?php echo number_format($NilaiPph, 2, ',', '.'); ?> <br>
                                <?php echo number_format($TotalPoMaterial, 2, ',', '.'); ?> <br>
                            </div>
                        </div>

                        <br>

                        <div class="row border border-danger">
                            <div class="col-sm">
                                <b>Other Cost Items</b> <br>
                                DPP Full<br>
                                DPP Atas PPN<br>
                                PPN<br>
                                PPH<br>
                                Total Other Costs <br>
                            </div>
                            <div class="col-sm text-right">
                                <br>
                                <?php echo number_format($DppOthCost, 2, ',', '.'); ?> <br>
                                <?php echo number_format($DppCostLain, 2, ',', '.'); ?> <br>
                                <?php echo number_format($PpnOthCost, 2, ',', '.'); ?> <br>
                                <?php echo number_format($PphOthCost, 2, ',', '.'); ?> <br>
                                <?php echo number_format($TotalCost, 2, ',', '.'); ?> <br>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <b>GRAND TOTAL</b>
                            </div>
                            <div class="col-sm text-right">
                                <?php echo number_format($GrandTotalPoHd, 2, ',', '.'); ?>
                            </div>
                        </div>
                    </div>
                </div>






            </div>
        </div>

        <!-- Dp Sebelumnya -->
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Pembayaran Sebelumnya</h3>
            </div>
            <div class="card-body">
                <?php
                if ($Ada_q2 == 0) {
                ?>
                    <div class="row">
                        <div class="col-sm">
                            Belum ada record pembayaran untuk PO ini.
                        </div>
                    </div>
                <?php
                } else {
                ?>
                    <div class="row">
                        <div class="col-sm">
                            <?php
                            $JumlahDpToVendorSebelumnya = 0;
                            $q3 = mysqli_query($koneksi, "SELECT
                                                                tr_material_payment.TotalTagihan AS DpTpVendorSebelumnya
                                                            FROM
                                                                tr_material_payment
                                                            WHERE
                                                                tr_material_payment.IdPoHd = '" . $IdPoHd_FormAddPay . "' AND
                                                                tr_material_payment.StatusMaterialPay = 'd'
                                                        ");
                            while ($data_q3 = mysqli_fetch_assoc($q3)) {
                                $DpTpVendorSebelumnya = $data_q3['DpTpVendorSebelumnya'];
                                $JumlahDpToVendorSebelumnya = $DpTpVendorSebelumnya + $JumlahDpToVendorSebelumnya;
                            }

                            echo 'Jumlah Total Pembayaran DP : ' . number_format($JumlahDpToVendorSebelumnya, 2, ',', '.');

                            ?>

                        </div>
                    </div>

                    <input type="number" id="JumlahDpToVendorSebelumnya" value="<?php echo $JumlahDpToVendorSebelumnya; ?>" hidden readonly>
                <?php
                }

                ?>
            </div>
        </div>

        <!-- Pembayaran Saat Ini -->
        <div class="card card-success">
            <div class="card-header">
                <h3 class="card-title">Pembayaran Saat Ini</h3>
            </div>
            <div class="card-body border border-success">

                <!-- INI CHECK -->
                <div class="row">
                    <div class="col-sm">
                        <div class="form-group">
                            <?php
                            if ($IdPaymentTerm == 3) {
                                //cash before delivery == sebe,umnyua ($IdPaymentTerm == 3)
                                echo '<i class="text-warning">Pelunasan pembayaran dengan uang muka</i>';
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <div id="wasa4">
                    <!--- Invoice Amount   -->
                    <div class="form-group row">
                        <div class="col-sm-3">
                            <label for="NilaiDppInv_FormAddPay" class="col-sm col-form-label text-muted">Invoice Amount</label>
                        </div>
                        <div class="col-sm">
                            <div class="row form-group">
                                <div class="col-sm-3">
                                    <label for="NilaiDppInv_FormAddPay" class="col-sm col-form-label text-xs text-muted">DPP Full (Items)</label>
                                </div>
                                <div class="col-sm">
                                    <input type="text" class="form-control form-control-sm text-right col-sm-6" id="NilaiDppInv_FormAddPay" placeholder="Barang persediaan" onkeyup="kalkulator()">
                                </div>
                            </div>

                            <div class="row form-group">
                                <div class="col-sm-3">
                                    <label for="NilaiDppCost_FormAddPay" class="col-sm col-form-label text-xs text-muted">DPP Full (Other Cost)</label>
                                </div>
                                <?php
                                if ($TotalOthCost <= 0) {
                                    echo '<div class="col-sm">';
                                    echo '<input type="text" class="form-control form-control-sm text-right col-sm-6" id="NilaiDppCost_FormAddPay" placeholder="Biaya Pembelian" onkeyup="kalkulator()" value="0" readonly>';
                                    echo '</div>';
                                } else {
                                    echo '<div class="col-sm">';
                                    echo '<input type="text" class="form-control form-control-sm text-right col-sm-6" id="NilaiDppCost_FormAddPay" placeholder="Biaya Pembelian" onkeyup="kalkulator()">';
                                    echo '</div>';
                                }
                                ?>
                            </div>

                            <div class="row form-group">
                                <div class="col-sm-3">
                                    <label for="NilaiPpnInv_FormAddPay" class="col-sm col-form-label text-muted text-xs">PPN</label>
                                </div>
                                <div class="col-sm">
                                    <?php
                                    //echo 'IdPpn = ' . $IdPpn . '<br>';
                                    if ($IdPpn == 100) {
                                        echo '<input type="text" id="NilaiPpnInv_FormAddPay" class="form-control form-control-sm text-right col-sm-6" onkeyup="kalkulator()" value="0" readonly>';
                                    } else {
                                        echo '<input type="text" id="NilaiPpnInv_FormAddPay" class="form-control form-control-sm text-right col-sm-6" onkeyup="kalkulator()">';
                                    }
                                    ?>
                                </div>
                            </div>

                            <div class="row form-group">
                                <div class="col-sm-3">
                                    <label for="NilaiPphInv_FormAddPay" class="col-sm col-form-label text-muted text-xs">PPH</label>
                                </div>
                                <div class="col-sm">
                                    <?php
                                    if ($IdPph == 101) {
                                        echo '<input type="text" id="NilaiPphInv_FormAddPay" class="form-control form-control-sm text-right col-sm-6" onkeyup="kalkulator()" value="0" readonly>';
                                    } else {
                                        echo '<input type="text" id="NilaiPphInv_FormAddPay" class="form-control form-control-sm text-right col-sm-6" onkeyup="kalkulator()">';
                                    }
                                    ?>
                                </div>
                            </div>

                            <div class="row form-group">
                                <div class="col-sm-3">
                                    <label for="Misc_FormAddPay" class="col-sm col-form-label text-muted text-xs">Misc</label>
                                </div>
                                <div class="col-sm">
                                    <input type="text" class="form-control form-control-sm text-right col-sm-6" id="Misc_FormAddPay" placeholder="Pembulatan" onkeyup="kalkulator()" value="0">
                                </div>
                            </div>

                            <div class="row form-group">
                                <div class="col-sm-3">
                                    <label for="GtInv_FormAddPay" class="col-sm col-form-label text-warning text-xs">Total Amount</label>
                                </div>
                                <div class="col-sm">
                                    <input type="text" class="form-control form-control-sm border border-warning text-right col-sm-6" id="GtInv_FormAddPay" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--  Preference -->
                    <div class="form-group row">
                        <div class="col-sm-3">
                            <label for="NoInv_FormAddPay" class="col-sm col-form-label text-muted">References</label>
                        </div>
                        <div class="col-sm">
                            <div class="row form-group">
                                <div class="col-sm-3">
                                    <label for="NoInv_FormAddPay" class="col-sm col-form-label text-muted text-xs">Commercial Inv No</label>
                                </div>
                                <div class="col-sm">
                                    <input type="text" class="form-control form-control-sm col-sm-6" id="NoInv_FormAddPay" placeholder="Invoice No" onkeypress="return event.charCode != 32" style="text-transform:uppercase">
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col-sm-3">
                                    <label for="TglInv_FormAddPay" class="col-sm col-form-label text-muted text-xs">Invoice Date</label>
                                </div>
                                <div class="col-sm">
                                    <div class="input-group date" id="TglInv" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input form-control-sm col-sm-6" data-target="#TglInv" id="TglInv_FormAddPay" placeholder="Tanggal Invoice" />
                                        <div class="input-group-append" data-target="#TglInv" data-toggle="datetimepicker_TglInv">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row form-group">
                                <div class="col-sm-3">
                                    <label for="InvDueDate_FormAddPay" class="col-sm col-form-label text-muted text-xs">Payment Paid</label>
                                </div>
                                <div class="col-sm">
                                    <div class="input-group date" id="InvDueDate1" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input form-control-sm col-sm-6" data-target="#InvDueDate1" id="InvDueDate_FormAddPay" placeholder="Tanggal Dp dibayar ( Akan muncul sebagai tanggal bupot pph jika ada)" />
                                        <div class="input-group-append" data-target="#InvDueDate1" data-toggle="datetimepicker_InvDueDate">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- FAKTUR PAJAK -->
                    <?php
                    //echo 'IdPpn = ' . $IdPpn . '<br>';
                    if ($IdPpn != 100) {
                    ?>
                        <div class="form-group row">
                            <div class="col-sm-3">
                                <label class="text-muted">Taxes Information</label>
                            </div>
                            <div class="col-sm">
                                <div class="row form-group">
                                    <div class="col-sm-3">
                                        <label for="NoFp_FormAddPay1" class="col-sm col-form-label text-muted text-xs">Tax Invoice No</label>
                                    </div>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm col-sm-6" id="NoFp_FormAddPay1">
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col-sm-3">
                                        <label for="DppLain_FormAddPay" class="col-sm col-form-label text-muted text-xs">DPP Nilai lain </label>
                                    </div>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm col-sm-6 text-right" id="DppLain_FormAddPay">
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col-sm-3">
                                        <label for="InvNo_FormPay" class="col-sm col-form-label text-muted text-xs">Tax Invoice Date</label>
                                    </div>
                                    <div class="col-sm">
                                        <div class="input-group date" id="TglFp" data-target-input="nearest">
                                            <input type="text" class="form-control datepicker-input form-control-sm col-sm-6" data-target="#TglFp" id="TglFp_FormAddPay" placeholder="Date" />
                                            <div class="input-group-append" data-target="#TglFp" data-toggle="datetimepicker_TglFp">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php
                    }
                    ?>

                    <div class="row">
                        <div class="col-sm">
                            <div class="form-group">
                                <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                    <input type="checkbox" class="custom-control-input" id="SwitchMatchingSebagian">
                                    <label class="custom-control-label" for="SwitchMatchingSebagian">Step 1</label>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <span id="DetailMatching_11"></span>
                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailMatching_11" style="display:none" />

            </div>
        </div>

        <input type="text" id="DariMatchForm" value="Yes" hidden readonly>


    <?php
    }
    ?>
</div>


<!-- Datepickjer new -->
<script>
    $(document).ready(function() {
        const datetimepicker_TglInv = new tempusDominus.TempusDominus(document.getElementById('TglInv'), {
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

        const datetimepicker_InvDueDate = new tempusDominus.TempusDominus(document.getElementById('InvDueDate1'), {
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

        const datetimepicker_TglFp = new tempusDominus.TempusDominus(document.getElementById('TglFp'), {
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

<!-- remove arrow @ input text -->
<style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
</style>

<!-- DPP Barang -->
<script type="text/javascript">
    var Dpp = document.getElementById('NilaiDppInv_FormAddPay');
    Dpp.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        Dpp.value = formatRupiah1(this.value, 'Rp. ');
    });

    /* Fungsi formatRupiah */
    function formatRupiah1(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            Dpp = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            Dpp += separator + ribuan.join('.');
        }

        Dpp = split[1] != undefined ? Dpp + ',' + split[1] : Dpp;
        return prefix == undefined ? Dpp : (Dpp ? '' + Dpp : '');
    }
</script>

<!-- DPP Cost -->
<script type="text/javascript">
    var DppCost = document.getElementById('NilaiDppCost_FormAddPay');
    DppCost.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        DppCost.value = formatRupiah1(this.value, 'Rp. ');
    });

    /* Fungsi formatRupiah */
    function formatRupiah1(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            DppCost = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            DppCost += separator + ribuan.join('.');
        }

        DppCost = split[1] != undefined ? DppCost + ',' + split[1] : DppCost;
        return prefix == undefined ? DppCost : (DppCost ? '' + DppCost : '');
    }
</script>

<!-- PPN -->
<script type="text/javascript">
    var Ppn = document.getElementById('NilaiPpnInv_FormAddPay');
    Ppn.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        Ppn.value = formatRupiah1(this.value, 'Rp. ');
    });

    /* Fungsi formatRupiah */
    function formatRupiah1(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            Ppn = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            Ppn += separator + ribuan.join('.');
        }

        Ppn = split[1] != undefined ? Ppn + ',' + split[1] : Ppn;
        return prefix == undefined ? Ppn : (Ppn ? '' + Ppn : '');
    }
</script>

<!-- PPH -->
<script type="text/javascript">
    var Pph = document.getElementById('NilaiPphInv_FormAddPay');
    Pph.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        Pph.value = formatRupiah1(this.value, 'Rp. ');
    });

    /* Fungsi formatRupiah */
    function formatRupiah1(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            Pph = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            Pph += separator + ribuan.join('.');
        }

        Pph = split[1] != undefined ? Pph + ',' + split[1] : Pph;
        return prefix == undefined ? Pph : (Pph ? '' + Pph : '');
    }
</script>

<!-- DPP Lain -->
<script type="text/javascript">
    var rupiahLain = document.getElementById('DppLain_FormAddPay');
    rupiahLain.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiahLain.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiahLain = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiahLain += separator + ribuan.join('.');
        }

        rupiahLain = split[1] != undefined ? rupiahLain + ',' + split[1] : rupiahLain;
        return prefix == undefined ? rupiahLain : (rupiahLain ? '' + rupiahLain : '');
    }
</script>

<!-- total amount calculator -->
<script>
    function kalkulator() {
        var DppKotor = document.getElementById('NilaiDppInv_FormAddPay').value;
        var DppKotor1 = DppKotor.replace(/[^\d,]+/g, ''); //menghapus titik
        var Dpp = DppKotor1.replace(/,/g, '.'); //mengubah koma jadi titik

        var PpnKotor = document.getElementById('NilaiPpnInv_FormAddPay').value;
        var PpnKotor1 = PpnKotor.replace(/[^\d,]+/g, ''); //menghapus titik
        var Ppn = PpnKotor1.replace(/,/g, '.'); //mengubah koma jadi titik


        var DppCost = document.getElementById('NilaiDppCost_FormAddPay').value;
        var DppCost1 = DppCost.replace(/[^\d,]+/g, ''); //menghapus titik
        var DppCost = DppCost1.replace(/,/g, '.'); //mengubah koma jadi titik

        var PphKotor = document.getElementById('NilaiPphInv_FormAddPay').value;
        var PphKotor1 = PphKotor.replace(/[^\d,]+/g, ''); //menghapus titik
        var Pph = PphKotor1.replace(/,/g, '.'); //mengubah koma jadi titik



        //var Dpp = DppKotor.replace(/\D/g, '');
        //var DppCost = DppCost.replace(/\D/g, '');
        //var Ppn = PpnKotor.replace(/\D/g, '');
        //var Pph = PphKotor.replace(/\D/g, '');



        var Misc_FormAddPay = document.getElementById('Misc_FormAddPay').value;

        Amount = parseFloat(Dpp) + parseFloat(Ppn) + parseFloat(Pph) + parseFloat(Misc_FormAddPay) + parseFloat(DppCost);

        var number_string = Amount.toString(),

            sisa = number_string.length % 3,
            rupiah = number_string.substr(0, sisa),
            ribuan = number_string.substr(sisa).match(/\d{3}/g);

        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }




        document.getElementById('GtInv_FormAddPay').value = '' + rupiah;

    }
</script>

<script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
<script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/inputmask/jquery.inputmask.min.js"></script>
<script>
    $('[data-mask]').inputmask()
</script>

<!--switch detail matching -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#SwitchMatchingSebagian").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;

                //AMOUNT
                var NilaiDppInv_FormAddPay = $('#NilaiDppInv_FormAddPay').val();
                var NilaiPpnInv_FormAddPay = $('#NilaiPpnInv_FormAddPay').val();
                var NilaiPphInv_FormAddPay = $('#NilaiPphInv_FormAddPay').val();
                var GtInv_FormAddPay = $('#GtInv_FormAddPay').val();
                var Misc_FormAddPay1 = $('#Misc_FormAddPay').val();
                var NilaiDppCost_FormAddPay = $('#NilaiDppCost_FormAddPay').val();



                //REFERENCES
                var IdPoHd_View = $('#IdPoHd_View').val();
                var TglInv_FormAddPay = $('#TglInv_FormAddPay').val();
                var NoInv_FormAddPay1 = $('#NoInv_FormAddPay').val();
                var InvDueDate_FormAddPay = $('#InvDueDate_FormAddPay').val(); //paid done

                //FAKTUR PAJAK
                var NoFp_FormAddPay = $('#NoFp_FormAddPay1').val();
                var DppLain_FormAddPay = $('#DppLain_FormAddPay').val();
                var TglFp_FormAddPay = $('#TglFp_FormAddPay').val();

                //oTHERS
                var JumlahDpToVendorSebelumnya = $('#JumlahDpToVendorSebelumnya').val();


                //disable
                $('#wasa4 input').prop("readonly", "readonly");
                $(".input-group-append").hide();

            } else {
                var NilaiValidasi = 0;

                $('#wasa4 input').prop("readonly", "");
                $(".input-group-append").show();

            }

            $("#loaderIcon-DetailMatching_11").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Finance/Matching/Detail_Pay_Matching_1.php',
                data: 'b_TglInv=' + TglInv_FormAddPay +
                    '&b_IdPoHd=' + IdPoHd_View +
                    '&b_NilaiDppInv=' + NilaiDppInv_FormAddPay +
                    '&b_NilaiPpnInv=' + NilaiPpnInv_FormAddPay +
                    '&b_NilaiPphInv=' + NilaiPphInv_FormAddPay +
                    '&b_GtInv=' + GtInv_FormAddPay +
                    '&b_NilaiValidasi=' + NilaiValidasi +
                    '&b_JumlahDpToVendorSebelumnya=' + JumlahDpToVendorSebelumnya +
                    '&b_Misc=' + Misc_FormAddPay1 +
                    '&b_NoInv=' + NoInv_FormAddPay1 +
                    '&b_PaidDate=' + InvDueDate_FormAddPay +
                    '&b_TglFp=' + TglFp_FormAddPay +
                    '&b_DppLain=' + DppLain_FormAddPay +
                    '&b_NoFp=' + NoFp_FormAddPay +
                    '&b_NilaiDppCost=' + NilaiDppCost_FormAddPay,
                success: function(data) {
                    $("#DetailMatching_11").html(data);
                    $("#loaderIcon-DetailMatching_11").hide();
                }
            });
        });
    });
</script>