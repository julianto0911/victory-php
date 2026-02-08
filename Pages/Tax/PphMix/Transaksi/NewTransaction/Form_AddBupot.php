<div id="Form_AddBupot" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddBupot"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddBupot" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdTaxPphHd_FormAddBupot" class="col-sm col-form-label text-muted">Transaction</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdTaxPphHd_FormAddBupot">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdTax_FormAddBupot" class="col-sm col-form-label text-muted">Tax Id</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdTax_FormAddBupot">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NmSupplier_FormAddBupot" class="col-sm col-form-label text-muted">Vendor</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmSupplier_FormAddBupot">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NoBupot_FormAddBupot" class="col-sm col-form-label text-muted">No Bupot</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NoBupot_FormAddBupot" data-inputmask='"mask": "*********"' data-mask style="text-transform:uppercase">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="FotoBupot_FormAddBupot" class="col-sm col-form-label text-muted">Document</label>
                            <div class="col-sm-8">
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="FotoBupot_FormAddBupot">
                                        <label class="custom-file-label" for="FotoBupot_FormAddBupot">Upload Bupot</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="reset" id="BtnReset_AddBupot"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_AddBupot">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_AddBupot" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_AddBupot" class="btn btn-warning btn-xs col-6">Save</button>
                            </div>
                        </div>




                    </div>
                </form>
            </div>
        </div>
    </div>
</div>