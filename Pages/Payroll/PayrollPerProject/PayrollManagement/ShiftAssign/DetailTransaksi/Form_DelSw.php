<div id="Form_DelSw" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelSw"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="PesanError_DelSw" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class=" row">
                            <label for="IdEmpSel_FormDel" class="col-sm col-form-label text-muted">ID</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdEmpSel_FormDel">
                            </div>
                        </div>

                        <div class=" row">
                            <label for="NmEmpSel_FormDel" class="col-sm col-form-label text-muted">Name</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmEmpSel_FormDel">
                            </div>
                        </div>


                    </div>

                    <input type="text" id="IdProject_FormDel" readonly hidden>
                    <input type="text" id="LastIdShift_FormDel" readonly hidden>
                    <input type="text" id="TabWindow_FormDel" readonly hidden>
                    <input type="text" id="IdDtSel_FormDel" readonly hidden>

                    <button type="reset" id="BtnReset_DelSw"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelSw">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelSw" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelSw" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>