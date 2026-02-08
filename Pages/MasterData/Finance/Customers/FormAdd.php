<div id="Form_Add" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_Add"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_Add" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="TypeCust_FormAdd" class="col-sm-3 col-form-label text-muted text-sm">Customer type</label>

                            <div class="col-sm">
                                <div class="custom-control custom-radio">
                                    <input class="custom-control-input" type="radio" id="RadioCom" name="TypeCust_FormAdd" value='1'>
                                    <label for="RadioCom" class="custom-control-label">Company</label>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="custom-control custom-radio">
                                    <input class="custom-control-input" type="radio" id="RadioInd" name="TypeCust_FormAdd" value='1'>
                                    <label for="RadioInd" class="custom-control-label">Individual</label>
                                </div>
                            </div>
                        </div>


                        <div class="form-group row">
                            <label for="NmCustomer_FormAdd" class="col-sm-3 col-form-label text-muted text-sm">Customer Name</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmCustomer_FormAdd" placeholder="Tanpa Nama PT/CV atau gelar lainnya">
                            </div>
                            <div class="col-sm">
                                <select class="form-control form-control-sm" id="NmGelar_FormAdd">
                                    <option value="" disabled selected>Attribute</option>
                                    <option value="PT">PT</option>
                                    <option value="CV">CV</option>
                                    <option value="UD">UD</option>
                                    <option value="NONE">NONE</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="AlmtCust_FormAdd" class="col-sm-3 col-form-label text-muted text-sm">Address</label>
                            <div class="col-sm-9">
                                <textarea class="form-control form-control-sm" id="AlmtCust_FormAdd" placeholder="地址" rows="4" spellcheck="false"></textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="TelpCust_FormAdd" class="col-sm-3 col-form-label text-muted text-sm">Phone</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="TelpCust_FormAdd" placeholder="电话">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="EmailCust_FormAdd" class="col-sm-3 col-form-label text-muted text-sm">Email</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="EmailCust_FormAdd" placeholder="Optional">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="TypeTaxId_FormAdd" class="col-sm-3 col-form-label text-muted text-sm">Tax Id Number</label>
                            <div class="col-sm-3">
                                <select id="TypeTaxId_FormAdd" class="form-control form-control-sm">
                                    <option value='' disabled selected>Type</option>
                                    <option value="nik">NIK</option>
                                    <option value="npwp">NPWP</option>
                                </select>
                            </div>
                            <div class="col-sm">
                                <span id="DetailTaxId"></span>
                                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailTaxId" style="display:none" />
                            </div>
                        </div>


                        <button type="reset" id="BtnReset_Add"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_Add">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_Add" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_Add" class="btn btn-info btn-xs col-6">Save</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- dropdown mode -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#TypeTaxId_FormAdd').change(function() {

            var TypeTaxId = $('#TypeTaxId_FormAdd').val();

            $("#loaderIcon-DetailTaxId").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/MasterData/Finance/Customers/DetailTaxId.php',
                data: 'TypeTaxId=' + TypeTaxId,
                success: function(data) {

                    $("#DetailTaxId").html(data);
                    $("#loaderIcon-DetailTaxId").hide();
                }
            });
        });
    });
</script>