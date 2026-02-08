<div id="Form_ApproveTerimaBarangSewa" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ApproveTerimaBarangSewa"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ApproveTerimaBarangSewa" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">SPK No</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="IdSpkSewaHdDefault_FormApproveTerimaBarangSewa" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Vendor</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="NmSupplier_FormApproveTerimaBarangSewa" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_FormApproveTerimaBarangSewa" value="true" required>
                                            <label class="form-check-label" for="CheckDulu_FormApproveTerimaBarangSewa">
                                                <i class="fa-solid fa-triangle-exclamation text-warning"></i> <quote class="text-warning"> Pastikan alat dan document yang anda terima sudah sesuai semua </quote>
                                            </label>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <input type="number" id="IdProjectDefault_FormApproveTerimaBarangSewa" readonly hidden>
                        <input type="text" id="NmProjectDefault_FormApproveTerimaBarangSewa" readonly hidden>
                        <input type="text" id="TelegramNotif_FormApproveTerimaBarangSewa" readonly hidden>
                        <input type="text" id="IdMsAlat_FormApproveTerimaBarangSewa" readonly hidden>

                    </div>

                    <button type="reset" id="BtnReset_ApproveTerimaBarangSewa"></button>

                    <div class="modal-footer">
                        <div id="Loading_ApproveTerimaBarangSewa">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_ApproveTerimaBarangSewa" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ApproveTerimaBarangSewa" class="btn btn-success btn-sm col-3">Terima</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
