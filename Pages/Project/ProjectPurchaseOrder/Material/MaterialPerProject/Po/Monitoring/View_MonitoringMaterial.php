<?php
$q1 = mysqli_query($koneksi, "SELECT
                                ms_supplier.NmSupplier,
                                ms_payment_term.NmPaymentTerm,
                                tr_po_hd.IdPaymentTerm,
                                tr_po_hd.TermPaymentHari,
                                tr_po_hd.TermPaymentPersen,
                                tr_po_hd.StatusPoHd,
                                tr_po_hd.TotalDpp,
                                tr_po_hd.NilaiPpn,
                                tr_po_hd.NilaiPph,
                                tr_po_hd.GrandTotalpoHd,
                                tr_po_hd.IdSupplier,
                                tr_po_hd.Ppn AS IdPpn,
                                tr_po_hd.PphId AS IdPph,
                                tr_po_hd.ShipTo
                            FROM
                                ms_supplier,
                                tr_po_hd,
                                ms_payment_term
                            WHERE
                                ms_supplier.IdSupplier = tr_po_hd.IdSupplier AND
                                tr_po_hd.IdPoHd = '" . $IdPoHd . "' AND
                                tr_po_hd.IdProject = '" . $IdProjectDefault . "'  AND
                                ms_payment_term.IdPaymentTerm = tr_po_hd.IdPaymentTerm
                        ");

$data_q1 = mysqli_fetch_array($q1);
$IdSupplier = $data_q1['IdSupplier'];
$NmSupplier = $data_q1['NmSupplier'];
$NmPaymentTerm = $data_q1['NmPaymentTerm'];
$IdPaymentTerm = $data_q1['IdPaymentTerm'];
$TermPaymentHari = $data_q1['TermPaymentHari'];
$TermPaymentPersen = $data_q1['TermPaymentPersen'];
$ShipTo = $data_q1['ShipTo'];

$TypeTrans = substr($IdPoHd, 4, 3);

if ($IdPaymentTerm == 1) {
    $PayTermKata = 'Pembayaran tempo ' . $TermPaymentHari . ' hari';
} else if ($IdPaymentTerm == 2) {
    $PayTermKata = 'Cash before delivery';
} else if ($IdPaymentTerm == 3) {
    $PayTermKata = 'DP ' . $TermPaymentPersen . ' %. Sisa pembayaran TOP ' . $TermPaymentHari . ' Hari.';
}

$StatusPoHd = $data_q1['StatusPoHd'];
if ($StatusPoHd == 'c') {
    $StatusKata = '<i class="fa-solid fa-lock text-danger"></i> PO Release';;
} else if ($StatusPoHd == 'e') {
    $StatusKata = '<i class="fa-solid fa-lock text-danger"></i> Diterima Logistics';;
} else if ($StatusPoHd == 'd') {
    $StatusKata = '<i class="fa-solid fa-lock text-danger"></i> Diterima Logistics';;
} else if ($StatusPoHd == 'f') {
    $StatusKata = '<i class="fa-solid fa-lock text-danger"></i> PO Closed';;
} else if ($StatusPoHd == 'r') {
    $StatusKata = '<i class="fa-solid fa-ban text-danger"></i> PO Return';;
} else {
    $StatusKata = '<i class="fa-solid fa-ban text-danger"></i> CANCELED';
}

$TotalDpp = $data_q1['TotalDpp'];
$NilaiPpn = $data_q1['NilaiPpn'];
$NilaiPph = $data_q1['NilaiPph'];
$GrandTotalpoHd = $data_q1['GrandTotalpoHd'];




//pajak id
//PPN
$IdPpn  = $data_q1['IdPpn'];
$qPpn = mysqli_query($koneksi, "SELECT
                                        KetTax AS KetPpn,
                                        NilaiTax AS PersenPpn,
                                        KoefDpp 
                                    FROM
                                        ms_tax
                                    WHERE
                                        ms_tax.IdTax = '" . $IdPpn . "'
                                    ");
$data_qPpn = mysqli_fetch_array($qPpn);
$KetPpn = $data_qPpn['KetPpn'];
$PersenPpn = $data_qPpn['PersenPpn'];
$KoefDpp = $data_qPpn['KoefDpp'];

//PPH
$IdPph  = $data_q1['IdPph'];
$qPph = mysqli_query($koneksi, "SELECT
                                        KetTax AS KetPph,
                                        NilaiTax AS PersenPph
                                    FROM
                                        ms_tax
                                    WHERE
                                        ms_tax.IdTax = '" . $IdPph . "'
                                    ");
$data_qPph = mysqli_fetch_array($qPph);
$KetPph = $data_qPph['KetPph'];
$PersenPph = $data_qPph['PersenPph'];

$DppNilaiLain = $TotalDpp * $KoefDpp;


if ($IdTaskHd != 0 and $data_q20 != 0) {
?>
    <div class="row text-center">
        <div class="col-sm">
            <i class="fa-solid fa-bell  text-warning"></i> &nbsp; &nbsp; <span class="badge badge-warning text-sm"> YOU ARE IN TASK NO #<?php echo $IdTaskHd; ?> | <?php echo ucwords($KetTaskAwal); ?> </span>
        </div>
    </div>
    <br>
<?php
} else if ($IdTaskHd != 0 and $data_q20 == 0) {
?>
    <div class="row text-center">
        <div class="col-sm">
            <i class="fa-solid fa-bell  text-danger"></i> &nbsp; &nbsp; <span class="badge badge-danger text-sm"> YOU ARE IN TASK NO #<?php echo $IdTaskHd; ?> | Task Closed</span>
        </div>
    </div>
    <br>
<?php
}

?>



<div class="row">
    <div class="col-sm">
        <div class="card-footer">
            <div class="row">
                <div class="col-sm-3 col-6">
                    <div class="description-block border-right">
                        <span class="description-text text-muted">Spk Document No</span>
                        <h5 class="description-header"><?php echo $IdPoHd; ?></h5>
                    </div>
                </div>
                <div class="col-sm-3 col-6">
                    <div class="description-block border-right">
                        <span class="description-text text-muted">Vendor name</span>
                        <h5 class="description-header"><?php echo $NmSupplier; ?></h5>
                    </div>
                </div>
                <div class="col-sm-3 col-6">
                    <div class="description-block border-right">
                        <span class="description-text text-muted">Payment Term</span>
                        <h5 class="description-header"><?php echo $PayTermKata; ?></h5>

                    </div>
                </div>
                <!-- /.col -->
                <div class="col-sm-3 col-6">
                    <div class="description-block">
                        <span class="description-text text-muted">Status</span>
                        <h5 class="description-header"><?php echo $StatusKata; ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<input type="number" id="IdSupplier_view" value="<?php echo $IdSupplier; ?>" readonly hidden>
<input type="text" id="NmSupplier_view" value="<?php echo $NmSupplier; ?>" readonly hidden>
<input type="text" id="TypeTrans_view" value="<?php echo $TypeTrans; ?>" readonly hidden>
<input type="text" id="PayTermKata_view" value="<?php echo $PayTermKata; ?>" readonly hidden>
<input type="text" id="IdPaymentTerm_view" value="<?php echo $IdPaymentTerm; ?>" readonly hidden>

<input type="number" id="IdPpn_view" value="<?php echo $IdPpn; ?>" readonly hidden>
<input type="number" id="IdPph_view" value="<?php echo $IdPph; ?>" readonly hidden>

<input type="number" id="KoefDpp_view" value="<?php echo $KoefDpp; ?>" readonly hidden>
<input type="number" id="ShipTo_view_default" value="<?php echo $ShipTo; ?>" readonly hidden>





<br>

<div class="row">
    <div class="col-sm-9">
        <?php
        include 'Po/index.php';
        include 'Return/index.php';
        include 'Logistik/index.php';
        include 'Finance/index.php';
        include 'Tax/index.php';
        include 'Accounting/index.php';
        ?>
    </div>

    <div class="col-sm">
        <?php
        include 'TaskUpdate/index.php';
        include 'Documentation/index.php';
        include 'Setting/index.php';
        ?>
    </div>
</div>