<div id="Form_SaveDraft" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_SaveDraft"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_SaveDraft" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            Are you sure you want to save these changes?
                        </div>

                        <!-- default -->
                        <input type="number" id="IdDraftHd_FormSaveDraft" hidden readonl y>
                        <input type="text" id="PakaiRap_FormSaveDraft" hidden readonly>
                        <input type="number" id="TabWindow_FormSaveDraft" hidden readonly>
                        <input type="number" id="IdProjectDefault_FormSaveDraft" hidden readonly>

                        <!-- content -->
                        <input type="text" id="IdCustomer_FormSaveDraft" hidden readonly>
                        <input type="text" id="InvoiceNote_FormSaveDraft" hidden readonly>
                        <input type="text" id="InvDate_FormSaveDraft" hidden readonly>

                        <!-- hitungan -->
                        <input type="text" id="TotalDpp_FormSaveDraft" hidden readonly>

                        <button type="reset" id="BtnReset_SaveDraft"></button>
                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_SaveDraft">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_SaveDraft" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_SaveDraft" class="btn btn-info btn-xs col-6">Save</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>