<div id="Form_GantiFoto" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_GantiFoto"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_GantiFoto" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="FotoPrelim1New_FormGantiFoto">
                                            <label class="custom-file-label" for="FotoPrelim1New_FormGantiFoto">Upload New Photo</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="reset" id="BtnReset_GantiFoto"></button>

                    <input type="number" id="IdProject_FormSubmitKalender" hidden readonly>
                    <input type="number" id="IdTaskHdInduk_FormSubmitKalender" hidden readonly>
                    <input type="number" id="IdPrelim1Lama_FormSubmitKalender" hidden readonly>
                    <input type="number" id="IdPrelimTgl_FormSubmitKalender" hidden readonly>
                    <input type="text" id="NmPenerima_FormSubmitKalender" hidden readonly>




                    <div class="modal-footer">
                        <div id="Loading_GantiFoto">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_GantiFoto" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_GantiFoto" class="btn btn-success btn-xs col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>