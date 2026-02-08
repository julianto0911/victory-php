<div id="Form_VoidSwRtrMatch" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_VoidSwRtrMatch"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_VoidSwRtrMatch" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdAlatReturPayment_FormVoidSwRtrMatch" class="col-sm col-form-label text-muted">Payment ID</label>
                            <div class="col-sm-8">
                                <input type="text" id="IdAlatReturPayment_FormVoidSwRtrMatch" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="row">
                            <label for="IdProjectDefault_FormVoidSwRtrMatch" class="col-sm col-form-label text-muted">Project ID</label>
                            <div class="col-sm-8">
                                <input type="text" id="IdProjectDefault_FormVoidSwRtrMatch" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProjectDefault_FormVoidSwRtrMatch" class="col-sm col-form-label text-muted">Project Name</label>
                            <div class="col-sm-8">
                                <input type="text" id="NmProjectDefault_FormVoidSwRtrMatch" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdSpkSewaHd_FormVoidSwRtrMatch" class="col-sm col-form-label text-muted">SPK No</label>
                            <div class="col-sm-8">
                                <input type="text" id="IdSpkSewaHd_FormVoidSwRtrMatch" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdAlatReturHd_FormVoidSwRtrMatch" class="col-sm col-form-label text-muted">Return No</label>
                            <div class="col-sm-8">
                                <input type="text" id="IdAlatReturHd_FormVoidSwRtrMatch" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row">
                            <label for="InvReturNo_FormVoidSwRtrMatch" class="col-sm col-form-label text-muted">Document No</label>
                            <div class="col-sm-8">
                                <input type="text" id="InvReturNo_FormVoidSwRtrMatch" class="form-control form-control-sm">
                            </div>
                        </div>

                        <input id="IdDivPengirim_FormVoidSwRtrMatch" readonly hidden>
                        <input id="AsalTransaksi_FormVoidSwRtrMatch" readonly hidden>
                        <input id="IdTaskHd_FormVoidSwRtrMatch" readonly hidden>
                    </div>

                    <button type="reset" id="BtnReset_VoidSwRtrMatch"></button>

                    <div class="modal-footer">
                        <div id="Loading_VoidSwRtrMatch">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_VoidSwRtrMatch" class="btn btn-secondary btn-xs col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_VoidSwRtrMatch" class="btn btn-danger btn-xs col-3">Void</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>