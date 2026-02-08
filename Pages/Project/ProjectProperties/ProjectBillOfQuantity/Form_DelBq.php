<div id="Form_DelBq" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelBq"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelBq" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted">Bill Of Quantity No</label>
                                    <input type="text" id="IdProjectBqHd_FormDel" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted">Project</label>
                                    <input type="text" id="NmProject_FormDel" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_FormDel" value="true" required>
                                            <label class="form-check-label" for="CheckDulu_FormDel">
                                                <i class="fa-solid fa-triangle-exclamation text-warning"></i> <quote class="text-warning"> Dengan delete BQ ini, anda akan menghapus semua isi dari setup</quote>
                                            </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProject_FormDel" hidden> 

                    <button type="reset" id="BtnReset_DelBq"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelBq">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelBq" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelBq" class="btn btn-danger btn-sm col-3">Ya, Hapus</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
