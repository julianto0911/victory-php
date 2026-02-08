<div id="Form_Kembalikan" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_Kembalikan"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_Kembalikan" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="form-group row">
                            <label for="NmProject_FormKembalikan" class="col-sm-3 col-form-label text-muted text-sm">Project</label>
                            <input type="text" id="NmProject_FormKembalikan" class="form-control form-control-sm col-sm">
                        </div>

                        <div class="form-group row">
                            <label for="TglDocKata_FormKembalikan" class="col-sm-3 col-form-label text-muted text-sm">Tanggal</label>
                            <input type="text" id="TglDocKata_FormKembalikan" class="form-control form-control-sm col-sm">
                        </div>

                        <div class="form-group row">
                            <label for="IdPrelim1_FormKembalikan" class="col-sm-3 col-form-label text-muted text-sm">Bukti</label>
                            <input type="text" class="form-control form-control-sm col-sm" id="IdPrelim1_FormKembalikan">
                        </div>

                        <div class="form-group row">
                            <label for="NmPenerima_FormKembalikan" class="col-sm-3 col-form-label text-muted text-sm">Penerima</label>
                            <input type="text" class="form-control form-control-sm col-sm" id="NmPenerima_FormKembalikan">
                        </div>

                        <div class="form-group row">
                            <label for="Alasan_FormKembalikan" class="col-sm-3 col-form-label text-muted text-sm">Alasan</label>
                            <textarea class="form-control form-control-sm col-sm" id="Alasan_FormKembalikan" placeholder="Required" rows="3" spellcheck="false"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_FormKembalikan" value="true" required>
                                        <label class="form-check-label" for="CheckDulu_FormKembalikan">
                                            <quote class=""><i class="fa-solid fa-triangle-exclamation text-warning fa-beat"></i> Dengan menjalankan ini, maka bukti akan dikembalikan ke proyek dan nilai raimbursement akan disesuaikan</quote>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="number" id="IdProject_FormKembalikan" hidden readonly>
                    <input type="number" id="IdPrelimTgl_FormKembalikan" hidden readonly>
                    <input type="number" id="IdTaskHdDetailKalender_FormKembalikan" hidden readonly>
                    <input type="number" id="IdTaskHdInduk_FormKembalikan" hidden readonly>
                    <input type="text" id="TglDoc_FormKembalikan" hidden readonly>

                    <button type="reset" id="BtnReset_Kembalikan"></button>

                    <div class="modal-footer">
                        <div id="Loading_Kembalikan">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_Kembalikan" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_Kembalikan" class="btn btn-danger btn-xs col-3">Kembalikan</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>