<div id="Form_DelAll" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelAll"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelAll" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm ">
                                <div class="form-group">
                                    <input type="text" id="NmProject_FormDelAll" class="form-control form-control text-center">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDuluDelAll" value="true" required>
                                            <label class="form-check-label" for="CheckDuluDelAll">
                                                <i class="fa-solid fa-triangle-exclamation text-warning fa-beat"></i> <quote class="text-warning"> Anda akan menghapus semua data dalam tampilan ini. <br> Data akan dihapus permanent dan tidak dapak di restore kembali. <br> Apakah anda yakin akan melanjutkan ?</quote>
                                            </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <input type="number" id="IdProject_FormDelAll" hidden>

                        <button type="reset" id="BtnReset_DelAll"></button>

                        <br>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_DelAll">
                                    <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_DelAll" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_DelAll" class="btn btn-danger btn-xs col-6">Delete ALL</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>