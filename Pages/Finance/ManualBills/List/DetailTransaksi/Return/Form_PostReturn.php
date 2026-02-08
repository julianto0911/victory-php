<div id="Form_PostReturn" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-fuchsia">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostReturn"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostReturn" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdMvb_FormPostReturn" class="col-sm col-form-label text-muted">Document No</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdMvb_FormPostReturn">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="IdReturBillHd_FormPostReturn" class="col-sm col-form-label text-muted">Return ID</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdReturBillHd_FormPostReturn">
                            </div>
                        </div>

                        <input type="number" id="IdProject_FormPostReturn" hidden readonly>
                        <input type="text" id="TabWindow_FormAddReturn" value="1" hidden readonly>
                        <input type="text" id="LanjutFp_FormPostReturn" readonly hidden>
                        <input type="number" id="IdTaxHd_FormPostReturn" readonly hidden>
                        <input type="number" id="IdPpn_FormPostReturn" readonly hidden>
                        <input type="number" id="IdPph_FormPostReturn" readonly hidden>
                        <input type="text" id="InvNo_FormPostReturn" readonly hidden>
                        <input type="text" id="LanjutPph_FormPostReturn" readonly hidden>
                        <input type="text" id="IdPphHd_FormPostReturn" readonly hidden>
                        <input type="text" id="IdSupplier_FormPostReturn" readonly hidden>
                        <input type="text" id="KdCoaDetailReturDba_FormPostReturn" readonly hidden>

                        <button type="reset" id="BtnReset_PostReturn"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_PostReturn">
                                    <b class='small'><img src="Image/Tools/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_PostReturn" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_PostReturn" class="btn bg-fuchsia btn-xs col-6">Posting</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>