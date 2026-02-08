<div id="Form_Reopen" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_Reopen"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_Reopen" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="" class="form-control form-control-sm text-center border-danger" value='KPI SCORE : -3 Points' readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="IdNcbHd_FormReopen" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="IdMsVoucher_FormReopen" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <textarea class="form-control form-control-sm" rows="3" placeholder="Alasan Void ( Required )" id="AlasanVoid"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu" value="true" required>
                                        <label class="form-check-label" for="CheckDulu">
                                            <i class="fa-solid fa-triangle-exclamation "></i> Warning !<br>
                                            <li>Dengan menjalankan void ini, maka voucher akan hangus dan sudah tidak dapat dipakai lagi. </li>
                                            <li>User Id anda akan tercatat sebagai pihak yang bertanggungjawab jika terjadi sesuatu dikemudian hari.</li>
                                            <li>Harap setujui pernyataan ini untuk melanjutkan.</li>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>




                        <input type="text" id="StatusNcbHd_Index_FormReopen" readonly hidden>
                        <input type="text" id="CashBank_Index_FormReopen" readonly hidden>
                        <input type="text" id="IdCashBankDetail_FormReopen" readonly hidden>
                        <input type="text" id="TipeTransHd_FormReopen" readonly hidden>

                        <button type="reset" id="BtnReset_Reopen"></button>

                        <br>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_Reopen">
                                    <b class='small'><img src="Image/Tools/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_Reopen" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_Reopen" class="btn btn-danger btn-xs col-6">Proccess</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- dropdown mode IdCashBank -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdCashBankSetting').change(function() {

            var IdCashBankSetting = $('#IdCashBankSetting').val();

            $("#loaderIcon-DetailFundSetting").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/CashBank/Outflow/Setting/DetailFundSetting.php',
                data: 'IdCashBankSetting=' + IdCashBankSetting,
                success: function(data) {

                    $("#DetailFundSetting").html(data);
                    $("#loaderIcon-DetailFundSetting").hide();
                }
            });
        });
    });
</script>