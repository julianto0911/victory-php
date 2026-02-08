<div id="Form_DelSetupDt" class="modal fade bg-black">
    <div class="modal-dialog modal-xs">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelSetupDt"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelSetupDt" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                Apakah anda yakin akan menghapus data pekerjaan detail ini ?
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdSetupDt_FormDelSetupDt" hidden>
                    <input type="text" id="NmSetupDt_FormDelSetupDt" hidden>
                    <input type="number" id="IdProject_FormDelSetupDt" hidden>
                    <input type="text" id="IdProjectBqHd_FormDelSetupDt" hidden>
                    <input type="number" id="IdSetupHd_del_FormAddDt" hidden>
                    
   

                    <button type="reset" id="BtnReset_DelSetupDt"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelSetupDt">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelSetupDt" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelSetupDt" class="btn btn-danger btn-sm col-3">Ya, Hapus</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
