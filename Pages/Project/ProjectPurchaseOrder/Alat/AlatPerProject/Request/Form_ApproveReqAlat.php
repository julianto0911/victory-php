<div id="Form_ApproveReqAlat" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ApproveReqAlat"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ApproveReqAlat" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted align-middle small">ID Request</label>
                                    <input type="text" id="IdAlatReqDt_FormApproveReqAlat" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted align-middle small">Tanggal Dibutuhkan </label>
                                    <input type="text" id="TglAlatInstallDt_FormApproveReqAlat" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <textarea class="form-control form-control-sm" placeholder="Masukan request alat anda disini" rows="6" spellcheck="false" id="KetAlatReqDt_FormApproveReqAlat"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_FormApproveReqAlat" value="true" required>
                                        <label class="form-check-label" for="CheckDulu_FormApproveReqAlat">
                                            <i class="fa-solid fa-triangle-exclamation text-warning"></i>
                                            <quote class="text-warning"> Request akan di kirimkan ke HO ketika anda approve. <br> Request akan dihapus hika anda reject </quote>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="number" id="IdProject_Default_FormApproveReqAlat" readonly hidden>
                    <input type="text" id="NmProject_Default_FormApproveReqAlat" readonly hidden>
                    <input type="text" id="TelegramNotif_FormApproveReqAlat" readonly hidden>
                    <input type="text" id="PakaiRapDefault_FormApproveReqAlat" readonly hidden>


                    <button type="reset" id="BtnReset_ApproveReqAlat"></button>

                    <div class="modal-footer">
                        <div id="Loading_ApproveReqAlat">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnSave_RejectReqAlat" class="btn btn-danger btn-xs col-3">Reject</button>
                        <button type="button" id="BtnClose_ApproveReqAlat" class="btn btn-secondary btn-xs col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ApproveReqAlat" class="btn btn-success btn-xs col-3">Approve</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>