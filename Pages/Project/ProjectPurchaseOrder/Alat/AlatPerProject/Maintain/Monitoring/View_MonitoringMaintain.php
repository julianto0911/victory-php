<?php
$q1 = mysqli_query($koneksi, "SELECT
                                    tr_spk_maintainalat_hd.TglSpkAlatMainHd,
                                    tr_spk_maintainalat_hd.IdTrRapHd,
                                    tr_spk_maintainalat_hd.StatusSpkAlatMainHd,
                                    tr_spk_maintainalat_hd.KetAlatMainHd,
                                    ms_supplier.NmSupplier,
                                    tr_spk_maintainalat_hd.TotalDpp,
                                    tr_spk_maintainalat_hd.TotalPpn,
                                    tr_spk_maintainalat_hd.TotalPph,
                                    tr_spk_maintainalat_hd.TotalBea,
                                    tr_spk_maintainalat_hd.TotalMiscCost,
                                    tr_spk_maintainalat_hd.TotalSpkMain,
                                    tr_spk_maintainalat_hd.IdSupplier,
                                    tr_spk_maintainalat_hd.IdPaymentTerm,
                                    tr_spk_maintainalat_hd.KetPayTerm
                                FROM
                                    tr_spk_maintainalat_hd,
                                    ms_supplier
                                WHERE
                                    tr_spk_maintainalat_hd.IdSpkMainAlatHd = '" . $IdSpkAlatbeliHd . "'  AND
                                    tr_spk_maintainalat_hd.IdSupplier = ms_supplier.IdSupplier
                                ");

$data_q1 = mysqli_fetch_array($q1);
$TglSpkAlatMainHd = $data_q1['TglSpkAlatMainHd'];
$IdTrRapHd = $data_q1['IdTrRapHd'];
$KetAlatMainHd = $data_q1['KetAlatMainHd'];
$NmSupplier = $data_q1['NmSupplier'];
$IdSupplier = $data_q1['IdSupplier'];

$TotalDpp = $data_q1['TotalDpp'];
$TotalPpn = $data_q1['TotalPpn'];
$TotalPph = $data_q1['TotalPph'];
$TotalBea = $data_q1['TotalBea'];
$TotalMiscCost = $data_q1['TotalMiscCost'];
$TotalSpkMain = $data_q1['TotalSpkMain'];

$StatusSpkAlatMainHd = $data_q1['StatusSpkAlatMainHd'];
if ($StatusSpkAlatMainHd == 'e') {
    $StatusSpkAlatMainHdKata = '<quote class="">Spk Release</quote>';
} else if ($StatusSpkAlatMainHd == 'f') {
    $StatusSpkAlatMainHdKata = '<quote class="">Completed</quote>';
} else if ($StatusSpkAlatMainHd == 'r') {
    $StatusSpkAlatMainHdKata = '<quote class="text-danger">Cancel</quote>';
} else if ($StatusSpkAlatMainHd == 'r') {
    $StatusSpkAlatMainHdKata = '<quote class="text-danger">Cancel</quote>';
} else if ($StatusSpkAlatMainHd == 'v') {
    $StatusSpkAlatMainHdKata = '<i class="fa-solid fa-ban text-danger"></i>Void';
}

$TypeTrans = substr($IdSpkAlatbeliHd, 4, 3);

$IdPaymentTerm  = $data_q1['IdPaymentTerm'];
if ($IdPaymentTerm > 0) {
    $q2 = mysqli_query($koneksi, "SELECT
                                        NmPaymentTerm
                                    from
                                        ms_payment_term
                                    where
                                        IdPaymentTerm = '$IdPaymentTerm'
                                ");
    $data_q2 = mysqli_fetch_assoc($q2);
    $NmPaymentTerm = $data_q2['NmPaymentTerm'];

    $KetPayTerm  = $data_q1['KetPayTerm'];
} else {
    $KetPayTerm  = '--';
    $NmPaymentTerm = '--';
}
?>

<input type="text" id="TypeTrans_view" value="<?php echo $TypeTrans; ?>" readonly hidden>
<input type="text" value="<?php echo $NmSupplier; ?>" id="NmSupplier_view" readonly hidden>
<input type="number" value="<?php echo $IdSupplier; ?>" id="IdSupplier_view" readonly hidden>

<!-- task info -->
<?php
if ($IdTaskHd != 0 and $data_q20 != 0) {
?>
    <div class="row text-center">
        <div class="col-sm">
            <i class="fa-solid fa-bell fa-beat text-warning"></i> &nbsp; &nbsp; <span class="badge badge-warning text-sm"> YOU ARE IN TASK NO #<?php echo $IdTaskHd; ?> | <?php echo ucwords($KetTaskAwal); ?> </span>
        </div>
    </div>
    <br>
<?php
} else if ($IdTaskHd != 0 and $data_q20 == 0) {
?>
    <div class="row text-center">
        <div class="col-sm">
            <i class="fa-solid fa-bell fa-beat text-danger"></i> &nbsp; &nbsp; <span class="badge badge-danger text-sm"> YOU ARE IN TASK NO #<?php echo $IdTaskHd; ?> | Task Closed</span>
        </div>
    </div>
    <br>
<?php
}

?>

<div class="row">
    <div class="col-sm">
        <div class="card">
            <div class="card-body">
                <div class='row'>
                    <div class="col-sm">
                        <table class="table table-sm no-border" style="width: 100%;">
                            <tr>
                                <td style="width: 10%;" class="text-left">SPK No</td>
                                <td style="width: 40%;">: <?php echo $IdSpkAlatbeliHd; ?></td>
                                <td style="width: 10%;" class="text-left">SPK Date</td>
                                <td style="width: 40%;">: <?php echo datetoindo($TglSpkAlatMainHd); ?></td>

                            </tr>
                            <tr>
                                <td style="width: 10%;" class="text-left">RAP No</td>
                                <td style="width: 40%;">: <?php echo $IdTrRapHd; ?></td>
                                <td style="width: 10%;" class="text-left">Payment Term</td>
                                <td style="width: 40%;">: <?php echo $NmPaymentTerm; ?></td>
                            </tr>
                            <tr>
                                <td style="width: 10%;" class="text-left">Vendor</td>
                                <td style="width: 40%;">: <?php echo $NmSupplier; ?></td>
                                <td style="width: 10%;" class="text-left">Payment Detail</td>
                                <td style="width: 40%;">: <?php echo $KetPayTerm; ?></td>
                            </tr>
                            <tr>
                                <td style="width: 10%;" class="text-left">Status</td>
                                <td style="width: 40%;">: <?php echo $StatusSpkAlatMainHdKata; ?></td>
                                <td style="width: 10%;" class="text-left">SPK Desc</td>
                                <td style="width: 40%;">: <?php echo $KetAlatMainHd; ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-9">
        <div class="row">
            <div class="col-sm">
                <?php include 'Spk/index.php'; ?>
                <?php include 'SpkReturn/index.php'; ?>
                <?php include 'Penerimaan/index.php'; ?>
                <?php include 'Finance/index.php'; ?>
                <?php include 'Tax/index.php'; ?>
                <?php include 'Accounting/index.php'; ?>
            </div>
        </div>
    </div>
    <div class="col-sm">
        <div class="row">
            <div class="col-sm">
                <?php include 'Task/index.php'; ?>
                <?php include 'Dokumentasi/index.php'; ?>
                <?php include 'Setting/index.php'; ?>
            </div>
        </div>
    </div>
</div>