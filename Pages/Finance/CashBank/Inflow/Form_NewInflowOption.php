<div id="Form_NewInflowOption" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_NewInflowOption"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_NewInflowOption" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group">
                                <div class='col-sm'>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="FromCustomer" value="true">
                                        <label for="FromCustomer" class="custom-control-label">From Sales Invoice</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="FromOther" value="true">
                                        <label for="FromOther" class="custom-control-label">From Other Income</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="FromVendor" value="true">
                                        <label for="FromVendor" class="custom-control-label">From Vendors/Suppliers</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="reset" id="BtnReset_NewInflowOption"></button>

                    <div class="modal-footer">
                        <div id="Loading_NewInflowOption">
                            <b class='small'><img src="Image/Tools/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_NewInflowOption" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_NewInflowOption" class="btn btn-success btn-xs col-3">Create Now</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>