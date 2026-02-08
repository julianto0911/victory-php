<div id="Form_EditOver" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditOver"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditOver" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Asset Code</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="IdAssetProject_FormEditOver" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Asset Name</label>
                            </div>
                            <div class="col-sm">
                                <input type="text" id="NmAsset_FormEditOver" class="form-control form-control-sm">
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProjectDefault_FormEditOver" hidden>

                    <button type="reset" id="BtnReset_EditOver"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditOver">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditOver" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditOver" class="btn btn-warning btn-sm col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
