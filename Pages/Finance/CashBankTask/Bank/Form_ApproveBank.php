<div id="Form_ApproveBank" class="modal fade bg-black">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ApproveBank"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ApproveBank" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Document No</label>
                                    <input type="text" id="IdTrCashBankHd_FormApproveBank" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Tanggal Transaksi</label>
                                    <input type="text" id="TglCashBank_FormApproveBank" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Money Flow</label>
                                    <input type="text" id="KeluarMasukKata1_FormApproveBank" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Bank Detail</label>
                                    <input type="text" id="BankDetail_FormApproveBank" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Referensi Transaksi</label>
                                    <input type="text" id="IdReferensi_FormApproveBank" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Referensi Mutasi</label>
                                    <input type="text" id="ReferensiKasBank_FormApproveBank" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Keterangan</label>
                                    <textarea type="text" id="KetHd_FormApproveBank" class="form-control form-control-sm"> </textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="SwitchDetailBankApprove">
                                        <label class="custom-control-label" for="SwitchDetailBankApprove">View Detail Transaction</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailBankApprove"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailBankApprove" style="display:none" />
                    </div>
                    
                    <input type="number" id="IdMsBank_FormApproveBank" hidden>
                    <input type="number" id="IdProject_FormApproveBank" hidden> 
                    <input type="text" id="TypeTransaksi_FormApproveBank" hidden> 
                    <input type="text" id="IdLawanTransaksi_FormApproveBank" hidden>
                    <input type="text" id="TypeCashBank_FormApproveBank" hidden>
                    <input type="text" id="KeluarMasuk_FormApproveBank" hidden>
                    <input type="text" id="KdCoaDetail_Header_FormApproveBank" hidden>
                    <input type="text" id="TotalCashBank_FormApproveBank" hidden>
                    <input type="text" id="TglCashBankAsli_FormApproveBank" hidden>

  
                    <button type="reset" id="BtnReset_ApproveBank"></button>

                    <div class="modal-footer">
                        <div id="Loading_ApproveBank">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnSave_RejectBank_Approve" class="btn btn-warning btn-sm col-2" value="true">Reject</button>
                        <button type="button" id="BtnClose_ApproveBank" class="btn btn-secondary btn-sm col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ApproveBank" class="btn btn-success btn-sm col-2" value="true">Approve</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch Mode --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#SwitchDetailBankApprove").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdTrCashBankHd_FormApproveBank =  $('#IdTrCashBankHd_FormApproveBank').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailBankApprove").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/CashBankTask/Bank/DetailBankApprove.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdTrCashBankHd_FormApproveBank=' + IdTrCashBankHd_FormApproveBank,
                    success: function(data) {

                        $("#DetailBankApprove").html(data);
                        $("#loaderIcon-DetailBankApprove").hide();
                    }
                });
            });
        });
    </script>
