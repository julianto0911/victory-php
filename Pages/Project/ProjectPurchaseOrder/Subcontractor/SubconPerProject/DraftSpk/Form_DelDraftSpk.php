<div id="Form_DelDraftSubcon" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelDraftSubcon"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelDraftSubcon" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">SPK Draft No</label>
                                    <input type="text" class="form-control form-control-sm" id="IdDraftHd_FormDelDraft">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Tanggal Draft</label>
                                    <input type="text" class="form-control form-control-sm" id="TglDraftHd_FormDelDraft">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Nama Pekerjaan</label>
                                    <input type="text" class="form-control form-control-sm" id="NmPekerjaanDraftHd_FormDelDraft">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Periode Pekerjaan</label>
                                    <input type="text" class="form-control form-control-sm" id="PeriodePekerjaan_FormDelDraft">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_FormDelDraft" value="true" required>
                                            <label class="form-check-label" for="CheckDulu_FormDelDraft">
                                                <i class="fa-solid fa-triangle-exclamation text-warning"></i> 
                                                    <quote class="text-warning"> 
                                                        Dengan menghapus Draft ini, Anda akan menghapus semua isi pada setup SPK beserta seluruh file yang terhubung dengan spk ini.
                                                    </quote>
                                            </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="text" id="IdProjectDefault_FormDelDraft" required hidden>
                    

                    <button type="reset" id="BtnReset_DelDraftSubcon"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelDraftSubcon">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelDraftSubcon" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelDraftSubcon" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
