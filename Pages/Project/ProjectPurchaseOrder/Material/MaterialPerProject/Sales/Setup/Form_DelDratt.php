<div id="Form_DelDraft" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelDraft"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelDraft" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            Are you sure you want to save these changes?
                        </div>

                        <!-- default -->
                        <input type="number" id="IdDraftHd_FormDelDraft" readonly hidden>
                        <input type="text" id="PakaiRap_FormDelDraft" readonly hidden>
                        <input type="number" id="TabWindow_FormDelDraft" readonly hidden>
                        <input type="number" id="IdProjectDefault_FormDelDraft" readonly hidden>

                        <!-- content -->
                        <input type="text" id="IdCustomer_FormDelDraft" readonly hidden>

                        <button type="reset" id="BtnReset_DelDraft"></button>
                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_DelDraft">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_DelDraft" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_DelDraft" class="btn btn-danger btn-xs col-6">Delete</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>