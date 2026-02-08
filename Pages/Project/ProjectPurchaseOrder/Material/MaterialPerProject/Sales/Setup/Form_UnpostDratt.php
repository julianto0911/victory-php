<div id="Form_UnpostDraft" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_UnpostDraft"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_UnpostDraft" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            Are you sure you want to post this transaction?
                        </div>

                        <!-- default -->
                        <input type="number" id="IdDraftHd_FormUnpostDraft" hidden readonly>
                        <input type="text" id="PakaiRap_FormUnpostDraft" hidden readonly>
                        <input type="number" id="TabWindow_FormUnpostDraft" hidden readonly>
                        <input type="number" id="IdProjectDefault_FormUnpostDraft" hidden readonly>

                        <!-- content -->
                        <input type="text" id="IdCustomer_FormUnpostDraft" hidden readonly>

                        <button type="reset" id="BtnReset_UnpostDraft"></button>
                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_UnpostDraft">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_UnpostDraft" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_UnpostDraft" class="btn btn-danger btn-xs col-6">Unpost</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>