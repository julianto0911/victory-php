<div id="Form_DelKomHarga" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelKomHarga"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelKomHarga" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="IdBarang_FormDelKom" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmsupplierKom_FormDelKom" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="HargaSatKom_FormDelKom" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                Are you sure want to delete this data ?
                            </div>
                        </div>
                    </div>

                    <input type="text" id="IdKomparasiView_FormDelKom" hidden readonly>
                    <input type="text" id="IdProjectKomparasi_FormDelKom" hidden readonly>
                    <input type="text" id="PakaiRapDefault_FormDelKom" hidden readonly>
                    <input type="text" id="IdPoReqDtKomp_FormKomparasi" hidden readonly>

                    <button type="reset" id="BtnReset_DelKomHarga"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelKomHarga">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelKomHarga" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelKomHarga" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>