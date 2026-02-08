<div id="Form_DelSwRtrMatch" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelSwRtrMatch"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelSwRtrMatch" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdAlatReturPayment_FormDelSwRtrMatch" class="col-sm col-form-label text-muted">Payment ID</label>
                            <div class="col-sm-8">
                                <input type="text" id="IdAlatReturPayment_FormDelSwRtrMatch" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="row">
                            <label for="IdProjectDefault_FormDelSwRtrMatch" class="col-sm col-form-label text-muted">Project ID</label>
                            <div class="col-sm-8">
                                <input type="text" id="IdProjectDefault_FormDelSwRtrMatch" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProjectDefault_FormDelSwRtrMatch" class="col-sm col-form-label text-muted">Project Name</label>
                            <div class="col-sm-8">
                                <input type="text" id="NmProjectDefault_FormDelSwRtrMatch" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdSpkSewaHd_FormDelSwRtrMatch" class="col-sm col-form-label text-muted">SPK No</label>
                            <div class="col-sm-8">
                                <input type="text" id="IdSpkSewaHd_FormDelSwRtrMatch" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdAlatReturHd_FormDelSwRtrMatch" class="col-sm col-form-label text-muted">Return No</label>
                            <div class="col-sm-8">
                                <input type="text" id="IdAlatReturHd_FormDelSwRtrMatch" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row">
                            <label for="InvReturNo_FormDelSwRtrMatch" class="col-sm col-form-label text-muted">Document No</label>
                            <div class="col-sm-8">
                                <input type="text" id="InvReturNo_FormDelSwRtrMatch" class="form-control form-control-sm">
                            </div>
                        </div>

                        <input id="IdDivPengirim_FormDelSwRtrMatch" hidden readonly>
                        <input id="AsalTransaksi_FormDelSwRtrMatch" hidden readonly>
                        <input id="IdTaskHd_FormDelSwRtrMatch" hidden readonly>
                    </div>

                    <button type="reset" id="BtnReset_DelSwRtrMatch"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelSwRtrMatch">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelSwRtrMatch" class="btn btn-secondary btn-xs col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelSwRtrMatch" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>