<div id="Form_Approve" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_Approve"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_Approve" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            Are you sure you want to approve this transaction?
                        </div>

                        <!-- default -->
                        <input type="number" id="IdDraftHd_FormApprove" hidden readonly>
                        <input type="text" id="PakaiRap_FormApprove" hidden readonly>
                        <input type="number" id="TabWindow_FormApprove" hidden readonly>
                        <input type="number" id="IdProjectDefault_FormApprove" hidden readonly>

                        <!-- content -->
                        <input type="text" id="IdCustomer_FormApprove" hidden readonly>

                        <button type="reset" id="BtnReset_Approve"></button>
                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_Approve">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_Approve" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_Approve" class="btn btn-success btn-xs col-6">Approve</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>