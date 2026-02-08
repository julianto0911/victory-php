<div id="Form_SubmitAction" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_SubmitAction"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_SubmitAction" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="row form-group">
                            <div class="col">
                                Are you sure want to submit this action ?
                            </div>
                        </div>

                        <input type="number" id="IdDisposalHd_FormSubmitAction" hidden readonly>
                        <input type="number" id="TabWindow_FormSubmitAction" hidden readonly>


                        <input type="number" id="BookValue_FormSubmitAction" hidden readonly>
                        <input type="number" id="HargaPerolehan_FormSubmitAction" hidden readonly>
                        <input type="number" id="IdProjectOwner_FormSubmitAction" hidden readonly>
                        <input type="text" id="Coa_AkumPenyusutan_FormSubmitAction" hidden readonly>
                        <input type="text" id="TotalAkumulasiPenyusutan_FormSubmitAction" hidden readonly>

                        <input type="text" id="Coa_Aktiva_FormSubmitAction" hidden readonly>
                        <input type="text" id="AccTglDisposalPakai_FormSubmitAction" hidden readonly>

                        <button type="reset" id="BtnReset_SubmitAction"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_SubmitAction">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_SubmitAction" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_SubmitAction" class="btn btn-info btn-xs col-6">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>