<div id="Form_DelAllDetail" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelAllDetail"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelAllDetail" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="NmProjectDefault_FormDelAllDetail" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmProjectDefault_FormDelAllDetail">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdHd_FormDelAllDetail" class="col-sm col-form-label text-muted">Adjustment ID</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdHd_FormDelAllDetail">
                            </div>
                        </div>

                        <div class="row mb-2">
                            <label for="NmKat_FormDelAllDetail" class="col-sm col-form-label text-muted">Category</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmKat_FormDelAllDetail">
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col-sm text-warning">
                                <i class="fa-solid fa-triangle-exclamation"></i> By deleting this data, you will also delete all details associated with this category
                            </div>
                        </div>

                        <input type="number" id="IdProjectDefault_FormDelAllDetail" readonly hidden>
                        <input type="text" id="AsalBack_FormDelAllDetail" readonly hidden>
                        <input type="text" id="IdKatHd_FormDelAllDetail" readonly hidden>

                        <button type="reset" id="BtnReset_DelAllDetail"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_DelAllDetail">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_DelAllDetail" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_DelAllDetail" class="btn btn-danger btn-xs col-6">Delete</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>