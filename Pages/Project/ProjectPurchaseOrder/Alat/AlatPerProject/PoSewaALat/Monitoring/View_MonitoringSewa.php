<?php
$q1 = mysqli_query($koneksi, "SELECT
                                    tr_spk_finalsewaalat_hd.TglSpKSewaHd,
                                    tr_spk_finalsewaalat_hd.IdTrRapHd,
                                    tr_spk_finalsewaalat_hd.IdMsAlat,
                                    tr_spk_finalsewaalat_hd.AwalSewa,
                                    tr_spk_finalsewaalat_hd.AkhirSewa,
                                    tr_spk_finalsewaalat_hd.StatusSpkSewaHd,
                                    tr_spk_finalsewaalat_hd.KetSpkSewaHd,
                                    ms_supplier.NmSupplier,
                                    tr_spk_finalsewaalat_hd.TotalDpp,
                                    tr_spk_finalsewaalat_hd.TotalPpn,
                                    tr_spk_finalsewaalat_hd.TotalPph,
                                    tr_spk_finalsewaalat_hd.IdSupplier,
                                    tr_spk_finalsewaalat_hd.GrandTotal,
                                    tr_spk_finalsewaalat_hd.IdPaymentTerm,
                                    tr_spk_finalsewaalat_hd.KetPayTerm
                                FROM
                                    tr_spk_finalsewaalat_hd
                                    JOIN ms_supplier ON tr_spk_finalsewaalat_hd.IdSupplier = ms_supplier.IdSupplier
                                WHERE
                                    tr_spk_finalsewaalat_hd.IdSpkSewaHd = '" . $IdSpkSewaHd . "'  
                                ");

$data_q1 = mysqli_fetch_array($q1);
$TglSpKSewaHd = $data_q1['TglSpKSewaHd'];
$IdTrRapHd = $data_q1['IdTrRapHd'];
$IdMsAlat = $data_q1['IdMsAlat'];
$AwalSewa = $data_q1['AwalSewa'];
$AkhirSewa = $data_q1['AkhirSewa'];
$StatusSpkSewaHd = $data_q1['StatusSpkSewaHd'];
$KetSpkSewaHd = $data_q1['KetSpkSewaHd'];
$NmSupplier = $data_q1['NmSupplier'];

$IdSupplier = $data_q1['IdSupplier'];

$TotalDpp = $data_q1['TotalDpp'];
$TotalPpn = $data_q1['TotalPpn'];
$TotalPph = $data_q1['TotalPph'];

$GrandTotal = $data_q1['GrandTotal'];

$StatusSpkSewaHd = $data_q1['StatusSpkSewaHd'];
if ($StatusSpkSewaHd == 'c') {
    $StatusSpkSewaHdKata = 'SPK Release';
} else if ($StatusSpkSewaHd == 'f') {
    $StatusSpkSewaHdKata = 'Completed';
} else if ($StatusSpkSewaHd == 'r') {
    $StatusSpkSewaHdKata = 'Return';
} else if ($StatusSpkSewaHd == 'v') {
    $StatusSpkSewaHdKata = '<i class="fa-solid fa-ban text-danger"></i> Voided';
}

$TypeTrans = substr($IdSpkSewaHd, 4, 3);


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
<input type="text" value="<?php echo $IdMsAlat; ?>" id="IdMsAlat_view" readonly hidden>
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

<div class="card ">
    <div class="card-body">
        <div class='row '>
            <div class="col-sm ">
                <table class="table table-sm no-border mb-1" style="width: 100%;">
                    <tr>
                        <td style="width: 10%;" class="text-left">SPK No</td>
                        <td style="width: 40%;">: <?php echo $IdSpkSewaHd; ?></td>
                        <td style="width: 10%;" class="text-left">SPK Date</td>
                        <td style="width: 40%;">: <?php echo datetoindo($TglSpKSewaHd); ?></td>

                    </tr>
                    <tr>
                        <td style="width: 10%;" class="text-left">RAP No</td>
                        <td style="width: 40%;">: <?php echo $IdTrRapHd; ?></td>
                        <td style="width: 10%;" class="text-left">Periode</td>
                        <td style="width: 40%;">: <?php echo datetoindo($AwalSewa) . ' - ' . datetoindo($AkhirSewa); ?></td>
                    </tr>
                    <tr>
                        <td style="width: 10%;" class="text-left">Vendor</td>
                        <td style="width: 40%;">: <?php echo $NmSupplier; ?></td>
                        <td style="width: 10%;" class="text-left">Alat</td>
                        <td style="width: 40%;">: <?php echo $IdMsAlat; ?></td>
                    </tr>
                    <tr>
                        <td style="width: 10%;" class="text-left">Status</td>
                        <td style="width: 40%;">: <?php echo $StatusSpkSewaHdKata; ?></td>
                        <td style="width: 10%;" class="text-left">Payment term</td>
                        <td style="width: 40%;">: <?php echo $NmPaymentTerm; ?></td>
                    </tr>
                    <tr>
                        <td style="width: 10%;" class="text-left">Desc</td>
                        <td style="width: 40%;">: <?php echo $KetSpkSewaHd; ?></td>
                        <td style="width: 10%;" class="text-left">Payment Desc</td>
                        <td style="width: 40%;">: <?php echo $KetPayTerm; ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>


<div class="row">
    <div class="col-sm-9">
        <div class="row">
            <div class="col-sm">
                <?php
                include 'Spk/index.php';
                include 'SpkReturn/index.php';
                include 'Penerimaan/index.php';
                include 'Finance/index.php';
                include 'Tax/index.php';
                include 'Accounting/index.php';
                ?>
            </div>
        </div>
    </div>
    <div class="col-sm">
        <div class="row">
            <div class="col-sm">
                <?php
                include 'Task/index.php';
                include 'Dokumentasi/index.php';
                include 'Setting/index.php';
                ?>
            </div>
        </div>
    </div>
</div>