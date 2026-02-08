<div id="Form_FinalRekor" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_FinalRekor"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_FinalRekor" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdTrRekonHdFinal_FinalRekor" class="col-sm col-form-label text-muted text-sm">Transaction No</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control form-control-sm" id="IdTrRekonHdFinal_FinalRekor">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="SaldoAwal_Final_FinalRekor" class="col-sm col-form-label text-muted text-sm">Opening Balance</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control form-control-sm text-right" id="SaldoAwal_Final_FinalRekor">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="SaldoMove_Final_FinalRekor" class="col-sm col-form-label text-muted text-sm">Movements</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control form-control-sm  text-right" id="SaldoMove_Final_FinalRekor">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="SaldoAkhir_Final_FinalRekor" class="col-sm col-form-label text-muted text-sm">Closing Balance</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control form-control-sm  text-right" id="SaldoAkhir_Final_FinalRekor">
                            </div>
                        </div>


                        <input type="number" id="JumlahNyangkut_GL_FinalRekor" readonly hidden>
                        <input type="number" id="JumlahNyangkut_Stat_FinalRekor" readonly hidden>

                        <button type="reset" id="BtnReset_FinalRekor"></button>


                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_FinalRekor">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_FinalRekor" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_FinalRekor" class="btn btn-success btn-xs col-6">Finalize</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>