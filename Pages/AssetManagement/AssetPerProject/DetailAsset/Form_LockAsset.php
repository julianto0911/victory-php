<div id="Form_LockAsset" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-fuchsia">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_LockAsset"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_LockAsset" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class = 'form-control form-control-sm'   id="IdAssetProject_FormLockAsset">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class = 'form-control form-control-sm'   id="NmAsset_FormLockAsset">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_FormLockAsset" value="true" required>
                                            <label class="form-check-label" for="CheckDulu_FormLockAsset">
                                                <i class="fa-solid fa-triangle-exclamation text-warning"></i> <quote class="text-warning"> Asset yang dikunci akan memecah jurnal sesuai Coa accounting yang anda setting</quote>
                                            </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProjectDefault_FormLockAsset">
                    <input type="text" id="TanggalPerolehan_FormLockAsset">
                    <input type="text" id="HargaPerolehanLock_FormLockAsset">

                    <button type="reset" id="BtnReset_LockAsset"></button>

                    <div class="modal-footer">
                        <div id="Loading_LockAsset">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_LockAsset" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_LockAsset" class="btn bg-fuchsia btn-sm col-3">Lock Now</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
