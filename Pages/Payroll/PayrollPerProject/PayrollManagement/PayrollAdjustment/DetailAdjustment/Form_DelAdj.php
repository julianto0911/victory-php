<div id="Form_DelAdj" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelAdj"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelAdj" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="NmProjectDefault_FormDelAdj" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmProjectDefault_FormDelAdj">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdHd_FormDelAdj" class="col-sm col-form-label text-muted">Adjustment ID</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdHd_FormDelAdj">
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col-sm text-warning">
                                <i class="fa-solid fa-triangle-exclamation"></i> By deleting this data, you will also delete all details associated with this adjustment header
                            </div>
                        </div>

                        <input type="number" id="IdProjectDefault_FormDelAdj" readonly hidden>
                        <input type="text" id="AsalBack_FormDelAdj" readonly hidden>

                        <button type="reset" id="BtnReset_DelAdj"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_DelAdj">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_DelAdj" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_DelAdj" class="btn btn-danger btn-xs col-6">Delete</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>