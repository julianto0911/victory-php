<div id="Form_AddAction" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddAction"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddAction" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="TglDisposal_FormAction" class="col-sm col-form-label text-muted">Disposal Date</label>
                            <div class="col-7">
                                <div class="input-group date" id="TglDisposal" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm col" data-target="#TglDisposal" id="TglDisposal_FormAction" placeholder="Accounting Date" />
                                    <div class="input-group-append" data-target="#TglDisposal" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="AccAction_FormAction" class="col-sm col-form-label text-muted">Categories</label>
                            <div class="col-7">
                                <select class="form-control form-control-sm" style="width: 100%;" id="AccAction_FormAction">
                                    <option value="" disabled selected>Select One</option>
                                    <option value="1">Asset Disposal by Sale</option>
                                    <option value="2">Asset Disposal by Write-off</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <label for="" class="col-sm col-form-label text-muted">DPP Selling value</label>
                            <div class="col-7">
                                <input type="text" id="NilaiJual_FormAction" class="form-control form-control-sm text-right" placeholder="" onkeyup="kalkulator()">
                            </div>
                        </div>

                        <div class="row">
                            <label for="" class="col-sm col-form-label text-muted">PPN Option</label>
                            <div class="col-7">
                                <select class="form-control form-control-sm" style="width: 100%;" id="IdPpn_FormAction" onchange="kalkulator()">
                                    <option value="">Select One</option>
                                    <option value="100,0,0">No PPN</option> <!-- tambahan khusus -->
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT
                                                                            IdTax AS IdPpn,
                                                                            NmTax AS NmPpn,
                                                                            KetTax AS KetPpn,
                                                                            NilaiTax AS PersenPpn,
                                                                            KoefDpp AS KoefDpp
                                                                        FROM
                                                                            ms_tax
                                                                        WHERE
                                                                            NmTax = 'PPN' AND
                                                                            StatusTax = 'y' AND
                                                                            IdTax != '100'
                                                                    ");
                                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                        $IdPpn = $data_q1['IdPpn'];
                                        $NmPpn = $data_q1['NmPpn'];
                                        $KetPpn = $data_q1['KetPpn'];
                                        $PersenPpn = $data_q1['PersenPpn'];
                                        $KoefDpp = $data_q1['KoefDpp'];

                                        echo "<option value='$IdPpn,$PersenPpn,$KoefDpp'>$KetPpn</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <label for="" class="col-sm col-form-label text-muted">PPN Amount</label>
                            <div class="col-7">
                                <div class="row">
                                    <div class="col">
                                        <input type="text" id="NilaiPpn_FormAction" class="form-control form-control-sm text-right" placeholder="">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="DppLain_FormAction" class="col-sm col-form-label text-muted">DPP Nilai Lain</label>
                            <div class="col-7">
                                <div class="row">
                                    <div class="col">
                                        <input type="text" id="DppLain_FormAction" class="form-control form-control-sm text-right" placeholder="">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="NetAmount_FormAction" class="col-sm col-form-label text-muted">Total Amount</label>
                            <div class="col-7">
                                <div class="row">
                                    <div class="col">
                                        <input type="text" id="NetAmount_FormAction" class="form-control form-control-sm text-right" placeholder="">
                                    </div>
                                </div>
                            </div>
                        </div>



                        <div class="row form-group mt-2">
                            <div class="col">
                                <textarea class="form-control form-control-sm" placeholder="Remark (Optional)" rows="4" id="AccRemark_FormAction"></textarea>
                            </div>
                        </div>

                        <input type="number" id="IdDisposalHd_FormAction" hidden>
                        <input type="number" id="TabWindow_FormAction" hidden>
                        <input type="text" id="TanggalPenyusutanAkhirGlobal_FormAction" hidden>


                        <button type="reset" id="BtnReset_AddAction"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_AddAction">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_AddAction" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_AddAction" class="btn btn-info btn-xs col-6">Save</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- datetime -->
<script>
    $(document).ready(function() {
        const TglDisposal = new tempusDominus.TempusDominus(document.getElementById('TglDisposal'), {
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

<!-- actopn pilihan jual atau hapus 
<script>
    // Event untuk select Categories
    $('#AccAction_FormAction').on('change', function() {
        let val = $(this).val();
        if (val == "1") {
            // Asset Disposal by Sale
            $('#NilaiJual_FormAction').prop('readonly', false).val('');
        } else if (val == "2") {
            // Asset Disposal by Write-off
            $('#NilaiJual_FormAction').prop('readonly', true).val(0);
        }
    });
</script>
-->
<script>
    // Event untuk select Categories
    $('#AccAction_FormAction').on('change', function() {
        let val = $(this).val();
        if (val == "1") {
            // Asset Disposal by Sale
            $('#NilaiJual_FormAction').prop('readonly', false).val('');
            $('#IdPpn_FormAction').prop('disabled', false).val('').trigger('change');
            $('#NilaiPpn_FormAction').prop('readonly', false).val('');
            $('#DppLain_FormAction').prop('readonly', false).val('');
        } else if (val == "2") {
            // Asset Disposal by Write-off
            $('#NilaiJual_FormAction').prop('readonly', true).val(0);
            $('#IdPpn_FormAction').prop('disabled', true).val('100,0,0').trigger('change');
            $('#NilaiPpn_FormAction').prop('readonly', true).val(0);
            $('#DppLain_FormAction').prop('readonly', true).val(0);
            kalkulator();
        }
    });
</script>

<script>
    var rupiah = document.getElementById('NilaiJual_FormAction');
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

<script>
    function kalkulator() {
        var NilaiJual = document.getElementById('NilaiJual_FormAction').value;
        var IdPpnMix = document.getElementById('IdPpn_FormAction').value;

        if (!IdPpnMix) {
            document.getElementById('NilaiPpn_FormAction').value = '';
            document.getElementById('DppLain_FormAction').value = '';
            return;
        }

        var parts = IdPpnMix.split(',');
        var PersenPpn = parseFloat(parts[1]);
        var KoefDpp = parseFloat(parts[2] || 1); // kalau ada koefisien

        // Bersihkan format ribuan
        NilaiJual = NilaiJual.replace(/\./g, '').replace(',', '.');
        NilaiJual = parseFloat(NilaiJual) || 0;

        // Hitung PPN dan DPP Lain
        var NilaiPpn = Math.round((NilaiJual * PersenPpn) / 100);
        var DppLain = Math.round(NilaiJual * KoefDpp);

        var NetAmount = NilaiJual + NilaiPpn;

        // Masukkan hasil pakai formatRupiah
        document.getElementById('NilaiPpn_FormAction').value = formatRupiah(NilaiPpn.toString(), '');
        document.getElementById('DppLain_FormAction').value = formatRupiah(DppLain.toString(), '');
        document.getElementById('NetAmount_FormAction').value = formatRupiah(NetAmount.toString(), '');

    }
</script>