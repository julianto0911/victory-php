<div id="Form_DelDetail" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelDetail"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelDetail" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdKatDt_FormDelDetail" class="col-sm col-form-label text-muted">Detail ID</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdKatDt_FormDelDetail">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdEmployee_FormDelDetail" class="col-sm col-form-label text-muted">Id Employee</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdEmployee_FormDelDetail">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="NmEmployee_FormDelDetail" class="col-sm col-form-label text-muted">Employee Name</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmEmployee_FormDelDetail">
                            </div>
                        </div>


                        <input type="number" id="IdProjectDefault_FormDelDetail" readonly hidden>
                        <input type="text" id="AsalBack_FormDelDetail" readonly hidden>
                        <input type="text" id="IdHd_FormDelDetail" readonly hidden>

                        <button type="reset" id="BtnReset_DelDetail"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_DelDetail">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_DelDetail" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_DelDetail" class="btn btn-danger btn-xs col-6">Delete</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>