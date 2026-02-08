<div id="Form_EditFoto" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditFoto"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditFoto" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted">Dibayarkan Kepada</label>
                                    <input type="text" id="NmPenerima_FormEditFoto" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="FotoBaru_FormEditFoto">
                                            <label class="custom-file-label" for="FotoBaru_FormEditFoto">Upload New Foto</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdPrelim1_FormEditFoto" hidden readonly>
                    <input type="text" id="TglDoc_FormEditFoto" hidden readonly>
                    <input type="number" id="IdProject_FormEditFoto" hidden readonly>
                    <input type="number" id="IdPrelimTgl_FormEditFoto" hidden readonly>
                    <input type="text" id="FotoPrelim1_FormEditFoto" hidden readonly>



                    <button type="reset" id="BtnReset_EditFoto"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditFoto">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditFoto" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditFoto" class="btn btn-warning btn-xs col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>