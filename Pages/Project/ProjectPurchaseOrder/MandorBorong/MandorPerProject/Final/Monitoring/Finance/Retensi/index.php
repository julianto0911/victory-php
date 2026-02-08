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

        <?php
        //echo 'IdProjectDefault_FormAddPayDetail = ' . $IdProjectDefault_FormAddPayDetail . '<br>';
        //===== Mengambil nomor opname
        $q4 = mysqli_query($koneksi, "SELECT
                                        IdOpnameUpahHd AS IdOpnameUpahHdRetensi
                                    FROM
                                        tr_opname_upah_hd
                                    WHERE
                                        IdSpkUpahHd = '" . $IdSpkUpahHd_FormAddPayDetail . "' AND
                                        CatatanHd = 'retensi' AND
                                        StatusOpnameUpahHd = 'c'
                                ");
        $data_q4 = mysqli_fetch_assoc($q4);
        $IdOpnameUpahHdRetensi = $data_q4['IdOpnameUpahHdRetensi'];


        //====== SPK
        $q2 = mysqli_query($koneksi, "SELECT
                                    tr_spk_upah_hd.DppSpk AS TotalDppSpk,
                                    tr_spk_upah_hd.NilaiPph AS TotalPphSpk,
                                    tr_spk_upah_hd.TotalSpk,
                                    tr_spk_upah_hd.NilaiPpn AS TotalPpnSpk
                                    FROM
                                    tr_spk_upah_hd
                                    WHERE
                                    tr_spk_upah_hd.IdSpkUpahHd  = '" . $IdSpkUpahHd_FormAddPayDetail . "' AND
                                    tr_spk_upah_hd.IdProject = '" . $IdProjectDefault_FormAddPayDetail . "' AND
                                    StatusSpkUpahHd = 'd'
                                    ");
        $data_q2 = mysqli_fetch_assoc($q2);
        $TotalDppSpk = $data_q2['TotalDppSpk'];
        $TotalPphSpk  = $data_q2['TotalPphSpk'];
        $TotalSpk  = $data_q2['TotalSpk'];
        $TotalPpnSpk  = $data_q2['TotalPpnSpk'];

        //======= KASBON
        $q1 = mysqli_query($koneksi, "SELECT
                                    SUM(tr_upah_payment.TotalTagihan) AS TotalTagihan_Kasbon
                                    FROM
                                    tr_upah_payment
                                    WHERE
                                    IdSpkUpahHd = '" . $IdSpkUpahHd_FormAddPayDetail . "' AND
                                    tr_upah_payment.StatusUpahPay = 'd' AND
                                    tr_upah_payment.TipePembayaran = '3'
                                    ");

        $data_q1 = mysqli_fetch_assoc($q1);
        $TotalTagihan_Kasbon = $data_q1['TotalTagihan_Kasbon'];

        //===== PROGRESS
        $q3 = mysqli_query($koneksi, "SELECT
                                    SUM(tr_upah_payment.DppTagihan) AS DppTagihan_Retensi,
                                    SUM(tr_upah_payment.TagihanPph) AS TagihanPph_Retensi,
                                    SUM(tr_upah_payment.TagihanPpn) AS TagihanPpn_Retensi,
                                    SUM(tr_upah_payment.TotalPotonganCn) AS TotalPotonganCn_Retensi,
                                    SUM(tr_upah_payment.TotalTagihan) AS TotalTagihan_Retensi,
                                    SUM(tr_upah_payment.DppRetensi) AS DppRetensi_Retensi
                                    FROM
                                    tr_upah_payment
                                    WHERE
                                    IdSpkUpahHd = '" . $IdSpkUpahHd_FormAddPayDetail . "' AND
                                    tr_upah_payment.StatusUpahPay = 'd' AND
                                    tr_upah_payment.TipePembayaran = '2'
                                    ");
        $data_q3 = mysqli_fetch_assoc($q3);

        //mengambil nilai pph progress
        $q5 = mysqli_query($koneksi, "SELECT
                                SUM(tr_upah_payment.TagihanPpn) AS TagihanPpn_Retensi,
                                SUM(tr_upah_payment.TagihanPph) AS TagihanPph_Retensi
                                FROM
                                tr_upah_payment
                                WHERE
                                IdSpkUpahHd = '" . $IdSpkUpahHd_FormAddPayDetail . "' AND
                                tr_upah_payment.StatusUpahPay = 'd' 
                                ");
        $data_q5 = mysqli_fetch_assoc($q5);
        $TagihanPph_Retensi = $data_q5['TagihanPph_Retensi'];
        $TagihanPpn_Retensi = $data_q5['TagihanPpn_Retensi'];

        $TotalPotonganCn_Retensi = $data_q3['TotalPotonganCn_Retensi'];
        $TotalTagihan_Retensi = $data_q3['TotalTagihan_Retensi'];
        $DppRetensi_Retensi  = $data_q3['DppRetensi_Retensi'];

        $DppTagihan_Retensi_kotor = $data_q3['DppTagihan_Retensi'];
        $DppTagihan_Retensi =  $DppTagihan_Retensi_kotor  - $DppRetensi_Retensi;


        //==== retensi payout
        $DppRetensi = $TotalDppSpk - $DppTagihan_Retensi;
        $PphRetensi = $TotalPphSpk - $TagihanPph_Retensi;
        $PpnRetensi = $TotalPpnSpk - $TagihanPpn_Retensi;

        //echo 'TotalTagihan_Kasbon = ' . $TotalTagihan_Kasbon . '<br>';
        //echo 'TotalPotonganCn_Retensi = ' . $TotalPotonganCn_Retensi . '<br>';

        $KasbonRetensi = 0 - ($TotalTagihan_Kasbon - $TotalPotonganCn_Retensi);
        $TotalPayOut_ganjil = $DppRetensi + $PphRetensi + $KasbonRetensi + $PpnRetensi;

        $TotalPayOut = ceil($TotalPayOut_ganjil);
        $BiayaLain =  $TotalPayOut -  $TotalPayOut_ganjil;


        //==== validasi
        $ProgressPayment =  $DppTagihan_Retensi / $TotalDppSpk;

        //=== cek progress opname 100%
        $Selisih1 = $TotalDppSpk -  $DppTagihan_Retensi_kotor;

        ?>
        <div class="form-group row">
            <label for="IdOpnameUpahHd_detail" class="col-sm-3 col-form-label text-muted">Doc No</label>
            <div class="col-sm">
                <input type="text" class="form-control form-control-sm" id="IdOpnameUpahHd_detail" value="<?php echo $IdOpnameUpahHdRetensi; ?>" readonly>
            </div>
        </div>
        <div class="form-group row">
            <label for="DppTagihan_FormAddPay" class="col-sm-3 col-form-label text-muted">DPP</label>
            <div class="col-sm">
                <input type="text" class="form-control form-control-sm text-right" value="<?php echo number_format($DppRetensi, 2, ',', '.'); ?>" readonly>
                <input type="text" id="DppTagihan_FormAddPay" value="<?php echo $DppRetensi; ?>" readonly hidden>
            </div>
        </div>
        <div class="form-group row">
            <label for="TagihanPpn_FormAddPay" class="col-sm-3 col-form-label text-muted">PPN</label>
            <div class="col-sm">
                <input type="text" class="form-control form-control-sm text-right" value="<?php echo number_format($PpnRetensi, 2, ',', '.'); ?>" readonly>
                <input type="text" id="TagihanPpn_FormAddPay" value="<?php echo $PpnRetensi; ?>" readonly hidden>
            </div>
        </div>
        <div class="form-group row">
            <label for="TagihanPph_FormAddPay" class="col-sm-3 col-form-label text-muted">PPH</label>
            <div class="col-sm">
                <input type="text" class="form-control form-control-sm text-right" value="<?php echo number_format($PphRetensi, 2, ',', '.'); ?>" readonly>
                <input type="text" id="TagihanPph_FormAddPay" value="<?php echo $PphRetensi; ?>" readonly hidden>
            </div>
        </div>
        <div class="form-group row">
            <label for="TotalPotonganCn_FormAddPay" class="col-sm-3 col-form-label text-muted">Kasbon</label>
            <div class="col-sm">
                <input type="text" class="form-control form-control-sm text-right" value="<?php echo number_format(($KasbonRetensi), 2, ',', '.'); ?>" readonly>
                <input type="text" id="TotalPotonganCn_FormAddPay" value="<?php echo $KasbonRetensi; ?>" readonly hidden>
            </div>
        </div>
        <div class="form-group row">
            <label for="BiayaLain_FormAddPay" class="col-sm-3 col-form-label text-muted">Misc</label>
            <div class="col-sm">
                <input type="text" class="form-control form-control-sm text-right" value="<?php echo number_format(($BiayaLain), 2, ',', '.'); ?>" readonly>
                <input type="text" id="BiayaLain_FormAddPay" value="<?php echo $BiayaLain; ?>" readonly hidden>
            </div>
        </div>
        <div class="form-group row">
            <label for="TotalTagihan_FormAddPay" class="col-sm-3 col-form-label">Total Bayar</label>
            <div class="col-sm">
                <input type="text" class="form-control form-control-sm text-right bg-warning text-bold" value="<?php echo number_format($TotalPayOut, 2, ',', '.'); ?>" readonly>
                <input type="text" id="TotalTagihan_FormAddPay" value="<?php echo $TotalPayOut; ?>" readonly hidden>
            </div>
        </div>


        <input type="number" id="TagihanPpn_FormAddPay" readonly value='0'  hidden>
        <input type="number" id="DppAdv_FormAddPay" readonly value='0'   hidden>
        <input type="number" id="DppRetensi_FormAddPay" readonly value='0'  hidden>
        <input type="number" id="BiayaLain_FormAddPay" readonly value='0'  hidden>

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