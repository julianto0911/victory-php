<div id="Form_ApprovePay" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ApprovePay"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ApprovePay" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm text-center border-danger" id="NmProjectDefault_FormApprovePay">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Pay ID</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="IdPayment_FormApprovePay">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Task ID</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="IdTaskHd_FormApprovePay"> <!-- from form -->
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Vendor name</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="NmMandor_FormApprovePay">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Po/Wo No</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="IdSpkUpahHd_FormApprovePay">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Invoive No</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="InvNo_FormApprovePay">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Total Pembayaran</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm text-right" id="TotalTagihan_FormApprovePay">
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="number" id="IdProjectDefault_FormApprovePay" readonly hidden>
                    <input type="number" id="IdTaskHdAsal_FormApprovePay" readonly hidden> <!-- task -->
                    <input type="text" id="IdMandor_FormApprovePay" readonly hidden>

                    <input type="text" id="TelegramNotif_FormApprovePay" readonly hidden>

                    <input type="text" id="AsalTransaksi_FormApprovePay" readonly hidden>

                    <input type="number" id="TipePembayaran_FormApprovePay" readonly hidden>

                    <input type="text" id="PpnTagihan_FormApprovePay" readonly hidden>
                    <input type="text" id="InvDate_FormApprovePay" readonly hidden>
                    <input type="text" id="DppTagihan_FormApprovePay" readonly hidden>

                    <input type="text" id="PphTagihan_FormApprovePay" readonly hidden>
                    <input type="text" id="Misc_FormApprovePay" readonly hidden>

                    <button type="reset" id="BtnReset_ApprovePay"></button>

                    <div class="modal-footer">
                        <div id="Loading_ApprovePay">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnSaveReject_ApprovePay" class="btn btn-danger btn-xs col-2">Reject</button>
                        <button type="button" id="BtnClose_ApprovePay" class="btn btn-secondary btn-xs col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ApprovePay" class="btn btn-success btn-xs col-2">Approve</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>