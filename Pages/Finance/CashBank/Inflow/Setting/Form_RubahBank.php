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
</script>