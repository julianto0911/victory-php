<!-- Data -->
<?php
$q0 = mysqli_query($koneksi, "SELECT
                                    tr_asset_disposal_hd.StatusDisposalHd,
                                    tr_asset_disposal_hd.IdAssetProject,
                                    tr_asset_project_hd.NmAsset,
                                    tr_project.NmProject AS NmProjectOwner,
                                    tr_asset_project_hd.IdProject AS IdProjectOwner,
                                    tr_asset_project_hd.IdProjectLokasiAlat AS IdProjectLokasi,
                                    tr_asset_disposal_hd.KetReqHd AS PermintaanRequest,
                                    tr_asset_disposal_hd.PostBy AS RequestPostBy,
                                    tr_asset_disposal_hd.PostDate AS RequestPostDate,
                                    tr_asset_project_hd.TanggalPerolehan,
                                    tr_asset_project_hd.HargaPerolehan,
                                    ms_asset_kategori.NmAssetKat,
                                    ms_asset_group.NmMsAssetGroup,
                                    ms_asset_group.UmurEkonomis AS UmurEkonomis_tahun,
                                    tr_asset_disposal_hd.TglDisposal AS AccTglDisposal,
                                    tr_asset_disposal_hd.AccAction,
                                    tr_asset_disposal_hd.AccRemark,
                                    tr_asset_disposal_hd.AccInputBy,
                                    tr_asset_disposal_hd.AccInputDate,
                                    tr_asset_disposal_hd.DppFull,
                                    tr_asset_disposal_hd.IdPpn,
                                    tr_asset_disposal_hd.NilaiPpn,
                                    tr_asset_disposal_hd.DppLain,
                                    tr_asset_disposal_hd.NetAmount,
                                    ms_asset_kategori.KdCoaAkum AS Coa_AkumPenyusutan,
                                    ms_asset_kategori.KdCoaAktiva AS Coa_Aktiva,
                                    tr_asset_disposal_hd.TransaksiNo AS NoTransaksiFinal,
                                    tr_asset_disposal_hd.AlasanReject,
                                    tr_asset_disposal_hd.RejectBy,
                                    tr_asset_disposal_hd.RejectDate
                                FROM
                                    tr_asset_disposal_hd
                                    JOIN tr_asset_project_hd ON tr_asset_disposal_hd.IdAssetProject = tr_asset_project_hd.IdAssetProject
                                    JOIN tr_project ON tr_asset_project_hd.IdProject = tr_project.IdProject
                                    JOIN ms_asset_kategori ON tr_asset_project_hd.IdAssetKat = ms_asset_kategori.IdAssetKat
                                    JOIN ms_asset_group ON ms_asset_kategori.IdMsAssetGroup = ms_asset_group.IdMsAssetGroup 
                                WHERE
                                    tr_asset_disposal_hd.IdDisposalHd  = '$IdDisposalHd' AND
                                    tr_asset_disposal_hd.StatusDisposalHd != 'a'
                            ");
$data_q0 = mysqli_fetch_assoc($q0);
$StatusDisposalHd = $data_q0['StatusDisposalHd'];
$IdAssetProject = $data_q0['IdAssetProject'];
$NmAsset  = $data_q0['NmAsset'];
$IdProjectOwner  = $data_q0['IdProjectOwner'];
$NmProjectOwner = $data_q0['NmProjectOwner'];
$PermintaanRequest = $data_q0['PermintaanRequest'];
$RequestPostBy = $data_q0['RequestPostBy'];
$RequestPostDate = $data_q0['RequestPostDate'];

$TanggalPerolehan = $data_q0['TanggalPerolehan'];
$HargaPerolehan  = $data_q0['HargaPerolehan'];
$NmAssetKat = $data_q0['NmAssetKat'];
$NmMsAssetGroup = $data_q0['NmMsAssetGroup'];

$IdProjectLokasi  = $data_q0['IdProjectLokasi'];
//$IdPpn = $data_q0['IdPpn'];
$IdPpn = $data_q0['IdPpn'] ?? null;

//echo 'IdPpn = ' . $IdPpn;
//mengabil tax
$q3 = mysqli_query($koneksi, "SELECT
                                    ms_tax.KetTax AS KetPpn
                                from
                                    ms_tax
                                where
                                    ms_tax.IdTax = '$IdPpn'
                            ");
$data_q3 = mysqli_fetch_assoc($q3);
$KetPpn = $data_q3['KetPpn'];


$NoTransaksiFinal = $data_q0['NoTransaksiFinal'] ?? null;


if ($IdProjectLokasi) {
    $q1 = mysqli_query($koneksi, "SELECT
                                        NmProject AS NmProjectLokasi
                                    FROM
                                        tr_project
                                    WHERE
                                        IdProject = '$IdProjectLokasi'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $NmProjectLokasi = $data_q1['NmProjectLokasi'];
    $LokasiAssetTampil = $IdProjectLokasi . ' - ' . $NmProjectLokasi;
} else {
    $LokasiAssetTampil = 'Not Detected';
}


//==========> CEK PENYUSUTAN
function selisihBulan($tanggalAwal, $tanggalAkhir)
{
    $start = new DateTime($tanggalAwal);
    $end   = new DateTime($tanggalAkhir);

    $diff  = $start->diff($end);
    $bulan = ($diff->y * 12) + $diff->m;

    $lastDayOfStartMonth = date('t', strtotime($tanggalAwal));
    $dayStart = (int)date('d', strtotime($tanggalAwal));

    if ($diff->d > 0 || $dayStart == $lastDayOfStartMonth) {
        $bulan++;
    }

    // koreksi khusus
    if ($dayStart == 1 && date('m', strtotime($tanggalAwal)) == 3) {
        if ($diff->d > 0) {
            $bulan--;
        }
    }

    return $bulan;
}

//Penyusutan terahir
$q2 = mysqli_query($koneksi, "SELECT 
                                    DATE_FORMAT(MAX(STR_TO_DATE(CONCAT('01-', Periode), '%d-%m-%Y')), '%m-%Y') AS PeriodePenyusutanTerakhir
                                FROM 
                                    tr_asset_penyusutan_hd
                                WHERE 
                                    StatusTrHd = 'b'
                            ");
$data_q2 = mysqli_fetch_assoc($q2);
$PeriodePenyusutanTerakhir = $data_q2['PeriodePenyusutanTerakhir'];


// Konversi ke tanggal akhir bulan
$TanggalPenyusutanAkhirGlobal = DateTime::createFromFormat('m-Y', $PeriodePenyusutanTerakhir)
    ->modify('last day of this month')
    ->format('Y-m-d');

$UmurEkonomis_tahun = $data_q0['UmurEkonomis_tahun'];
$UmurEkonomis_bulan = $UmurEkonomis_tahun * 12;
$TglTerakhirPenyusutanCek = date('Y-m-d', strtotime('+' . ($UmurEkonomis_bulan - 1) . ' month', strtotime($TanggalPerolehan)));

$TanggalPenyusutanAkhirSendiri = DateTime::createFromFormat('Y-m-d', $TglTerakhirPenyusutanCek)
    ->modify('last day of this month')
    ->format('Y-m-d');


if ($TanggalPenyusutanAkhirGlobal > $TanggalPenyusutanAkhirSendiri) {
    $TotalAkumulasiPenyusutan = $HargaPerolehan;
} else {
    //selisih bulan yang sudah disusutkan
    $SelisihBulanYangSudahDisusutkan = selisihBulan($TanggalPerolehan, $TanggalPenyusutanAkhirGlobal);
    $PenyusutanBulanan = round(($HargaPerolehan / $UmurEkonomis_bulan), 2);
    $TotalAkumulasiPenyusutan = $PenyusutanBulanan * $SelisihBulanYangSudahDisusutkan;
}

$BookValue = $HargaPerolehan - $TotalAkumulasiPenyusutan;

//acc
$AccTglDisposal = $data_q0['AccTglDisposal'];
$AccAction = $data_q0['AccAction'];
if ($AccAction == '1') {
    $AccActionKata = 'Asset Disposal by Sale';
} else if ($AccAction == '2') {
    $AccActionKata = 'Asset Disposal by Write-off';
} else {
    $AccActionKata = 'Check !';
}
$AccRemark = $data_q0['AccRemark'];
$AccInputBy = $data_q0['AccInputBy'];
$AccInputDate = $data_q0['AccInputDate'];

$DppFull = $data_q0['DppFull'];
$NilaiPpn = $data_q0['NilaiPpn'];
$DppLain = $data_q0['DppLain'];
$NetAmount = $data_q0['NetAmount'];


$Coa_AkumPenyusutan = $data_q0['Coa_AkumPenyusutan'];
$Coa_Aktiva = $data_q0['Coa_Aktiva'];

$NoRefDraft = 'ASD/' . $IdDisposalHd;

//echo 'NoRefDraft = ' . $NoRefDraft . '<br>';

$AlasanReject = $data_q0['AlasanReject'];
$RejectBy = $data_q0['RejectBy'];
$RejectDate = $data_q0['RejectDate'];

if ($NilaiPpn > 0) {
    $q4 = mysqli_query($koneksi, "SELECT
                                        IdTaxHd AS IdTaxHd_Fp,
                                        NoFaktur AS NoFaktur_Fp,
                                        StatusTaxHd
                                    FROM
                                        tr_tax_hd
                                    WHERE
                                        tr_tax_hd.NoDoc = '$NoTransaksiFinal' AND
                                        tr_tax_hd.StatusTaxHd in ('a','b')
                                ");
    $data_q4 = mysqli_fetch_assoc($q4);
    //$IdTaxHd_Fp = $data_q4['IdTaxHd_Fp'];
    //$NoFaktur_Fp = $data_q4['NoFaktur_Fp'];
    //$StatusTaxHd = $data_q4['StatusTaxHd'];

    $IdTaxHd_Fp = $data_q4['IdTaxHd_Fp'] ?? null;
    $NoFaktur_Fp = $data_q4['NoFaktur_Fp'] ?? null;
    $StatusTaxHd = $data_q4['StatusTaxHd'] ?? null;

    //echo 'IdTaxHd_Fp = ' . $IdTaxHd_Fp . '<br>';
    //echo 'NoFaktur_Fp = ' . $NoFaktur_Fp . '<br>';
}

?>

<!-- BUTTON ADN STATUS -->
<div class="row form-group">
    <div class="col">
        <a href="media?page=h002&<?php echo ('detail_1=' . $IdProjectOwner . '&detail_2=' . $IdAssetProject . '&detail_3=0'); ?>" class="btn btn-secondary btn-xs col-2" title="View Detail" target="_new">Asset Properties</a>
    </div>

    <!-- Status -->
    <div class="col">
        <?php
        if ($StatusDisposalHd != 'r') {

            //STATUS ARROW
            $statusSteps = [
                'b' => 1, // RWQUEST
                'c' => 2, // INPUT
                'd' => 3, // SUBMIT
                'e' => 4, // POSTED
                'f' => 5, // COMPLETED
            ];

            $activeStep = isset($statusSteps[$StatusDisposalHd]) ? $statusSteps[$StatusDisposalHd] : 0;

            $labels = ['REQUEST', 'INPUT', 'SUBMIT', 'POSTED', 'COMPLETED'];

            echo '<div class="row justify-content-end text-right align-items-center">';

            foreach ($labels as $index => $label) {
                $stepNumber = $index + 1;
                $badgeClass = ($stepNumber <= $activeStep) ? 'badge-warning' : 'badge-secondary';

                echo '
                    <div class="d-flex align-items-center">
                        <span class="badge ' . $badgeClass . ' text-xs mx-2">' . $label . '</span>';

                // Tambahkan panah kecuali di akhir
                if ($stepNumber < count($labels)) {
                    echo '<i class="fa-solid fa-angles-right mx-2"></i>';
                }

                echo '</div>';
            }

            echo '</div>';
        } else {
            echo '<div class="row">';
            echo '  <div class="col text-right">';
            echo '    <span class="badge badge-danger text-sm">REJECTED</span>';
            echo '  </div>';
            echo '</div>';
        }
        ?>

    </div>
</div>

<div class="row">
    <!-- REQUEST INFO -->
    <div class="col">
        <?php include 'Detail_Outstanding_Request.php';
        ?>
    </div>

    <!-- ASSET INFO -->
    <div class="col">
        <?php include 'Detail_Outstanding_AssetInfo.php';
        ?>
    </div>

    <!-- ACTION -->
    <div class="col">
        <?php include 'Detail_Outstanding_Action.php';
        ?>
    </div>
</div>

<?php
if ($StatusDisposalHd == 'e' or $StatusDisposalHd == 'f') {
?>
    <div class="row">
        <!-- TAX -->
        <div class="col">
            <?php include 'Detail_Outstanding_tax.php'; ?>
        </div>
    </div>
<?php
}
?>





<?php
if ($StatusDisposalHd == 'd') {
    echo "<div class='row'>";
    echo " <div class='col'>";
    include('Detail_Outstanding_JurnalDraft.php');
    echo " </div>";
    echo "</div>";
} else if ($StatusDisposalHd == 'e' or $StatusDisposalHd == 'f') {
    echo "<div class='row'>";
    echo " <div class='col'>";
    include('Detail_Outstanding_JurnalFinal.php'); // tanpa echo
    echo " </div>";
    echo "</div>";
}




?>


<input id="TanggalPenyusutanAkhirGlobal_view" value="<?php echo $TanggalPenyusutanAkhirGlobal; ?>" hidden readonly>
<input id="AccTglDisposal_view" value="<?php echo DatePendek($AccTglDisposal); ?>" hidden readonly>
<input id="AccAction_view" value="<?php echo $AccAction; ?>" hidden readonly>
<input id="AccRemark_view" value="<?php echo $AccRemark; ?>" hidden readonly>

<input id="BookValue_view" value="<?php echo $BookValue; ?>" hidden readonly>
<input id="DppFull_view" value="<?php echo $DppFull; ?>" hidden readonly>
<input id="HargaPerolehan_view" value="<?php echo $HargaPerolehan; ?>" hidden readonly>
<input id="IdProjectOwner_view" value="<?php echo $IdProjectOwner; ?>" hidden readonly>
<input id="Coa_AkumPenyusutan_view" value="<?php echo $Coa_AkumPenyusutan; ?>" hidden readonly>
<input id="TotalAkumulasiPenyusutan_view" value="<?php echo $TotalAkumulasiPenyusutan; ?>" hidden readonly>
<input id="Coa_Aktiva_view" value="<?php echo $Coa_Aktiva; ?>" hidden readonly>

<input id="AccTglDisposalPakai_view" value="<?php echo $AccTglDisposal; ?>" hidden readonly>

<input id="NoTransaksiFinal_view" value="<?php echo $NoTransaksiFinal; ?>" readonly hidden>
<input id="NmProjectOwner_view" value="<?php echo $NmProjectOwner; ?>" readonly hidden>