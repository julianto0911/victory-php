<div id="Form_AddQr" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddQr"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="PesanError_AddQr" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="NmProject_FormAddQr" class="col-sm col-form-label text-muted">Operating unit</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormAddQr">
                            </div>
                        </div>
                    </div>

                    <input type="text" id="IdProject_FormAddQr" readonly hidden>
                    <input type="text" id="LastIdPay_FormAddQr" readonly hidden>
                    <input type="text" id="TabWindow_FormAddQr" readonly hidden>

                    <input type="text" id="Periode_Hd_FormAddQr" readonly hidden>
                    <input type="text" id="TglCutoff_Hd_FormAddQr" readonly hidden>

                    <button type="reset" id="BtnReset_AddQr"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddQr">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddQr" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddQr" class="btn btn-success btn-xs col-3">Import</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>