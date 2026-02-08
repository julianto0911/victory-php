<div id="Form_AddVendors" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddVendors"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddVendors" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="NmVendor" class="small text-muted">Vendor Name</label>
                                    <input type="text" class="form-control form-control-sm" id="NmVendor" placeholder="Vendor Name" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="AlmtVendor" class="small text-muted">Address 地址</label>
                                    <textarea class="form-control form-control-sm" id="AlmtVendor" placeholder="Street" spellcheck="false" rows="3"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" id="NmCity" placeholder="City" spellcheck="false">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" id="NmCountry" placeholder="Country" spellcheck="false">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <label for="NmVendor" class="small text-muted">Contact</label>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" id="NoTelp" placeholder="Office Phone No 电话" spellcheck="false">
                                        </div>
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" id="NmPic" placeholder="Contact Person 销售员" spellcheck="false">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" id="NoFax" placeholder="Fax No 传真" spellcheck="false">
                                        </div>
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" id="NoPic" placeholder="Pic Mobile Phone 手机" spellcheck="false">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="EmailVendor" class="small text-muted">Email</label>
                                    <input type="email" class="form-control form-control-sm" id="EmailVendor" placeholder="Office Official Email" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="EmailVendor" class="small text-muted">Wesite 网站</label>
                                    <textarea class="form-control form-control-sm" id="WebVendor" placeholder="Website Or Marketplace Link" spellcheck="false" rows="3"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <label for="NmVendor" class="small text-muted">Tax</label>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <select class="form-control form-control-sm" id="TaxId" required>
                                                <option value="" selected disabled>Identification</option>
                                                <option value="1">No Tax</option>
                                                <option value="2">NPWP</option>
                                                <option value="3">NIK</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" id="TaxNo" placeholder="NPWP / NIK" spellcheck="false">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="AlmtVendor" class="small text-muted">Remark</label>
                                    <textarea class="form-control form-control-sm" id="KetVendor" placeholder="Optional" spellcheck="false" rows="3"></textarea>
                                </div>
                            </div>

                        </div>


                    </div>

                    <button type="reset" id="BtnReset_AddVendors"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddVendors" class="col-sm-5">
                            <b class='small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_AddVendors" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddVendors" class="btn btn-info btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>