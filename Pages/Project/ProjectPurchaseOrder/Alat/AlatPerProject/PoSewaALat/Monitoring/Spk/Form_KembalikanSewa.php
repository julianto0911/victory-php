<div id="Form_KembalikanSewa" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-purple">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_KembalikanSewa"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_KembalikanSewa" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">SPK No</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="IdSpkSewaHdDefault_FormKembalikan" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Vendor</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="NmSupplier_FormKembalikan" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_FormKembalikan" value="true" required>
                                            <label class="form-check-label" for="CheckDulu_FormKembalikan">
                                                <i class="fa-solid fa-triangle-exclamation text-warning"></i> <quote class="text-warning"> Pastikan barang yang disewa sudah dikembalikan semua </quote>
                                            </label>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <input type="number" id="IdProjectDefault_FormKembalikan" hidden readonly>
                        <input type="text" id="NmProjectDefault_FormKembalikan" hidden readonly>
                        <input type="text" id="TelegramNotif_FormKembalikan" hidden readonly>
                        <input type="text" id="IdMsAlat_FormKembalikan" hidden readonly>

                    </div>

                    <button type="reset" id="BtnReset_KembalikanSewa"></button>

                    <div class="modal-footer">
                        <div id="Loading_KembalikanSewa">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_KembalikanSewa" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_KembalikanSewa" class="btn bg-purple btn-sm col-3">Kembalikan</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
