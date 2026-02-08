<div id="Form_AddDraft" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddDraft"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddDraft" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm ">
                                <div class="form-group">
                                    <input type="text" id="NmProject_FormDraft" class="form-control text-center border-success">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="FileDraft"  required accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" >
                                        <label class="custom-file-label text-muted" for="file">excel .xlxs required</label>
                                    </div>
                                    
                                    <div class="input-group-append">
                                        <span class="input-group-text">Upload</span>
                                    </div>
                                </div>
                             </div>
                        </div>
                    
                        <input type="number" id="IdProject_FormDraft" hidden>
                        <button type="reset" id="BtnReset_AddDraft"></button>

                        <br><br>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_AddDraft">
                                    <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_AddDraft" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_AddDraft" class="btn btn-info btn-xs col-5">Import Now</button>
                            </div>
                        </div>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
