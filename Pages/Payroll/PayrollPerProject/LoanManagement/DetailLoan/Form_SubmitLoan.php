<div id="Form_SubmitLoan" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_SubmitLoan"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_SubmitLoan" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdEmpLoan_FormSubmitLoan" class="col-sm col-form-label text-muted text-sm">ID Loan Ledger</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdEmpLoan_FormSubmitLoan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProjectDefault_FormSubmitLoan" class="col-sm col-form-label text-muted text-sm">Project</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmProjectDefault_FormSubmitLoan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdEmployee_FormSubmitLoan" class="col-sm col-form-label text-muted text-sm">Employee ID</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdEmployee_FormSubmitLoan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmEmployee_FormSubmitLoan" class="col-sm col-form-label text-muted text-sm">Employee Name</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmEmployee_FormSubmitLoan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="JumlahKasbon_FormSubmitLoan" class="col-sm col-form-label text-muted text-sm">Loan Amount</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="JumlahKasbon_FormSubmitLoan" onkeyup="kalkulator()" placeholder="Jumlah Pinjaman">
                            </div>
                        </div>

                        <div class="row">
                            <label for="BayarBerapaKali_FormSubmitLoan" class="col-sm col-form-label text-muted text-sm">Repayment Installment</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="BayarBerapaKali_FormSubmitLoan" onkeyup="kalkulator()" placeholder="Cicilan (kali)">
                            </div>
                        </div>

                        <div class="row">
                            <label for="CicilanPerBulan_FormSubmitLoan" class="col-sm col-form-label text-muted text-sm">Monthly Deduction</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="CicilanPerBulan_FormSubmitLoan" placeholder="Cicilan Perbulan">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="TujuanKasbon_FormSubmitLoan" class="col-sm col-form-label text-muted text-sm">loan Purpose</label>
                            <div class="col-sm-7">
                                <textarea class="form-control form-control-sm" id="TujuanKasbon_FormSubmitLoan" placeholder="Tujuan Peminjaman" rows="3"></textarea>
                            </div>
                        </div>

                        <input type="number" id="IdProjectDefault_FormSubmitLoan" hidden>
                        <input type="number" id="IdEmpLoanDt_FormSubmitLoan" hidden>

                        <button type="reset" id="BtnReset_SubmitLoan"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_SubmitLoan">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_SubmitLoan" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_SubmitLoan" class="btn btn-info btn-xs col-6">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>