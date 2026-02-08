<div id="FormSetup_EditHd" class="modal fade bg-black">
    <div class="modal-dialog modal-xs">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_FormEditHd"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_FormEditHd" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Summary Pekerjaan</label>
                                    <input type="text" id="NmSetupHd_FormEditHd" class="form-control">
                                </div>
                            </div>
                        </div>

                        
                    </div>

                    <input type="number" id="IdProject_FormEditHd" hidden>
                    <input type="text" id="IdProjectBqHd_FormEditHd" hidden>
                    <input type="number" id="IdSetupHd_FormEditHd" hidden>

                
                    <button type="reset" id="BtnReset_FormEditHd"></button>

                    <div class="modal-footer">
                        <div id="Loading_FormEditHd">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditHd" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditHd" class="btn btn-warning btn-sm col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
