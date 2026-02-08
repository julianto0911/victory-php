<div id="Form_AddDefaultSplit" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddDefaultSplit"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddDefaultSplit" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdProject_FormAddDefaultSplit" class="col-sm-4 col-form-label">ID Project</label>
                            <div class="col-sm">
                                <input type="number" class="form-control form-control-sm" id="IdProject_FormAddDefaultSplit">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProject_FormAddDefaultSplit" class="col-sm-4 col-form-label">Project</label>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormAddDefaultSplit">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdEmp_FormAddDefaultSplit" class="col-sm-4 col-form-label">Employee ID</label>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="IdEmp_FormAddDefaultSplit">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmTax_FormAddDefaultSplit" class="col-sm-4 col-form-label">Employee Name</label>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="NmTax_FormAddDefaultSplit" placeholder="employee name">
                            </div>
                        </div>

                        <div class="row">
                            <label for="RasioDummy_FormAddDefaultSplit" class="col-sm-4 col-form-label">Rasio</label>
                            <div class="col-sm">
                                <input type="number" class="form-control form-control-sm" id="RasioDummy_FormAddDefaultSplit" placeholder="Persen" min="1" max="100" oninput="this.value = Math.min(Math.max(this.value, 1), 100);">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KetEmpDt_FormAddDefaultSplit" class="col-sm-4 col-form-label">Note</label>
                            <div class="col-sm">
                                <textarea class="form-control form-control-sm" placeholder="Optional" id="KetEmpDt_FormAddDefaultSplit"></textarea>
                            </div>
                        </div>
                    </div>

                    <button type="reset" id="BtnReset_AddDefaultSplit"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddDefaultSplit">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddDefaultSplit" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddDefaultSplit" class="btn btn-primary btn-xs col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>