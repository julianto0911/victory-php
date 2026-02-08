<div id="Form_SubmitKalender" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_SubmitKalender"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_SubmitKalender" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="number" id="IdPrelimTgl_FormSubmitKalender" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmProject_FormSubmitKalender" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="TglDocTampil_FormSubmitKalender" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_FormSubmitKalender" value="true" required>
                                        <label class="form-check-label" for="CheckDulu_FormSubmitKalender">
                                            <i class="fa-solid fa-triangle-exclamation fa-beat text-warning"></i>
                                            <quote class=""> Anda akan mengirim task ke PM setelah anda submit.</quote>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <input type="text" id="TglDoc_FormSubmitKalender" hidden readonly>
                    <input type="text" id="IdProject_FormSubmitKalender" hidden readonly>
                    <input type="number" id="IdTaskHdInduk_FormSubmitKalender" hidden readonly>

                    <button type="reset" id="BtnReset_SubmitKalender"></button>

                    <div class="modal-footer">
                        <div id="Loading_SubmitKalender">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_SubmitKalender" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_SubmitKalender" class="btn btn-success btn-xs col-3">Submit</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>