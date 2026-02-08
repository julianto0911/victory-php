<div id="Form_Del" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_Del"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_Del" class="callout callout-danger text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="form-group row">
                            <label for="TypeCust_FormDel" class="col-sm-3 col-form-label text-muted text-sm">Customer type</label>

                            <div class="col-sm">
                                <div class="custom-control custom-radio">
                                    <input class="custom-control-input" type="radio" id="RadioCom_FormDel" name="TypeCust_FormDel" value='1'>
                                    <label for="RadioCom_FormDel" class="custom-control-label">Company</label>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="custom-control custom-radio">
                                    <input class="custom-control-input" type="radio" id="RadioInd_FormDel" name="TypeCust_FormDel" value='1'>
                                    <label for="RadioInd_FormDel" class="custom-control-label">Individual</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdCustomer_FormDel" class="col-sm-3 col-form-label text-muted text-sm">Customer Id</label>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="IdCustomer_FormDel">
                            </div>
                            <div class="col-sm">
                                <select class="form-control form-control-sm" id="StatusCust_FormDel" style="pointer-events: none;">
                                    <option value="" disabled selected>Status</option>
                                    <option value="y">Active</option>
                                    <option value="n">Inactive</option>
                                </select>
                            </div>
                        </div>


                        <div class="form-group row">
                            <label for="NmCustomer_FormDel" class="col-sm-3 col-form-label text-muted text-sm">Customer Name</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmCustomer_FormDel" placeholder="Tanpa Nama PT/CV atau gelar lainnya">
                            </div>
                            <div class="col-sm">
                                <select class="form-control form-control-sm" id="NmGelar_FormDel" style="pointer-events: none;">
                                    <option value="" disabled selected>Attribute</option>
                                    <option value="PT">PT</option>
                                    <option value="CV">CV</option>
                                    <option value="UD">UD</option>
                                    <option value="NONE">NONE</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="AlmtCust_FormDel" class="col-sm-3 col-form-label text-muted text-sm">Address</label>
                            <div class="col-sm-9">
                                <textarea class="form-control form-control-sm" id="AlmtCust_FormDel" placeholder="地址" rows="4" spellcheck="false"></textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="TelpCust_FormDel" class="col-sm-3 col-form-label text-muted text-sm">Phone</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="TelpCust_FormDel" placeholder="电话">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="EmailCust_FormDel" class="col-sm-3 col-form-label text-muted text-sm">Email</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="EmailCust_FormDel" placeholder="Optional">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="TypeTaxId_FormDel" class="col-sm-3 col-form-label text-muted text-sm">Tax Id Number</label>
                            <div class="col-sm-3">
                                <select id="TypeTaxId_FormDel" class="form-control form-control-sm" style="pointer-events: none;">
                                    <option value='' disabled selected>Type</option>
                                    <option value="nik">NIK</option>
                                    <option value="npwp">NPWP</option>
                                </select>
                            </div>

                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="Npwp_FormDel" placeholder="Optional">
                            </div>

                        </div>

                        <button type="reset" id="BtnReset_Del"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_Del">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_Del" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_Del" class="btn btn-danger btn-xs col-6">Delete</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!--
<script>
    $(':radio,:checkbox').click(function() {
        return false;
    });
</script>
-->