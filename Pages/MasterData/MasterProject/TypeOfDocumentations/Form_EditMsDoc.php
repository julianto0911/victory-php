<div id="Form_EditMsDoc" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditMsDoc"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditMsDoc" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">ID</label>
                                    <input type="number" class="form-control form-control-sm" id='IdMsDoc_FormEdit' placeholder="required" spellcheck="false" required>
                                </div>
                            </div>
                            <div class="col-sm">
                                <label class="text-muted small">Status</label>
                                <select class="form-control"  id="StatusMsDoc_FormEdit" required>  
                                    <option value="" selected disabled>Status</option>
                                    <option value="y">Active</option>
                                    <option value="n">Passive</option>  
                                </select>
                            </div>
                        </div>
                         <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Jenis Document</label>
                                    <input type="text" class="form-control form-control-sm" id='NmMsDoc_FormEdit' placeholder="required" spellcheck="false" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Keterangan</label>
                                    <textarea class="form-control form-control-sm" rows="4"  required id="KetMsDoc_FormEdit" spellcheck="false" placeholder="Keterangan (Optional)"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="reset" id="BtnReset_EditMsDoc"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditMsDoc" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_EditMsDoc" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditMsDoc" class="btn btn-warning btn-sm col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
