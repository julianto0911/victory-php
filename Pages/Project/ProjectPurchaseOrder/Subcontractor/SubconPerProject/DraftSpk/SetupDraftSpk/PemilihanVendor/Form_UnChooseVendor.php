<div id="Form_UnChooseVendor" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_UnChooseVendor"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_UnChooseVendor" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Nomor Draft Spk</label>
                                    <input type="text" id="IdDraftHd_Komparasi_UnChooseVendorForm" class="form-control">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Nomor Komparasi</label>
                                    <input type="text" id="IdSukonKompHd_UnChooseVendorForm" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Nama Vendor</label>
                                    <input type="text" id="NmSupplier_UnChooseVendorForm" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProjectDefault_Komparasi_UnChooseVendorForm" hidden readonly>
                    <input type="number" id="IdSupplier_UnChooseVendorForm" hidden readonly>
                    <input type="text" id="IdTrRapHd_UnChooseVendorForm" hidden readonly>
                    <input type="number" id="IdTaskHd_UnChooseVendorForm" hidden readonly>

                    <!-- tele -->
                    <input type="text" id="TelegramNotif_UnChooseVendorForm" hidden readonly>
                    <input type="text" id="NmProject_UnChooseVendorForm" hidden readonly>

                    <button type="reset" id="BtnReset_UnChooseVendor"></button>

                    <div class="modal-footer">
                        <div id="Loading_UnChooseVendor">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_UnChooseVendor" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_UnChooseVendor" class="btn btn-danger btn-sm col-3">Batalkan</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
