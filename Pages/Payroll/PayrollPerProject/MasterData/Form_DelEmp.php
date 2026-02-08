<!-- good-->
<div id="Form_DelEmp" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelEmp"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelEmp" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="aaaaa" class="col-sm col-form-label text-muted">Draft ID</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="IdEmployeeFormDel">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="aaaaa" class="col-sm col-form-label text-muted">Name</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="NmEmployeeFormDel">
                            </div>
                        </div>


                        <input type="number" id="IdProjectDefaultFormDel" hidden readonly>
                        <button type="reset" id="BtnReset_DelEmp"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_DelEmp">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_DelEmp" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_DelEmp" class="btn btn-danger btn-xs col-6">Delete</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>