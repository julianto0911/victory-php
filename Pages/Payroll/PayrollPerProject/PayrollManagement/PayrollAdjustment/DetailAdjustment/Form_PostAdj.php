<div id="Form_PostAdj" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-fuchsia">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostAdj"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostAdj" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdProjectDefault_FormPostAdj" class="col-sm col-form-label text-muted">Project ID</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdProjectDefault_FormPostAdj">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdHd_FormPostAdj" class="col-sm col-form-label text-muted">ID Adjustment</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdHd_FormPostAdj">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProjectDefault_FormPostAdj" class="col-sm col-form-label text-muted">Project Name</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmProjectDefault_FormPostAdj">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="PeriodeAdj_FormPostAdj" class="col-sm col-form-label text-muted">Periode</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="PeriodeAdj_FormPostAdj">
                            </div>
                        </div>

                        <input type="text" id="AsalBack_FormPostAdj" hidden readonly>

                        <button type="reset" id="BtnReset_PostAdj"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_PostAdj">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_PostAdj" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_PostAdj" class="btn bg-fuchsia btn-xs col-6">Posting</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>