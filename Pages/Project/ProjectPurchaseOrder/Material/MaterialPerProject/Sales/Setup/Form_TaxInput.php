<div id="Form_TaxInput" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_TaxInput"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_TaxInput" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            Are you sure you want to send this transaction to tax division?
                        </div>

                        <!-- default -->
                        <input type="number" id="IdDraftHd_FormTaxInput" hidden readonly>
                        <input type="text" id="PakaiRap_FormTaxInput" hidden readonly>
                        <input type="number" id="TabWindow_FormTaxInput" hidden readonly>
                        <input type="number" id="IdProjectDefault_FormTaxInput" hidden readonly>

                        <!-- content -->
                        <input type="text" id="IdCustomer_FormTaxInput" hidden readonly>
                        <input type="text" id="IdPpn_FormTaxInput" hidden readonly>
                        <input type="text" id="IdPph_FormTaxInput" hidden readonly>
                        <input type="text" id="TotalDpp_FormTaxInput" hidden readonly>

                        <button type="reset" id="BtnReset_TaxInput"></button>
                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_TaxInput">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_TaxInput" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_TaxInput" class="btn btn-info btn-xs col-6">Send</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>