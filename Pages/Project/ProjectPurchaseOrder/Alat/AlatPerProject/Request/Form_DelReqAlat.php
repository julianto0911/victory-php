<div id="Form_DelReqAlat" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelReqAlat"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelReqAlat" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted align-middle small">ID Request</label>
                                    <input type="text" id="IdAlatReqDt_FormDelReqAlat" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted align-middle small">Tanggal Dibutuhkan </label>
                                    <input type="text" id="TglAlatInstallDt_FormDelReqAlat" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <textarea class="form-control form-control-sm" placeholder="Masukan request alat anda disini" rows="6" spellcheck="false" id="KetAlatReqDt_FormDelReqAlat"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="number" id="IdProject_Default_FormDelReqAlat" readonly hidden>
                    <input type="text" id="NmProject_Default_FormDelReqAlat" readonly hidden>
                    <input type="text" id="TelegramNotif_FormDelReqAlat" readonly hidden>
                    <input type="text" id="PakaiRapDefault_FormDelReqAlat" readonly hidden>

                    <button type="reset" id="BtnReset_DelReqAlat"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelReqAlat">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelReqAlat" class="btn btn-secondary btn-xs col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelReqAlat" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>