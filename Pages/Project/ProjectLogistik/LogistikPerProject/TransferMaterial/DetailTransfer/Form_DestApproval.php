<div id="Form_DestApproval" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DestApproval"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DestApproval" class="callout callout-warning text-warning"></div>
                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                
                                <button type="button" id="BtnReject_DestApproval" class="btn btn-danger btn-xl col-sm">REJECT</button>

                            </div>
                            <div class='col-sm'>
                                
                                <button type="button" id="BtnApprove_DestApproval" class="btn btn-success btn-xl col-sm ">APPROVE</button>

                            </div>
                        </div>
                    </div>

                    <input type="text" id="IdMacHd_DestApproval"  readonly hidden>

                    <button type="reset" id="BtnReset_DestApproval"></button>

                    <div class="modal-footer">
                        <div id="Loading_DestApproval">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DestApproval" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>                        
                        
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>