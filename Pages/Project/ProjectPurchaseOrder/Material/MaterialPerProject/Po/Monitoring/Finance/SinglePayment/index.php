<div id="wasa4">
    <!--- Invoice Amount   -->
    <div class="form-group row">
        <div class="col-sm-3">
            <label for="NilaiDppInv_FormAddPay" class="col-sm col-form-label text-muted">Invoice Amount</label>
        </div>
        <div class="col-sm">
            <div class="row form-group">
                <div class="col-sm-4">
                    <label for="NilaiDppInv_FormAddPay" class="col-sm col-form-label text-xs text-muted">DPP Full (Items)</label>
                </div>
                <div class="col-sm">
                    <input type="text" class="form-control form-control-sm text-right col-sm" id="NilaiDppInv_FormAddPay" placeholder="Barang persediaan" onkeyup="kalkulator()">
                </div>
            </div>

            <div class="row form-group">
                <div class="col-sm-4">
                    <label for="NilaiDppCost_FormAddPay" class="col-sm col-form-label text-xs text-muted">DPP Full (Other Cost)</label>
                </div>

                <?php
                if ($TotalOthCost <= 0) {
                    echo '<div class="col-sm">';
                    echo '<input type="text" class="form-control form-control-sm text-right col-sm" id="NilaiDppCost_FormAddPay" placeholder="Biaya Pembelian" onkeyup="kalkulator()" value="0" readonly>';
                    echo '</div>';
                } else {
                    echo '<div class="col-sm">';
                    echo '<input type="text" class="form-control form-control-sm text-right col-sm" id="NilaiDppCost_FormAddPay" placeholder="Biaya Pembelian" onkeyup="kalkulator()">';
                    echo '</div>';
                }
                ?>
            </div>

            <div class="row form-group">
                <div class="col-sm-4">
                    <label for="NilaiPpnInv_FormAddPay" class="col-sm col-form-label text-muted text-xs">PPN</label>
                </div>
                <div class="col-sm">
                    <?php
                    if ($IdPpn == 100) {
                        echo '<input type="text" id="NilaiPpnInv_FormAddPay" class="form-control form-control-sm text-right col-sm" onkeyup="kalkulator()" value="0" readonly>';
                    } else {
                        echo '<input type="text" id="NilaiPpnInv_FormAddPay" class="form-control form-control-sm text-right col-sm" onkeyup="kalkulator()">';
                    }
                    ?>
                </div>
            </div>

            <div class="row form-group">
                <div class="col-sm-4">
                    <label for="NilaiPphInv_FormAddPay" class="col-sm col-form-label text-muted text-xs">PPH</label>
                </div>
                <div class="col-sm">
                    <?php
                    if ($IdPph == 101) {
                        echo '<input type="text" id="NilaiPphInv_FormAddPay" class="form-control form-control-sm text-right col-sm" onkeyup="kalkulator()" value="0" readonly>';
                    } else {
                        echo '<input type="text" id="NilaiPphInv_FormAddPay" class="form-control form-control-sm text-right col-sm" onkeyup="kalkulator()">';
                    }
                    ?>
                </div>
            </div>

            <div class="row form-group">
                <div class="col-sm-4">
                    <label for="Misc_FormAddPay" class="col-sm col-form-label text-muted text-xs">Misc</label>
                </div>
                <div class="col-sm">
                    <input type="text" class="form-control form-control-sm text-right col-sm" id="Misc_FormAddPay" placeholder="Pembulatan" onkeyup="kalkulator()" value="0">
                </div>
            </div>

            <div class="row form-group">
                <div class="col-sm-4">
                    <label for="GtInv_FormAddPay" class="col-sm col-form-label text-warning text-xs">Total Amount</label>
                </div>
                <div class="col-sm">
                    <input type="text" class="form-control form-control-sm border border-warning text-right col-sm" id="GtInv_FormAddPay" readonly>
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
                <div class="col-sm-4">
                    <label for="NoInv_FormAddPay" class="col-sm col-form-label text-muted text-xs">Commercial Inv No</label>
                </div>
                <div class="col-sm">
                    <input type="text" class="form-control form-control-sm col-sm" id="NoInv_FormAddPay" placeholder="Invoice No" onkeypress="return event.charCode != 32" style="text-transform:uppercase">
                </div>
            </div>
            <div class="row form-group">
                <div class="col-sm-4">
                    <label for="InvDate_FormAddPay" class="col-sm col-form-label text-muted text-xs">Invoice Date</label>
                </div>
                <div class="col-sm">
                    <div class="input-group date" id="InvDate" data-target-input="nearest">
                        <input type="text" class="form-control datepicker-input form-control-sm col-sm" data-target="#InvDate" id="InvDate_FormAddPay" placeholder="Tanggal Invoice" />
                        <div class="input-group-append" data-target="#InvDate" data-toggle="datetimepicker_InvDate">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
            </div>



            <div class="row form-group">
                <div class="col-sm-4">
                    <label for="InvDueDate_FormAddPay" class="col-sm col-form-label text-muted text-xs">Inv DueDate</label>
                </div>
                <div class="col-sm">
                    <div class="input-group date" id="InvDueDate" data-target-input="nearest">
                        <input type="text" class="form-control datepicker-input form-control-sm col-sm" data-target="#InvDueDate" id="InvDueDate_FormAddPay" placeholder="" />
                        <div class="input-group-append" data-target="#InvDueDate" data-toggle="datetimepicker_InvDueDate">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row form-group">
                <div class="col-sm-4">
                    <label for="PaySchDate_FormAddPay" class="col-sm col-form-label text-muted text-xs">Payment Schedule</label>
                </div>
                <div class="col-sm">
                    <div class="input-group date" id="PaySchDate" data-target-input="nearest">
                        <input type="text" class="form-control datepicker-input form-control-sm col-sm" data-target="#PaySchDate" id="PaySchDate_FormAddPay" placeholder="" />
                        <div class="input-group-append" data-target="#PaySchDate" data-toggle="datetimepicker_PaySchDate">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>

    <!-- Faktur pajak -->
    <?php
    if ($IdPpn != 100) {
    ?>
        <div class="form-group row">
            <div class="col-sm-3">
                <label class="text-muted" id="PilihanFakturPajak">Taxes Information</label>
            </div>

            <div class="col-sm">
                <select class="form-control form-control-sm" id="PilihanFakturPajak1" required>
                    <option value="" selected disabled>Apakah pembayaran ini sudah ada faktur pajak ?</option>
                    <option value="y">YES, Saya sudah menerima faktur pajak.</option>
                    <!--<option value="n">NO, Faktur pajak belum saya terima tapi tetap ingin melanjutkan pembayaran.</option>-->
                </select>
            </div>
        </div>

        <div class="form-group row">
            <div class="col-sm-3">
                <label for="" class="col-sm col-form-label text-muted"></label>
            </div>
            <div class="col-sm">
                <div class="row form-group">
                    <div class="col-sm">
                        <span id="DetailPilihFp"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPilihFp" style="display:none" />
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

    <span id="DetailMatching_11"></span>
    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailMatching_11" style="display:none" />

</div>

<input type="text" id="DariMatchForm" value="No" hidden readonly>


<script>
    $(document).ready(function() {
        const datetimepicker_PaySchDate = new tempusDominus.TempusDominus(document.getElementById('PaySchDate'), {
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

        const datetimepicker_InvDate = new tempusDominus.TempusDominus(document.getElementById('InvDate'), {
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

        const datetimepicker_InvDueDate = new tempusDominus.TempusDominus(document.getElementById('InvDueDate'), {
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



<!-- total amount calculator -->
<script>
    function kalkulator() {
        var DppKotor = document.getElementById('NilaiDppInv_FormAddPay').value;
        var DppCost = document.getElementById('NilaiDppCost_FormAddPay').value;
        var PpnKotor = document.getElementById('NilaiPpnInv_FormAddPay').value;
        var PphKotor = document.getElementById('NilaiPphInv_FormAddPay').value;

        var Dpp = DppKotor.replace(/\D/g, '');
        var DppCost = DppCost.replace(/\D/g, '');
        var Ppn = PpnKotor.replace(/\D/g, '');
        var Pph = PphKotor.replace(/\D/g, '');

        var Misc_FormAddPay = document.getElementById('Misc_FormAddPay').value;

        Amount = parseInt(Dpp) + parseInt(Ppn) + parseInt(Pph) + parseFloat(Misc_FormAddPay) + parseFloat(DppCost);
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

<!-- Pilihan Faktur Pajak -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#PilihanFakturPajak1').change(function() {

            var PilihanFakturPajak = $('#PilihanFakturPajak1').val();
            $("#loaderIcon-DetailPilihFp").show();

            $.ajax({
                cache: false,
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Finance/SinglePayment/DetailPilihanFp.php',
                data: 'PilihanFakturPajak=' + PilihanFakturPajak,
                success: function(data) {

                    $("#DetailPilihFp").html(data);
                    $("#loaderIcon-DetailPilihFp").hide();
                }
            });
        });
    });
</script>

<!--switch detail matching -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#SwitchMatchingSebagian").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;

                //HEADER
                var IdPoHd_View = $('#IdPoHd_View').val();

                //AMOUNT
                var NilaiDppInv_FormAddPay = $('#NilaiDppInv_FormAddPay').val();
                var NilaiDppCost_FormAddPay = $('#NilaiDppCost_FormAddPay').val();
                var NilaiPpnInv_FormAddPay = $('#NilaiPpnInv_FormAddPay').val();
                var NilaiPphInv_FormAddPay = $('#NilaiPphInv_FormAddPay').val();
                var GtInv_FormAddPay = $('#GtInv_FormAddPay').val();
                var Misc_FormAddPay1 = $('#Misc_FormAddPay').val();

                //REFERENCES
                var InvDate_FormAddPay = $('#InvDate_FormAddPay').val();
                var NoInv_FormAddPay1 = $('#NoInv_FormAddPay').val();
                var InvDueDate_FormAddPay = $('#InvDueDate_FormAddPay').val();
                var PaySchDate_FormAddPay = $('#PaySchDate_FormAddPay').val();

                //FAKTUR PAJAK
                var PilihanFakturPajak = $('#PilihanFakturPajak1').val();
                var NoFp_FormAddPay = $('#NoFp_FormAddPay1').val();
                var DppLain_FormAddPay = $('#DppLain_FormAddPay').val();
                var TglFp_FormAddPay = $('#TglFp_FormAddPay').val();

                //oTHERS
                var JumlahDpToVendorSebelumnya = $('#JumlahDpToVendorSebelumnya').val();

                //disable
                $('#wasa4 input').prop("readonly", "readonly");
                $(".input-group-append").hide();
                $('#wasa4 select').prop("disabled", true);
            } else {
                var NilaiValidasi = 0;
                $('#wasa4 input').prop("readonly", "");
                $(".input-group-append").show();
                $('#wasa4 select').prop("disabled", false);
            }

            $("#loaderIcon-DetailMatching_11").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Finance/SinglePayment/Step1.php',
                data: 'b_TglInv=' + InvDate_FormAddPay +
                    '&b_IdPoHd=' + IdPoHd_View +
                    '&b_NilaiDppInv=' + NilaiDppInv_FormAddPay +
                    '&b_NilaiPpnInv=' + NilaiPpnInv_FormAddPay +
                    '&b_NilaiPphInv=' + NilaiPphInv_FormAddPay +
                    '&b_GtInv=' + GtInv_FormAddPay +
                    '&b_NilaiValidasi=' + NilaiValidasi +
                    '&b_JumlahDpToVendorSebelumnya=' + JumlahDpToVendorSebelumnya +
                    '&b_Misc=' + Misc_FormAddPay1 +
                    '&b_NoInv=' + NoInv_FormAddPay1 +
                    '&b_DueDate=' + InvDueDate_FormAddPay +
                    '&b_TglFp=' + TglFp_FormAddPay +
                    '&b_DppLain=' + DppLain_FormAddPay +
                    '&b_NoFp=' + NoFp_FormAddPay +
                    '&b_NilaiDppCost=' + NilaiDppCost_FormAddPay +
                    '&b_PaySchDate=' + PaySchDate_FormAddPay +
                    '&b_PilihanFakturPajak=' + PilihanFakturPajak,
                success: function(data) {
                    $("#DetailMatching_11").html(data);
                    $("#loaderIcon-DetailMatching_11").hide();
                }
            });
        });
    });
</script>