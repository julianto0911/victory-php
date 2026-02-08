<div id="Form_AddDo5000" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddDo5000"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddDo5000" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdOnsiteReq_FormAddDo5000" class="col-sm col-form-label text-muted">Request ID</label>
                            <div class="col-sm-8">
                                <input type="number" class="form-control form-control-sm" id="IdOnsiteReq_FormAddDo5000">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KetAlatReqDt_FormAddDo5000" class="col-sm col-form-label text-muted">Request Description</label>
                            <div class="col-sm-8">
                                <textarea class="form-control form-control-sm" id="KetAlatReqDt_FormAddDo5000" rows="4"></textarea>
                            </div>
                        </div>


                        <input type="number" id="TabWindow_FormAddDo5000" readonly hidden>
                        <input type="number" id="IdProjectLokasiAlat_FormAddDo5000" readonly hidden>

                        <input type="text" id="IdAssetProject_FormAddDo5000" readonly hidden>
                        <input type="text" id="NmAsset_FormAddDo5000" readonly hidden>
                        <input type="text" id="IdSolusi_FormAddDo5000" readonly hidden>


                        <button type="reset" id="BtnReset_AddDo5000"></button>


                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_AddDo5000">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_AddDo5000" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_AddDo5000" class="btn btn-success btn-xs col-6">Save</button>
                            </div>
                        </div>


                    </div>
                </form>
            </div>
        </div>
    </div>
</div>