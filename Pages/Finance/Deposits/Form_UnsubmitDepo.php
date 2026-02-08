<div id="Form_UnsubmitDepo" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_UnsubmitDepo"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_UnsubmitDepo" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdDraft_FormUnsubmitDepo" class="col-sm col-form-label text-muted">Draft ID</label>
                            <div class="col-8">
                                <input type="text" class="form-control form-control-sm" id="IdDraft_FormUnsubmitDepo">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProject_FormUnsubmitDepo" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-8">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormUnsubmitDepo">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="NmSupplier_FormUnsubmitDepo" class="col-sm col-form-label text-muted">Counterparty</label>
                            <div class="col-8">
                                <input type="text" class="form-control form-control-sm" id="NmSupplier_FormUnsubmitDepo">
                            </div>
                        </div>

                        <button type="reset" id="BtnReset_UnsubmitDepo"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_UnsubmitDepo">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_UnsubmitDepo" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_UnsubmitDepo" class="btn btn-info btn-xs col-6">Submit</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>