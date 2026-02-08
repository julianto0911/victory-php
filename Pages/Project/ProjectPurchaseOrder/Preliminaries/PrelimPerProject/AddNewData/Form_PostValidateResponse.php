<div id="Form_PostValidateResponse" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostValidateResponse"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostValidateResponse" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm '>
                                <div class="form-group">
                                    <input type="text" id="NmProject_FormPostValidateResponse" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="TglDocKata_FormPostValidateResponse" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted">Alasan Penolakan</label>
                                    <textarea class="form-control form-control-sm" rows="3" placeholder="(required) Hanya diisi jika memilih reject" spellcheck="false" id="AlasanPenolakan_FormPostValidateResponse"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_FormPostValidateResponse" value="true" required>
                                        <label class="form-check-label" for="CheckDulu_FormPostValidateResponse">
                                            <ul>
                                                <li>Dengan Posting transaksi ini, Anda dianggap telah mengecek seluruh bukti dan setuju atas jurnal yang terbentuk atas transaksi ini.</li>
                                                <li>Transaksi yang direject akan kembali ke staff finance.</li>
                                                <li>Segala bentuk permintaan revisi akan dilakukan dalam 5hari kerja.</li>
                                            </ul>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <button type="button" id="BtnReject_FormPostValidateResponse" class="btn btn-danger btn-xl col-sm">REJECT</button>
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <button type="button" id="BtnApprove_FormPostValidateResponse" class="btn btn-success btn-xl col-sm">POSTING</button>
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="text" id="IdProject_FormPostValidateResponse" hidden readonly>
                    <input type="number" id="IdPrelimTgl_FormPostValidateResponse" hidden readonly>
                    <input type="number" id="IdTaskHdDetailKalender_FormPostValidateResponse" hidden readonly>
                    <input type="number" id="IdTaskHdInduk_FormPostValidateResponse" hidden readonly>
                    <input type="text" id="TglDoc_FormPostValidateResponse" hidden readonly>

                    <button type="reset" id="BtnReset_PostValidateResponse"></button>

                    <div class="modal-footer">
                        <div id="Loading_PostValidateResponse">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_PostValidateResponse" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>