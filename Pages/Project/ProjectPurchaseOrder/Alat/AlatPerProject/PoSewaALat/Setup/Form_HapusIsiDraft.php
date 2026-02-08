<div id="Form_HapusIsiDraft" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_HapusIsiDraft"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_HapusIsiDraft" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-4'>
                                <div class="form-group">
                                    <input type="number" id="IdSpkSewaDt_FormHapusIsiDraft" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmAlatSewaDt_FormHapusIsiDraft" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    Are you sure you want to delete this item ?
                                </div>
                            </div>
                        </div>
                    </div>



                    <input type="text" id="Asal_FormHapusIsiDraft" readonly hidden>
                    <input type="text" id="IdProjectDefault_FormHapusIsiDraft" readonly hidden>
                    <input type="text" id="IdSpkSewaAlatHd_FormHapusIsiDraft" readonly hidden>
                    <input type="text" id="TelegramNotif_FormHapusIsiDraft" readonly hidden>
                    <input type="text" id="NmProjectDefault_FormHapusIsiDraft" readonly hidden>
                    <input type="text" id="KdMsCoaProjectDt_FormHapusIsiDraft" readonly hidden>
                    <input type="text" id="AvailBudget_FormHapusIsiDraft" readonly hidden>
                    <input type="text" id="PakaiRap_FormHapusIsiDraft" readonly hidden>






                    <button type="reset" id="BtnReset_HapusIsiDraft"></button>

                    <div class="modal-footer">
                        <div id="Loading_HapusIsiDraft">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_HapusIsiDraft" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_HapusIsiDraft" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>