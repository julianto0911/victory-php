<div id="Form_RevokeOp" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_RevokeOp"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_RevokeOp" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdSpkUpahHd_DefaultFormRevokeOp" class="col-sm col-form-label text-muted">SPK No</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="IdSpkUpahHd_DefaultFormRevokeOp">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="IdOpnameUpahHd_FormRevokeOp" class="col-sm col-form-label text-muted">Opname No</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="IdOpnameUpahHd_FormRevokeOp">
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="Check_FormRevokeOp" value="true" required>
                                    <label class="form-check-label" for="Check_FormRevokeOp">
                                        <i class="fa-solid fa-triangle-exclamation text-warning"></i>
                                        <quote class="text-warning"> Anda akan menghapus opname yang sudah diapprove, data terkait opname ini akan dihapus</quote>
                                    </label>
                                </div>
                            </div>
                        </div>




                        <input type=" number" id="IdProjectDefault_DefaultFormRevokeOp" readonly hidden>
                        <input type="number" id="TabWindowDefault_FormRevokeOp" readonly hidden>
                        <input type="number" id="IdTaskHdDefault_FormRevokeOp" readonly hidden>

                        <button type="reset" id="BtnReset_RevokeOp"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_RevokeOp">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_RevokeOp" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_RevokeOp" class="btn btn-danger btn-xs col-6">Revoke</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>