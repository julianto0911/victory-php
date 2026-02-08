<div id="Form_VoidPayment" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_VoidPayment"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_VoidPayment" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdNcbHd_FormVoidPayment" class="col-sm col-form-label text-muted">Transaction No</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="IdNcbHd_FormVoidPayment">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdNcbPayment_FormVoidPayment" class="col-sm col-form-label text-muted">Payment ID</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="IdNcbPayment_FormVoidPayment">
                            </div>
                        </div>

                        <div class="row">
                            <label for="TotalBayarKata_FormVoidPayment" class="col-sm col-form-label text-muted">Amount</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="TotalBayarKata_FormVoidPayment">
                            </div>
                        </div>

                        <div class="row">
                            <label for="TotalBayarKata_FormVoidPayment" class="col-sm col-form-label text-muted">KPI Score</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" value="-28" readonly>
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col">
                                <textarea class="form-control form-control-sm" placeholder="Alasan Void (Required)" rows="3" id="AlasanVoid_FormVoidPayment" spellcheck="false"></textarea>
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="CheckDulu" value="true" required>
                                    <label class="form-check-label" for="CheckDulu">
                                        <quote class="text-warning"> Dengan void transaksi ini, anda akan membuat jurnal pembalik.</quote>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <input id="TipeTransHd_FormVoidPayment" hidden>
                        <input id="StatusNcbHd_FormVoidPayment" hidden>
                        <input id="CashBank_FormVoidPayment" hidden>
                        <input id="IdCashBankDetail_FormVoidPayment" hidden>
                        <input id="IdMsVoucher_FormVoidPayment" hidden>

                        <button type="reset" id="BtnReset_VoidPayment"></button>

                        <div class="row">
                            <div class="col text-left">
                                <div id="Loading_VoidPayment">
                                    <b class='small'><img src="Image/Tools/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-6 text-right">
                                <button type="button" id="BtnClose_VoidPayment" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_VoidPayment" class="btn btn-danger btn-xs col-6">Void</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>