<div id="Form_DelRev" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelRev"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelRev" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdSpkSubkonHd_FormDelRev" class="col-sm-3 col-form-label text-muted text-sm">SPK No</label>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="IdSpkSubkonHd_FormDelRev">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="MaxRev_FormDelRev" class="col-sm-3 col-form-label text-muted text-sm">Revisi ke</label>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="MaxRev_FormDelRev">
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProject_FormDelRev" hidden readonly>
                    <input type="text" id="AsalTransaksi_FormDelRev" hidden readonly>
                    <input type="number" id="IdTaskHd_FormDelRev" hidden readonly>
                    <input type="text" id="PakaiRap_FormDelRev" hidden readonly>


                    <button type="reset" id="BtnReset_DelRev"></button>


                    <div class="modal-footer">
                        <div id="Loading_DelRev">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelRev" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelRev" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>