<div id="Form_ReqVendor" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ReqVendor"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ReqVendor" class="callout callout-warning text-warning text-sm"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <button type="button" id="BtnSave_RejectReqVendor" class="btn btn-danger btn-xl col-sm">REJECT</button>
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <button type="button" id="BtnSave_ApproveReqVendor" class="btn btn-success btn-xl col-sm">SUBMIT</button>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted">Alasan Penolakan</label>
                                    <textarea class="form-control form-control-sm" rows="3" placeholder="(required) Hanya diisi jika memilih reject" spellcheck="false" id="AlasanPenolakan_ReqVendor"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm text-info">
                                <i>
                                    <i class="fa-solid fa-backward text-danger"></i> REJECT, Draft kembali ke QS. Data komparasi akan terhapus.<br>
                                    <i class="fa-solid fa-forward text-success"></i> SUBMIT, Draft diarahkan ke OD untuk pemilihan vendor<br>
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

                    <input type="number" id="IdProjectDefault_FormReqVendor"  readonly hidden>
                    <input type="text" id="IdDraftHd_FormReqVendor"  readonly hidden>

                    <input type="text" id="NmProject_FormReqVendor"  readonly hidden>
                    <input type="text" id="TelegramNotif_FormReqVendor"  readonly hidden>
                    
                    <input type="number" id="IdTaskHd_FormReqVendor"  readonly hidden>
                    <input type="text" id="IdTrRapHd_FormReqVendor"  readonly hidden>
                    

                    <button type="reset" id="BtnReset_ReqVendor"></button>

                    <div class="modal-footer">
                        <div id="Loading_ReqVendor">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_ReqVendor" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>