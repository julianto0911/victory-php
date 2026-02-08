<div id="Form_RejectOutstanding" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_RejectOutstanding"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_RejectOutstanding" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="col">
                                <textarea class="form-control form-control-sm" placeholder="Alasan Reject" rows="3" id="AlasanReject_FormReject"></textarea>
                            </div>
                        </div>

                        <input type="number" id="IdDisposalHd_FormReject" hidden readonly>
                        <input type="number" id="TabWindow_FormReject" hidden readonly>

                        <button type="reset" id="BtnReset_RejectOutstanding"></button>



                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_RejectOutstanding">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_RejectOutstanding" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_RejectOutstanding" class="btn btn-danger btn-xs col-6">Reject
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>