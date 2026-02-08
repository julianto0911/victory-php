<div id="Form_NewOutflowOption" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_NewOutflowOption"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_NewOutflowOption" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group">
                                <div class='col-sm'>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="FromVb" value="true">
                                        <label for="FromVb" class="custom-control-label">Form vendor bills</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="FromExp" value="true">
                                        <label for="FromExp" class="custom-control-label">Expenses</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="FromInt" value="true">
                                        <label for="FromInt" class="custom-control-label">Internal Process</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="reset" id="BtnReset_NewOutflowOption"></button>

                    <div class="modal-footer">
                        <div id="Loading_NewOutflowOption">
                            <b class='small'><img src="Image/Tools/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_NewOutflowOption" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_NewOutflowOption" class="btn btn-danger btn-xs col-3">Create Now</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>