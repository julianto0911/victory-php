<div id="Form_DelDo2000" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelDo2000"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelDo2000" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdPoReqDt_FormDelDo2000" class="col-sm col-form-label text-muted">DO</label>
                            <div class="col-sm-8">
                                <input type="number" class="form-control form-control-sm" id="IdPoReqDt_FormDelDo2000">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdBarang_FormDelDo2000" class="col-sm col-form-label text-muted">Part No</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdBarang_FormDelDo2000">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NmBarang_FormDelDo2000" class="col-sm col-form-label text-muted">Part Name</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmBarang_FormDelDo2000">
                            </div>
                        </div>


                        <input type="text" id="IdOnsiteReq_FormDelDo2000" hidden readonly>
                        <input type="text" id="TabWindow_FormDelDo2000" hidden readonly>
                        <input type="text" id="IdSolusi_FormDelDo2000" hidden readonly>

                        <input type="text" id="IdProjectLokasiAlat_FormDelDo2000" readonly hidden>
                        <input type="text" id="IdAssetProject_FormDelDo2000" readonly hidden>
                        <input type="text" id="NmAsset_FormDelDo2000" readonly hidden>

                        <button type="reset" id="BtnReset_DelDo2000"></button>


                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_DelDo2000">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_DelDo2000" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_DelDo2000" class="btn btn-danger btn-xs col-6">Delete</button>
                            </div>
                        </div>


                    </div>
                </form>
            </div>
        </div>
    </div>
</div>