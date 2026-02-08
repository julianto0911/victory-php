<div id="Form_Validate" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_Validate"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_Validate" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm '>
                                <div class="form-group">
                                    <input type="text" id="NmProject_FormValidate" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="TglDocKata_FormValidate" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_FormValidate" value="true" required>
                                        <label class="form-check-label" for="CheckDulu_FormValidate">
                                            <ul>
                                                <li>Dengan validate transaksi ini, Anda dianggap telah mengecek seluruh bukti dan setuju atas jurnal yang terbentuk atas transaksi ini.</li>
                                                <li>Segala bentuk permintaan revisi akan dilakukan dalam 5hari kerja.</li>
                                            </ul>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="text" id="IdProject_FormFormValidate" hidden readonly>
                    <input type="number" id="IdPrelimTgl_FormValidate" hidden readonly>
                    <input type="number" id="IdTaskHdDetailKalender_FormValidate" hidden readonly>
                    <input type="number" id="IdTaskHdInduk_FormValidate" hidden readonly>
                    <input type="text" id="TglDoc_FormValidate" hidden readonly>

                    <button type="reset" id="BtnReset_Validate"></button>

                    <div class="modal-footer">
                        <div id="Loading_Validate">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_Validate" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_Validate" class="btn btn-success btn-xs col-3">Validate</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>