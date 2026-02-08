<div id="Form_DelDisposal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelDisposal"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelDisposal" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdDisposalHd_FormDelDisposal" class="col-sm col-form-label text-muted">Disposal ID</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="IdDisposalHd_FormDelDisposal">
                            </div>
                        </div>
                        <div class="row">
                            <label for="IdAssetProject_FormDelDisposal" class="col-sm col-form-label text-muted">Asset Code</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="IdAssetProject_FormDelDisposal">
                            </div>
                        </div>
                        <div class="row">
                            <label for="NmAsset_FormDelDisposal" class="col-sm col-form-label text-muted">Asset Name</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="NmAsset_FormDelDisposal">
                            </div>
                        </div>
                        <div class="row">
                            <label for="IdProjectDefault_FormDelDisposal" class="col-sm col-form-label text-muted">Owner ID</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="IdProjectDefault_FormDelDisposal">
                            </div>
                        </div>
                        <div class="row">
                            <label for="NmProjectDetailAlat_FormDelDisposal" class="col-sm col-form-label text-muted">Owner Name</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="NmProjectDetailAlat_FormDelDisposal">
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col">
                                <textarea class="form-control form-control-sm" id="KetReqHd_FormDelDisposal" placeholder="disposal request description(Required)" spellcheck="false" rows="4"></textarea>
                            </div>
                        </div>

                        <button type="reset" id="BtnReset_DelDisposal"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_DelDisposal">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_DelDisposal" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_DelDisposal" class="btn btn-danger btn-xs col-6">Delete</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>