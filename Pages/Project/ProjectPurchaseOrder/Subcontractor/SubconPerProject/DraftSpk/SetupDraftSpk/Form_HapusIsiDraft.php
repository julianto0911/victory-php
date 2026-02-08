<div id="Form_HapusIsiDraft" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_HapusIsiDraft"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_HapusIsiDraft" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label>SPK Draft No</label>
                                    <input type="text" id="IdDraftHd_FormHapusIsiDraft" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-4'>
                                <div class="form-group">
                                    <label>Pekerjaan</label>
                                    <input type="text" id="KdPekerjaanDraftDt_FormHapusIsiDraft" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <input type="text" id="NmPekerjaanDraftDt_FormHapusIsiDraft" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="number" id="IdProjectDefault_FormHapusIsiDraft" hidden readonly>
                    <input type="number" id="IdDraftDt_FormHapusIsiDraft" hidden readonly>
                    <input type="text" id="IdTrRapHd_FormHapusIsiDraft" hidden readonly>
                    <input type="number" id="IdTaskHd_FormHapusIsiDraft" hidden readonly>

                    <input type="text" id="TelegramNotif_FormHapusIsiDraft" hidden readonly>
                    <input type="text" id="NmProject_FormHapusIsiDraft" hidden readonly>


                    <button type="reset" id="BtnReset_HapusIsiDraft"></button>

                    <div class="modal-footer">
                        <div id="Loading_HapusIsiDraft" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_HapusIsiDraft" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_HapusIsiDraft" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
