<div id="Form_DelSpk" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelSpk"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelSpk" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class = 'small text-muted'>Spk No</label>
                                    <input type="text" class="form-control form-control-sm" id="IdSpkUpahHd_DelForm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class = 'small text-muted'>Mandor</label>
                                    <input type="text" class="form-control form-control-sm" id="NmMandor_DelForm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class = 'small text-muted'>Pekerjaan</label>
                                    <textarea  id="NmPekerjaan_DelForm" rows="2" class="form-control form-control-sm"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu" value="true" required>
                                            <label class="form-check-label" for="CheckDulu">
                                                <i class="fa-solid fa-triangle-exclamation text-danger"></i> <quote class="text-danger"> SPK Upah yang sudah di hapus tidak bisa dikembalikan lagi.</quote>
                                            </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProjectDefaultDelForm" readonly hidden>
                    <input type="number" id="TabWindow_DelForm" readonly hidden>
                    

                    <button type="reset" id="BtnReset_DelSpk"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelSpk" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_DelSpk" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelSpk" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
