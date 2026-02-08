<div id="Form_RejectHoAlat" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_RejectHoAlat"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_RejectHoAlat" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">ID Request</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="number" id="IdAlatReqDt_FormRejectHoAlat" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <textarea class="form-control form-control-sm" id="KetAlatReqDt_FormRejectHoAlat" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <textarea class="form-control form-control-sm" id="AlasanPenolakan_FormRejectHoAlat" rows="4" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_FormRejectHoAlat" value="true" required>
                                        <label class="form-check-label" for="CheckDulu_FormRejectHoAlat">
                                            <i class="fa-solid fa-triangle-exclamation text-warning"></i>
                                            <quote class="text-warning"> Request alat ini telah di approce oleh Project manager. <br>Dengan reject request ini, maka request ini akan kembali lagi ke project. </quote>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProjectDefault_FormRejectHoAlat" readonly hidden>
                    <input type="text" id="PakaiRapDefault_FormRejectHoAlat" readonly hidden>

                    <input type="text" id="NmProjectDefault_FormRejectHoAlat" readonly hidden>
                    <input type="text" id="TelegramNotifDefault_FormRejectHoAlat" readonly hidden>

                    <button type="reset" id="BtnReset_RejectHoAlat"></button>

                    <div class="modal-footer">
                        <div id="Loading_RejectHoAlat">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_RejectHoAlat" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_RejectHoAlat" class="btn btn-danger btn-xs col-3">Reject</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>