<div id="Form_DelDepo" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelDepo"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelDepo" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdDraft_FormDelDepo" class="col-sm col-form-label text-muted">Draft ID</label>
                            <div class="col-8">
                                <input type="text" class="form-control form-control-sm" id="IdDraft_FormDelDepo">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProject_FormDelDepo" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-8">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormDelDepo">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="NmSupplier_FormDelDepo" class="col-sm col-form-label text-muted">Counterparty</label>
                            <div class="col-8">
                                <input type="text" class="form-control form-control-sm" id="NmSupplier_FormDelDepo">
                            </div>
                        </div>

                        <button type="reset" id="BtnReset_DelDepo"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_DelDepo">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_DelDepo" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_DelDepo" class="btn btn-danger btn-xs col-6">Delete</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>