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
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmProject_FormDelEmp" class="form-control text-center">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="IdEmp_FormDelEmp" class="form-control text-center">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmEmp_FormDelEmp" class="form-control text-center">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu" value="true" required>
                                            <label class="form-check-label" for="CheckDulu">
                                                <i class="fa-solid fa-triangle-exclamation text-warning fa-beat"></i> <quote class="text-warning"> Dengan menghapus data primary anda akan sekaligus menghapus data tax dan data job desc</quote>
                                            </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProject_FormDelEmp" hidden>

                    <button type="reset" id="BtnReset_DelEmp"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelEmp">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelEmp" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelEmp" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>