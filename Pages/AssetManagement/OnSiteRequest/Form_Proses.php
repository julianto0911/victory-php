<div id="Form_Proses" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_Proses"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_Proses" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdOnsiteReq_FormProses" class="col-sm col-form-label text-muted">Request ID</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control form-control-sm" id="IdOnsiteReq_FormProses">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdAssetProject_FormProses" class="col-sm col-form-label text-muted">Asset ID</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="IdAssetProject_FormProses">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NmAsset_FormProses" class="col-sm col-form-label text-muted">Asset Name</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="NmAsset_FormProses">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NmProjectLokasiAlat_FormProses" class="col-sm-3 col-form-label text-muted">Asset Location</label>
                            <div class="col-sm-3">
                                <input type="text" class="form-control form-control-sm" id="IdProjectLokasiAlat_FormProses">
                            </div>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="NmProjectLokasiAlat_FormProses">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                <select class="form-control form-control-sm border border-warning" id="SolusiId">
                                    <option hidden selected disabled value="">Select Action</option>
                                    <option value="2000">Send To 2000 DO</option>
                                    <option value="5000">Send To 5000 DO</option>
                                    <option value="0">Reject</option>
                                </select>
                            </div>
                        </div>




                        <button type="reset" id="BtnReset_Proses"></button>


                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_Proses">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_Proses" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_Proses" class="btn btn-info btn-xs col-6">Sumbit</button>
                            </div>
                        </div>


                    </div>
                </form>
            </div>
        </div>
    </div>
</div>