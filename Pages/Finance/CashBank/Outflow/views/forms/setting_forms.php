<div id="Form_RubahBank" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_RubahBank"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_RubahBank" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="IdNcbHd_FormRubahBank" class="form-control form-control-sm text-center">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="IdCashBankSetting" required>
                                        <option value="" selected disabled>Choose One</option>
                                        <option value="cash">Cash</option>
                                        <option value="bank">Bank</option>
                                    </select>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-sm">
                                <span id="DetailFundSetting"></span>
                                <img src="Image/Tools/loader.gif" height='30px' width='60px' id="loaderIcon-DetailFundSetting" style="display:none" />
                            </div>
                        </div>





                        <input type="text" id="StatusNcbHd_Index_FormRubahBank" readonly hidden>
                        <input type="text" id="CashBank_Index_FormRubahBank" readonly hidden>
                        <input type="text" id="IdCashBankDetail_FormRubahBank" readonly hidden>
                        <input type="text" id="TipeTransHd_FormRubahBank" readonly hidden>

                        <button type="reset" id="BtnReset_RubahBank"></button>

                        <br>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_RubahBank">
                                    <b class='small'><img src="Image/Tools/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_RubahBank" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_RubahBank" class="btn btn-danger btn-xs col-6">Proccess</button>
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
</script><div id="Form_Reopen" class="modal fade">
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

                        <div class="row form-group">
                            <div class="col">
                                <i class="fa-solid fa-triangle-exclamation "></i> Warning !<br>
                                <li>Dengan menjalankan void ini, maka voucher akan hangus dan sudah tidak dapat dipakai lagi. </li>
                                <li>User Id anda akan tercatat sebagai pihak yang bertanggungjawab jika terjadi sesuatu dikemudian hari.</li>
                                <li>Harap setujui pernyataan ini untuk melanjutkan.</li>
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
</script><div id="Form_ReopenComplete" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ReopenComplete"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ReopenComplete" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="col-sm-7 text-warning">
                                <i class="fa-solid fa-skull-crossbones"></i> KPI score will apply to this transaction
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="InputByDba_FormReopenComplete" class="col-sm col-form-label text-muted text-sm">Transaction Inputed By</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm bg-secondary" id="InputByDba_FormReopenComplete">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="PostByDba_FormReopenComplete" class="col-sm col-form-label text-muted text-sm">Transaction Posted By</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm bg-secondary" id="PostByDba_FormReopenComplete">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KpiScore_FormVoidMvb" class="col-sm col-form-label text-muted text-sm">KPI Score (Point)</label>
                            <div class="col-sm-7">
                                <input type="number" class="form-control form-control-sm bg-secondary" id="KpiScore_FormVoidMvb" value="3" readonly>
                            </div>
                        </div>

                        <hr style="border: 0.5px solid;" class="text-warning">

                        <div class="form-group row">
                            <label for="IdNcbHd_FormReopenComplete" class="col-sm col-form-label text-muted text-sm">Transaction No</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdNcbHd_FormReopenComplete">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="AlasanVoid" class="col-sm col-form-label text-muted text-sm">Alasan</label>
                            <div class="col-sm-7">
                                <textarea class="form-control form-control-sm" rows="2" placeholder="Alasan Void ( Required )" id="AlasanVoid_FormReopenComplete"></textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="Pilihan" class="col-sm col-form-label text-muted text-sm">What is your problem ? </label>
                            <div class="col-sm-7">
                                <select name="Pilihan" id="Pilihan" class="form-control form-control-sm">
                                    <option value="" disabled selected> Choose One </option>
                                    <option value="1"> Ingin mengganti source of fund</option>
                                    <option value="2"> Others</option>
                                </select>
                            </div>
                        </div>

                        <span id="DetailPilihan"></span>
                        <img src="Image/Tools/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPilihan" style="display:none" />

                        <input type="text" id="StatusNcbHd_Index_FormReopenComplete" readonly hidden>
                        <input type="text" id="TipeTransHd_FormReopenComplete" readonly hidden>
                        <input type="text" id="IdMsVoucher_FormReopenComplete" readonly hidden>



                        <button type="reset" id="BtnReset_ReopenComplete"></button>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- dropdown mode -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#Pilihan').change(function() {

            var Pilihan = $('#Pilihan').val();
            var IdNcbHd = $('#IdNcbHd_FormReopenComplete').val();

            $("#loaderIcon-DetailPilihan").show();

            $.ajax({
                cache: false,
                type: 'POST',
                url: 'Pages/Finance/CashBank/Outflow/Setting/DetailPilihan.php',
                data: 'Pilihan=' + Pilihan + '&IdNcbHd=' + IdNcbHd,
                success: function(data) {
                    $("#DetailPilihan").html(data);
                    $("#loaderIcon-DetailPilihan").hide();
                }
            });
        });
    });
</script>