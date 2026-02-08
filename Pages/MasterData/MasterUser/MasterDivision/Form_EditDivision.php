<div id="Form_EditDivision" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditDivision"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditDivision" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">ID</label>
                                    <input type="text" class="form-control form-control-sm" id='IdDivisionForm'  spellcheck="false">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Status</label>
                                    <select class="form-control form-control-sm" id="StatusDivisionForm" required>
                                        <option value="y">Active</option>
                                        <option value="n">Passive</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Division Name</label>
                                    <input type="text" class="form-control form-control-sm" id='NmDivisionForm' placeholder="Division Name" spellcheck="false" required>
                                </div>
                            </div>
                        </div>

                    </div>

                    <button type="reset" id="BtnReset_EditDivision"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditDivision" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_EditDivision" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditDivision" class="btn btn-warning btn-sm col-3">Update</button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>

