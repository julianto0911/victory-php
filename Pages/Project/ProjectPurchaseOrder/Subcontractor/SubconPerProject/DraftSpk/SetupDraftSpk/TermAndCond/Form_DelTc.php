<div id="Form_DelTc" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelTc"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelTc" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            Are you sure want to delete all data ?
                        </div>
                    </div>

                    <input type="number" id="IdProjectDefault_FormDelTc" hidden readonly>
                    <input type="text" id="IdDraftHd_FormDelTc" hidden readonly>
                    <input type="text" id="IdTrRapHd_FormDelTc" hidden readonly>
                    <input type="number" id="IdTaskHd_FormDelTc" hidden readonly>


                    <button type="reset" id="BtnReset_DelTc"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelTc">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelTc" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelTc" class="btn bg-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

