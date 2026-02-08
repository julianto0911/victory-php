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
                        <div class="row">
                            <label for="IdTaxHd_FormAddBupot" class="col col-form-label text-muted">TAX ID</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="IdTaxHd_FormAddBupot">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdProject_FormAddBupot" class="col col-form-label text-muted">Project ID</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="IdProject_FormAddBupot">
                            </div>
                        </div>


                        <div class="row">
                            <label for="NmProject_FormAddBupot" class="col col-form-label text-muted">Project Name</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormAddBupot">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdCustomer_FormAddBupot" class="col col-form-label text-muted">Customer ID</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="IdCustomer_FormAddBupot">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmCustomer_FormAddBupot" class="col col-form-label text-muted">Customer Name</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="NmCustomer_FormAddBupot">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NoReferensi_FormAddBupot" class="col col-form-label text-muted">Reference</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="NoReferensi_FormAddBupot">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NilaiPajak_FormAddBupot" class="col col-form-label text-muted">Tax Amount</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="NilaiPajak_FormAddBupot">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NoBupot_FormAddBupot" class="col col-form-label text-muted">No Bupot</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="NoBupot_FormAddBupot" onkeypress="return event.charCode != 32" style="text-transform:uppercase">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="FotoBupot_FormAddBupot" class="col col-form-label text-muted">Document</label>
                            <div class="col-7">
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

<style>
    .custom-file-label {
        height: 30px;
    }
</style>

<style>
    .custom-file-label {
        height: 30px;
        font-size: 12px;
    }
</style>


<script>
    $(function() {
        bsCustomFileInput.init();
    });
</script>