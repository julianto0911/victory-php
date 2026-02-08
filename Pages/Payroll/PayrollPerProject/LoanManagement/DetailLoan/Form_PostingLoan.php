<div id="Form_PostingLoan" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-fuchsia">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostingLoan"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostingLoan" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdEmpLoan_FormPostingLoan" class="col-sm col-form-label text-muted text-sm">ID Loan Ledger</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdEmpLoan_FormPostingLoan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProjectDefault_FormPostingLoan" class="col-sm col-form-label text-muted text-sm">Project</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmProjectDefault_FormPostingLoan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdEmployee_FormPostingLoan" class="col-sm col-form-label text-muted text-sm">Employee ID</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdEmployee_FormPostingLoan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmEmployee_FormPostingLoan" class="col-sm col-form-label text-muted text-sm">Employee Name</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmEmployee_FormPostingLoan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="JumlahKasbon_FormPostingLoan" class="col-sm col-form-label text-muted text-sm">Loan Amount</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="JumlahKasbon_FormPostingLoan" onkeyup="kalkulator()" placeholder="Jumlah Pinjaman">
                            </div>
                        </div>

                        <div class="row">
                            <label for="BayarBerapaKali_FormPostingLoan" class="col-sm col-form-label text-muted text-sm">Repayment Installment</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="BayarBerapaKali_FormPostingLoan" onkeyup="kalkulator()" placeholder="Cicilan (kali)">
                            </div>
                        </div>

                        <div class="row">
                            <label for="CicilanPerBulan_FormPostingLoan" class="col-sm col-form-label text-muted text-sm">Monthly Deduction</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="CicilanPerBulan_FormPostingLoan" placeholder="Cicilan Perbulan">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="TujuanKasbon_FormPostingLoan" class="col-sm col-form-label text-muted text-sm">loan Purpose</label>
                            <div class="col-sm-7">
                                <textarea class="form-control form-control-sm" id="TujuanKasbon_FormPostingLoan" placeholder="Tujuan Peminjaman" rows="3"></textarea>
                            </div>
                        </div>

                        <input type="number" id="IdProjectDefault_FormPostingLoan" hidden readonly>
                        <input type="number" id="IdEmpLoanDt_FormPostingLoan" hidden readonly>

                        <button type="reset" id="BtnReset_PostingLoan"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_PostingLoan">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_PostingLoan" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_PostingLoan" class="btn bg-fuchsia btn-xs col-6">Posting</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>