<div id="Form_DelPay" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelPay"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelPay" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">Doc No</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="IdSpkUpahHd_FormDelPay">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">Total Pembayaran</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm text-right" id="TotalTagihan_FormDelPay">
                                </div>
                            </div>
                        </div>

                    </div>


                    <input type="number" id="IdPayment_FormDelPay" readonly hidden>
                    <input type="number" id="IdProjectDefault_FormDelPay" hidden readonly>
                    <input type="number" id="IdTaskHd_FormDelPay" readonly hidden>
                    <input type="text" id="AsalTransaksi_FormDelPay" hidden readonly>
                    <input type="number" id="TipePembayaran_FormDelPay" readonly hidden>
                    <input type="text" id="IdOpnameHd_Finance_FormDelPay" readonly hidden>
                    <input type="text" id="IdMandor_FormDelPay" readonly hidden>


                    <button type="reset" id="BtnReset_DelPay"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelPay">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelPay" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelPay" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>