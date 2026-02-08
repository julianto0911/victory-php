<div id="FormSetup_DelHd" class="modal fade bg-black">
    <div class="modal-dialog modal-xs">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_FormDelHd"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_FormDelHd" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="NmSetupHd_FormDelHd" class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                Apakah anda yakin akan menghapus data summary pekerjaan ini ?
                            </div>
                        </div>

                        <br>
                        
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_FormDelHd" value="true" required>
                                            <label class="form-check-label" for="CheckDulu_FormDelHd">
                                                <i class="fa-solid fa-triangle-exclamation text-warning"></i> <quote class="text-warning"> Perhatian : Detail pekerjaan yang terhubung dengan summary pekerjaan ini akan terhapus semua. </quote>
                                            </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProject_FormDelHd" hidden>
                    <input type="text" id="IdProjectBqHd_FormDelHd" hidden>
                    <input type="number" id="IdSetupHd_FormDelHd" hidden>

                
                    <button type="reset" id="BtnReset_FormDelHd"></button>

                    <div class="modal-footer">
                        <div id="Loading_FormDelHd">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelHd" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelHd" class="btn btn-danger btn-sm col-3">Ya, Hapus</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
