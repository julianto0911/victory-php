<div id="Form_DelPic" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelPic"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelPic" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <p>Are you sure to delete this photo ?</p>
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProjectDefault_FormDelPic" hidden>
                    <input type="text" id="IdAssetProject_FormDelPic" hidden>
                    <input type="number" id="IdAssetFoto_FormDelPic" hidden>
                    <input type="text" id="Foto_FormDelPic" hidden>

                    <button type="reset" id="BtnReset_DelPic"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelPic">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelPic" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelPic" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
