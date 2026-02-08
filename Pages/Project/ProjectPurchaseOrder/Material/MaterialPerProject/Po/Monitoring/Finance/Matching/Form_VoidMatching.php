<div id="Form_VoidMatching" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_VoidMatching"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_VoidMatching" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-6'>
                                <label class="text-muted">Pay ID</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="IdPayment_FormVoidMatching">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-6'>
                                <label class="text-muted">PO</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="IdPoHd_FormVoidMatching">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-6'>
                                <label class="text-muted">Vendor</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="NmSupplier_FormVoidMatching">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-6'>
                                <label class="text-muted">Project</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="NmProject_FormVoidMatching">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-6'>
                                <label class="text-muted">Commercial Inv</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="InvNo_FormVoidMatching">
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="number" id="IdProjectDefault_FormVoidMatching" readonly hidden>
                    <input type="number" id="IdTaskHd_FormVoidMatching" readonly hidden>


                    <button type="reset" id="BtnReset_VoidMatching"></button>

                    <div class="modal-footer">
                        <div id="Loading_VoidMatching">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_VoidMatching" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_VoidMatching" class="btn btn-danger btn-xs col-3">Void Now</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>