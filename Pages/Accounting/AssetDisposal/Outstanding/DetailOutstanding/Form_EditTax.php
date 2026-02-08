<div id="Form_EditTax" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditTax"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditTax" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdPoHd_FormEditTax" class="col-sm col-form-label text-muted">Transaction No</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdPoHd_FormEditTax">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NmProject_FormEditTax" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormEditTax">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="ComInv_FormEditTax" class="col-sm col-form-label text-muted">Commercial Invoice</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="ComInv_FormEditTax">
                            </div>
                        </div>



                        <div class="form-group row">
                            <label for="NoFaktur_FormEditTax" class="col-sm col-form-label text-muted">Tax Inv No</label>
                            <div class="col-sm-7">
                                <!--<input type="text" class="form-control form-control-sm" id="NoFaktur_FormEditTax" data-inputmask='"mask": "99999999999999999"' data-mask>-->
                                <input type="text" class="form-control form-control-sm" id="NoFaktur_FormEditTax">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="TglFaktur_FormEditTax" class="col-sm col-form-label text-muted">Tax Inv Date</label>
                            <div class="col-sm-7">
                                <div class="input-group date" id="TglFaktur" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglFaktur" id="TglFaktur_FormEditTax" />
                                    <div class="input-group-append" data-target="#TglFaktur" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdTax_FormEditTax" class="col-sm col-form-label text-muted">Tax Criteria</label>
                            <div class="col-sm-7">
                                <select class="form-control form-control-sm text-center" id="IdTax_FormEditTax" required style="pointer-events: none;">
                                    <option value="" hidden selected disabled>Choose One</option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT IdTax, KetTax FROM ms_tax WHERE StatusTax = 'y' ORDER BY KetTax");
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
                            <label for="Dpp_FormEditTax" class="col-sm col-form-label text-muted">DPP Full</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm text-right" id="Dpp_FormEditTax">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="DppNilaiLain_FormEditTax" class="col-sm col-form-label text-muted">DPP Atas PPN</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm text-right" id="DppNilaiLain_FormEditTax">
                            </div>
                        </div>


                        <div class="form-group row">
                            <label for="TaxAmount_FormEditTax" class="col-sm col-form-label text-muted">Tax Amount</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm text-right" id="TaxAmount_FormEditTax">
                            </div>
                        </div>


                        <div class="form-group row">
                            <label for="TaxAllocate_FormEditTax" class="col-sm col-form-label text-muted">Allocate</label>
                            <div class="col-7">
                                <div class="input-group date" id="TaxAllo" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm col" data-target="#TaxAllo" id="TaxAllocate_FormEditTax" placeholder="Date" />
                                    <div class="input-group-append" data-target="#TaxAllo" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <input type="number" id="IdProjectDefault_FormEditTax" readonly hidden>
                        <input type="number" id="IdTaxHd_FormEditTax" readonly hidden>
                        <input type="number" id="IdDisposalHd_FormEditTax" readonly hidden>


                        <button type="reset" id="BtnReset_EditTax"></button>


                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_EditTax">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_EditTax" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_EditTax" class="btn btn-warning btn-xs col-6">Save</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    $(document).ready(function() {
        const TaxAllo = new tempusDominus.TempusDominus(document.getElementById('TaxAllo'), {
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
    });
</script>