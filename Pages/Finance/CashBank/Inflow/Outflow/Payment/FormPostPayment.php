<div id="Form_PostPayment" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-fuchsia">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostPayment"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostPayment" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdNcbHd_FormAdd" class="col-sm-4 col-form-label text-muted">Payment ID</label>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="IdNcbPayment_FormPost">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                Are you sure you want to post this payment ?
                            </div>
                        </div>

                        <input type="text" id="IdNcbHd_FormPost" hidden readonly>

                        <input type="text" id="StatusNcbHd_Index_FormPost" hidden readonly>
                        <input type="text" id="CashBank_Index_FormPost" hidden readonly>
                        <input type="text" id="IdCashBankDetail_FormPost" hidden readonly>
                        <input type="text" id="IdMsVoucher_FormPost" hidden readonly>
                        <input type="text" id="TglBayar_FormPost" hidden readonly>
                        <input type="text" id="KdCoaSumberDana_Index_FormPost" hidden readonly>

                        <input type="text" id="TipeTransHd_FormPost" hidden readonly>
                        <input type="text" id="FotoBukti_FormPost" hidden readonly>

                        <input type="text" id="TotalNcbHd_FormPost" readonly hidden>
                        <input type="text" id="BiayaBank_FormPost" hidden readonly>
                        <input type="text" id="TypeKurs_FormPost" readonly hidden>
                        <input type="text" id="NilaiKurs_FormPost" readonly hidden>
                        <input type="text" id="TypePembulatan_FormPost" readonly hidden>
                        <input type="text" id="NilaiPembulatan_FormPost" readonly hidden>
                        <input type="text" id="TotalBayar_FormPost" readonly hidden>



                        <button type="reset" id="BtnReset_PostPayment"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_PostPayment">
                                    <b class='small'><img src="Image/Tools/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_PostPayment" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_PostPayment" class="btn bg-fuchsia btn-xs col-6">Posting</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>