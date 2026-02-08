<div id="Form_DelReturn" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelReturn"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelReturn" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdMvb_FormDelReturn" class="col-sm col-form-label text-muted">Document No</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdMvb_FormDelReturn">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="IdReturBillHd_FormDelReturn" class="col-sm col-form-label text-muted">Return ID</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdReturBillHd_FormDelReturn">
                            </div>
                        </div>

                        <input type="number" id="IdProject_FormDelReturn" hidden readonly>
                        <input type="text" id="TabWindow_FormAddReturn" value="1" hidden readonly>

                        <button type="reset" id="BtnReset_DelReturn"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_DelReturn">
                                    <b class='small'><img src="Image/Tools/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_DelReturn" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_DelReturn" class="btn btn-danger btn-xs col-6">Delete</button>
                            </div>
                        </div>


                    </div>
                </form>
            </div>
        </div>
    </div>
</div>