<div id="Form_DelPayment" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelPayment"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelPayment" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdNcbHd_FormAdd" class="col-sm-4 col-form-label text-muted">Payment ID</label>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="IdNcbPayment_FormDel">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                Are you sure you want to delete this payment ?
                            </div>
                        </div>

                        <input type="text" id="IdNcbHd_FormDel" hidden readonly>
                        <input type="text" id="TotalNcbHd_FormDel" hidden readonly>
                        <input type="text" id="StatusNcbHd_Index_FormDel" hidden readonly>
                        <input type="text" id="CashBank_Index_FormDel" hidden readonly>
                        <input type="text" id="IdCashBankDetail_FormDel" hidden readonly>
                        <input type="text" id="TipeTransHd_FormDel" hidden readonly>
                        <input type="text" id="FotoBukti_FormDel" hidden readonly>

                        <button type="reset" id="BtnReset_DelPayment"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_DelPayment">
                                    <b class='small'><img src="Image/Tools/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_DelPayment" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_DelPayment" class="btn btn-danger btn-xs col-6">Delete</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>