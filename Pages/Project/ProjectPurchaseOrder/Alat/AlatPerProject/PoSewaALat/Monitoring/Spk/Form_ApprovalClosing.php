<div id="Form_ApprovalClosing" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-purple">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ApprovalClosing"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ApprovalClosing" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">SPK No</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="IdSpkSewaHdDefault_FormApprovalClosing" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Vendor</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="NmSupplier_FormApprovalClosing" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_FormApprovalClosing" value="true" required>
                                            <label class="form-check-label" for="CheckDulu_FormApprovalClosing">
                                                <i class="fa-solid fa-triangle-exclamation text-warning"></i> <quote class="text-warning"> Pastikan semua transaksi dan dokumentasi sudah benar. SPK yang dudah ditutup tidak dapat dibuka kembali. </quote>
                                            </label>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <input type="number" id="IdProjectDefault_FormApprovalClosing" hidden readonly>
                        <input type="text" id="NmProjectDefault_FormApprovalClosing" hidden readonly>
                        <input type="text" id="TelegramNotif_FormApprovalClosing" hidden readonly>
                        <input type="text" id="IdMsAlat_FormApprovalClosing" hidden readonly>

                    </div>

                    <button type="reset" id="BtnReset_ApprovalClosing"></button>

                    <div class="modal-footer">
                        <div id="Loading_ApprovalClosing">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_ApprovalClosing" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ApprovalClosing" class="btn bg-purple btn-sm col-3">Kembalikan</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
