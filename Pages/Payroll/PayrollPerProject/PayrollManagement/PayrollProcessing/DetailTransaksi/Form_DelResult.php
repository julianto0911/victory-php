<div id="Form_DelResult" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelResult"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="PesanError_DelResult" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="NmProject_FormDelResult" class="col-sm col-form-label text-muted">Operating unit</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormDelResult">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdEmpRslt_FormDelResult" class="col-sm col-form-label text-muted">ID</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdEmpRslt_FormDelResult">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmEmpRslt_FormDelResult" class="col-sm col-form-label text-muted">Name</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmEmpRslt_FormDelResult">
                            </div>
                        </div>

                    </div>

                    <input type="text" id="IdProject_FormDelResult" readonly hidden>
                    <input type="text" id="LastIdPay_FormDelResult" readonly hidden>
                    <input type="text" id="TabWindow_FormDelResult" readonly hidden>
                    <input type="text" id="Periode_Hd_FormDelResult" readonly hidden>
                    <input type="text" id="TglCutoff_Hd_FormDelResult" readonly hidden>
                    <input type="text" id="IdResultRslt_FormDelResult" readonly hidden>

                    <button type="reset" id="BtnReset_DelResult"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelResult">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelResult" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelResult" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>