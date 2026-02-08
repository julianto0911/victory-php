<?php
$q1 = mysqli_query($koneksi, "SELECT
                                    tr_spk_upah_hd.IdMandor,
                                    ms_mandor.NmMandor,
                                    tr_spk_upah_hd.NmPekerjaan,
                                    tr_spk_upah_hd.StatusSpkUpahHd,
                                    tr_spk_upah_hd.TglMulai AS TglMulaiSpk,
                                    tr_spk_upah_hd.TglSelesai AS TglSelesaiSpk,
                                    tr_spk_upah_hd.TotalSpk,
                                    tr_spk_upah_hd.DppSpk,
                                    tr_spk_upah_hd.NilaiPpn,
                                    tr_spk_upah_hd.NilaiPph,
                                    tr_spk_upah_hd.IdPph,
                                    tr_spk_upah_hd.Retensi AS PersenRetensi,
                                    tr_spk_upah_hd.IdPpn,
                                    tr_spk_upah_dt.IdTrRapHd
                                FROM
                                    tr_spk_upah_hd,
                                    ms_mandor,
                                    tr_spk_upah_dt
                                WHERE
                                    tr_spk_upah_hd.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                    tr_spk_upah_hd.IdProject = '" . $IdProjectDefault . "' AND
                                    tr_spk_upah_hd.KdMsCoaProjectHd = 4 AND
                                    tr_spk_upah_hd.IdMandor = ms_mandor.IdMandor AND
                                    tr_spk_upah_hd.IdSpkUpahHd = tr_spk_upah_dt.IdSpkUpahHd
                                ");

$data_q1 = mysqli_fetch_array($q1);
$IdMandor = $data_q1['IdMandor'];
$NmMandor = $data_q1['NmMandor'];
$NmPekerjaan = $data_q1['NmPekerjaan'];
$StatusSpkUpahHd = $data_q1['StatusSpkUpahHd'];
$TglMulaiSpk = $data_q1['TglMulaiSpk'];
$TglSelesaiSpk = $data_q1['TglSelesaiSpk'];
$PersenRetensi = $data_q1['PersenRetensi'];
$IdTrRapHd = $data_q1['IdTrRapHd'];


if ($StatusSpkUpahHd == 'c') {
    $StatusSpkUpahHd_Kata = '<i class="fa-solid fa-lock text-danger"></i> SPK Realeased';
} else if ($StatusSpkUpahHd == 'd') {
    $StatusSpkUpahHd_Kata = '<i class="fa-solid fa-lock text-danger"></i> Opname Running';
} else if ($StatusSpkUpahHd == 'e') {
    $StatusSpkUpahHd_Kata = '<i class="fa-solid fa-lock text-purple"></i> Wait Close Approval';
} else if ($StatusSpkUpahHd == 'z') {
    $StatusSpkUpahHd_Kata = '<i class="fa-solid fa-lock text-purple"></i> SPK Closed';
} else if ($StatusSpkUpahHd == 'f' or $StatusSpkUpahHd == 'g' or $StatusSpkUpahHd == 'h') {
    $StatusSpkUpahHd_Kata = '<i class="fa-solid fa-lock-open text-success"></i> Addendum On Progress';
}

$TypeTrans = substr($IdSpkUpahHd, 4, 3);

//pajak
$DppSpk = $data_q1['DppSpk'];
$NilaiPpn = $data_q1['NilaiPpn'];
$NilaiPph = $data_q1['NilaiPph'];
$TotalSpk = $data_q1['TotalSpk'];

//pph
$IdPph  = $data_q1['IdPph'];
$qPph = mysqli_query($koneksi, "SELECT
                                        KetTax AS KetPph
                                    FROM
                                        ms_tax
                                    WHERE
                                        ms_tax.IdTax = '" . $IdPph . "'
                                    ");
$data_qPph = mysqli_fetch_array($qPph);
$KetPph = $data_qPph['KetPph'];

//pph
$IdPpn  = $data_q1['IdPpn'];
$qPpn = mysqli_query($koneksi, "SELECT
                                        KetTax AS KetPpn
                                    FROM
                                        ms_tax
                                    WHERE
                                        ms_tax.IdTax = '" . $IdPpn . "'
                                    ");
$data_qPpn = mysqli_fetch_array($qPpn);
$KetPpn = $data_qPpn['KetPpn'];


?>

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


<!-- HEADER INFORMATION -->
<div class="row">
    <div class="col-sm">
        <div class="card-footer">
            <div class="row">
                <div class="col-sm col-6">
                    <div class="description-block border-right">
                        <span class="description-text text-muted">PO Document No</span>
                        <h5 class="description-header"><?php echo $IdSpkUpahHd; ?></h5>
                    </div>
                </div>
                <div class="col-sm col-6">
                    <div class="description-block border-right">
                        <span class="description-text text-muted">Mandor/Tukang</span>
                        <h5 class="description-header"><?php echo '(' . $IdMandor . ')' . $NmMandor; ?></h5>
                    </div>
                </div>
                <div class="col-sm col-6">
                    <div class="description-block border-right">
                        <span class="description-text text-muted">Pekerjaan</span>
                        <h5 class="description-header"><?php echo $NmPekerjaan; ?></h5>

                    </div>
                </div>
                <div class="col-sm col-6">
                    <div class="description-block border-right">
                        <span class="description-text text-muted">Periode Pekerjaan</span>
                        <h5 class="description-header"><?php echo DateToIndo($TglMulaiSpk) . ' - ' . DateToIndo($TglSelesaiSpk); ?></h5>
                    </div>
                </div>
                <div class="col-sm col-6">
                    <div class="description-block">
                        <span class="description-text text-muted">Status</span>
                        <h5 class="description-header"><?php echo $StatusSpkUpahHd_Kata; ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<input type="text" id="TypeTrans_view" value="<?php echo $TypeTrans; ?>" readonly hidden>
<input type="text" id="NmMandor_view" value="<?php echo $NmMandor; ?>" readonly hidden>
<input type="text" id="IdMandor_view" value="<?php echo $IdMandor; ?>" readonly hidden>
<input type="text" id="IdTrRapHd_view" value="<?php echo $IdTrRapHd; ?>" readonly hidden>

<input type="number" id="MyIdJabatan_view" value="<?php echo $MyIdJabatan; ?>" hidden readonly>


<!-- DETAIL COMPONENT -->
<div class="row">
    <div class="col-sm-9">
        <!-- SPK SUBKON KOMPONEN -->
        <div class="row">
            <div class="col-sm">
                <?php 
                    include 'Spk/index.php';
                    include 'Opname/index.php';
                    include 'Finance/index.php';
                    include 'Tax/index.php'; 
                    include 'Accounting/index.php'; 
                ?>
            </div>
        </div>





    </div>
    <div class="col-sm-3">
        <div class="row">
            <div class="col-sm">
                <?php 
                    include 'Task/index.php';
                    include 'Dokumentasi/index.php'; 
                ?>
            </div>
        </div>

    </div>
</div>