<div id="Form_PostTax" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-fuchsia">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostTax"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostTax" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdPoHd_FormPostTax" class="col-sm col-form-label text-muted">PO No</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdPoHd_FormPostTax">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NmProject_FormPostTax" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormPostTax">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="ComInv_FormPostTax" class="col-sm col-form-label text-muted">Commercial Invoice</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="ComInv_FormPostTax">
                            </div>
                        </div>



                        <div class="form-group row">
                            <label for="NoFaktur_FormPostTax" class="col-sm col-form-label text-muted">Tax Inv No</label>
                            <div class="col-sm-7">
                                <!--<input type="text" class="form-control form-control-sm" id="NoFaktur_FormPostTax" data-inputmask='"mask": "999.999-99.99999999"' data-mask>-->
                                <input type="text" class="form-control form-control-sm" id="NoFaktur_FormPostTax">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="TglFaktur_FormPostTax" class="col-sm col-form-label text-muted">Tax Inv No</label>
                            <div class="col-sm-7">
                                <div class="input-group date" id="TglFaktur" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglFaktur" id="TglFaktur_FormPostTax" />
                                    <div class="input-group-append" data-target="#TglFaktur" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdTax_FormPostTax" class="col-sm col-form-label text-muted">Tax Criteria</label>
                            <div class="col-sm-7">
                                <select class="form-control form-control-sm text-center" id="IdTax_FormPostTax" required style="pointer-events: none;">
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
                            <label for="Dpp_FormPostTax" class="col-sm col-form-label text-muted">DPP FULL</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm text-right" id="Dpp_FormPostTax">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="DppNilaiLain_FormPostTax" class="col-sm col-form-label text-muted">DPP Atas PPN</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm text-right" id="DppNilaiLain_FormPostTax">
                            </div>
                        </div>


                        <div class="form-group row">
                            <label for="TaxAmount_FormPostTax" class="col-sm col-form-label text-muted">Tax Amount</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm text-right" id="TaxAmount_FormPostTax">
                            </div>
                        </div>


                        <div class="form-group row">
                            <label for="TaxAllocate_FormPostTax" class="col-sm col-form-label text-muted">Allocate</label>
                            <div class="col-sm-7">
                                <div class="input-group date" id="TaxAllo" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TaxAllo" id="TaxAllocate_FormPostTax" required />
                                    <div class="input-group-append" data-target="#TaxAllo" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <input type="number" id="IdProjectDefault_FormPostTax" readonly hidden>
                        <input type="number" id="IdTaskHd_FormPostTax" readonly hidden>
                        <input type="number" id="IdTaxHd_FormPostTax" readonly hidden>
                        <input type="number" id="IdSupplier_FormPostTax" readonly hidden>



                        <button type="reset" id="BtnReset_PostTax"></button>


                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_PostTax">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_PostTax" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_PostTax" class="btn bg-fuchsia btn-xs col-6">Posting</button>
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
    $('#TaxAllo').datetimepicker({
        format: 'MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>