<div id="Form_FinInput" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_FinInput"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_FinInput" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            Are you sure you want to send this transaction to tax division?
                        </div>

                        <!-- default -->
                        <input type="number" id="IdDraftHd_FormFinInput" hidden readonly>
                        <input type="text" id="PakaiRap_FormFinInput" hidden readonly>
                        <input type="number" id="TabWindow_FormFinInput" hidden readonly>
                        <input type="number" id="IdProjectDefault_FormFinInput" hidden readonly>

                        <!-- content -->
                        <input type="text" id="IdCustomer_FormFinInput" hidden readonly>

                        <input type="text" id="InvoiceNote_FormFinInput" hidden readonly>
                        <input type="text" id="InvDate_FormFinInput" hidden readonly>
                        <input type="text" id="InvDueDate_FormFinInput" hidden readonly>

                        <button type="reset" id="BtnReset_FinInput"></button>
                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_FinInput">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_FinInput" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_FinInput" class="btn btn-info btn-xs col-6">Send</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>