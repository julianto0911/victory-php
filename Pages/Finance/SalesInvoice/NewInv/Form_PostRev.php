<div id="Form_PostRev" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-fuchsia">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostRev"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostRev" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="form-group row">
                            <label for="IdInvHd_FormPostRev" class="col-sm col-form-label text-muted">Invoice No</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="IdInvHd_FormPostRev">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="RevKeBawah_FormPostRev" class="col-sm col-form-label text-muted">Revision </label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="RevKeBawah_FormPostRev">
                            </div>
                        </div>

                        <input type="text" id="AsalTransaksi_FormPostRev" readonly hidden>
                        <input type="number" id="IdInvHdRev_FormPostRev" readonly hidden>

                        <button type="reset" id="BtnReset_PostRev"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_PostRev">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_PostRev" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_PostRev" class="btn bg-fuchsia btn-xs col-4">Posting</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>