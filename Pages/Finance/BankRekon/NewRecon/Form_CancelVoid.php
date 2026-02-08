<div id="Form_CancelVoid" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_CancelVoid"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_CancelVoid" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdRekonExc_FormCancelVoid" class="col-sm col-form-label text-muted">Exc ID</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="IdRekonExc_FormCancelVoid" placeholder="aaaaa">
                            </div>
                        </div>

                        <input type="text" id="IdTrRekonHd_FormCancelVoid" hidden readonly>

                        <button type="reset" id="BtnReset_CancelVoid"></button>



                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_CancelVoid">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_CancelVoid" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_CancelVoid" class="btn btn-danger btn-xs col-6">Delete</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>