<div id="Form_VoidRekon" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_VoidRekon"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_VoidRekon" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdTrRekonHd_FormVoidRekon" class="col col-form-label text-muted text-sm">Transaction No</label>
                            <div class="col-8">
                                <input type="text" class="form-control form-control-sm" id="IdTrRekonHd_FormVoidRekon">
                            </div>
                        </div>

                        <button type="reset" id="BtnReset_VoidRekon"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_VoidRekon">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_VoidRekon" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_VoidRekon" class="btn btn-danger btn-xs col-6">Reopen</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>