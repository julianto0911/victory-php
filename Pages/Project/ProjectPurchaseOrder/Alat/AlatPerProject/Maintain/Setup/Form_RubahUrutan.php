<div id="Form_RubahUrutan" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_RubahUrutan"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_RubahUrutan" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdSpkAlatbeliHd_FormRubahUrutan" class="col-sm col-form-label text-muted">Doc No</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="IdSpkAlatbeliHd_FormRubahUrutan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdAssetProject_FormRubahUrutan" class="col-sm col-form-label text-muted">Asset ID</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="IdAssetProject_FormRubahUrutan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmAsset_FormRubahUrutan" class="col-sm col-form-label text-muted">Asset Name</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="NmAsset_FormRubahUrutan">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="UrutanDt_FormRubahUrutan" class="col-sm col-form-label text-muted">Urutan</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="UrutanDt_FormRubahUrutan">
                            </div>
                        </div>


                        <input type="number" id="IdProjectDefault_FormRubahUrutan" hidden readonly>
                        <input type="text" id="Asal_FormRubahUrutan" hidden readonly>
                        <input type="text" id="IdTrRapHd_FormRubahUrutan" hidden readonly>
                        <input type="text" id="IdAlatBeliDt_FormRubahUrutan" hidden readonly>

                        <button type="reset" id="BtnReset_RubahUrutan"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_RubahUrutan">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_RubahUrutan" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_RubahUrutan" class="btn btn-warning btn-xs col-6">Save</button>
                            </div>
                        </div>




                    </div>
                </form>
            </div>
        </div>
    </div>
</div>