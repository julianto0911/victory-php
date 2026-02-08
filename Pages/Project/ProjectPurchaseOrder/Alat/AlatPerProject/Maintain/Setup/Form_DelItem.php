<div id="Form_DelItem" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelItem"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelItem" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                Are you sure to delete this data?
                            </div>
                        </div>
                    </div>

                    <input type="text" id="IdProjectDefault_FormDelItem"  readonly hidden>
                    <input type="text" id="IdSpkAlatbeliHd_FormDelItem123"  readonly hidden>
                    <input type="text" id="Asal_FormDelItem"  readonly hidden>
                    <input type="text" id="IdTrRapHd_FormDelItem"  readonly hidden>

                    <input type="text" id="IdAlatBeliDt_FormDelItem"  readonly hidden>
                    <input type="text" id="IdAssetProject_FormDelItem"  readonly hidden>
                    <input type="text" id="NmAsset_FormDelItem"  readonly hidden>
                    

                    <button type="reset" id="BtnReset_DelItem"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelItem">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelItem" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelItem" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>