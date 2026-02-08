<div id="Form_PmRev" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PmRev"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PmRev" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdSpkSubkonHd_FormPmRev" class="col-sm-3 col-form-label text-muted text-sm">SPK No</label>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="IdSpkSubkonHd_FormPmRev">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="MaxRev_FormPmRev" class="col-sm-3 col-form-label text-muted text-sm">Revisi ke</label>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="MaxRev_FormPmRev">
                            </div>
                        </div>

                        <div class="form-group row">
                            <textarea class="form-control form-control-sm" id="AlasanReject_FormPmRev" placeholder="Harus diisi jika reject"></textarea>
                        </div>
                    </div>

                    <input type="number" id="IdProject_FormPmRev" hidden readonly>
                    <input type="text" id="AsalTransaksi_FormPmRev" hidden readonly>
                    <input type="number" id="IdTaskHd_FormPmRev" hidden readonly>
                    <input type="text" id="PakaiRap_FormPmRev" hidden readonly>

                    <button type="reset" id="BtnReset_PmRev"></button>


                    <div class="modal-footer">
                        <div id="Loading_PmRev">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnSave_RejectPmRev" class="btn btn-danger btn-xs col-3">Reject</button>
                        <button type="button" id="BtnClose_PmRev" class="btn btn-secondary btn-xs col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ApprovePmRev" class="btn btn-warning btn-xs col-3">Approve</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>