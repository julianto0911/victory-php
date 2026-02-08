<div class="row">
    <div class="col-sm-3">
        <label class="text-muted">Commercial Invoice</label>
    </div>

    <!-- DETAIL COMERCIAL INVOICE -->
    <div class="col-sm">
        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted">Inv No</label>
                    <input type="text" id="InvNo_FormPay" class="form-control form-control-sm" onkeypress="return event.charCode != 32" style="text-transform:uppercase">
                </div>
            </div>
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted">Inv Date</label>
                    <div class="input-group date" id="InvDate" data-target-input="nearest">
                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#InvDate" id="InvDate_FormPay" placeholder="Tanggal Invoice" />
                        <div class="input-group-append" data-target="#InvDate" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted">Inv Due Date</label>
                    <div class="input-group date" id="InvDueDate" data-target-input="nearest">
                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#InvDueDate" id="InvDueDate_FormPay" placeholder="Tanggal Jatuh Tempo Inv" />
                        <div class="input-group-append" data-target="#InvDueDate" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm">
                <div class="form-group">
                    <label class="text-muted">Payment Schedule (task + <?php echo $DocToPay_FormAddPayDetail . ' hari ).'; ?></label>
                    <div class="input-group date" id="DatePaySchedule" data-target-input="nearest">
                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#DatePaySchedule" id="DatePaySchedule_FormPay" placeholder="Tanggal rencana bayar" value="<?php echo DatePendek($TglSchInv); ?>" />
                        <div class="input-group-append" data-target="#DatePaySchedule" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <br>

        <div class="row">
            <div class="col-sm text-center">
                <div class="form-group">
                    <label class="text-muted">Down Payment Persen</label>
                    <select class="form-control form-control-sm text-center" id="IdPayTerm_FormAddPay" required>
                        <option value="" selected disabled>Choose One</option>
                        <option value="5">5 %</option>
                        <option value="10">10 %</option>
                        <option value="15">15 %</option>
                        <option value="20">20 %</option>
                        <option value="25">25 %</option>
                        <option value="30">30 %</option>
                        <option value="35">35 %</option>
                        <option value="40">40 %</option>
                        <option value="45">45 %</option>
                        <option value="50">50 %</option>
                    </select>
                </div>
            </div>
        </div>

        <span id="DetailNilaiInvAkhir"></span>
        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailNilaiInvAkhir" style="display:none" />

    </div>
</div>



<!-- FAKTUR PAJAK -->
<?php
//echo 'IdPpn_FormAddPay = ' . $IdPpn_FormAddPay . '<br>';
//echo 'IdPph_FormAddPay = ' . $IdPph_FormAddPay . '<br>';

if ($IdPpn_FormAddPay != '100' and $IdPph_FormAddPay != '101') {
?>
    <br>
    <div class="row">
        <div class="col-sm-3">
            <label class="text-muted">Tax Invoice</label>
        </div>
        <div class="col-sm">
            <div class="row">
                <div class="col-sm">
                    <div class="form-group">
                        <label class="text-muted text-sm">No Faktur Pajak</label>
                        <input type="text" class="form-control form-control-sm" id="NoFp_FormAddPay" data-inputmask='"mask": "999.999-99.99999999"' data-mask>
                    </div>
                </div>

                <div class="col-sm">
                    <div class="form-group">
                        <label class="text-muted text-sm">Tanggal Faktur Pajak</label>
                        <div class="input-group date" id="TglFp" data-target-input="nearest">
                            <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglFp" id="TglFp_FormAddPay" placeholder="Date" />
                            <div class="input-group-append" data-target="#TglFp" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
}
?>

<input type="text" id="IdSpkUpahHd_FormAddPayDetail" value="<?php echo $IdSpkUpahHd_FormAddPayDetail ?>" readonly hidden>
<input type="text" id="IdProject_FormAddPayDetail" value="<?php echo $IdProjectDefault_FormAddPayDetail ?>" readonly hidden>
<input type="text" id="IdTaskHd_FormAddPay" value="<?php echo $IdTaskHd_FormAddPay ?>" readonly hidden>
<input type="text" value='' id="IdOpnameUpahHd_detail" readonly hidden>

<script src="../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
<script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">

<!-- data mask -->
<script>
    $('[data-mask]').inputmask()
</script>

<!-- datepicker -->
<script>
    $('#InvDate').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
    $('#InvDueDate').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
    $('#DatePaySchedule').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
    $('#TglFp').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>

<!-- Detail Nilai Invoice -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#IdPayTerm_FormAddPay').change(function() {

            var IdPayTerm_FormAddPay = $('#IdPayTerm_FormAddPay').val();
            var IdSpkUpahHd_FormAddPayDetail = $('#IdSpkUpahHd_FormAddPayDetail').val();
            var IdProject_FormAddPayDetail = $('#IdProject_FormAddPayDetail').val();

            $("#loaderIcon-DetailNilaiInvAkhir").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Finance/UangMuka/DetailNilaiInv.php',
                data: 'IdSpkUpahHd_FormAddPayDetail=' + IdSpkUpahHd_FormAddPayDetail + '&IdProject_FormAddPayDetail=' + IdProject_FormAddPayDetail + '&IdPayTerm_FormAddPay=' + IdPayTerm_FormAddPay,
                success: function(data) {

                    $("#DetailNilaiInvAkhir").html(data);
                    $("#loaderIcon-DetailNilaiInvAkhir").hide();
                }
            });
        });
    });
</script>