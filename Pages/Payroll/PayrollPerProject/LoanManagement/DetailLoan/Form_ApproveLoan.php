<div id="Form_ApproveLoan" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ApproveLoan"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ApproveLoan" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdEmpLoan_FormApproveLoan" class="col-sm col-form-label text-muted text-sm">ID Loan Ledger</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdEmpLoan_FormApproveLoan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProjectDefault_FormApproveLoan" class="col-sm col-form-label text-muted text-sm">Project</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmProjectDefault_FormApproveLoan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdEmployee_FormApproveLoan" class="col-sm col-form-label text-muted text-sm">Employee ID</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdEmployee_FormApproveLoan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmEmployee_FormApproveLoan" class="col-sm col-form-label text-muted text-sm">Employee Name</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmEmployee_FormApproveLoan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="JumlahKasbon_FormApproveLoan" class="col-sm col-form-label text-muted text-sm">Loan Amount</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="JumlahKasbon_FormApproveLoan" onkeyup="kalkulator()" placeholder="Jumlah Pinjaman">
                            </div>
                        </div>

                        <div class="row">
                            <label for="BayarBerapaKali_FormApproveLoan" class="col-sm col-form-label text-muted text-sm">Repayment Installment</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="BayarBerapaKali_FormApproveLoan" onkeyup="kalkulator()" placeholder="Cicilan (kali)">
                            </div>
                        </div>

                        <div class="row">
                            <label for="CicilanPerBulan_FormApproveLoan" class="col-sm col-form-label text-muted text-sm">Monthly Deduction</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="CicilanPerBulan_FormApproveLoan" placeholder="Cicilan Perbulan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="TujuanKasbon_FormApproveLoan" class="col-sm col-form-label text-muted text-sm">loan Purpose</label>
                            <div class="col-sm-7">
                                <textarea class="form-control form-control-sm" id="TujuanKasbon_FormApproveLoan" placeholder="Tujuan Peminjaman" rows="3"></textarea>
                            </div>
                        </div>

                        <input type="number" id="IdProjectDefault_FormApproveLoan" hidden readonly>
                        <input type="number" id="IdEmpLoanDt_FormApproveLoan" hidden readonly>

                        <button type="reset" id="BtnReset_ApproveLoan"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_ApproveLoan">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_ApproveLoan" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_ApproveLoan" class="btn btn-success btn-xs col-6">Approve</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>