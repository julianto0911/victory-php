<div id="Form_DelCoaProject" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-center">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelCoaProject"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelCoaProject" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class ='small text-muted'>Status</label>
                                    <select class="form-control form-control-sm" id="StatusMsCoaProjectDt_FormDel" required style="pointer-events: none;">
                                        <option value="y">AKTIVE</option>
                                        <option value="n">PASIVE</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class = 'small text-muted'>COA Header</label>
                                    <input type="text" class="form-control form-control-sm" id="NmMsCoaProjectHd_FormDel" required>
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class = 'small text-muted'>COA Detail number</label>
                                    <input type="text" class="form-control form-control-sm" id="KdMsCoaProjectDt_FormDel" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class = 'small text-muted'>COA Detail Name</label>
                                    <input type="text" class="form-control form-control-sm" id="NmMsCoaProjectDt_FormDel" required spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class = 'small text-muted'>Desctiptions</label>
                                    <textarea class="form-control form-control-sm" rows="5" placeholder="Optional" required id="KetMsCoaProjectDt_FormDel" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>

                    <button type="reset" id="BtnReset_DelCoaProject"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelCoaProject" class="col-5">
                            <b class = 'small'>Processing ..</b>
                        </div>

                        <button type="button" id="BtnClose_DelCoaProject" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelCoaProject" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
