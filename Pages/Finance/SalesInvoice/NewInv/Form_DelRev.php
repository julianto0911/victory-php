<div id="Form_DelRev" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelRev"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelRev" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="form-group row">
                            <label for="IdInvHd_FormDelRev" class="col-sm col-form-label text-muted">Invoice No</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="IdInvHd_FormDelRev">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="RevKeBawah_FormDelRev" class="col-sm col-form-label text-muted">Revision </label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="RevKeBawah_FormDelRev">
                            </div>
                        </div>


                        <input type="text" id="AsalTransaksi_FormDelRev" readonly hidden>
                        <input type="number" id="IdInvHdRev_FormDelRev" readonly hidden>

                        <button type="reset" id="BtnReset_DelRev"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_DelRev">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_DelRev" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_DelRev" class="btn btn-danger btn-xs col-4">Delete</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>