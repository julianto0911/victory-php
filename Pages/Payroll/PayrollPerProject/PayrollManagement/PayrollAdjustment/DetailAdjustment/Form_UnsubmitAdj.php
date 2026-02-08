<div id="Form_UnsubmitAdj" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_UnsubmitAdj"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_UnsubmitAdj" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdProjectDefault_FormUnsubmitAdj" class="col-sm col-form-label text-muted">Project ID</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdProjectDefault_FormUnsubmitAdj">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdHd_FormUnsubmitAdj" class="col-sm col-form-label text-muted">ID Adjustment</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdHd_FormUnsubmitAdj">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProjectDefault_FormUnsubmitAdj" class="col-sm col-form-label text-muted">Project Name</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmProjectDefault_FormUnsubmitAdj">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="PeriodeAdj_FormUnsubmitAdj" class="col-sm col-form-label text-muted">Periode</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="PeriodeAdj_FormUnsubmitAdj">
                            </div>
                        </div>

                        <input type="text" id="AsalBack_FormUnsubmitAdj" hidden readonly>

                        <button type="reset" id="BtnReset_UnsubmitAdj"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_UnsubmitAdj">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_UnsubmitAdj" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_UnsubmitAdj" class="btn btn-success btn-xs col-6">Unsubmit</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>