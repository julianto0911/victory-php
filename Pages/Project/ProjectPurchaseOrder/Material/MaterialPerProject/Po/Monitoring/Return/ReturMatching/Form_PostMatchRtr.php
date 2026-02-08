<div id="Form_PostMatchRtr" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostMatchRtr"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostMatchRtr" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row form-group">
                            <div class='col-sm'>
                                <input type="text" id="IdPoHd_FormPost" class="form-control form-control-sm text-center">
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class='col-sm'>
                                <input type="text" id="IdPoReturHd_FormPost" class="form-control form-control-sm text-center">
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class='col-sm'>
                                Are you sure want to post this transaction ?
                            </div>
                        </div>
                    </div>


                    <input type="number" id="IdProjectDefault_FormPost" hidden readonly>
                    <input type="text" id="AsalTransaksi_FormPost" hidden readonly>
                    <input type="number" id="IdMatReturPayment_FormPost" hidden readonly>
                    <input type="number" id="IdTaskHd_FormPost" value="0" hidden readonly>
                    <input type="text" id="InvReturNo_FormPost" hidden readonly>
                    <input type="text" id="IdSupplier_FormPost" hidden readonly>

                    <button type="reset" id="BtnReset_PostMatchRtr"></button>

                    <div class="modal-footer">
                        <div id="Loading_PostMatchRtr">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_PostMatchRtr" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_PostMatchRtr" class="btn btn-success btn-xs col-3">Posting</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>