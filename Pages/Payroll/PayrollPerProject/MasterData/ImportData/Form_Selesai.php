<div id="Form_Selesai" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_Selesai"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_Selesai" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm ">
                                <div class="form-group">
                                    <input type="text" id="NmProject_FormSelesai" class="form-control form-control text-center">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDuluSelesai" value="true" required>
                                            <label class="form-check-label" for="CheckDuluSelesai">
                                                <i class="fa-solid fa-triangle-exclamation text-warning fa-beat"></i> <quote class="text-warning"> Finalize this process akan membuat data berpindah ke pending section. <br> Jika anda ingin menghapus data pada pending section, hanya bisa dilakukan satu persatu. <br>Apakah anda yakin akan melanjutkan ?</quote>
                                            </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <input type="number" id="IdProject_FormSelesai" hidden readonly>

                        <button type="reset" id="BtnReset_Selesai"></button>

                        <br>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_Selesai">
                                    <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-8 text-right">
                                <button type="button" id="BtnClose_Selesai" class="btn btn-secondary btn-xs col-4" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_Selesai" class="btn btn-success btn-xs col-7">Finalize the process</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>