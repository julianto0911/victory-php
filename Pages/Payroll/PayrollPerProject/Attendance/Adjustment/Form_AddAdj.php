<div id="Form_AddAdj" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddAdj"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddAdj" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="NmProject_FormAddAdj" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormAddAdj">
                            </div>
                        </div>

                        <div class="row">
                            <label for="TglHariIniKata_FormAddAdj" class="col-sm col-form-label text-muted">Date</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="TglHariIniKata_FormAddAdj">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="TipeAdj_FormAddAdj" class="col-sm col-form-label text-muted">Adjustment Type</label>
                            <div class="col-sm-7">
                                <select class="form-control form-control-sm" id="TipeAdj_FormAddAdj">
                                    <option value="">Required</option>
                                    <option value="A">Hujan</option>
                                </select>
                            </div>
                        </div>

                        <input type="number" id="IdProject_FormAddAdj" hidden readonly>
                        <input type="text" id="TglHariIni_FormAddAdj" hidden readonly>

                        <button type="reset" id="BtnReset_AddAdj"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_AddAdj">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_AddAdj" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_AddAdj" class="btn btn-info btn-xs col-6">Save</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>