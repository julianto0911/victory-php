<?php
//mengambil data spk
$q1 = mysqli_query($koneksi, "SELECT
                                        tr_spk_subkon_hd.IdSupplier,
                                        ms_supplier.NmSupplier,
                                        tr_spk_subkon_hd.NmPekerjaanSubkonHd,
                                        tr_spk_subkon_hd.TglMulaiSubkonHd,
                                        tr_spk_subkon_hd.TglSelesaiSubkonHd,
                                        tr_spk_subkon_hd.TotalDpp,
                                        tr_spk_subkon_hd.TotalPpn,
                                        tr_spk_subkon_hd.TotalPph,
                                        tr_spk_subkon_hd.TotalSubkonHd,
                                        tr_spk_subkon_hd.Retensi,
                                        tr_spk_subkon_hd.StatusSubkonHd,
                                        tr_spk_subkon_hd.IdTrRapHd,
                                        tr_spk_subkon_hd.TglSpkSubkonHd,
                                        tr_subkon_komp_hd.DocToPay
                                    FROM
                                        tr_spk_subkon_hd
                                    INNER JOIN
                                        ms_supplier ON tr_spk_subkon_hd.IdSupplier = ms_supplier.IdSupplier
                                    LEFT JOIN
                                        tr_subkon_komp_hd ON tr_spk_subkon_hd.IdSpkSubkonHd = tr_subkon_komp_hd.IdSpkSubkonHd 
                                                          AND tr_spk_subkon_hd.IdSupplier = tr_subkon_komp_hd.IdSupplier
                                    WHERE
                                        tr_spk_subkon_hd.IdSpkSubkonHd = '" . $IdDraftHd . "'
                                ");

$data_q1 = mysqli_fetch_array($q1);

// Check if query returned results
if (!$data_q1) {
    die("Error: SPK data not found for ID: " . $IdDraftHd);
}

$NmSupplier = isset($data_q1['NmSupplier']) ? $data_q1['NmSupplier'] : '';
$NmPekerjaanSubkonHd = isset($data_q1['NmPekerjaanSubkonHd']) ? $data_q1['NmPekerjaanSubkonHd'] : '';
$TglMulaiSubkonHd = isset($data_q1['TglMulaiSubkonHd']) ? $data_q1['TglMulaiSubkonHd'] : '';
$TglSelesaiSubkonHd = isset($data_q1['TglSelesaiSubkonHd']) ? $data_q1['TglSelesaiSubkonHd'] : '';
$IdSupplier = isset($data_q1['IdSupplier']) ? $data_q1['IdSupplier'] : '';
$TglSpkSubkonHd = isset($data_q1['TglSpkSubkonHd']) ? $data_q1['TglSpkSubkonHd'] : '';

$TotalSubkonHd = isset($data_q1['TotalSubkonHd']) ? $data_q1['TotalSubkonHd'] : 0;
$Retensi = isset($data_q1['Retensi']) ? $data_q1['Retensi'] : 0;
$Retensi_total = ($TotalSubkonHd * $Retensi) / 100;

$TotalDpp = isset($data_q1['TotalDpp']) ? $data_q1['TotalDpp'] : 0;
$TotalPpn = isset($data_q1['TotalPpn']) ? $data_q1['TotalPpn'] : 0;
$TotalPph = isset($data_q1['TotalPph']) ? $data_q1['TotalPph'] : 0;

$StatusSubkonHd = isset($data_q1['StatusSubkonHd']) ? $data_q1['StatusSubkonHd'] : '';
$IdTrRapHd = isset($data_q1['IdTrRapHd']) ? $data_q1['IdTrRapHd'] : '';

$TypeTrans = substr($IdDraftHd, 4, 3);



?>

<div class="row">
    <div class="col-sm">
        <div class="card-footer">
            <div class="row">
                <div class="col-sm-3 col-6">
                    <div class="description-block border-right">
                        <span class="description-text"><?php echo datetoindo($TglSpkSubkonHd); ?></span>
                        <h5 class="description-header"><?php echo $IdDraftHd; ?></h5>
                    </div>
                    <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-3 col-6">
                    <div class="description-block border-right">
                        <span class="description-text text-muted">vendor name</span>
                        <h5 class="description-header"><?php echo $NmSupplier; ?></h5>
                    </div>
                    <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-3 col-6">
                    <div class="description-block border-right">
                        <span class="description-text text-muted">Pekerjaan</span>
                        <h5 class="description-header"><?php echo $NmPekerjaanSubkonHd; ?></h5>

                    </div>
                    <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-3 col-6">
                    <div class="description-block">
                        <span class="description-text text-muted">Periode Pekerjaan</span>
                        <h5 class="description-header"><?php echo DateToIndo($TglMulaiSubkonHd) . ' - ' . DateToIndo($TglSelesaiSubkonHd); ?></h5>
                    </div>
                    <!-- /.description-block -->
                </div>
            </div>
            <!-- /.row -->
        </div>
    </div>
</div>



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
    <div class="col-sm-9">
        <!-- SPK SUBKON KOMPONEN -->
        <?php include 'Spk/index.php'; ?>

        <!-- OPNAME -->
        <?php include 'OpnameSpk/index.php'; ?>


        <!-- FINANCE -->
        <?php include 'Finance/index.php'; ?>

        <!-- TAX -->
        <?php include 'Tax/index.php'; ?>

        <!--ACCOUNTING -->
        <?php include 'Accounting/index.php'; ?>

    </div>
    <div class="col-sm-3">
        <?php include 'Task/index.php'; ?>
        <?php include 'Dokumentasi/index.php'; ?>
    </div>


</div>

<input type="number" id="IdSupplier_view" value="<?php echo $IdSupplier; ?>" readonly hidden>
<input type="text" id="NmSupplier_view" value="<?php echo $NmSupplier; ?>" readonly hidden>
<input type="text" id="TypeTrans_view" value="<?php echo $TypeTrans; ?>" readonly hidden>