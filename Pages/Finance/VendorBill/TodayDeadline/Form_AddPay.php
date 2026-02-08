<div id="Form_AddPay" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-purple">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddPay"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddPay" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted"> Payee Name</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="NmSupplier_FormAddPay">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted"> Invoice or Voucher No</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="InvNo_FormAddPay">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted"> Amount to pay</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="TotalInv_FormAddPay">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-4">
                                <label class="text-muted">Payment Date</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="input-group date" id="TglBayar" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglBayar" id="TglBayar_FormAddPay" placeholder="Pilih tanggal" />
                                        <div class="input-group-append" data-target="#TglBayar" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-4">
                                <label class="text-muted">Paid From</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="CashBank_FormSps" required>
                                        <option value="" selected disabled>Pilih</option>
                                        <option value="kas">Kas</option>
                                        <option value="bank">Bank</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <span id="DetailCashBankSps"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCashBankSps" style="display:none" />







                    </div>


                    <input type="text" id="TypeVb_FormAddPay" readonly hidden>
                    <input type="text" id="NoId_FormAddPay" readonly hidden>
                    <input type="text" id="IdPayee_FormAddPay" readonly hidden>
                    <input type="text" id="SchDate_FormAddPay" readonly hidden>
                    <input type="text" id="TypeVoucher_FormAddPay" readonly hidden>

                    <button type="reset" id="BtnReset_AddPay"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddPay">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>


                        <button type="button" id="BtnClose_AddPay" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddPay" class="btn bg-purple btn-xs col-3">Pay Now</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>


<script>
    $('#TglBayar').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>

<!-- Cash Bank -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#CashBank_FormSps').change(function() {

            var CashBank_FormSps = $('#CashBank_FormSps').val();
            var IdProjectDefault_FormSps = $('#IdProjectDefault_FormSps').val();

            $("#loaderIcon-DetailCashBankSps").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/VendorBill/TodayDeadline/DetailCashBankSps.php',
                data: 'CashBank_FormSps=' + CashBank_FormSps + '&IdProjectDefault_FormSps =' + IdProjectDefault_FormSps,

                success: function(data) {
                    $("#DetailCashBankSps").html(data);
                    $("#loaderIcon-DetailCashBankSps").hide();
                }
            });
        });
    });
</script>