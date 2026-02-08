<div id="Form_PostPay" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-fuchsia">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostPay"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostPay" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm text-center border-danger" id="NmProjectDefault_FormPostPay">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Pay ID</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="IdPayment_FormPostPay">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Task ID</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="IdTaskHd_FormPostPay"><!-- form -->
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Vendor name</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="NmMandor_FormPostPay">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Po/Wo No</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="IdSpkUpahHd_FormPostPay">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Invoive No</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="InvNo_FormPostPay">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Total Pembayaran</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm text-right" id="TotalTagihan_FormPostPay">
                                </div>
                            </div>
                        </div>

                    </div>


                    <input type="number" id="IdProjectDefault_FormPostPay" readonly hidden>
                    <input type="number" id="IdTaskHdAsal_FormPostPay" readonly hidden> <!-- task -->
                    <input type="number" id="TipePembayaran_FormPostPay" readonly hidden>

                    <input type="text" id="AsalTransaksi_FormPostPay" readonly hidden>
                    <input type="text" id="TelegramNotif_FormPostPay" readonly hidden>

                    <button type="reset" id="BtnReset_PostPay"></button>

                    <div class="modal-footer">
                        <div id="Loading_PostPay">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_PostPay" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_PostPay" class="btn bg-fuchsia btn-sm col-3">Posting</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>