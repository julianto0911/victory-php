<div id="Form_DeletePo" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DeletePo"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DeletePo" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">

                                    <input type="text" class="form-control bg-secondary" id='IdPoHd_form_DeletePo' spellcheck="false" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">

                                    <input type="text" class="form-control bg-secondary" id='NmSupplier_form_DeletePo' spellcheck="false" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">

                                    <input type="text" class="form-control bg-secondary" id='GrandTotalPoHd_form_DeletePo' spellcheck="false" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="card bg-danger">
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_form_DeletePo" value="true" required>
                                        <label class="form-check-label" for="CheckDulu_form_DeletePo">
                                            <i class="fa-solid fa-triangle-exclamation"></i> Are sure you want to delete this transaction ?
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number" id='IdProject_form_DeletePo' readonly hidden>
                    <input type="text" id='PakaiRapDefault_form_DeletePo' readonly hidden>

                    <button type="reset" id="BtnReset_DeletePo"></button>

                    <div class="modal-footer">
                        <div id="Loading_DeletePo" class="col-sm-5">
                            <b class='small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_DeletePo" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DeletePo" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>