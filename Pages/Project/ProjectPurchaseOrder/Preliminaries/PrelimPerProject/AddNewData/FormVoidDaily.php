<div id="Form_VoidDaily" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_VoidDaily"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_VoidDaily" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="NmProject_FormVoidDaily" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormVoidDaily" placeholder="aaaaa">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdTaskHdDetailKalender_FormVoidDaily" class="col-sm col-form-label text-muted">Task ID</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="IdTaskHdDetailKalender_FormVoidDaily" placeholder="aaaaa">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdPrelimTgl_FormVoidDaily" class="col-sm col-form-label text-muted">Prelim ID</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="IdPrelimTgl_FormVoidDaily" placeholder="aaaaa">
                            </div>
                        </div>

                        <div class="row">
                            <label for="TglDocKata_FormVoidDaily" class="col-sm col-form-label text-muted">Date</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="TglDocKata_FormVoidDaily" placeholder="aaaaa">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdVoucherHd_FormVoidDaily" class="col-sm col-form-label text-muted">Voucher No</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="IdVoucherHd_FormVoidDaily" placeholder="aaaaa">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdGlHd_FormVoidDaily" class="col-sm col-form-label text-muted">GL No</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="IdGlHd_FormVoidDaily" placeholder="aaaaa">
                            </div>
                        </div>

                        <br>

                        <div class="form-group row">
                            The impact of this void action
                            <li>Jurnal yang sebelumnya terbentuk akan di balik</li>
                            <li>Nomor voucher yang sebelumnya dipakai akan hangus</li>
                        </div>


                        <input type="text" id="IdProject_FormVoidDaily" hidden readonly>
                        <input type="text" id="IdTaskHdInduk_FormVoidDaily" hidden readonly> <!-- task bawaan yang mau dikerjain -->
                        <input type="text" id="TglDoc_FormVoidDaily" hidden readonly> <!-- tglprelim harian -->
                        <input type="text" id="Tcb_FormVoidDaily" hidden readonly>



                        <button type="reset" id="BtnReset_VoidDaily"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_VoidDaily">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_VoidDaily" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_VoidDaily" class="btn btn-danger btn-xs col-6">void</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>