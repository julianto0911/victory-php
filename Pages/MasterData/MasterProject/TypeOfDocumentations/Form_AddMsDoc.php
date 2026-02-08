<div id="Form_AddMsDoc" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddMsDoc"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddMsDoc" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                         <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Jenis Document</label>
                                    <input type="text" class="form-control form-control-sm" id='NmMsDoc' placeholder="required" spellcheck="false" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Keterangan</label>
                                    <textarea class="form-control form-control-sm" rows="4"  required id="KetMsDoc" spellcheck="false" placeholder="Keterangan (Optional)"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="reset" id="BtnReset_AddMsDoc"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddMsDoc" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_AddMsDoc" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddMsDoc" class="btn btn-info btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
