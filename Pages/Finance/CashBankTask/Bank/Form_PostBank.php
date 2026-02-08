<div id="Form_PostBank" class="modal fade bg-black">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-fuchsia">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostBank"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostBank" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Document No</label>
                                    <input type="text" id="IdTrCashBankHd_FormPostBank" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Tanggal Transaksi</label>
                                    <input type="text" id="TglCashBank_FormPostBank" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Money Flow</label>
                                    <input type="text" id="KeluarMasukKata1_FormPostBank" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Bank Detail</label>
                                    <input type="text" id="BankDetail_FormPostBank" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Referensi Transaksi</label>
                                    <input type="text" id="IdReferensi_FormPostBank" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Referensi Mutasi</label>
                                    <input type="text" id="ReferensiKasBank_FormPostBank" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Keterangan</label>
                                    <textarea type="text" id="KetHd_FormPostBank" class="form-control form-control-sm"> </textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="SwitchDetailBank">
                                        <label class="custom-control-label" for="SwitchDetailBank">View Detail Transaction</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailBank"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailBank" style="display:none" />






                    </div>

                    

                    

                    


                    <input type="number" id="IdMsBank_FormPostBank" hidden>
                    <input type="number" id="IdProject_FormPostBank" hidden> 
                    <input type="text" id="TypeTransaksi_FormPostBank" hidden> 
                    <input type="text" id="IdLawanTransaksi_FormPostBank" hidden> 
                    <input type="text" id="TypeCashBank_FormPostBank" hidden> 
                    

                    <button type="reset" id="BtnReset_PostBank"></button>

                    <div class="modal-footer">
                        <div id="Loading_PostBank">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnSave_RejectBank" class="btn btn-warning btn-sm col-2" value="true">Reject</button>
                        <button type="button" id="BtnClose_PostBank" class="btn btn-secondary btn-sm col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_PostBank" class="btn bg-fuchsia btn-sm col-2" value="true">Posting</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch Mode --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#SwitchDetailBank").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdTrCashBankHd_FormPostBank =  $('#IdTrCashBankHd_FormPostBank').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailBank").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/CashBankTask/Bank/DetailBank.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdTrCashBankHd_FormPostBank=' + IdTrCashBankHd_FormPostBank,
                    success: function(data) {

                        $("#DetailBank").html(data);
                        $("#loaderIcon-DetailBank").hide();
                    }
                });
            });
        });
    </script>
