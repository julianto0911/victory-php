<div id="Form_SubmitAdj" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_SubmitAdj"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_SubmitAdj" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdProjectDefault_FormSubmitAdj" class="col-sm col-form-label text-muted">Project ID</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdProjectDefault_FormSubmitAdj">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdHd_FormSubmitAdj" class="col-sm col-form-label text-muted">ID Adjustment</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdHd_FormSubmitAdj">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProjectDefault_FormSubmitAdj" class="col-sm col-form-label text-muted">Project Name</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmProjectDefault_FormSubmitAdj">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="PeriodeAdj_FormSubmitAdj" class="col-sm col-form-label text-muted">Periode</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="PeriodeAdj_FormSubmitAdj">
                            </div>
                        </div>

                        <input type="text" id="AsalBack_FormSubmitAdj" hidden readonly>

                        <button type="reset" id="BtnReset_SubmitAdj"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_SubmitAdj">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_SubmitAdj" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_SubmitAdj" class="btn btn-success btn-xs col-6">Submit</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>