<div id="Form_SubmitToFinance" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_SubmitToFinance"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_SubmitToFinance" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdTaxPphHd_FormAdd" class="col-sm col-form-label text-muted">Transaction No</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdTaxPphHd_FormAdd">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="TotalPajak_FormAdd" class="col-sm col-form-label text-muted">Total Setoran</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="TotalPajak_FormAdd">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdBilling_FormAdd" class="col-sm col-form-label text-muted">Id Billing</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdBilling_FormAdd" placeholder="Input Yout Id Billing" data-inputmask='"mask": "9999 9999 9999 999"' data-mask>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="FotoIdBilling" class="col-sm col-form-label text-muted">Id Billing</label>
                            <div class="col-sm-8">
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="FotoIdBilling">
                                        <label class="custom-file-label" for="FotoIdBilling">Upload</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="number" class="form-control form-control-sm" id="TotalPpn_In_FormAdd" readonly hidden>
                        <input type="number" class="form-control form-control-sm" id="TotalPpn_Out_FormAdd" readonly hidden>

                        <button type="reset" id="BtnReset_SubmitToFinance"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_SubmitToFinance">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_SubmitToFinance" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_SubmitToFinance" class="btn btn-success btn-xs col-6">Submit</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- upload -->
<style>
    .custom-file-label {
        height: 30px;
        font-size: 12px;
    }
</style>