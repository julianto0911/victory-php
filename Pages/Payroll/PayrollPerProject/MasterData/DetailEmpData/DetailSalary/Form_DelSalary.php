<div id="Form_DelSalary" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelSalary"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelSalary" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="form-group row">
                            <div class="col-sm">
                                <input type="text" class="form-control text-center border-warning form-control-sm" id="IdEmployee_FormSalaryDel">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm">
                                <input type="text" class="form-control text-center border-warning form-control-sm" id="NmEmployee_FormSalaryDel">
                            </div>
                        </div>

                        <div class="form-group row">
                            <i class="text-warning">Anda akan menghapus data salary untuk employee diatas.</i>
                        </div>

                    </div>


                    <input type="number" id="IdProject_FormSalaryDel" hidden readonly>

                    <button type="reset" id="BtnReset_DelSalary"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelSalary">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelSalary" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelSalary" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>