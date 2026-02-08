<div id="Form_UnsubmitLoan" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_UnsubmitLoan"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_UnsubmitLoan" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdEmpLoan_FormUnsubmitLoan" class="col-sm col-form-label text-muted text-sm">ID Loan Ledger</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdEmpLoan_FormUnsubmitLoan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProjectDefault_FormUnsubmitLoan" class="col-sm col-form-label text-muted text-sm">Project</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmProjectDefault_FormUnsubmitLoan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdEmployee_FormUnsubmitLoan" class="col-sm col-form-label text-muted text-sm">Employee ID</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdEmployee_FormUnsubmitLoan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmEmployee_FormUnsubmitLoan" class="col-sm col-form-label text-muted text-sm">Employee Name</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmEmployee_FormUnsubmitLoan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="JumlahKasbon_FormUnsubmitLoan" class="col-sm col-form-label text-muted text-sm">Loan Amount</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="JumlahKasbon_FormUnsubmitLoan" onkeyup="kalkulator()" placeholder="Jumlah Pinjaman">
                            </div>
                        </div>

                        <div class="row">
                            <label for="BayarBerapaKali_FormUnsubmitLoan" class="col-sm col-form-label text-muted text-sm">Repayment Installment</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="BayarBerapaKali_FormUnsubmitLoan" onkeyup="kalkulator()" placeholder="Cicilan (kali)">
                            </div>
                        </div>

                        <div class="row">
                            <label for="CicilanPerBulan_FormUnsubmitLoan" class="col-sm col-form-label text-muted text-sm">Monthly Deduction</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="CicilanPerBulan_FormUnsubmitLoan" placeholder="Cicilan Perbulan">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="TujuanKasbon_FormUnsubmitLoan" class="col-sm col-form-label text-muted text-sm">loan Purpose</label>
                            <div class="col-sm-7">
                                <textarea class="form-control form-control-sm" id="TujuanKasbon_FormUnsubmitLoan" placeholder="Tujuan Peminjaman" rows="3"></textarea>
                            </div>
                        </div>

                        <input type="number" id="IdProjectDefault_FormUnsubmitLoan" hidden>
                        <input type="number" id="IdEmpLoanDt_FormUnsubmitLoan" hidden>

                        <button type="reset" id="BtnReset_UnsubmitLoan"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_UnsubmitLoan">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_UnsubmitLoan" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_UnsubmitLoan" class="btn btn-info btn-xs col-6">Unsubmit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>