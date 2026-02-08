<div id="Form_EditVendor" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditVendor"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditVendor" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-sm">                                           
                                        <div class="form-group">
                                        <label for="NmVendor" class="small text-muted">Vendor ID</label>
                                            <input type="text" class="form-control form-control-sm" id="IdSupplier_FormEdit" placeholder="Vendor Code" spellcheck="false">
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label for="NmVendor" class="small text-muted">Status</label>
                                            <select class="form-control form-control-sm" id="StatusSupplier_FormEdit" required>  
                                                <option value="" selected disabled>Choose One</option>
                                                <option value="y">Active</option>
                                                <option value="n">Passive</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <label for="NmVendor" class="small text-muted">Vendor</label>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" id="NmSupplier_FormEdit" placeholder="Vendor Name" spellcheck="false">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="AlmtVendor" class="small text-muted">Address 地址</label>
                                    <textarea  class="form-control form-control-sm" id="AlmtSupplier_FormEdit" placeholder="Street" spellcheck="false" rows="3"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" id="NmCity_FormEdit" placeholder="City" spellcheck="false">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" id="NmCountry_FormEdit" placeholder="Country" spellcheck="false">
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
                                            <input type="text" class="form-control form-control-sm" id="OfficeTelp_FormEdit" placeholder="Office Phone No 电话" spellcheck="false">
                                        </div>
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" id="Pic_FormEdit" placeholder="Contact Person 销售员" spellcheck="false">                                           
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" id="FaxNo_FormEdit" placeholder="Fax No 传真" spellcheck="false">
                                        </div>
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" id="PicContact_FormEdit" placeholder="Pic Mobile Phone 手机" spellcheck="false">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="EmailVendor" class="small text-muted">Email</label>
                                    <input type="email" class="form-control form-control-sm" id="EmailVendor_FormEdit" placeholder="Office Official Email" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="EmailVendor" class="small text-muted">Wesite 网站</label>
                                    <textarea  class="form-control form-control-sm" id="Website_FormEdit" placeholder="Website Or Marketplace Link" spellcheck="false" rows="3"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <label for="NmVendor" class="small text-muted">Tax</label>
                                <div class="row">
                                    <div class="col-6">                                           
                                        <div class="form-group">
                                            <select class="form-control form-control-sm" id="TaxId_FormEdit" required>  
                                                <option value="" selected disabled>Identification</option>
                                                <option value="1">No Tax</option>
                                                <option value="2">NPWP</option>
                                                <option value="3">NIK</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" id="Npwp_FormEdit" placeholder="NPWP / NIK" spellcheck="false">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                     <label for="AlmtVendor" class="small text-muted">Remark</label>
                                    <textarea  class="form-control form-control-sm" id="KetVendor_FormEdit" placeholder="Optional" spellcheck="false" rows="3"></textarea>
                                </div>
                            </div>
                            
                        </div>


                    </div>

                    <button type="reset" id="BtnReset_EditVendor"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditVendor" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_EditVendor" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditVendor" class="btn btn-warning btn-sm col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
