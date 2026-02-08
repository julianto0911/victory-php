<div id="Form_ChooseVendor" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ChooseVendor"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ChooseVendor" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Nomor Draft Spk</label>
                                    <input type="text" id="IdDraftHd_Komparasi_ChooseVendorForm" class="form-control">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Nomor Komparasi</label>
                                    <input type="text" id="IdSukonKompHd_ChooseVendorForm" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Nama Vendor</label>
                                    <input type="text" id="NmSupplier_ChooseVendorForm" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProjectDefault_Komparasi_ChooseVendorForm" hidden readonly>
                    <input type="number" id="IdSupplier_ChooseVendorForm" hidden readonly>
                    <input type="text" id="IdTrRapHd_ChooseVendorForm" hidden readonly>
                    <input type="number" id="IdTaskHd_ChooseVendorForm" hidden readonly>

                    <!-- tele -->
                    <input type="text" id="TelegramNotif_ChooseVendorForm" hidden readonly>
                    <input type="text" id="NmProject_ChooseVendorForm" hidden readonly>

                    <button type="reset" id="BtnReset_ChooseVendor"></button>

                    <div class="modal-footer">
                        <div id="Loading_ChooseVendor">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_ChooseVendor" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ChooseVendor" class="btn btn-primary btn-sm col-3">Pilih Vendor</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
