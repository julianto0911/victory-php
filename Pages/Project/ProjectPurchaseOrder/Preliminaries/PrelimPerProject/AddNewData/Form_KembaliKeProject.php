<div id="Form_KembaliKeProject" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_KembaliKeProject"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_KembaliKeProject" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="form-group row">
                            <label for="NmProject_FormKembaliKeProject" class="col-sm-3 col-form-label text-muted text-sm">Project</label>
                            <input type="text" id="NmProject_FormKembaliKeProject" class="form-control form-control-sm col-sm">
                        </div>

                        <div class="form-group row">
                            <label for="TglDocKata_FormKembaliKeProject" class="col-sm-3 col-form-label text-muted text-sm">Tanggal</label>
                            <input type="text" id="TglDocKata_FormKembaliKeProject" class="form-control form-control-sm col-sm">
                        </div>

                        <div class="form-group row">
                            <label for="IdPrelim1_FormKembaliKeProject" class="col-sm-3 col-form-label text-muted text-sm">Bukti</label>
                            <input type="text" class="form-control form-control-sm col-sm" id="IdPrelim1_FormKembaliKeProject">
                        </div>

                        <div class="form-group row">
                            <label for="NmPenerima_FormKembaliKeProject" class="col-sm-3 col-form-label text-muted text-sm">Penerima</label>
                            <input type="text" class="form-control form-control-sm col-sm" id="NmPenerima_FormKembaliKeProject">
                        </div>

                        <div class="form-group row">
                            <label for="Alasan_FormKembaliKeProject" class="col-sm-3 col-form-label text-muted text-sm">Alasan</label>
                            <textarea class="form-control form-control-sm col-sm" id="Alasan_FormKembaliKeProject" placeholder="Required" rows="3" spellcheck="false"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_FormKembaliKeProject" value="true" required>
                                        <label class="form-check-label" for="CheckDulu_FormKembaliKeProject">
                                            <quote class=""><i class="fa-solid fa-triangle-exclamation text-warning fa-beat"></i> Dengan menjalankan ini, maka bukti akan dikembalikan ke proyek dan nilai raimbursement akan disesuaikan</quote>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="number" id="IdProject_FormKembaliKeProject" readonly hidden>
                    <input type="number" id="IdPrelimTgl_FormKembaliKeProject" readonly hidden>
                    <input type="number" id="IdTaskHdDetailKalender_FormKembaliKeProject" readonly hidden>
                    <input type="number" id="IdTaskHdInduk_FormKembaliKeProject" readonly hidden>
                    <input type="text" id="TglDoc_FormKembaliKeProject" readonly hidden>

                    <button type="reset" id="BtnReset_KembaliKeProject"></button>

                    <div class="modal-footer">
                        <div id="Loading_KembaliKeProject">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_KembaliKeProject" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_KembaliKeProject" class="btn btn-warning btn-xs col-3">Kembalikan</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>