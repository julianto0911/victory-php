<div id="Form_DelFoto" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelFoto"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelFoto" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_form_Post" value="true" required>
                                        <label class="form-check-label" for="CheckDulu_form_Post">
                                            <i class="fa-solid fa-triangle-exclamation text-warning fa-beat"></i>
                                            <quote class=""> Seluruh detail data yang terhubung dengan foto bukti ini akan hilang jika anda melanjutkan transaksi ini.</quote>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdPrelim1_FormDelFoto" hidden readonly>
                    <input type="text" id="TglDoc_FormDelFoto" hidden readonly>
                    <input type="number" id="IdProject_FormDelFoto" hidden readonly>
                    <input type="number" id="IdPrelimTgl_FormDelFoto" hidden readonly>


                    <button type="reset" id="BtnReset_DelFoto"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelFoto">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelFoto" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelFoto" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>