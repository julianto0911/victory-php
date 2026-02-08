<div id="Form_AddVoucher" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddVoucher"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddVoucher" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="TypePayee" required>
                                        <option value="" selected disabled>Select Payee Type</option>
                                        <option value="1">External</option>
                                        <option value="2">Internal</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="input-group date" id="DueDateVoucherHd" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#DueDateVoucherHd" id="DueDateVoucherHd_FormAdd" placeholder="Payment Schedule For This Voucher" />
                                        <div class="input-group-append" data-target="#DueDateVoucherHd" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <span id="DetailTypePayee"></span>
                                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailTypePayee" style="display:none" />
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class='col-sm'>
                                <span id="DetailVoucher"></span>
                                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailVoucher" style="display:none" />
                            </div>
                        </div>
                    </div>


                    <button type="reset" id="BtnReset_AddVoucher"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddVoucher">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddVoucher" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddVoucher" class="btn btn-warning btn-xs col-3">Create Now</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>



<script>
    $('#DueDateVoucherHd').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>

<!-- detail payee -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#TypePayee').change(function() {

            var TypePayee = $('#TypePayee').val();

            $("#loaderIcon-Broker").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Finance/VendorBill/Voucher/DetailTypePayee.php',
                data: 'TypePayee=' + TypePayee,
                success: function(data) {

                    $("#DetailTypePayee").html(data);
                    $("#loaderIcon-DetailTypePayee").hide();
                }
            });
        });
    });
</script>