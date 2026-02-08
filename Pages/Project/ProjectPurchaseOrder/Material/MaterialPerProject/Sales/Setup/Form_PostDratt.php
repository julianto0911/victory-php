<div id="Form_PostDraft" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-fuchsia">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostDraft"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostDraft" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            Are you sure you want to post this transaction?
                        </div>

                        <!-- default -->
                        <input type="number" id="IdDraftHd_FormPostDraft" hidden readonly>
                        <input type="text" id="PakaiRap_FormPostDraft" hidden readonly>
                        <input type="number" id="TabWindow_FormPostDraft" hidden readonly>
                        <input type="number" id="IdProjectDefault_FormPostDraft" hidden readonly>

                        <!-- content -->
                        <input type="text" id="IdCustomer_FormPostDraft" hidden readonly>

                        <button type="reset" id="BtnReset_PostDraft"></button>
                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_PostDraft">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_PostDraft" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_PostDraft" class="btn bg-fuchsia btn-xs col-6">Posting</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>