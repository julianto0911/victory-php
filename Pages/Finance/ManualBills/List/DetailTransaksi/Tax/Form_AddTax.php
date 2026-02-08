<div id="Form_AddTax" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddTax"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddTax" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdMvb_FormAddTax" class="col-sm col-form-label small text-sm text-muted">Transaction No</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="IdMvb_FormAddTax">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="NoFp_FormAddTax" class="col-sm col-form-label small text-sm text-muted">Nomor FP/Bupot</label>
                            <div class="col-sm-9">
                                <!--<input type="text" class="form-control form-control-sm" id="NoFp_FormAddTax" data-inputmask='"mask": "999.999-99.99999999"' data-mask placeholder="Tax inv series">-->
                                <input type="text" class="form-control form-control-sm" id="NoFp_FormAddTax" placeholder="Isi nomor faktur pajak jika PPN dan angka 0 untuk pph">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="TglFaktur_FormAddTax" class="col-sm col-form-label small text-sm text-muted">Invoice Date</label>
                            <div class="col-sm-9">
                                <div class="input-group date" id="TglFaktur" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglFaktur" id="TglFaktur_FormAddTax" placeholder="Tax Inv Date" />
                                    <div class="input-group-append" data-target="#TglFaktur" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="IdTax_FormAddTax" class="col-sm col-form-label small text-sm text-muted">Jenis Pajak</label>
                            <div class="col-sm-9">
                                <select name="IdTax_FormAddTax" id="IdTax_FormAddTax" class="form-control select2">
                                    <option value="" selected disabled>Select tax criteria </option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT IdTax, NmTax, KetTax FROM ms_tax WHERE StatusTax = 'y' and IdTax not in('100','101','103') ORDER BY NmTax");
                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $IdTax = $data_q1['IdTax'];
                                        $NmTax = $data_q1['NmTax'];
                                        $KetTax = $data_q1['KetTax'];

                                        echo "<option value=" . $IdTax . ">" . $KetTax . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="NoDoc_FormAddTax" class="col-sm col-form-label small text-sm text-muted">Commercial Inv</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="NoDoc_FormAddTax" placeholder="Invoice No" onkeypress="return event.charCode != 32" style="text-transform:uppercase">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="TotalDpp_FormAddTax" class="col-sm col-form-label small text-sm text-muted">Dpp Full</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="TotalDpp_FormAddTax" placeholder="Dpp">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="TotalDppLain_FormAddTax" class="col-sm col-form-label small text-sm text-muted">Dpp Nilai Lain</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="TotalDppLain_FormAddTax" placeholder="Dpp nilai lain">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="Amount_FormAddTax" class="col-sm col-form-label small text-sm text-muted">Tax Amount</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="Amount_FormAddTax" placeholder="Jumlah Pajak">
                            </div>
                        </div>


                        <input type="number" id="TabWindow_FormAddTax" hidden readonly>
                        <input type="number" id="IdProject_FormAddTax" hidden readonly>

                        <button type="reset" id="BtnReset_AddTax"></button>

                        <br>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_AddTax">
                                    <b class='small'><img src="Image/Tools/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_AddTax" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_AddTax" class="btn btn-warning btn-xs col-6">Save</button>
                            </div>
                        </div>




                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    $('#TglFaktur').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>

<!-- tanpa rupiah -->
<script type="text/javascript">
    var rupiah = document.getElementById('Amount_FormAddTax');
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

<!-- select2 -->
<script>
    $(document).ready(function() {
        $('#Form_AddTax').on('shown.bs.modal', function() {
            $('.select2').select2({
                dropdownParent: $('#Form_AddTax')
            });
        });
    });
</script>