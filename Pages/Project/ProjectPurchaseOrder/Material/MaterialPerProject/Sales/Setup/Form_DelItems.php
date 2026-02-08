<div id="Form_DelItems" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelItems"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelItems" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            Are you sure you want to save these changes?
                        </div>

                        <!-- default -->
                        <input type="number" id="IdDraftHd_FormDelItems" readonly>
                        <input type="text" id="PakaiRap_FormDelItems" readonly>
                        <input type="number" id="TabWindow_FormDelItems" readonly>
                        <input type="number" id="IdProjectDefault_FormDelItems" readonly>

                        <!-- content -->
                        <input type="text" id="IdCustomer_FormDelItems" readonly>
                        <input type="text" id="IdSalesDt_FormDelItems" readonly>

                        <button type="reset" id="BtnReset_DelItems"></button>
                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_DelItems">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_DelItems" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_DelItems" class="btn btn-danger btn-xs col-6">Delete</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>