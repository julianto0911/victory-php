<div id="Form_SubmitRev" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_SubmitRev"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_SubmitRev" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdSpkSubkonHd_FormSubmitRev" class="col-sm-3 col-form-label text-muted text-sm">SPK No</label>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="IdSpkSubkonHd_FormSubmitRev">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="MaxRev_FormSubmitRev" class="col-sm-3 col-form-label text-muted text-sm">Revisi ke</label>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="MaxRev_FormSubmitRev">
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProject_FormSubmitRev" hidden readonly>
                    <input type="text" id="AsalTransaksi_FormSubmitRev" hidden readonly>
                    <input type="number" id="IdTaskHd_FormSubmitRev" hidden readonly>
                    <input type="text" id="PakaiRap_FormSubmitRev" hidden readonly>


                    <button type="reset" id="BtnReset_SubmitRev"></button>


                    <div class="modal-footer">
                        <div id="Loading_SubmitRev">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_SubmitRev" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_SubmitRev" class="btn btn-warning btn-xs col-3">Submit</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>