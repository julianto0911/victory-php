<div id="Form_AddImport" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddImport"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="PesanError_AddImport" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="NmProject_FormAddImport" class="col-sm col-form-label text-muted">Operating unit</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormAddImport">
                            </div>
                        </div>

                        <div class="row">
                            <label for="File_UploadFinger" class="col-sm col-form-label text-muted">Raw file</label>
                            <div class="col-sm-8">
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="File_UploadFinger">
                                        <label class="custom-file-label" for="File_UploadFinger">Upload Excel</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="text" id="IdProject_FormAddImport" readonly hidden>
                    <input type="text" id="LastIdPay_FormAddImport" readonly hidden>
                    <input type="text" id="TabWindow_FormAddImport" readonly hidden>

                    <input type="text" id="Periode_Hd_FormAddImport" readonly hidden>
                    <input type="text" id="TglCutoff_Hd_FormAddImport" readonly hidden>

                    <button type="reset" id="BtnReset_AddImport"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddImport">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddImport" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddImport" class="btn btn-success btn-xs col-3">Upload</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>