<div id="Form_MasukVoid" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_MasukVoid"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_MasukVoid" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdTrRekonHdFinal_FormMasukVoid" class="col-sm col-form-label text-muted">Email</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdTrRekonHdFinal_FormMasukVoid" placeholder="aaaaa">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdGlD_Gl_FormMasukVoid" class="col-sm col-form-label text-muted">GL ID</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdGlD_Gl_FormMasukVoid" placeholder="aaaaa">
                            </div>
                        </div>

                        <div class="row">
                            <label for="TglGlHd_Gl_FormMasukVoid" class="col-sm col-form-label text-muted">GL Date</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="TglGlHd_Gl_FormMasukVoid" placeholder="aaaaa">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NilaiDtKata_Gl_FormMasukVoid" class="col-sm col-form-label text-muted">GL Amount</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NilaiDtKata_Gl_FormMasukVoid" placeholder="aaaaa">
                            </div>
                        </div>

                        <div class="row">
                            <label for="Posisi_Gl_FormMasukVoid" class="col-sm col-form-label text-muted">GL Posision</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="Posisi_Gl_FormMasukVoid" placeholder="aaaaa">
                            </div>
                        </div>

                        <div class="row mb-1">
                            <label for="KetGL_Gl_FormMasukVoid" class="col-sm col-form-label text-muted">GL Desc</label>
                            <div class="col-sm-8">
                                <textarea class="form-control form-control-sm" id="KetGL_Gl_FormMasukVoid" rows="5"></textarea>
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="Catatan_FormMasukVoid" class="col-sm col-form-label text-muted">Exception Note</label>
                            <div class="col-sm-8">
                                <textarea class="form-control form-control-sm" id="Catatan_FormMasukVoid" rows="5" placeholder="required"></textarea>
                            </div>
                        </div>

                        <input type="text" id="NilaiDt_FormMasukVoid" hidden readonly>
                        <button type="reset" id="BtnReset_MasukVoid"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_MasukVoid">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_MasukVoid" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_MasukVoid" class="btn btn-danger btn-xs col-6">Save</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>