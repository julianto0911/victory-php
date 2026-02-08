<div id="Form_Proses" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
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
                            <div class="col-sm-6">
                                <input type="number" class="form-control form-control-sm" id="IdOnsiteReq_FormProses">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                <select class="form-control" id="IdSolusi_FormProses">
                                    <option hidden disabled selected value="">choose one</option>
                                    <option value="2000">(2000) Create DO material request</option>
                                    <option value="200T">(200T) Material transfer</option>
                                    <option value="5000">(5000) Create DO Alat Request</option>
                                </select>
                            </div>

                        </div>

                        <input type="number" id="TabWindow_FormProses" readonly hidden>
                        <input type="text" id="IdProjectLokasiAlat_FormProses" readonly hidden>
                        <input type="text" id="IdAssetProject_FormProses" readonly hidden>
                        <input type="text" id="NmAsset_FormProses" readonly hidden>



                        <button type="reset" id="BtnReset_Proses"></button>


                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_Proses">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_Proses" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_Proses" class="btn btn-warning btn-xs col-6">Sumbit</button>
                            </div>
                        </div>


                    </div>
                </form>
            </div>
        </div>
    </div>
</div>