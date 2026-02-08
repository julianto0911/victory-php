<div id="Form_UnsubmitAction" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_UnsubmitAction"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_UnsubmitAction" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="row form-group">
                            <div class="col">
                                Are you sure want to unsubmit this action ?
                            </div>
                        </div>

                        <input type="number" id="IdDisposalHd_FormUnsubmitAction" hidden>
                        <input type="number" id="TabWindow_FormUnsubmitAction" hidden>
                        <input type="number" id="IdProjectOwner_FormUnsubmitAction" hidden>

                        <button type="reset" id="BtnReset_UnsubmitAction"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_UnsubmitAction">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_UnsubmitAction" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_UnsubmitAction" class="btn btn-info btn-xs col-6">Unsubmit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>