<div id="Form_PostDepo" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-fuchsia">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostDepo"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostDepo" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdDraft_FormPostDepo" class="col-sm col-form-label text-muted">Draft ID</label>
                            <div class="col-8">
                                <input type="text" class="form-control form-control-sm" id="IdDraft_FormPostDepo">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProject_FormPostDepo" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-8">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormPostDepo">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="NmSupplier_FormPostDepo" class="col-sm col-form-label text-muted">Counterparty</label>
                            <div class="col-8">
                                <input type="text" class="form-control form-control-sm" id="NmSupplier_FormPostDepo">
                            </div>
                        </div>

                        <button type="reset" id="BtnReset_PostDepo"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_PostDepo">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_PostDepo" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_PostDepo" class="btn bg-fuchsia btn-xs col-6">Posting</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>