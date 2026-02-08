<?php
/*
$q2 = mysqli_query($koneksi, "SELECT
                                    TotalUpahCnDt
                                FROM
                                    tr_upah_cn_dt
                                WHERE
                                    IdSpkUpahHd = '" . $IdSpkUpahHd_FormAddPayDetail . "' AND
                                    StatusUpahCnDt = 'b'
                            ");
*/
$q2 = mysqli_query($koneksi, "
    SELECT
        cn.TotalUpahCnDt
    FROM tr_upah_cn_dt cn
    LEFT JOIN tr_upah_payment pay
        ON cn.IdSpkUpahHd = pay.IdSpkUpahHd
        AND pay.DppTagihan = cn.TotalUpahCnDt
        AND pay.TipePembayaran = 3
    WHERE
        cn.IdSpkUpahHd = '".$IdSpkUpahHd_FormAddPayDetail."'
        AND cn.StatusUpahCnDt = 'b'
        AND pay.IdUpahPayment IS NULL
");






$ada_q2 = mysqli_num_rows($q2);
if ($ada_q2 == 0) {
    echo 'No Open Data';
} else {
    $data_q2 = mysqli_fetch_assoc($q2);
    $TotalUpahCnDt = $data_q2['TotalUpahCnDt'];
    
    //cek apa sudah ada di tr_upah_payment
    /*
    $q22 = mysqli_query($koneksi, "SELECT
                                        IdUpahPayment AS IdUpahCek
                                    FROM
                                        tr_upah_payment
                                    WHERE
                                        IdSpkUpahHd = '$IdSpkUpahHd_FormAddPayDetail' AND
                                        DppTagihan = '$TotalUpahCnDt' AND
                                        TipePembayaran = 3
                                ");
    $ada_q22 = mysqli_num_rows($q22);
    */
    //echo 'ada_q22 = '.$ada_q22.'<br>';


    $date = date_create();
    $AutoInv = date_timestamp_get($date);

?>

    <div class="row">
        <div class="col-sm-3">
            <label class="text-muted">Total Pembayaran</label>
        </div>
        <div class="col-sm">
            <div class="form-group">
                <label class="text-muted">Amount</label>
                <input type="text" class="form-control form-control-sm text-right" value="<?php echo number_format($TotalUpahCnDt, 0, ',', '.'); ?>" readonly>
                <input type="text" id="DppTagihan_FormAddPay" value="<?php echo $TotalUpahCnDt; ?>" readonly hidden>
            </div>
        </div>
        <div class="col-sm">
            <div class="form-group">
                <label class="text-muted">Inv No</label>
                <input type="text" id="InvNo_FormPay" class="form-control form-control-sm" onkeypress="return event.charCode != 32" style="text-transform:uppercase" value="<?php echo 'KBN/SPU/'.$AutoInv; ?>">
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

    <input type="text" id="IdOpnameUpahHd_detail" readonly hidden>
    <input type="number" id="TagihanPpn_FormAddPay" readonly value='0' hidden>
    <input type="number" id="TagihanPph_FormAddPay" readonly value='0' hidden>
    <input type="number" id="TotalPotonganCn_FormAddPay" readonly value='0' hidden>
    <input type="text" id="TotalTagihan_FormAddPay" readonly value="<?php echo $TotalUpahCnDt; ?>" hidden>
    <input type="number" id="DppAdv_FormAddPay" readonly value='0' hidden>
    <input type="number" id="DppRetensi_FormAddPay" readonly value='0' hidden>
    <input type="number" id="BiayaLain_FormAddPay" readonly value='0' hidden>

    <input type="text" id="InvDueDate_FormPay" value="<?php echo date('d-m-Y'); ?>" hidden />
    <input type="text" id="DatePaySchedule_FormPay" value="<?php echo date('d-m-Y'); ?>" hidden />

<?php
}
?>

<script src="../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
<script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">

<!-- datepicker -->
<script>
    $('#InvDate').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>