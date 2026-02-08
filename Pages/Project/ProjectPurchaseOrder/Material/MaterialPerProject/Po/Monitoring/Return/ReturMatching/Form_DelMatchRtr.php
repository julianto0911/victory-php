<div id="Form_DelMatchRtr" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelMatchRtr"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelMatchRtr" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row form-group">
                            <div class='col-sm'>
                                <input type="text" id="IdPoHd_Form" class="form-control form-control-sm text-center">
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class='col-sm'>
                                <input type="text" id="IdPoReturHd_Form" class="form-control form-control-sm text-center">
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class='col-sm'>
                                Are you sure want to delete this transaction ?
                            </div>
                        </div>
                    </div>


                    <input type="number" id="IdProjectDefault_Form" hidden readonly>
                    <input type="text" id="AsalTransaksi_Form" hidden readonly>
                    <input type="number" id="IdMatReturPayment_Form" hidden readonly>
                    <input type="number" id="IdTaskHd_Form" value="0" hidden readonly>
                    <input type="text" id="InvReturNo_Form" hidden readonly>
                    <input type="text" id="IdSupplier_Form" hidden readonly>




                    <button type="reset" id="BtnReset_DelMatchRtr"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelMatchRtr">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelMatchRtr" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelMatchRtr" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>