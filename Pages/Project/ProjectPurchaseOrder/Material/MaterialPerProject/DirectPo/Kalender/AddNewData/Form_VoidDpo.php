<div id="Form_VoidDpo" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_VoidDpo"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_VoidDpo" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdPrelimTgl_FormVoidDpo" class="col-sm col-form-label text-muted">ID</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="IdPrelimTgl_FormVoidDpo">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProject_FormVoidDpo" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormVoidDpo">
                            </div>
                        </div>

                        <div class="row">
                            <label for="TglDocTampil_FormVoidDpo" class="col-sm col-form-label text-muted">PO Date</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="TglDocTampil_FormVoidDpo">
                            </div>
                        </div>

                        <div class="row">
                            <label for="KpiScore_FormVoidDpo" class="col-sm col-form-label text-muted">KPI Score</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="KpiScore_FormVoidDpo" value="-4" readonly>
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col">
                                <textarea class="form-control form-control-sm" rows="3" placeholder="Alasan (Required)" id="AlasanVoid_FormVoidDpo"></textarea>
                            </div>
                        </div>


                        <input type="text" id="TglDoc_FormVoidDpo" readonly hidden>
                        <input type="text" id="IdProject_FormVoidDpo" readonly hidden>

                        <button type="reset" id="BtnReset_VoidDpo"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_VoidDpo">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_VoidDpo" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_VoidDpo" class="btn btn-danger btn-xs col-6">Void</button>
                            </div>
                        </div>

                    </div>
                </form>

            </div>

        </div>
    </div>
</div>