<div id="Form_DelAllSch" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelAllSch"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelAllSch" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Project</label>
                                    <input class="form-control form-control-sm" id="NmProject_FormDelAll">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Schedule No</label>
                                    <input class="form-control form-control-sm" id="IdSchHd_FormDelAll">
                                </div>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_DelAllSch" value="true" required>
                                            <label class="form-check-label" for="CheckDulu_DelAllSch">
                                                <i class="fa-solid fa-triangle-exclamation text-warning"></i> 
                                                    <quote class="text-warning"> PERHATIAN ! <br>
                                                        Transaksi ini akan menghapus semua data pada schedule table ini !
                                                    </quote>
                                            </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="text" id="IdProject_FormDelAll" hidden>


                    <button type="reset" id="BtnReset_DelAllSch"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelAllSch">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelAllSch" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelAllSch" class="btn btn-danger btn-sm col-3">Del All</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>


