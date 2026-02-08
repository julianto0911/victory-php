<div id="Form_ConfTax" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ConfTax"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ConfTax" class="callout callout-warning text-warning text-sm"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <button type="button" id="BtnSave_RejectConfTax" class="btn btn-danger btn-xl col-sm">REJECT</button>
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <button type="button" id="BtnSave_ApproveConfTax" class="btn btn-success btn-xl col-sm">APPROVE</button>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted">Alasan Penolakan</label>
                                    <textarea class="form-control form-control-sm" rows="3" placeholder="(required) Hanya diisi jika memilih reject" spellcheck="false" id="AlasanPenolakan"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProject_FormConfTax" hidden readonly>
                    <input type="text" id="IdSpkUpahHd_FormConfTax" hidden readonly>
                    <input type="number" id="IdPpn_FormConfTax" hidden readonly>
                    <input type="number" id="IdPph_FormConfTax" hidden readonly>

                    <input type="number" id="MyIdDivision_FormConfTax" hidden readonly>
                    <input type="number" id="MyIdJabatan_FormConfTax" hidden readonly>
                    <input type="number" id="IdTaskHd_FormConfTax"  hidden readonly>
                    <input type="text" id="AsalTransaksi_FormConfTax" hidden readonly>
                    
                    <input type="text" id="NmProjectDefault_FormConfTax" hidden readonly>
                    <input type="text" id="TelegramNotif_FormConfTax" hidden readonly>

                    

                    <button type="reset" id="BtnReset_ConfTax"></button>

                    <div class="modal-footer">
                        <div id="Loading_ConfTax">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_ConfTax" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>