<div id="FormSetup_AddHd" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_FormAddHd"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_FormAddHd" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Pekerjaan</label>
                                    <input type="text" id="NmSetupHd_FormAddHd" class="form-control form-control-sm" placeholder="Sumarry pekerjaan">
                                </div>

                            </div>
                        </div>
                    </div>

                    <input type="text" id="IdProjectBqHd_FormAddHd" hidden>
                    <input type="text" id="IdProject_FormAddHd" hidden>

                    <button type="reset" id="BtnReset_FormAddHd"></button>

                    <div class="modal-footer">
                        <div id="Loading_FormAddHd">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_FormAddHd" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_FormAddHd" class="btn btn-info btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
