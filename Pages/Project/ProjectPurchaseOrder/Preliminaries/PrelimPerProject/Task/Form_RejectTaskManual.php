<div id="Form_RejectTaskManual" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_RejectTaskManual"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_RejectTaskManual" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Task ID</label>
                                    <input type="text" id="IdTaskHapus_FormRejectTask" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Doc No</label>
                                    <input type="text" id="IdSpkSubkonHd_FormRejectTask" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Task Description</label>
                                    <textarea class="form-control form-control-sm" rows="3" spellcheck="false" id="KetTaskHd_FormRejectTask"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <textarea class="form-control form-control-sm" rows="3" placeholder="Alasan Reject (required)" spellcheck="false" id="AlasanPenolakan_FormRejectTask"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="number" id="IdProjectDefault_FormRejectTask" readonly hidden>
                    <input type="number" id="IdTaskHd_FormRejectTask" readonly hidden> <!-- induk -->
                    <input type="text" id="keywordsTaskDetail_FormRejectTask" readonly hidden>
                    <input type="text" id="ManualTask_FormRejectTask" readonly hidden>



                    <button type="reset" id="BtnReset_RejectTaskManual"></button>

                    <div class="modal-footer">
                        <div id="Loading_RejectTaskManual">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_RejectTaskManual" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_RejectTaskManual" class="btn btn-danger btn-xs col-3">Reject</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>