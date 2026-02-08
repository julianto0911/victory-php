<div id="Form_ResetRekor" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ResetRekor"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ResetRekor" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="form-group row">
                            CSV statement yang sudah diupload akan dihapus semua.<br> Are you sure to continue this transaction ?
                        </div>


                        <input type="text" id="IdTrRekonHd_FormResetRekor" hidden>
                        <input type="text" id="IdMsBank_FormResetRekor" hidden>
                        <input type="text" id="Periode_FormResetRekor" hidden>

                        <button type="reset" id="BtnReset_ResetRekor"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_ResetRekor">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_ResetRekor" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_ResetRekor" class="btn btn-danger btn-xs col-6">Reset Now</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>