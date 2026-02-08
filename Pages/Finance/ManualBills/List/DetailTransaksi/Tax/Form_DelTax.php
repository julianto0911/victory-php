<div id="Form_DelTax" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelTax"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelTax" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdMvb_FormDelTax" class="col-sm col-form-label small text-sm text-muted">Transaction No</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="IdMvb_FormDelTax">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="NoFp_FormDelTax" class="col-sm col-form-label small text-sm text-muted">Nomor faktur pajak</label>
                            <div class="col-sm-9">
                                <!--<input type="text" class="form-control form-control-sm" id="NoFp_FormDelTax" data-inputmask='"mask": "999.999-99.99999999"' data-mask placeholder="Tax inv series"> -->
                                <input type="text" class="form-control form-control-sm" id="NoFp_FormDelTax"> 
                            </div>
                        </div>

                        <input type="number" id="TabWindow_FormDelTax" hidden readonly>
                        <input type="number" id="IdTaxHd_FormDelTax" hidden readonly>

                        <button type="reset" id="BtnReset_DelTax"></button>

                        <br>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_DelTax">
                                    <b class='small'><img src="Image/Tools/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_DelTax" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_DelTax" class="btn btn-danger btn-xs col-6">Delete</button>
                            </div>
                        </div>




                    </div>
                </form>
            </div>
        </div>
    </div>
</div>