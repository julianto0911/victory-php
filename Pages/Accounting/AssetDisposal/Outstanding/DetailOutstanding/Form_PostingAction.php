<div id="Form_PostingAction" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-fuchsia">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostingAction"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostingAction" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="row form-group">
                            <div class="col">
                                Are you sure want to post this action ?
                            </div>
                        </div>

                        <input type="number" id="IdDisposalHd_FormPostingAction" hidden>
                        <input type="number" id="TabWindow_FormPostingAction" hidden>
                        <input type="number" id="IdProjectOwner_FormPostingAction" hidden>
                        <input type="text" id="AccTglDisposalPakai_FormPostingAction" hidden>

                        <button type="reset" id="BtnReset_PostingAction"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_PostingAction">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_PostingAction" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_PostingAction" class="btn bg-fuchsia btn-xs col-6">Posting</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>