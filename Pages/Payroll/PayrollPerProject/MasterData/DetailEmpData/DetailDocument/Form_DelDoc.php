<div id="Form_DelDoc" class="modal fade ">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelDoc"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelDoc" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class = 'row'>
                            <div class="col-sm">
                                <input type="text" id="NmMsDoc_FormDelDoc" class="form-control text-center">
                            </div>
                        </div>
                    </div>

                    <input type="text" id="NmEmployee_FormDelDoc" readonly hidden>
                    <input type="text" id="IdEmployee_FormDelDoc" readonly hidden>
                    <input type="number" id="IdProject_FormDelDoc" readonly hidden>
                    <input type="number" id="IdTrUpload_FormDelDoc" readonly hidden>

                    <input type="text" id="FileLokasi_FormDelDoc" readonly hidden>
                    <input type="text" id="NmFile_FormDelDoc" readonly hidden>

                    <button type="reset" id="BtnReset_DelDoc"></button>

                    <br>

                    <div class="row">
                        <div class="col-sm text-left">
                            <div id="Loading_DelDoc">
                                <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                            </div>
                        </div>
                        <div class="col-sm-6 text-right">
                            <button type="button" id="BtnClose_DelDoc" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                            <button type="button" id="BtnSave_DelDoc" class="btn btn-danger btn-xs col-6">Delete</button>
                        </div>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
