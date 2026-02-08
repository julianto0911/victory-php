<div id="Form_DelBeli" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelBeli"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelBeli" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">ID Request</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="number" id="IdAlatReqDt_FormDelBeli" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">SPK No</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="IdSpkAlatbeliHd_FormDelBeli" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">Vendor name</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="NmSupplier_FormDelBeli" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="text" id="IdProjectDefault_FormDelBeli" readonly hidden>
                    <input type="text" id="NmProjectDefault_FormDelBeli" readonly hidden>
                    <input type="text" id="TelegramNotifDefault_FormDelBeli" readonly hidden>
                    <input type="text" id="PakaiRapDefault_FormDelBeli" readonly hidden>

                    <button type="reset" id="BtnReset_DelBeli"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelBeli">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelBeli" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelBeli" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>