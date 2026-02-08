<div id="Form_DelNoteHo" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelNoteHo"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelNoteHo" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Request ID</label>
                                    <input type="number" id="IdAlatReqDt_FormDelNoteHo" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Project Requirement</label>
                                    <textarea class="form-control form-control-sm" id="KetAlatReqDt_FormDelNoteHo" rows="4"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Your Note</label>
                                    <textarea class="form-control form-control-sm" id="NoteHo_FormDelNoteHo" rows="6" placeholder="Please type your note here" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="number" id="IdProjectDefault_FormDelNoteHo" readonly hidden>
                    <input type="text" id="PakaiRapDefault_FormDelNoteHo" readonly hidden>

                    <!-- tele -->
                    <input type="text" id="TelegramNotifDefault_FormDelNoteHo" readonly hidden>
                    <input type="text" id="NmProjectDefault_FormDelNoteHo" readonly hidden>


                    <button type="reset" id="BtnReset_DelNoteHo"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelNoteHo">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelNoteHo" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelNoteHo" class="btn btn-danger btn-xs col-3">Del Note</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>