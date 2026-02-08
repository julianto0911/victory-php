<div id="Form_DelKompAlat" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelKompAlat"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelKompAlat" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                Are you sure to delete this data ?
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdAlatKomp_FormDelKompAlat" readonly hidden>
                    <input type="number" id="IdProjectDefault_FormDelKompAlat" readonly hidden>
                    <input type="number" id="IdAlatReqDtDetail_FormDelKompAlat" readonly hidden>
                    <input type="text" id="PakaiRapDefault_FormDelKompAlat" readonly hidden>

                    <!-- tele -->
                    <input type="text" id="TelegramNotifDefault_FormDelKompAlat" readonly hidden>
                    <input type="text" id="NmProjectDefault_FormDelKompAlat" readonly hidden>

                    <button type="reset" id="BtnReset_DelKompAlat"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelKompAlat">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelKompAlat" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelKompAlat" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>