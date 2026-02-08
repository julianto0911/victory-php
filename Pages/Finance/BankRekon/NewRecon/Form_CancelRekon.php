<div id="Form_CancelRekon" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_CancelRekon"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_CancelRekon" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdRekonRekorDt_CancelRekon" class="col-sm col-form-label text-muted">Id Bank Statement</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control form-control-sm" id="IdRekonRekorDt_CancelRekon">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="TglRekor_CancelRekon" class="col-sm col-form-label text-muted">Statement Date</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control form-control-sm" id="TglRekor_CancelRekon">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KetRekor_Statement" class="col-sm col-form-label text-muted">Statement Desc</label>
                            <div class="col-sm-6">
                                <textarea class="form-control form-control-sm" id="KetRekor_CancelRekon" rows="4"></textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NilaiMutasi_CancelRekon" class="col-sm col-form-label text-muted">Transaction Amount</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control form-control-sm" id="NilaiMutasi_CancelRekon">
                            </div>
                        </div>
                    </div>

                    <input type="text" id="IdTrRekonHd_CancelRekon" hidden readonly>

                    <button type="reset" id="BtnReset_CancelRekon"></button>

                    <div class="row">
                        <div class="col-sm text-left">
                            <div id="Loading_CancelRekon">
                                <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                            </div>
                        </div>
                        <div class="col-sm-6 text-right">
                            <button type="button" id="BtnClose_CancelRekon" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                            <button type="button" id="BtnSave_CancelRekon" class="btn btn-danger btn-xs col-6">Process</button>
                        </div>
                    </div>

            </div>
            </form>
        </div>
    </div>
</div>
</div>