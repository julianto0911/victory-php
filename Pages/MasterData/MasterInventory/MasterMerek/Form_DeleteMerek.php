<div id="Form_DeleteMerek" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelMerek"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelMerek" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">ID</label>
                                    <input type="text" class="form-control form-control-sm" id='IdMsMerekDelForm'  spellcheck="false">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Status</label>
                                    <select class="form-control form-control-sm" id="StatusMsMerekDelForm" required>
                                        <option value="y">Active</option>
                                        <option value="n">Passive</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Nama Merek</label>
                                    <input type="text" class="form-control form-control-sm" id='NmMsMerekDelForm' placeholder="Merek" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Keterangan</label>
                                    <textarea class="form-control form-control-sm" rows="5"  required id="KetMsMerekDelForm" spellcheck="false" placeholder="Description (Optional..)"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="CheckDuluDel" value="true" required>
                                    <label class="form-check-label text-warning" for="CheckDuluDel">
                                        <i class="fa-solid fa-triangle-exclamation"></i> Data ini akan dihapus permanen dan tidak dapat dikembalikan lagi.<br> Apakah anda yakin akan melanjutkan ?
                                    </label>
                            </div>
                        </div>
                            
                    </div>

                    <button type="reset" id="BtnReset_DelMerek"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelMerek" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_DelMerek" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelMerek" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>
