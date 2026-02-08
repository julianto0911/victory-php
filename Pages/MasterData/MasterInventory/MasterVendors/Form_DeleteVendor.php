<div id="Form_DeleteVendor" class="modal fade bg-black">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelVendor"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelVendor" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Vendor ID</label>
                                    <input type="text" class="form-control form-control-sm" id='IdSupplier_DelForm' spellcheck="false" readonly>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Status</label>
                                    <select class="form-control form-control-sm" id="StatusSupplier_DelForm" required readonly>
                                        <option value="y">Active</option>
                                        <option value="n">Passive</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Vendor Name</label>
                                    <input type="text" class="form-control form-control-sm" id='NmSupplier_DelForm' placeholder="Vendor Name" spellcheck="false" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Address</label>
                                    <textarea class="form-control form-control-sm" rows="3" id="AlmtSupplier_DelForm" spellcheck="false" placeholder="Address" readonly></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">City</label>
                                    <input type="text" class="form-control form-control-sm" id='NmCity_DelForm' placeholder="City" spellcheck="false" readonly>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Country</label>
                                    <input type="text" class="form-control form-control-sm" id='NmCountry_DelForm' placeholder="Country" spellcheck="false" readonly>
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

                    <button type="reset" id="BtnReset_DelVendor"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelVendor" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_DelVendor" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelVendor" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>

