<div id="Form_PostDisposal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-fuchsia">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostDisposal"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostDisposal" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdDisposalHd_FormPostDisposal" class="col-sm col-form-label text-muted">Disposal ID</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="IdDisposalHd_FormPostDisposal">
                            </div>
                        </div>
                        <div class="row">
                            <label for="IdAssetProject_FormPostDisposal" class="col-sm col-form-label text-muted">Asset Code</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="IdAssetProject_FormPostDisposal">
                            </div>
                        </div>
                        <div class="row">
                            <label for="NmAsset_FormPostDisposal" class="col-sm col-form-label text-muted">Asset Name</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="NmAsset_FormPostDisposal">
                            </div>
                        </div>
                        <div class="row">
                            <label for="IdProjectDefault_FormPostDisposal" class="col-sm col-form-label text-muted">Owner ID</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="IdProjectDefault_FormPostDisposal">
                            </div>
                        </div>
                        <div class="row">
                            <label for="NmProjectDetailAlat_FormPostDisposal" class="col-sm col-form-label text-muted">Owner Name</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="NmProjectDetailAlat_FormPostDisposal">
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col">
                                <textarea class="form-control form-control-sm" id="KetReqHd_FormPostDisposal" placeholder="disposal request description(Required)" spellcheck="false" rows="4"></textarea>
                            </div>
                        </div>

                        <button type="reset" id="BtnReset_PostDisposal"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_PostDisposal">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_PostDisposal" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_PostDisposal" class="btn bg-fuchsia btn-xs col-6">Posting</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>