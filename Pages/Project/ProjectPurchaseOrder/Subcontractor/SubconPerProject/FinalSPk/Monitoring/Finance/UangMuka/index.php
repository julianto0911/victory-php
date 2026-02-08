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
                    <label class="text-muted">Please select your down payment term ( this value was set on the vendor comparasion )</label>
                    <select class="form-control form-control-sm text-center" id="IdPayTerm_FormAddPay" required>
                        <option value="" selected disabled>Choose One</option>
                        <?php
                        $q1041 = mysqli_query($koneksi, "SELECT 
                                                                            IdPayTerm, 
                                                                            PersenPay,
                                                                            NmTerm
                                                                        FROM 
                                                                            tr_subkon_pay_term
                                                                        WHERE
                                                                            IdSpkSubkonHd = '" . $IdSpkUpahHd_FormAddPayDetail . "' AND
                                                                            TypePay = 'a'
                                                                    ");

                        while ($data_q1041 = mysqli_fetch_array($q1041)) {
                            $IdPayTerm = $data_q1041['IdPayTerm'];
                            $PersenPay = $data_q1041['PersenPay'];
                            $NmTerm = $data_q1041['NmTerm'];
                        ?>
                            <option value='<?php echo $IdPayTerm; ?>,<?php echo $PersenPay; ?>'><?php echo $NmTerm . ' - ' . $PersenPay . ' %'; ?></option>
                        <?php
                        }
                        ?>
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
if ($PpnSpk_FormAddPay > 0) {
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
                        <input type="text" class="form-control form-control-sm" id="NoFp_FormAddPay" data-inputmask='"mask": "99999999999999999"' data-mask>
                    </div>
                </div>

                <div class="col-sm">
                    <div class="form-group">
                        <label class="text-muted text-sm">Dpp Atas PPN</label>
                        <input type="text" class="form-control form-control-sm col-sm" id="DppLain_FormAddPay">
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

    <div class="row">
        <div class="col-sm">
            <span id="DetailTaxInvoice"></span>
            <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailTaxInvoice" style="display:none" />
        </div>
    </div>
<?php
}
?>



<input type="text" id="IdSpkUpahHd_FormAddPayDetail" value="<?php echo $IdSpkUpahHd_FormAddPayDetail ?>" hidden readonly>
<input type="text" id="IdProject_FormAddPayDetail" value="<?php echo $IdProject_FormAddPayDetail ?>" hidden readonly>
<input type="text" id="DocToPay_FormAddPayDetail" value="<?php echo $DocToPay_FormAddPayDetail ?>" hidden readonly>
<input type="text" id="IdTaskHd_FormAddPay" value="<?php echo $IdTaskHd_FormAddPay ?>" hidden readonly>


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
            var IdTrUpload_FormAddPay = $('#IdTrUpload_FormAddPay').val();
            var IdSpkUpahHd_FormAddPayDetail = $('#IdSpkUpahHd_FormAddPayDetail').val();
            var IdProject_FormAddPayDetail = $('#IdProject_FormAddPayDetail').val();
            var DocToPay_FormAddPayDetail = $('#DocToPay_FormAddPayDetail').val();

            $("#loaderIcon-DetailNilaiInvAkhir").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Finance/UangMuka/DetailNilaiInv.php',
                data: 'IdTrUpload_FormAddPay=' + IdTrUpload_FormAddPay + '&IdSpkUpahHd_FormAddPayDetail=' + IdSpkUpahHd_FormAddPayDetail + '&IdProject_FormAddPayDetail=' + IdProject_FormAddPayDetail + '&DocToPay_FormAddPayDetail=' + DocToPay_FormAddPayDetail + '&IdPayTerm_FormAddPay=' + IdPayTerm_FormAddPay,
                success: function(data) {

                    $("#DetailNilaiInvAkhir").html(data);
                    $("#loaderIcon-DetailNilaiInvAkhir").hide();
                }
            });
        });
    });
</script>

<!-- DPP Lain -->
<script type="text/javascript">
    var rupiahLain = document.getElementById('DppLain_FormAddPay');
    rupiahLain.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiahLain.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiahLain = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiahLain += separator + ribuan.join('.');
        }

        rupiahLain = split[1] != undefined ? rupiahLain + ',' + split[1] : rupiahLain;
        return prefix == undefined ? rupiahLain : (rupiahLain ? '' + rupiahLain : '');
    }
</script>