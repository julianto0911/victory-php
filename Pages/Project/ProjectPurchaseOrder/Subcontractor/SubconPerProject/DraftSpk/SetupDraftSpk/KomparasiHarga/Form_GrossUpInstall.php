<div id="Form_GrossUpPpn" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_GrossUpPpn"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_GrossUpPpn" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control border border-warning" id="NmSupplierChoose_FormGUPpn">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">PPh Gross Up</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" id="PersenGUPph_FormGUPpn" onfocus="this.value=''" spellcheck="false" placeholder="dalam %">
                                        <div class="input-group-append">
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>

                    <!-- default -->
                    <input type = 'number' id='IdProjectDefault_FormGUPpn' readonly hidden>
                    <input type = 'text' id='IdDraftHd_FormGUPpn' readonly hidden>
                    <input type = 'text' id='IdTrRapHd_FormGUPpn' readonly hidden>
                    <input type = 'number' id='IdTaskHd_FormGUPpn' readonly hidden>

                    <!-- detail -->
                    <input type = 'text' id='IdSubkonKompHd_FormGUPpn' readonly hidden>
                    <input type = 'number' id='IdSupplierChoose_FormGUPpn' readonly hidden>

                    <button type="reset" id="BtnReset_GrossUpPpn"></button>

                    <div class="modal-footer">
                        <div id="Loading_GrossUpPpn">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_GrossUpPpn" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_GrossUpPpn" class="btn btn-info btn-xs col-4">Update</button>

                    </div>

                </form>

            </div>

        </div>
    </div>
</div>