<div id="Form_EditNoteHo" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditNoteHo"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditNoteHo" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Request ID</label>
                                    <input type="number" id="IdAlatReqDt_FormEditNoteHo" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Project Requirement</label>
                                    <textarea class="form-control form-control-sm" id="KetAlatReqDt_FormEditNoteHo" rows="4"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Your Note</label>
                                    <textarea class="form-control form-control-sm" id="NoteHo_FormEditNoteHo" rows="6" placeholder="Please type your note here" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="number" id="IdProjectDefault_FormEditNoteHo" readonly hidden>
                    <input type="text" id="PakaiRapDefault_FormEditNoteHo" readonly hidden>

                    <!-- tele -->
                    <input type="text" id="TelegramNotifDefault_FormEditNoteHo" readonly hidden>
                    <input type="text" id="NmProjectDefault_FormEditNoteHo" readonly hidden>


                    <button type="reset" id="BtnReset_EditNoteHo"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditNoteHo">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditNoteHo" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditNoteHo" class="btn btn-warning btn-xs col-3">Edit Note</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>