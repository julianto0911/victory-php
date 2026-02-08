<div id="Form_ApprSwRtrMatch" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ApprSwRtrMatch"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ApprSwRtrMatch" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdAlatReturPayment_FormApprSwRtrMatch" class="col-sm col-form-label text-muted">Payment ID</label>
                            <div class="col-sm-8">
                                <input type="text" id="IdAlatReturPayment_FormApprSwRtrMatch" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="row">
                            <label for="IdProjectDefault_FormApprSwRtrMatch" class="col-sm col-form-label text-muted">Project ID</label>
                            <div class="col-sm-8">
                                <input type="text" id="IdProjectDefault_FormApprSwRtrMatch" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProjectDefault_FormApprSwRtrMatch" class="col-sm col-form-label text-muted">Project Name</label>
                            <div class="col-sm-8">
                                <input type="text" id="NmProjectDefault_FormApprSwRtrMatch" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdSpkSewaHd_FormApprSwRtrMatch" class="col-sm col-form-label text-muted">SPK No</label>
                            <div class="col-sm-8">
                                <input type="text" id="IdSpkSewaHd_FormApprSwRtrMatch" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdAlatReturHd_FormApprSwRtrMatch" class="col-sm col-form-label text-muted">Return No</label>
                            <div class="col-sm-8">
                                <input type="text" id="IdAlatReturHd_FormApprSwRtrMatch" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row">
                            <label for="InvReturNo_FormApprSwRtrMatch" class="col-sm col-form-label text-muted">Document No</label>
                            <div class="col-sm-8">
                                <input type="text" id="InvReturNo_FormApprSwRtrMatch" class="form-control form-control-sm">
                            </div>
                        </div>

                        <input id="IdDivPengirim_FormApprSwRtrMatch" readonly hidden>
                        <input id="AsalTransaksi_FormApprSwRtrMatch" readonly hidden>
                        <input id="IdTaskHd_FormApprSwRtrMatch" readonly hidden>
                    </div>

                    <button type="reset" id="BtnReset_ApprSwRtrMatch"></button>

                    <div class="modal-footer">
                        <div id="Loading_ApprSwRtrMatch">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_ApprSwRtrMatch" class="btn btn-secondary btn-xs col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ApprSwRtrMatch" class="btn btn-success btn-xs col-3">Approve</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>