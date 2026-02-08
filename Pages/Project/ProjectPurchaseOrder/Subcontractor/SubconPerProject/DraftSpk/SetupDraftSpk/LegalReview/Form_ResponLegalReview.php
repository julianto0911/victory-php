<div id="Form_ResponLegalReview" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_LegalReview"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_LegalReview" class="callout callout-warning text-warning text-sm"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <button type="button" id="BtnSave_RejectLegalReview" class="btn btn-danger btn-xl col-sm">REJECT</button>
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <button type="button" id="BtnSave_ApproveLegalReview" class="btn btn-success btn-xl col-sm">SUBMIT</button>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted">Alasan Penolakan</label>
                                    <textarea class="form-control form-control-sm" rows="3" placeholder="(required) Hanya diisi jika memilih reject" spellcheck="false" id="AlasanPenolakan_LegalReview"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <i>
                                    <i class="fa-solid fa-backward text-danger"></i> REJECT, Draft akan kembali ke staff commercial.<br>
                                    <i class="fa-solid fa-forward text-success"></i> SUBMIT, Draft diarahkan ke Operasional Director<br>
                                </i>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-sm text-warning">
                                <i class="fa-solid fa-triangle-exclamation fa-beat"></i>
                                <i>
                                    Lakukan pengecekan dengan benar sebelum anda melakukan action ini.
                                    Setiap DRAFT yang sudah menjadi FINAL akan memerlukan waktu 5hari kerja untuk dibuka kembali.
                                </i>
                            </div>
                        </div>

                        
                    </div>

                    <input type="number" id="IdProjectDefault_FormLegalReview"  readonly hidden>
                    <input type="text" id="IdDraftHd_FormLegalReview"  readonly hidden>

                    <input type="text" id="NmProject_FormLegalReview"  readonly hidden>
                    <input type="text" id="TelegramNotif_FormLegalReview"  readonly hidden>
                    
                    <input type="number" id="IdTaskHd_FormLegalReview"  readonly hidden>
                    <input type="text" id="IdTrRapHd_FormLegalReview"  readonly hidden>

                    <input type="text" id="IsiContract_FormLegalReview"  readonly hidden>


                    <button type="reset" id="BtnReset_LegalReview"></button>

                    <div class="modal-footer">
                        <div id="Loading_LegalReview">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_LegalReview" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>