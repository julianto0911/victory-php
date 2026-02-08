<div id="Form_DelDetail" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelDetail"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelDetail" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Document No</label>
                                    <input type="text" class="form-control" id="IdTrCashBankHd_FormDelDetail">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Peruntukan</label>
                                    <input type="text" class="form-control" id="NmMsCashBank_FormDelDetail">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Nomor Referensi</label>
                                    <input type="text" class="form-control" id="NoRefDt_FormDelDetail">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Amount</label>
                                    <input type="text" class="form-control" id="TotalDt_FormDelDetail">
                                </div>
                            </div>
                        </div>
                    </div>
                    

                    <input type="text" id="IdTrCashBankDt_FormDelDetail" hidden>
                    <input type="text" id="KeluarMasuk_FormDelDetail" hidden>

                    <button type="reset" id="BtnReset_DelDetail"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelDetail">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelDetail" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelDetail" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
