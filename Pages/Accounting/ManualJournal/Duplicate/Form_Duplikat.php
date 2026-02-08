<div id="Form_Duplikat" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_Duplikat"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_Duplikat" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                Are you sure you want to make a copy of this journal?
                            </div>
                        </div>

                        <input type="number" id="TabWindow_FormDuplikat" readonly hidden>
                        <input type="text" id="IdGlHdLama_FormDuplikat" readonly hidden>
                        <input type="text" id="KetGlHdLama_FormDuplikat" readonly hidden>
                        <input type="text" id="NoRefLama_FormDuplikat" readonly hidden>

                        <button type="reset" id="BtnReset_Duplikat"></button>

                        <br>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_Duplikat">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_Duplikat" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_Duplikat" class="btn btn-info btn-xs col-6">Create</button>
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