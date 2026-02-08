<div id="Form_DelSewa" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelSewa"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelSewa" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">ID Request</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="number" id="IdAlatReqDt_FormDelSewa" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">SPK No</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="IdSpkSewaHd_FormDelSewa" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">Vendor name</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="NmSupplier_FormDelSewa" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="text" id="IdProjectDefault_FormDelSewa" readonly hidden>
                    <input type="text" id="NmProjectDefault_FormDelSewa" readonly hidden>
                    <input type="text" id="TelegramNotifDefault_FormDelSewa" readonly hidden>
                    <input type="text" id="PakaiRapDefault_FormDelSewa" readonly hidden>

                    <button type="reset" id="BtnReset_DelSewa"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelSewa">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelSewa" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelSewa" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>