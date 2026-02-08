<div id="Form_DeleteVendor" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DeleteVendor"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DeleteVendor" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Nomor Draft Spk</label>
                                    <input type="text" id="IdDraftHd_DelVendorForm" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Nama Vendor</label>
                                    <input type="text" id="NmSupplier_DelVendorForm" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProjectDefault_DelVendorForm" readonly hidden>
                    <input type="number" id="IdSupplier_DelVendorForm" readonly hidden>
                    <input type="text" id="IdTrRapHd_DelVendorForm" readonly hidden>
                    <input type="number" id="IdTaskHd_DelVendorForm" readonly hidden>
                    <input type="text" id="IdSukonKompHd_DelVendorForm" readonly hidden>

                    <button type="reset" id="BtnReset_DeleteVendor"></button>

                    <div class="modal-footer">
                        <div id="Loading_DeleteVendor" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_DeleteVendor" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DeleteVendor" class="btn btn-danger btn-sm col-3">Delete Vendor</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
