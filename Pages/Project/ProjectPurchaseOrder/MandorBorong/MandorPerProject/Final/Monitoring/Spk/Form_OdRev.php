<div id="Form_OdRev" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_OdRev"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_OdRev" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdSpkSubkonHd_FormOdRev" class="col-sm-3 col-form-label text-muted text-sm">SPK No</label>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="IdSpkSubkonHd_FormOdRev">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="MaxRev_FormOdRev" class="col-sm-3 col-form-label text-muted text-sm">Revisi ke</label>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="MaxRev_FormOdRev">
                            </div>
                        </div>

                        <div class="form-group row">
                            <textarea class="form-control form-control-sm" id="AlasanReject_FormOdRev" placeholder="Harus diisi jika reject"></textarea>
                        </div>
                    </div>

                    <input type="number" id="IdProject_FormOdRev" hidden readonly>
                    <input type="text" id="AsalTransaksi_FormOdRev" hidden readonly>
                    <input type="number" id="IdTaskHd_FormOdRev" hidden readonly>
                    <input type="text" id="PakaiRap_FormOdRev" hidden readonly>

                    <button type="reset" id="BtnReset_OdRev"></button>


                    <div class="modal-footer">
                        <div id="Loading_OdRev">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnSave_RejectOdRev" class="btn btn-danger btn-xs col-3">Reject</button>
                        <button type="button" id="BtnClose_OdRev" class="btn btn-secondary btn-xs col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ApproveOdRev" class="btn btn-warning btn-xs col-3">Approve</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>