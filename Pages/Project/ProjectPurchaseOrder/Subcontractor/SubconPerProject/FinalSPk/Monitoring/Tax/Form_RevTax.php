<div id="Form_RevTax" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_RevTax"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_RevTax" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdPoHd_FormRevTax" class="col-sm col-form-label text-muted">PO No</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdPoHd_FormRevTax">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NmProject_FormRevTax" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormRevTax">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="ComInv_FormRevTax" class="col-sm col-form-label text-muted">Commercial Invoice</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="ComInv_FormRevTax">
                            </div>
                        </div>



                        <div class="form-group row">
                            <label for="NoFaktur_FormRevTax" class="col-sm col-form-label text-muted">Tax Inv No</label>
                            <div class="col-sm-7">
                                <!--<input type="text" class="form-control form-control-sm" id="NoFaktur_FormRevTax" data-inputmask='"mask": "99999999999999999"' data-mask>-->
                                <input type="text" class="form-control form-control-sm" id="NoFaktur_FormRevTax">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="TglFaktur_FormRevTax" class="col-sm col-form-label text-muted">Tax Inv Date</label>
                            <div class="col-sm-7">
                                <div class="input-group date" id="TglFakturRev" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglFakturRev" id="TglFaktur_FormRevTax" />
                                    <div class="input-group-append" data-target="#TglFakturRev" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdTax_FormRevTax" class="col-sm col-form-label text-muted">Tax Criteria</label>
                            <div class="col-sm-7">
                                <select class="form-control form-control-sm" id="IdTax_FormRevTax" required style="pointer-events: none;">
                                    <option value="" hidden selected disabled>Choose One</option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT IdTax, KetTax FROM ms_tax WHERE StatusTax = 'y' AND IdTax not in(100,101,102,0)  ORDER BY KetTax");
                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $IdTax = $data_q1['IdTax'];
                                        $KetTax = $data_q1['KetTax'];
                                        echo "<option value=" . $IdTax . ">" . $KetTax . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="Dpp_FormRevTax" class="col-sm col-form-label text-muted">DPP Full</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm text-right" id="Dpp_FormRevTax">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="DppNilaiLain_FormRevTax" class="col-sm col-form-label text-muted">DPP Atas PPN</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm text-right" id="DppNilaiLain_FormRevTax">
                            </div>
                        </div>


                        <div class="form-group row">
                            <label for="TaxAmount_FormRevTax" class="col-sm col-form-label text-muted">Tax Amount</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm text-right" id="TaxAmount_FormRevTax">
                            </div>
                        </div>


                        <div class="form-group row">
                            <label for="TaxAllocate_FormRevTax" class="col-sm col-form-label text-muted">Allocate</label>
                            <div class="col-sm-7">
                                <div class="input-group date" id="TaxAlloRev" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TaxAlloRev" id="TaxAllocate_FormRevTax" required />
                                    <div class="input-group-append" data-target="#TaxAlloRev" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="number" id="IdProjectDefault_FormRevTax" readonly hidden>
                        <input type="number" id="IdTaskHd_FormRevTax" readonly hidden>
                        <input type="number" id="IdTaxHd_FormRevTax" readonly hidden>

                        <button type="reset" id="BtnReset_RevTax"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_RevTax">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-8 text-right">
                                <div class='row'>

                                    <button type="button" id="BtnClose_RevTax" class="btn btn-secondary btn-xs col-sm-3" data-dismiss="modal">Cancel</button>
                                    <button type="button" id="BtnSaveUnpost_RevTax" class="btn btn-danger btn-xs col-sm disabled">Unpost</button>
                                    <button type="button" id="BtnSave_RevTax" class="btn btn-success btn-xs col-sm">Save</button>

                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- datepicker -->
<script>
    $('#TglFakturRev').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
    $('#TaxAlloRev').datetimepicker({
        format: 'MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>

<!-- Dpp Full -->
<script>
    var rupiah = document.getElementById('Dpp_FormRevTax');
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

<!-- Dpp nilai lain -->
<script>
    var rupiahDppLain = document.getElementById('DppNilaiLain_FormRevTax');
    rupiahDppLain.addEventListener('keyup', function(e) {
        rupiahDppLain.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiahDppLain = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiahDppLain += separator + ribuan.join('.');
        }

        rupiahDppLain = split[1] != undefined ? rupiahDppLain + ',' + split[1] : rupiahDppLain;
        return prefix == undefined ? rupiahDppLain : (rupiahDppLain ? '' + rupiahDppLain : '');
    }
</script>

<!-- PPN nilai lain -->
<script>
    var rupiahTax = document.getElementById('TaxAmount_FormRevTax');
    rupiahTax.addEventListener('keyup', function(e) {
        rupiahTax.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiahTax = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiahTax += separator + ribuan.join('.');
        }

        rupiahTax = split[1] != undefined ? rupiahTax + ',' + split[1] : rupiahTax;
        return prefix == undefined ? rupiahTax : (rupiahTax ? '' + rupiahTax : '');
    }
</script>