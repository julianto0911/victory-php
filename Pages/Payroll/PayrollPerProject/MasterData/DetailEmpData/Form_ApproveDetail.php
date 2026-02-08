<div id="Form_ApproveDetail" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AppDet"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AppDet" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="NmProject_Form" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="NmProject_Form">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="DraftId_Form" class="col-sm col-form-label text-muted">Draft ID</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="DraftId_Form">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NmEmployee_Form" class="col-sm col-form-label text-muted">Name</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="NmEmployee_Form">
                            </div>
                        </div>

                        <input type="number" id="IdProject_Form" readonly hidden>
                        <button type="reset" id="BtnReset_AppDet"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_AppDet">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_AppDet" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_AppDet" class="btn btn-success btn-xs col-6">Approve</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>