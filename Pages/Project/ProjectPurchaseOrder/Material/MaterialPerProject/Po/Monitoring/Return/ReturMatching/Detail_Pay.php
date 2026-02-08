<?php session_start(); ?>
<div id="DetailPayRtr_Div">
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
        $IdPoHd_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormAddRtrMatch']));
        $IdProjectDefault_FormAddPay  = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddRtrMatch']));



    ?>

        <input type="text" id="IdPoHd_View" value="<?php echo $IdPoHd_FormAddPay; ?>" readonly hidden>
        <?php

        //mengambil data dari tr_po_retur_hd
        $q1 = mysqli_query($koneksi, "SELECT
                                            tr_po_retur_hd.IdPoReturHd,
                                            tr_po_retur_hd.DppReturHd,
                                            tr_po_retur_hd.PpnReturHd,
                                            tr_po_retur_hd.PphReturHd,
                                            tr_po_retur_hd.GrandTotalRetur,
                                            tr_po_hd.Ppn AS IdPpn,
                                            tr_po_hd.PphId AS IdPph,
                                            tr_po_hd.TotalDpp AS TotalDppPo,
                                            tr_po_retur_hd.TglPoReturHd
                                        FROM
                                            tr_po_retur_hd,
                                            tr_po_hd
                                        WHERE
                                            tr_po_retur_hd.IdPoHd = '" . $IdPoHd_FormAddPay . "' AND
                                            tr_po_retur_hd.StatusPoReturHd = 'c' AND
                                            tr_po_retur_hd.IdPoHd = tr_po_hd.IdPoHd
                                    ");
        $data_q1 = mysqli_fetch_assoc($q1);
        $IdPoReturHd = $data_q1['IdPoReturHd'];
        $TotalDpp = $data_q1['DppReturHd']; //dpp retur
        $NilaiPpn = $data_q1['PpnReturHd'];
        $NilaiPph = $data_q1['PphReturHd'];
        $TotalPoMaterial = $data_q1['GrandTotalRetur']; //totalretur

        $TotalDppPo = $data_q1['TotalDppPo'];
        $TglPoReturHd = $data_q1['TglPoReturHd'];

        $ada_q1 = mysqli_num_rows($q1);



        //PPN
        $IdPpn = $data_q1['IdPpn'];
        $q6 = mysqli_query($koneksi, "SELECT
                                    NilaiTax AS PersenPpn,
                                    KetTax AS KetPpn
                                FROM
                                    ms_tax
                                WHERE
                                    IdTax = '" . $IdPpn . "'
                                ");
        $data_q6 = mysqli_fetch_assoc($q6);
        $KetPpn = $data_q6['KetPpn'];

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

        //mengambil jumlah yang terbayar
        $q8 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_material_payment.TotalDpp) AS TotalDpp_Terbayar
                                    FROM
                                        tr_material_payment
                                    WHERE
                                        tr_material_payment.IdPoHd= '$IdPoHd_FormAddPay' AND
                                        StatusMaterialPay in ('d', 'e')
                                    ");
        $data_q8 = mysqli_fetch_assoc($q8);
        $TotalDpp_Terbayar = $data_q8['TotalDpp_Terbayar'];

        $Selisih = $TotalDppPo - $TotalDpp_Terbayar - $TotalDpp;

        if ($Selisih <= 0) {
            //mucul piutang
            $Jurnal = 'Piutang';
            $SelisihKata = '<quote class = "text-warning">Retur ini akan membuat journal piutang ke supplier<quote>';
        } else {
            //mengurangi GR
            $Jurnal = 'Gr';
            $SelisihKata = '<quote class = "text-warning">Retur ini akan membuat journal terhadap GR/IR<quote>';
        }

        if ($ada_q1 == 0) {
            echo 'No data';
        } else {

        ?>
            <!-- Retur Detail -->
            <div class="card card-danger">
                <div class="card-header">
                    <h3 class="card-title text-sm">Retur Detail</h3>
                </div>
                <div class="card-body border border-danger">
                    <div class="row">
                        <div class="col-sm">
                            <div class="row">
                                <div class="col-sm">
                                    <b><?php echo $IdPoReturHd; ?></b> <br>
                                    DPP <br>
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
                                    <?php echo number_format($NilaiPpn, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($NilaiPph, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($TotalPoMaterial, 2, ',', '.'); ?> <br>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cek Pembayaran -->
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title text-sm">Payment Record</h3>
                </div>
                <div class="card-body border border-primary">
                    <div class="row">
                        <div class="col-sm">
                            Total DPP PO <br>
                            Total DPP Payment <br>
                        </div>
                        <div class="col-sm text-right">
                            <?php echo number_format($TotalDppPo, 2, ',', '.'); ?><br>
                            <?php echo number_format($TotalDpp_Terbayar, 2, ',', '.'); ?>
                        </div>
                    </div>

                </div>
                <input type="text" id="Jurnal" value="<?php echo $Jurnal; ?>" hidden>
            </div>

            <!-- Pembayaran Saat Ini -->
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title text-sm">Retur Saat Ini</h3>
                </div>
                <div class="card-body border border-success">
                    <div id="wasa4">
                        <div class="form-group row">
                            <label for="NoInv_FormAddPay" class="col-sm-3 col-form-label">Return Document</label>
                            <div class="col-sm">
                                <input type="text" id="NoInv_FormAddPay" class="form-control form-control-sm" placeholder="Retur No" onkeypress="return event.charCode != 32" style="text-transform:uppercase">
                            </div>
                            <div class="col-sm">
                                <div class="input-group date" id="TglInv" data-target-input="nearest">

                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglInv" id="TglInv_FormAddPay" placeholder="Retur Date" value="<?php echo DatePendek($TglPoReturHd); ?>" />

                                    <div class="input-group-append" data-target="#TglInv" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row text-right">
                            <div class="col-sm-3"></div>
                            <div class="col-sm">
                                <label for="TglInv_FormAddPay" class="text-muted"> DPP</label>
                                <input type="text" id="NilaiDppInv_FormAddPay" class="form-control form-control-sm text-right" onkeyup="kalkulator()" value="<?php echo number_format($TotalDpp, 0, ',', '.'); ?>">
                            </div>
                            <div class="col-sm">
                                <label for="NilaiPpnInv_FormAddPay" class="text-muted"> PPN</label>
                                <?php
                                if ($IdPpn == 100) {
                                    echo '<input type="text" id="NilaiPpnInv_FormAddPay" class="form-control form-control-sm text-right" onkeyup="kalkulator()" value="0" readonly>';
                                } else {
                                    echo '<input type="text" id="NilaiPpnInv_FormAddPay" class="form-control form-control-sm text-right" onkeyup="kalkulator()" value="' . number_format($NilaiPpn, 0, ',', '.') . '">';
                                }
                                ?>
                            </div>

                            <div class="col-sm">
                                <label for="NilaiPphInv_FormAddPay" class="text-muted"> PPH</label>
                                <?php
                                if ($IdPpn == 101) {
                                    echo '<input type="text" id="NilaiPphInv_FormAddPay" class="form-control form-control-sm text-right" onkeyup="kalkulator()" value="0" readonly>';
                                } else {
                                    echo '<input type="text" id="NilaiPphInv_FormAddPay" class="form-control form-control-sm text-right" onkeyup="kalkulator()" value="' . number_format($NilaiPph, 0, ',', '.') . '">';
                                }
                                ?>
                            </div>
                            <div class="col-sm">
                                <label for="GtInv_FormAddPay" class="text-muted"> Total Amount</label>
                                <input type="text" id="GtInv_FormAddPay" class="form-control form-control-sm text-right" readonly value="<?php echo number_format($TotalPoMaterial, 0, ',', '.'); ?>">
                            </div>

                        </div>


                        <?php
                        if ($IdPpn != 100) {
                            echo '
                                <input type="text" class="form-control form-control-sm" id="NoFp_FormAddPay" value="0" hidden readonly>
                                <input type="text" class="form-control form-control-sm" id="TglFp_FormAddPay" value="' . $TglPoReturHd . '" hidden readonly>
                            ';


                        ?>
                            <!--
                            <div class="form-group row">
                                <label for="TglInv_FormAddPay" class="col-sm-3 col-form-label">Tax Invoice Return</label>
                                <div class="col-sm">
                                    <input type="text" class="form-control form-control-sm" id="NoFp_FormAddPay" value="0">
                                </div>
                                <div class="col-sm">
                                    <div class="input-group date" id="TglFp" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglFp" id="TglFp_FormAddPay" placeholder="Invoice Date" />
                                        <div class="input-group-append" data-target="#TglFp" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        -->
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

                        <input type="text" id="IdPoReturHd_FormAddPa" value="<?php echo $IdPoReturHd; ?>" hidden readonly>
                        <input type="number" id="IdPpn_FormAddPa" value="<?php echo $IdPpn; ?>" readonly hidden>
                        <input type="number" id="IdPph_FormAddPa" value="<?php echo $IdPph; ?>" readonly hidden>

                        <span id="DetailMatching_11"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailMatching_11" style="display:none" />


                    </div>
                </div>



            </div>
        <?php
        }
        ?>

    <?php

    }

    ?>
</div>


<!-- datepicker
<script>
    $('#TglInv').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
    $('#TglFp').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>
-->

<script>
    $(document).ready(function() {
        const TglAwalFilter = new tempusDominus.TempusDominus(document.getElementById('TglInv'), {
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

        const TglAkhirFilter = new tempusDominus.TempusDominus(document.getElementById('TglFp'), {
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

<!-- DPP -->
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

<!-- total amount calculator -->
<script>
    function kalkulator() {
        var DppKotor = document.getElementById('NilaiDppInv_FormAddPay').value;
        var PpnKotor = document.getElementById('NilaiPpnInv_FormAddPay').value;
        var PphKotor = document.getElementById('NilaiPphInv_FormAddPay').value;

        var Dpp = DppKotor.replace(/\D/g, '');
        var Ppn = PpnKotor.replace(/\D/g, '');
        var Pph = PphKotor.replace(/\D/g, '');

        Amount = parseInt(Dpp) + parseInt(Ppn) + parseInt(Pph);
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
                var TglInv_FormAddPay = $('#TglInv_FormAddPay').val();
                var IdPoHd_View = $('#IdPoHd_View').val();
                var DariMatchForm = $('#DariMatchForm').val();

                var IdPoReturHd = $('#IdPoReturHd_FormAddPa').val();

                //Inv
                var NilaiDppInv_FormAddPay = $('#NilaiDppInv_FormAddPay').val();
                var NilaiPpnInv_FormAddPay = $('#NilaiPpnInv_FormAddPay').val();
                var NilaiPphInv_FormAddPay = $('#NilaiPphInv_FormAddPay').val();
                var GtInv_FormAddPay = $('#GtInv_FormAddPay').val();

                //jurnal
                var Jurnal = $('#Jurnal').val();

                //tax
                var NoFp_FormAddPay = $('#NoFp_FormAddPay').val();
                var TglFp_FormAddPay = $('#TglFp_FormAddPay').val();



                //disable
                $('#wasa4 input').prop("readonly", "readonly");

            } else {
                var NilaiValidasi = 0;

                $('#wasa4 input').prop("readonly", "");
            }

            $("#loaderIcon-DetailMatching_11").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Return/ReturMatching/Detail_Pay_Matching_1.php',
                data: 'b_TglInv=' + TglInv_FormAddPay + '&b_IdPoHd=' + IdPoHd_View + '&b_NilaiDppInv=' + NilaiDppInv_FormAddPay + '&b_NilaiPpnInv=' + NilaiPpnInv_FormAddPay + '&b_NilaiPphInv=' + NilaiPphInv_FormAddPay + '&b_GtInv=' + GtInv_FormAddPay + '&b_NilaiValidasi=' + NilaiValidasi + '&IdPoReturHd=' + IdPoReturHd + '&Jurnal=' + Jurnal + '&NoFp_FormAddPay=' + NoFp_FormAddPay + '&TglFp_FormAddPay=' + TglFp_FormAddPay,
                success: function(data) {

                    $("#DetailMatching_11").html(data);
                    $("#loaderIcon-DetailMatching_11").hide();
                }
            });
        });
    });
</script>