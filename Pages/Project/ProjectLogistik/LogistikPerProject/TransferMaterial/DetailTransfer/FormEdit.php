<div id="Form_Edit" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_Edit"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_Edit" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group row">
                                    <label for="IdMacHd_Edit" class="col-sm-3 col-form-label">Doc No</label>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="IdMacHd_Edit">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="IdBarang_Edit" class="col-sm-3 col-form-label">Item Code</label>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="IdBarang_Edit">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="NmMsMerek_Edit" class="col-sm-3 col-form-label">Item Brand</label>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="NmMsMerek_Edit">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="NmBarang_Edit" class="col-sm-3 col-form-label">Item Name</label>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="NmBarang_Edit">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="Qty_Edit" class="col-sm-3 col-form-label">Qty</label>
                                    <div class="col-sm">
                                        <input type="number" class="form-control form-control-sm" id="Qty_Edit">
                                    </div>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="NmMsItemSat_Edit">
                                    </div>                                   
                                </div>

                                

                            </div>
                        </div>
                    </div>

                    <input type="text" id="IdMacDt_Edit" hidden readonly>

                    <button type="reset" id="BtnReset_Edit"></button>

                    <div class="modal-footer">
                        <div id="Loading_Edit">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_Edit" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_Edit" class="btn btn-warning btn-xs col-3">Edit</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>