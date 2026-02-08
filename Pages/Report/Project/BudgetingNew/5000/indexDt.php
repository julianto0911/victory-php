<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


$UserId = $_SESSION['UserId'];
$UserName = $_SESSION['UserName'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$IdSysUserLoc = $_SESSION['IdSysUserLoc'];

$IdMenu = $_SESSION['IdMenu'];
$ValidasiAccess = $_SESSION['ValidasiAccess'];
$ValidasiInput = $_SESSION['ValidasiInput'];
$ValidasiPost = $_SESSION['ValidasiPost'];
$ValidasiApprove = $_SESSION['ValidasiApprove'];
$IdProjectAccess = $_SESSION['IdProjectAccess'];

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

$IdProjectHd = trim($_POST['IdProjectHd']);
$NmProjectHd = trim($_POST['NmProjectHd']);
$TabSet = trim($_POST['TabSet']);

$IdHeaderRap = 5; //Subkon settings

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/DateTigaDigit.php');
include('../../../../../Function/MixFuncAll.php');


//=====================> MAIN
$q0 = mysqli_query($koneksi, "SELECT
                                    tr_project_rap_hd.IdTrRapHd,
                                    tr_project_rap_dt.KdMsCoaProjectDt AS KdCoaDt,
                                    ms_coa_project_dt.NmMsCoaProjectDt AS NmCoaDt,
                                    SUM(tr_project_rap_dt.SubtotalRapDetail) AS TotalBudgetRap
                                FROM
                                    tr_project_rap_hd
                                    JOIN tr_project_rap_dt ON tr_project_rap_hd.IdTrRapHd = tr_project_rap_dt.IdTrRapHd
                                    JOIN ms_coa_project_dt ON tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                WHERE
                                    tr_project_rap_hd.IdProject = '$IdProjectHd' AND
                                    ms_coa_project_dt.KdMsCoaProjectHd = '$IdHeaderRap'  AND
                                    tr_project_rap_hd.StatusTrRapHd = 'd'
                                GROUP BY
                                    tr_project_rap_dt.KdMsCoaProjectDt
                            ");

//=====================> DATA LOADER
$SbaList = [];
$t01 = mysqli_query($koneksi, "SELECT 
                                    tr_spk_alatbeli_dt.KdMsCoaProjectDt AS KdCoaSbaList,
                                    tr_spk_alatbeli_dt.Qty AS QtySbaList,
                                    tr_spk_alatbeli_dt.DppSatuan AS DppSatuanSbaList,
                                    tr_spk_alatbeli_dt.TotalDpp AS TotalDppSbaList, 
                                    tr_spk_alatbeli_dt.IdAssetProject AS IdAssetSbaList,
                                    tr_spk_alatbeli_dt.NmAsset AS NmAssetSbaList,
                                    tr_spk_alatbeli_dt.UraianAlatDt AS UraianAlatSbaList,
                                    tr_spk_alatbeli_hd.IdSpkAlatbeliHd AS IdSbaHdList,
                                    tr_spk_alatbeli_dt.IdAlatBeliDt  AS IdSbaDtList,
                                    tr_spk_alatbeli_hd.TgkSpkAlatbeliHd AS TglSpkSbaList,
                                    tr_spk_alatbeli_hd.IdSupplier AS IdSupplierSbaList,
                                    ms_supplier.NmSupplier AS NmSupplierSbaList

                                FROM
                                    tr_spk_alatbeli_hd
                                    JOIN tr_spk_alatbeli_dt ON tr_spk_alatbeli_hd.IdSpkAlatbeliHd = tr_spk_alatbeli_dt.IdSpkAlatbeliHd
                                    JOIN ms_supplier ON tr_spk_alatbeli_hd.IdSupplier = ms_supplier.IdSupplier
                                WHERE
                                    tr_spk_alatbeli_hd.StatusSpkAlatbeliHd  not in('v','r','a','b') AND
                                    tr_spk_alatbeli_hd.IdProject = '$IdProjectHd'
                                ");

while ($row = mysqli_fetch_assoc($t01)) {
    $SbaList[$row['KdCoaSbaList']][] = [
        'KdCoaSbaList'              => $row['KdCoaSbaList'],
        'QtySbaList'                => $row['QtySbaList'],
        'DppSatuanSbaList'          => $row['DppSatuanSbaList'],
        'TotalDppSbaList'           => $row['TotalDppSbaList'],
        'IdAssetSbaList'            => $row['IdAssetSbaList'],
        'NmAssetSbaList'            => $row['NmAssetSbaList'],
        'UraianAlatSbaList'         => $row['UraianAlatSbaList'],
        'IdSbaHdList'               => $row['IdSbaHdList'],
        'IdSbaDtList'               => $row['IdSbaDtList'],
        'TglSpkSbaList'             => $row['TglSpkSbaList'],
        'IdSupplierSbaList'         => $row['IdSupplierSbaList'],
        'NmSupplierSbaList'         => $row['NmSupplierSbaList'],
    ];
}


$SsaList = [];
$t04 = mysqli_query($koneksi, "SELECT 
                                    tr_spk_finalsewaalat_dt.KdMsCoaProjectDt AS KdCoaSbaList,
                                    tr_spk_finalsewaalat_dt.QtySewaDt AS QtySbaList,
                                    tr_spk_finalsewaalat_dt.DppSatuan AS DppSatuanSbaList,
                                    tr_spk_finalsewaalat_dt.TotalDpp AS TotalDppSbaList,
                                    '-' AS IdAssetSbaList,
                                    tr_spk_finalsewaalat_dt.NmAlatSewaDt AS NmAssetSbaList,
                                    tr_spk_finalsewaalat_dt.UraianSewaDt AS UraianAlatSbaList,
                                    tr_spk_finalsewaalat_hd.IdSpkSewaHd AS IdSbaHdList,
                                    tr_spk_finalsewaalat_dt.IdSpkSewaDt  AS IdSbaDtList,
                                    tr_spk_finalsewaalat_hd.TglSpKSewaHd AS TglSpkSbaList,
                                    tr_spk_finalsewaalat_hd.IdSupplier AS IdSupplierSbaList,
                                    ms_supplier.NmSupplier AS NmSupplierSbaList

                                FROM
                                    tr_spk_finalsewaalat_hd
                                    JOIN tr_spk_finalsewaalat_dt ON tr_spk_finalsewaalat_hd.IdSpkSewaHd = tr_spk_finalsewaalat_dt.IdSpkSewaHd
                                    JOIN ms_supplier ON tr_spk_finalsewaalat_hd.IdSupplier = ms_supplier.IdSupplier
                                WHERE
                                    tr_spk_finalsewaalat_hd.StatusSpkSewaHd  not in('v','r','a','b') AND
                                    tr_spk_finalsewaalat_hd.IdProject = '$IdProjectHd'
                                ");

while ($row = mysqli_fetch_assoc($t04)) {
    $SsaList[$row['KdCoaSbaList']][] = [
        'KdCoaSbaList'              => $row['KdCoaSbaList'],
        'QtySbaList'                => $row['QtySbaList'],
        'DppSatuanSbaList'          => $row['DppSatuanSbaList'],
        'TotalDppSbaList'           => $row['TotalDppSbaList'],
        'IdAssetSbaList'            => $row['IdAssetSbaList'],
        'NmAssetSbaList'            => $row['NmAssetSbaList'],
        'UraianAlatSbaList'         => $row['UraianAlatSbaList'],
        'IdSbaHdList'               => $row['IdSbaHdList'],
        'IdSbaDtList'               => $row['IdSbaDtList'],
        'TglSpkSbaList'             => $row['TglSpkSbaList'],
        'IdSupplierSbaList'         => $row['IdSupplierSbaList'],
        'NmSupplierSbaList'         => $row['NmSupplierSbaList'],
    ];
}


$SmaList = [];
$t05 = mysqli_query($koneksi, "SELECT 
                                    tr_spk_maintainalat_dt.KdMsCoaProjectDt AS KdCoaSbaList,
                                    tr_spk_maintainalat_dt.Qty AS QtySbaList,
                                    tr_spk_maintainalat_dt.DppSatuan AS DppSatuanSbaList,
                                    tr_spk_maintainalat_dt.TotalDpp AS TotalDppSbaList, 
                                    tr_spk_maintainalat_dt.IdAssetProject AS IdAssetSbaList,
                                    '-' AS NmAssetSbaList,
                                    tr_spk_maintainalat_dt.UraianMainAlatDt AS UraianAlatSbaList,
                                    tr_spk_maintainalat_hd.IdSpkMainAlatHd AS IdSbaHdList,
                                    tr_spk_maintainalat_dt.IdMainAlatDt  AS IdSbaDtList,
                                    tr_spk_maintainalat_hd.TglSpkAlatMainHd AS TglSpkSbaList,
                                    tr_spk_maintainalat_hd.IdSupplier AS IdSupplierSbaList,
                                    ms_supplier.NmSupplier AS NmSupplierSbaList

                                FROM
                                    tr_spk_maintainalat_hd
                                    JOIN tr_spk_maintainalat_dt ON tr_spk_maintainalat_hd.IdSpkMainAlatHd = tr_spk_maintainalat_dt.IdSpkMainAlatHd
                                    JOIN ms_supplier ON tr_spk_maintainalat_hd.IdSupplier = ms_supplier.IdSupplier
                                WHERE
                                    tr_spk_maintainalat_hd.StatusSpkAlatMainHd  not in('v','r','a','b') AND
                                    tr_spk_maintainalat_hd.IdProject = '$IdProjectHd'
                                ");

while ($row = mysqli_fetch_assoc($t05)) {
    $SmaList[$row['KdCoaSbaList']][] = [
        'KdCoaSbaList'              => $row['KdCoaSbaList'],
        'QtySbaList'                => $row['QtySbaList'],
        'DppSatuanSbaList'          => $row['DppSatuanSbaList'],
        'TotalDppSbaList'           => $row['TotalDppSbaList'],
        'IdAssetSbaList'            => $row['IdAssetSbaList'],
        'NmAssetSbaList'            => $row['NmAssetSbaList'],
        'UraianAlatSbaList'         => $row['UraianAlatSbaList'],
        'IdSbaHdList'               => $row['IdSbaHdList'],
        'IdSbaDtList'               => $row['IdSbaDtList'],
        'TglSpkSbaList'             => $row['TglSpkSbaList'],
        'IdSupplierSbaList'         => $row['IdSupplierSbaList'],
        'NmSupplierSbaList'         => $row['NmSupplierSbaList'],
    ];
}

$MvbList = [];
$t06 = mysqli_query($koneksi, "SELECT 
                                    tr_manualbill.IdProject AS IdProject_MvbList,
                                    tr_manualbill_dt.KdMsCoaProjectDt AS KdCoaDt_MvbList,
                                    tr_manualbill.IdMvb,
                                    tr_manualbill_dt.NmDetailMvb AS NmBarangMvbList,
                                    tr_manualbill_dt.NilaiDpp AS NilaiDpp_MvbList,
                                    tr_manualbill.StatusMvb,
                                    tr_manualbill_dt.IdMvbDt AS IdMvbDt_MvbList,
                                    tr_manualbill.KetMvb AS KetMvbHd_MvbList,
                                    tr_manualbill.IdSupplier AS IdSupplier_MvbList,
                                    ms_supplier.NmSupplier AS NmSupplier_MvbList,
                                    tr_manualbill.InvDate AS InvDate_MvbList,
                                    tr_manualbill.PaySchDate AS PaySchDate_MvbList,
                                    tr_manualbill.NoReffBayar AS NoReffBayar_MvbList
                                FROM 
                                    tr_manualbill
                                    JOIN tr_manualbill_dt ON tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb
                                    JOIN ms_supplier ON tr_manualbill.IdSupplier = ms_supplier.IdSupplier
                                WHERE
                                    tr_manualbill.StatusMvb not in ('v','y','b','a')
                                ");

while ($row = mysqli_fetch_assoc($t06)) {
    $MvbList[$row['KdCoaDt_MvbList']][$row['IdProject_MvbList']][] = [
        'IdMvbDt_MvbList'       => $row['IdMvbDt_MvbList'],
        'IdMvb'                 => $row['IdMvb'],
        'NmBarangMvbList'       => $row['NmBarangMvbList'],
        'NilaiDpp_MvbList'      => $row['NilaiDpp_MvbList'],
        'StatusMvb'             => $row['StatusMvb'],
        'KetMvbHd_MvbList'      => $row['KetMvbHd_MvbList'],
        'IdSupplier_MvbList'    => $row['IdSupplier_MvbList'],
        'NmSupplier_MvbList'    => $row['NmSupplier_MvbList'],
        'InvDate_MvbList'       => $row['InvDate_MvbList'],
        'PaySchDate_MvbList'    => $row['PaySchDate_MvbList'],
        'NoReffBayar_MvbList'   => $row['NoReffBayar_MvbList'],
    ];
}



$GrList = [];
$t02 = mysqli_query($koneksi, "SELECT 
                                    tr_gr_alat_hd.IdPoHd AS IdPoHd_Gr,
                                    tr_gr_alat_dt.IdTransaksiDt AS IdSpkDt_Gr,
                                    SUM(tr_gr_alat_dt.QtyTerima) AS TotalQtyTerima_Gr
                                FROM
                                    tr_gr_alat_hd
                                    JOIN tr_gr_alat_dt ON tr_gr_alat_hd.IdGrAlatHd = tr_gr_alat_dt.IdGrAlatHd
                                    JOIN tr_sewaalat_payment ON tr_gr_alat_hd.IdPayment = tr_sewaalat_payment.IdSewaPayment
                                WHERE
                                    tr_gr_alat_hd.IdProject  = '$IdProjectHd' AND
                                    tr_gr_alat_hd.StatusGrAlatHd = 'e' AND
                                    tr_sewaalat_payment.StatusSewaPay = 'd'
                                GROUP BY
                                    tr_gr_alat_hd.IdPoHd,
                                    tr_gr_alat_dt.IdTransaksiDt
                                ");

while ($row = mysqli_fetch_assoc($t02)) {
    $entry = [
        'TotalQtyTerima_Gr'   => $row['TotalQtyTerima_Gr'],
    ];

    $GrList[$row['IdPoHd_Gr']][$row['IdSpkDt_Gr']] = $entry;
}



// ==================> HITUNG TOTAL PO (SBA)
function getTotalPoPerCode($SbaList, $SsaList, $SmaList, $MvbList, $KdCoaDt, $IdProject)
{
    $total = 0;

    // ====== SBA
    if (isset($SbaList[$KdCoaDt])) {
        foreach ($SbaList[$KdCoaDt] as $row) {
            $total += floatval($row['TotalDppSbaList']);
        }
    }

    // ====== SSA
    if (isset($SsaList[$KdCoaDt])) {
        foreach ($SsaList[$KdCoaDt] as $row) {
            $total += floatval($row['TotalDppSbaList']);
        }
    }

    // ====== SMA
    if (isset($SmaList[$KdCoaDt])) {
        foreach ($SmaList[$KdCoaDt] as $row) {
            $total += floatval($row['TotalDppSbaList']);
        }
    }

    // ====== MVB
    if (isset($MvbList[$KdCoaDt][$IdProject])) {
        foreach ($MvbList[$KdCoaDt][$IdProject] as $row) {
            $total += floatval($row['NilaiDpp_MvbList']);
        }
    }
    return $total;
}

// ==================> HITUNG TOTAL PAID (SBA)
function getGrandTotalPaid(
    $SbaList,
    $SsaList,
    $SmaList,
    $MvbList,
    $GrList,
    $KdCoaDt,
    $IdProject
) {

    $totalPaid = 0;

    $countPaid = function($row) use ($GrList, &$totalPaid) {

        $IdHd = $row['IdSbaHdList'];
        $IdDt = $row['IdSbaDtList'];
        $Dpp  = floatval($row['DppSatuanSbaList']);

        // ✅ cukup pakai GR sebagai validasi
        if (!isset($GrList[$IdHd][$IdDt])) return;

        $QtyGr = floatval(
            $GrList[$IdHd][$IdDt]['TotalQtyTerima_Gr']
        );

        $totalPaid += ($QtyGr * $Dpp);
    };


    // ===== SBA
    if (isset($SbaList[$KdCoaDt])) {
        foreach ($SbaList[$KdCoaDt] as $row) {
            $countPaid($row);
        }
    }

    // ===== SSA
    if (isset($SsaList[$KdCoaDt])) {
        foreach ($SsaList[$KdCoaDt] as $row) {
            $countPaid($row);
        }
    }

    // ===== SMA
    if (isset($SmaList[$KdCoaDt])) {
        foreach ($SmaList[$KdCoaDt] as $row) {
            $countPaid($row);
        }
    }

    // ===== MVB
    if (isset($MvbList[$KdCoaDt][$IdProject])) {

        foreach ($MvbList[$KdCoaDt][$IdProject] as $row) {

            $NilaiMvb = floatval($row['NilaiDpp_MvbList']);

            // valid paid kalau punya NoReff
            if (!empty($row['NoReffBayar_MvbList'])) {
                $totalPaid += $NilaiMvb;
            }
        }
    }

    return $totalPaid;
}



function getGrandTotalBudgetFromLoop($q0)
{
    $total = 0;

    // Simpan pointer query agar bisa diulang
    mysqli_data_seek($q0, 0);

    while ($data = mysqli_fetch_assoc($q0)) {
        $total += $data['TotalBudgetRap'];
    }

    // Kembalikan pointer ke awal untuk loop utama
    mysqli_data_seek($q0, 0);

    return $total;
}

//GT
// ==================> total Po
function getGrandTotalPo($q0, $SbaList, $SsaList, $SmaList, $MvbList, $IdProject)
{
    $totalPo = 0;

    mysqli_data_seek($q0, 0);
    while ($row = mysqli_fetch_assoc($q0)) {

        $KdCoaDt = $row['KdCoaDt'];

        $totalPo += getTotalPoPerCode(
            $SbaList,
            $SsaList,
            $SmaList,
            $MvbList,
            $KdCoaDt,
            $IdProject
        );
    }
    mysqli_data_seek($q0, 0);

    return $totalPo;
}

// ==================> total paid
function getGrandTotalPaidAll(
    $q0,
    $SbaList,
    $SsaList,
    $SmaList,
    $GrList,
    $MvbList,
    $IdProject
) {

    $totalPaid = 0;
    $usedCoa   = []; // cegah double COA

    mysqli_data_seek($q0, 0);

    while ($row = mysqli_fetch_assoc($q0)) {

        $KdCoaDt = $row['KdCoaDt'];

        // anti double count
        if (isset($usedCoa[$KdCoaDt])) {
            continue;
        }
        $usedCoa[$KdCoaDt] = true;

        $totalPaid += getGrandTotalPaid(
            $SbaList,
            $SsaList,
            $SmaList,
            $MvbList,
            $GrList,
            $KdCoaDt,
            $IdProject
        );
    }

    mysqli_data_seek($q0, 0);

    return $totalPaid;
}




//values
$Gt_Budget  = getGrandTotalBudgetFromLoop($q0);
$Gt_Po      = getGrandTotalPo($q0, $SbaList, $SsaList, $SmaList, $MvbList, $IdProjectHd);
$Gt_Paid = getGrandTotalPaidAll(
    $q0,
    $SbaList,
    $SsaList,
    $SmaList,
    $GrList,
    $PaymentList,
    $MvbList,
    $NcbList,
    $IdProjectHd
);

$Persen_Gt_PoVsBudget = ($Gt_Po / $Gt_Budget) * 100;
$Persen_Gt_PaidVsBudget = ($Gt_Paid / $Gt_Budget) * 100;


?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="<?php echo ADMINLTE3_BASE_PATH; ?>/dist/js/adminlte.min.js"></script>

<!-- RESUME FIELD -->
<div id="WrapperTab<?= $TabSet ?>" class="row form-group">
    <div class='col'>
        <div class="card border border-warning" style="box-shadow: 0 0 10px 3px rgba(153, 197, 48, 0.8);">

            <div class="card-header py-2 px-3 d-flex align-items-center ">
                <h3 class="card-title w-100 text-sm mb-0 mt-2">
                    <div class="row">
                        
                        <div class="col-sm-2"><b>RESUME 5000</b></div>
                        <div class="col-sm-1">
                            <button id="ToggleAllCards<?= $TabSet ?>" 
                                    class="btn btn-outline-primary btn-xs col-12"
                                    title="Expand / Collapse All">
                                <i class="fas fa-plus"></i> Expand All
                            </button>
                        </div>
                        <div class="col-sm-1">
                            <button class="btn btn-outline-warning btn-xs col-12" onclick="ExportSummary<?php echo $TabSet; ?>()"><i class="fa-regular fa-file-excel"></i> Summary</button>
                        </div>
                        
                        <div class="col-sm-1">
                            <button class="btn btn-outline-warning btn-xs col-12" onclick="ExportAllDetail<?php echo $TabSet; ?>()"><i class="fa-regular fa-file-excel"></i> Detail</button>
                        </div>
                        
                        
                        <div class="col-sm"><span class="badge border border-info  text-sm col-12"><?php echo fmtQty2($Gt_Budget); ?></span></div>
                        <div class="col-sm"><span class="badge  border border-success  text-sm col-12"><?php echo fmtQty2($Gt_Po); ?></span></div>
                        <div class="col-sm-1"><span class="badge  border border-success  text-sm col-12"><?php echo fmtQty2($Persen_Gt_PoVsBudget); ?></span></div>
                        <div class="col-sm"><span class="badge  border border-danger  text-sm col-12"><?php echo fmtQty2($Gt_Paid); ?></span></div>
                        <div class="col-sm-1"><span class="badge  border border-danger  text-sm col-12"><?php echo fmtQty2($Persen_Gt_PaidVsBudget); ?></span></div>
                    </div>
                </h3>

                <div class="card-tools ml-auto d-flex">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-plus fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times fa-xs"></i>
                    </button>

                </div>
            </div>


        </div>
    </div>
</div>



<?php
while ($data_q0 = mysqli_fetch_assoc($q0)) {
    $IdTrRapHd = $data_q0['IdTrRapHd'];
    $KdCoaDt = $data_q0['KdCoaDt'];
    $NmCoaDt = ucfirst(strtolower($data_q0['NmCoaDt']));

    $TotalBudgetRap = $data_q0['TotalBudgetRap'];

    $NamaFile = 'Budgeting_' . $IdProjectHd . '_' . $KdCoaDt;
    $TableId = "TableId_" . $KdCoaDt . "_" . $TabSet;

    $TotalPoPerCode = getTotalPoPerCode(
        $SbaList,
        $SsaList,
        $SmaList,
        $MvbList,
        $KdCoaDt,
        $IdProjectHd
    );

    $TotalBayarPerCode = getGrandTotalPaid(
        $SbaList,
        $SsaList,
        $SmaList,
        $MvbList,
        $GrList,
        $KdCoaDt,
        $IdProjectHd
    );

    $PersenPoVsBudget = ($TotalPoPerCode / $TotalBudgetRap) * 100;
    $PersenBayarVsBudget = ($TotalBayarPerCode / $TotalBudgetRap) * 100;


    echo '  <div class="card card-warning card-outline collapsed-card">';
    echo '      <div class="card-header py-2 px-3 d-flex align-items-center">';
    echo '          <h3 class="card-title w-100 text-sm mb-0">';
    echo '              <div class="row">';
    echo '                  <div class="col-sm-4">' . $KdCoaDt . ' - ' . $NmCoaDt . '</div>';
    echo '                  <div class="col-sm-1"></div>';
    echo '                  <div class="col-sm"><span class="badge border border-info  text-sm col-12">' . fmtQty2($TotalBudgetRap) . '</span></div>';
    echo '                  <div class="col-sm"><span class="badge border border-success  text-sm col-12">' . fmtQty2($TotalPoPerCode) . '</span></div>';
    echo '                  <div class="col-sm-1"><span class="badge  border border-success  text-sm col-12">' . fmtQty2($PersenPoVsBudget) . ' % </span></div>';
    echo '                  <div class="col-sm"><span class="badge  border border-danger  text-sm col-12">' . fmtQty2($TotalBayarPerCode) . '</span></div>';
    echo '                  <div class="col-sm-1"><span class="badge  border border-danger  text-sm col-12">' . fmtQty2($PersenBayarVsBudget) . ' % </span></div>';
    echo '              </div>';
    echo '          </h3>';
    echo '          <div class="card-tools ml-auto d-flex">';
    echo '              <button type="button" class="btn btn-tool " data-card-widget="collapse">';
    echo '                  <i class="fas fa-plus fa-xs"></i>';
    echo '              </button>';
    echo '              <button type="button" class="btn btn-tool " data-card-widget="maximize">';
    echo '                  <i class="fas fa-expand fa-xs"></i>';
    echo '              </button>';
    echo '              <button type="button" class="btn btn-tool" data-card-widget="remove">';
    echo '                  <i class="fas fa-times fa-xs"></i>';
    echo '              </button>';
    echo '          </div>';
    echo '      </div>';
    echo '      <div class="card-body">';
    echo '          <div class="table-responsive">';
    echo '              <table class="table table-sm table-hover text-nowrap "  id="' . $TableId . '">';
    echo '                  <thead>';
    echo '                      <tr>';
    echo '                          <th>PO No</th>';
    echo '                          <th>PO Date</th>';
    echo '                          <th>Vendor Code</th>';
    echo '                          <th>Vendor Name</th>';
    echo '                          <th>Id Dt</th>';
    echo '                          <th>Item Code</th>';
    echo '                          <th>Item Name</th>';
    echo '                          <th>Item Desc</th>';
    echo '                          <th class ="text-right">Qty</th>';
    echo '                          <th class ="text-right">Unit Price</th>';
    echo '                          <th class ="text-right">PO Amount</th>';
    echo '                          <th class ="text-right">Paid Amount</th>';
    echo '                      </tr>';
    echo '                  </thead>';
    echo '                  <tbody>';

    $TotalPoPerCode = 0;
    $TotalBayarPerCode = 0;

    //SBA
    if (isset($SbaList[$KdCoaDt])) {
        foreach ($SbaList[$KdCoaDt] as $detailSba) {
            $IdSbaHdList            = $detailSba['IdSbaHdList'];
            $IdSbaDtList            = $detailSba['IdSbaDtList'];
            $TglSpkSbaList          = $detailSba['TglSpkSbaList'];
            $IdSupplierSbaList      = $detailSba['IdSupplierSbaList'];
            $NmSupplierSbaList      = $detailSba['NmSupplierSbaList'];

            $IdAssetSbaList         = $detailSba['IdAssetSbaList'];
            $NmAssetSbaList         = $detailSba['NmAssetSbaList'];
            $UraianAlatSbaList      = $detailSba['UraianAlatSbaList'];

            $QtySbaList             = $detailSba['QtySbaList'];
            $DppSatuanSbaList       = $detailSba['DppSatuanSbaList'];
            $TotalDppSbaList        = $detailSba['TotalDppSbaList'];

            

            // CEK ADA GR ATAU TIDAK
            if (isset($GrList[$IdSbaHdList][$IdSbaDtList])) {
                $TotalQtyTerima_Gr = $GrList[$IdSbaHdList][$IdSbaDtList]['TotalQtyTerima_Gr'];
            } else {
                $TotalQtyTerima_Gr = 0;
            }
               


            $TotalDppPaid = $TotalQtyTerima_Gr * $DppSatuanSbaList;


            echo "
                <tr>
                    <td>$IdSbaHdList</td>
                    <td>" . DateTigaDigit($TglSpkSbaList) . "</td>
                    <td>$IdSupplierSbaList</td>
                    <td>$NmSupplierSbaList</td>
                    <td>$IdSbaDtList</td>
                    <td>$IdAssetSbaList</td>
                    <td>$NmAssetSbaList</td>
                    <td>$UraianAlatSbaList</td>
                    <td class ='text-right'>" . fmtQty2($QtySbaList) . "</td>
                    <td class ='text-right'>" . fmtQty2($DppSatuanSbaList) . "</td>
                    <td class ='text-right'>" . fmtQty2($TotalDppSbaList) . "</td>
                    <td class ='text-right'>" . fmtQty2($TotalDppPaid) . "</td>
                </tr>
            ";

            $TotalPoPerCode    = $TotalPoPerCode +  $TotalDppSbaList;
            $TotalBayarPerCode = $TotalBayarPerCode + $TotalDppPaid;
        }
    }

    //SSA
    if (isset($SsaList[$KdCoaDt])) {
        foreach ($SsaList[$KdCoaDt] as $detailSba) {
            $IdSbaHdList            = $detailSba['IdSbaHdList'];
            $IdSbaDtList            = $detailSba['IdSbaDtList'];
            $TglSpkSbaList          = $detailSba['TglSpkSbaList'];
            $IdSupplierSbaList      = $detailSba['IdSupplierSbaList'];
            $NmSupplierSbaList      = $detailSba['NmSupplierSbaList'];

            $IdAssetSbaList         = $detailSba['IdAssetSbaList'];
            $NmAssetSbaList         = $detailSba['NmAssetSbaList'];
            $UraianAlatSbaList      = $detailSba['UraianAlatSbaList'];

            $QtySbaList             = $detailSba['QtySbaList'];
            $DppSatuanSbaList       = $detailSba['DppSatuanSbaList'];
            $TotalDppSbaList        = $detailSba['TotalDppSbaList'];

            
            if (isset($GrList[$IdSbaHdList][$IdSbaDtList])) {
                $TotalQtyTerima_Gr = $GrList[$IdSbaHdList][$IdSbaDtList]['TotalQtyTerima_Gr'];
            } else {
                $TotalQtyTerima_Gr = 0;
            }


            $TotalDppPaid = $TotalQtyTerima_Gr * $DppSatuanSbaList;
            
            
            //helper
            /*
            if($IdSbaHdList == 'VUK/SSA/25/01/0011'){
                echo $IdSbaHdList.'<br>';
                echo 'IdDt = '.$IdSbaDtList.'<br>';
                echo 'Qty SPK = '.$QtySbaList.'<br>';
                echo 'TotalQtyTerima_Gr = '.$TotalQtyTerima_Gr.'<br>';
                 echo 'IdPayment_Pay = '.$IdPayment_Pay.'<br>';
                
                
                echo '===================<br>';
            }
            */
            




            echo "
                <tr>
                    <td>$IdSbaHdList</td>
                    <td>" . DateTigaDigit($TglSpkSbaList) . "</td>
                    <td>$IdSupplierSbaList</td>
                    <td>$NmSupplierSbaList</td>
                    <td>$IdSbaDtList</td>
                    <td>$IdAssetSbaList</td>
                    <td>$NmAssetSbaList</td>
                    <td>$UraianAlatSbaList</td>
                    <td class ='text-right'>" . fmtQty2($QtySbaList) . "</td>
                    <td class ='text-right'>" . fmtQty2($DppSatuanSbaList) . "</td>
                    <td class ='text-right'>" . fmtQty2($TotalDppSbaList) . "</td>
                    <td class ='text-right'>" . fmtQty2($TotalDppPaid) . "</td>
                </tr>
            ";

            $TotalPoPerCode    = $TotalPoPerCode +  $TotalDppSbaList;
            $TotalBayarPerCode = $TotalBayarPerCode + $TotalDppPaid;
        }
    }

    //SMA
    if (isset($SmaList[$KdCoaDt])) {
        foreach ($SmaList[$KdCoaDt] as $detailSba) {
            $IdSbaHdList            = $detailSba['IdSbaHdList'];
            $IdSbaDtList            = $detailSba['IdSbaDtList'];
            $TglSpkSbaList          = $detailSba['TglSpkSbaList'];
            $IdSupplierSbaList      = $detailSba['IdSupplierSbaList'];
            $NmSupplierSbaList      = $detailSba['NmSupplierSbaList'];

            $IdAssetSbaList         = $detailSba['IdAssetSbaList'];
            $NmAssetSbaList         = $detailSba['NmAssetSbaList'];
            $UraianAlatSbaList      = $detailSba['UraianAlatSbaList'];

            $QtySbaList             = $detailSba['QtySbaList'];
            $DppSatuanSbaList       = $detailSba['DppSatuanSbaList'];
            $TotalDppSbaList        = $detailSba['TotalDppSbaList'];

            

            // CEK ADA GR ATAU TIDAK
            if (isset($GrList[$IdSbaHdList][$IdSbaDtList])) {
                $TotalQtyTerima_Gr = $GrList[$IdSbaHdList][$IdSbaDtList]['TotalQtyTerima_Gr'];
            } else {
                $TotalQtyTerima_Gr = 0;
            }
                


            $TotalDppPaid = $TotalQtyTerima_Gr * $DppSatuanSbaList;


            echo "
                <tr>
                    <td>$IdSbaHdList</td>
                    <td>" . DateTigaDigit($TglSpkSbaList) . "</td>
                    <td>$IdSupplierSbaList</td>
                    <td>$NmSupplierSbaList</td>
                    <td>$IdSbaDtList</td>
                    <td>$IdAssetSbaList</td>
                    <td>$NmAssetSbaList</td>
                    <td>$UraianAlatSbaList</td>
                    <td class ='text-right'>" . fmtQty2($QtySbaList) . "</td>
                    <td class ='text-right'>" . fmtQty2($DppSatuanSbaList) . "</td>
                    <td class ='text-right'>" . fmtQty2($TotalDppSbaList) . "</td>
                    <td class ='text-right'>" . fmtQty2($TotalDppPaid) . "</td>
                </tr>
            ";

            $TotalPoPerCode    = $TotalPoPerCode +  $TotalDppSbaList;
            $TotalBayarPerCode = $TotalBayarPerCode + $TotalDppPaid;
        }
    }

    //MVB
    if (!empty($MvbList[$KdCoaDt][$IdProjectHd])) {

        foreach ($MvbList[$KdCoaDt][$IdProjectHd] as $detailMvb) {

            $IdDtOnPoList   = $detailMvb['IdMvbDt_MvbList'];
            $IdBarangList  = '-';
            $NmBarangList  = $detailMvb['NmBarangMvbList'];
            $KetBarangList = '-';

            $IdSupplierList = $detailMvb['IdSupplier_MvbList'];
            $NmSupplierList = $detailMvb['NmSupplier_MvbList'];


            $TglPoList      = $detailMvb['InvDate_MvbList'];

            $IdMvbList = $detailMvb['IdMvb'];
            $QtyMvbList = 1;
            $DppSatuanSbaList = (float)$detailMvb['NilaiDpp_MvbList'];
            $TotalDppSbaList =  $QtyMvbList * $DppSatuanSbaList;


            $NoReffBayar_MvbList = $detailMvb['NoReffBayar_MvbList'];



            // payment
            if (isset($NcbList[$NoReffBayar_MvbList])) {

                $data = $NcbList[$NoReffBayar_MvbList];

                $TglBayarPayment   = $data['TglBayar_Ncb'];
                $TotalDppPaid = $DppSatuanSbaList;
            } else {

                $TglBayarPayment = '-';
                $TotalDppPaid = 0;
            }

            $TotalPoPerCode += $DppSatuanSbaList;
            $TotalBayarPerCode += $TotalDppPaid;


            echo "
                <tr>
                    <td>$IdMvbList</td>
                    <td>" . DateTigaDigit($TglPoList) . "</td>
                    <td>$IdSupplierList</td>
                    <td>$NmSupplierList</td>
                    <td>$IdDtOnPoList</td>
                    <td>$IdBarangList</td>
                    <td>$NmBarangList</td>
                    <td>$KetBarangList</td>


                    
                    <td class='text-right'>" . fmtQty2($QtyMvbList) . "</td>
                    <td class='text-right'>" . fmtQty2($DppSatuanSbaList) . "</td>
                    <td class='text-right'>" . fmtQty2($TotalDppSbaList) . "</td>
                    <td class='text-right'>" . fmtQty2($TotalDppPaid) . "</td>
                </tr>
            ";
        }
    }

    echo '                  </tbody>';
    echo '                  <tfoot>';
    echo '                      <tr>';
    echo '                          <th></th>';
    echo '                          <th></th>';
    echo '                          <th></th>';
    echo '                          <th></th>';
    echo '                          <th></th>';
    echo '                          <th></th>';
    echo '                          <th></th>';
    echo '                          <th></th>';
    echo '                          <th></th>';
    echo '                          <th></th>';
    echo '                          <th class ="text-right">' . fmtQty2($TotalPoPerCode) . '</th>';
    echo '                          <th class ="text-right">' . fmtQty2($TotalBayarPerCode) . '</th>';
    echo '                      </tr>';
    echo '                  </tfoot>';
    echo '              </table>';

    $AllTablesMeta[] = [
        'id' => $TableId,
        'title' => $NamaFile
    ];

    echo '          </div>';
    echo '      </div>';
    echo '  </div>';

    $SummaryExcel[] = [
        'Kode' => $KdCoaDt,
        'Nama' => $NmCoaDt,
        'Budget' => $TotalBudgetRap,
        'TotalPO' => $TotalPoPerCode,
        'PersenPO' => $PersenPoVsBudget,
        'TotalBayar' => $TotalBayarPerCode,
        'PersenBayar' => $PersenBayarVsBudget
    ];
}

?>
<style>
    .card-warning.card-outline {
        border-top: none !important;
        border-left: none !important;
        border-right: none !important;
    }

    .card-warning.card-outline>.card-header {
        border-bottom: 1px solid #ffc107 !important;
        /* warna kuning */
    }
</style>

<script>
    $(function() {
        <?php foreach ($AllTablesMeta as $t): ?>
            var table = $("#<?= $t['id'] ?>").DataTable({
                paging: false,
                searching: true,
                ordering: true,
                info: true,
                autoWidth: false,
                responsive: false,
                order: [1, "asc"],
                buttons: [{
                        extend: "copy",
                        className: "btn-xs mr-2"
                    },
                    {
                        extend: "csv",
                        className: "btn-xs mr-2",
                        title: "<?= $t['title'] ?>"
                    },
                    {
                        extend: "excel",
                        className: "btn-xs mr-2",
                        title: "<?= $t['title'] ?>",
                        footer: true
                    },
                    {
                        extend: "pdf",
                        className: "btn-xs mr-2",
                        title: "<?= $t['title'] ?>",
                        footer: true
                    },
                    {
                        extend: "print",
                        className: "btn-xs mr-2",
                        title: "<?= $t['title'] ?>",
                        footer: true,
                        customize: function(win) {
                            $(win.document.head).append(`
                                <style>
                                        @page {
                                        size: auto;   /* wajib, supaya orientasi muncul kembali */
                                    }

                                    @media print {
                                        tfoot {
                                            display: table-row-group;
                                        }
                                        thead {
                                            display: table-header-group;
                                        }
                                    }
                                </style>
                            `);
                        }
                    }
                ]
            });

            table.buttons().container()
                .appendTo('#<?= $t['id'] ?>_wrapper .col-md-6:eq(0)');
        <?php endforeach; ?>

        // FIX untuk card collapse
        $('.card').on('expanded.lte.cardwidget', function() {
            $($.fn.dataTable.tables(true)).DataTable().columns.adjust();
        });

    });
</script>

<script>
    var SummaryData = <?= json_encode($SummaryExcel); ?>;
</script>

<!--
<script>
    function ExportSummary<?= $TabSet ?>() {

        // Header Excel
        const header = [
            "Account",
            "Account Name",
            "Budget Amount",
            "Po Amount",
            "% PO vs Budget",
            "Total Paid",
            "% Paid vs Budget"
        ];

        // Convert JS object -> array 2D
        const rows = SummaryData.map(r => [
            r.Kode,
            r.Nama,
            Number(r.Budget),
            Number(r.TotalPO),
            Number(r.PersenPO),
            Number(r.TotalBayar),
            Number(r.PersenBayar)
        ]);

        // Workbook
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet([header, ...rows]);

        //formating
        // Terapkan formatting pada kolom numerik
        const range = XLSX.utils.decode_range(ws['!ref']);

        for (let R = range.s.r + 1; R <= range.e.r; ++R) {

            // Budget (kolom 3)
            let cellBudget = ws[XLSX.utils.encode_cell({
                r: R,
                c: 2
            })];
            if (cellBudget) cellBudget.z = '#,##0.00';

            // Total PO (kolom 4)
            let cellPO = ws[XLSX.utils.encode_cell({
                r: R,
                c: 3
            })];
            if (cellPO) cellPO.z = '#,##0.00';

            // % PO (kolom 5) → TANPA simbol persen
            let cellPOPct = ws[XLSX.utils.encode_cell({
                r: R,
                c: 4
            })];
            if (cellPOPct) cellPOPct.z = '0.00';

            // Total Bayar (kolom 6)
            let cellBayar = ws[XLSX.utils.encode_cell({
                r: R,
                c: 5
            })];
            if (cellBayar) cellBayar.z = '#,##0.00';

            // % Bayar (kolom 7)
            let cellBayarPct = ws[XLSX.utils.encode_cell({
                r: R,
                c: 6
            })];
            if (cellBayarPct) cellBayarPct.z = '0.00';
        }



        // Set auto width
        const colWidths = header.map((_, i) => ({
            wch: Math.max(
                header[i].length,
                ...rows.map(r => String(r[i]).length)
            ) + 2
        }));
        ws['!cols'] = colWidths;

        XLSX.utils.book_append_sheet(wb, ws, "Summary");

        // Download
        XLSX.writeFile(wb, "Summary_Project_<?= $IdProjectHd ?>_5000.xlsx");
    }
</script>
-->

<!-- expand and colapse card -->
<script>
    $(document).ready(function(){
    
        let allExpanded<?= $TabSet ?> = false;
        let $wrapper = $("#WrapperTab<?= $TabSet ?>");
    
        // ================= TOGGLE ALL =================
        $("#ToggleAllCards<?= $TabSet ?>").on("click", function(){
    
            let $cards = $wrapper.find(".card:not(.card:first)"); // exclude resume card
    
            if(!allExpanded<?= $TabSet ?>){
    
                // EXPAND ALL
                $cards.filter(".collapsed-card").each(function(){
                    $(this).CardWidget("expand");
                });
    
                $(this).html('<i class="fas fa-minus"></i> Collapse All');
                allExpanded<?= $TabSet ?> = true;
    
            } else {
    
                // COLLAPSE ALL
                $cards.not(".collapsed-card").each(function(){
                    $(this).CardWidget("collapse");
                });
    
                $(this).html('<i class="fas fa-plus"></i> Expand All');
                allExpanded<?= $TabSet ?> = false;
            }
    
            adjustTables<?= $TabSet ?>();
        });
    
    
        // ================= SYNC INDIVIDUAL TOGGLE =================
        $wrapper.on('expanded.lte.cardwidget collapsed.lte.cardwidget', '.card', function(){
    
            let $cards = $wrapper.find(".card:not(.card:first)");
            let totalCard = $cards.length;
            let totalOpen = $cards.not(".collapsed-card").length;
    
            if(totalCard > 0 && totalCard === totalOpen){
                allExpanded<?= $TabSet ?> = true;
                $("#ToggleAllCards<?= $TabSet ?>").html(
                    '<i class="fas fa-minus"></i> Collapse All'
                );
            } else {
                allExpanded<?= $TabSet ?> = false;
                $("#ToggleAllCards<?= $TabSet ?>").html(
                    '<i class="fas fa-plus"></i> Expand All'
                );
            }
    
            adjustTables<?= $TabSet ?>();
        });
    
    
        function adjustTables<?= $TabSet ?>(){
            setTimeout(function(){
                $($.fn.dataTable.tables(true))
                    .DataTable()
                    .columns.adjust();
            },200);
        }
    
    });
</script>

<!-- download summary -->
<script>
    function ExportSummary<?= $TabSet ?>() {

        // Header Excel
        const header = [
            "Account",
            "Account Name",
            "Budget Amount",
            "Po Amount",
            "% PO vs Budget",
            "Total Paid",
            "% Paid vs Budget"
        ];

        // Tambahkan info last update
        const ProjectHd = "<?= addslashes($NmProjectHd) ?>"; 
        const lastUpdate = "Last Update: " + new Date().toLocaleString();
        const KeteranganHd = "RAP 5000 Summary";

        // Convert JS object -> array 2D
        const rows = SummaryData.map(r => [
            r.Kode,
            r.Nama,
            Number(r.Budget),
            Number(r.TotalPO),
            Number(r.PersenPO),
            Number(r.TotalBayar),
            Number(r.PersenBayar)
        ]);

        // Workbook
        const wb = XLSX.utils.book_new();

        // Buat sheet dengan info last update di baris pertama
        const ws = XLSX.utils.aoa_to_sheet([
            [ProjectHd],       // Baris 1: last update
            [KeteranganHd],       // Baris 2: last update
            [lastUpdate],       // Baris 3: last update
            [],                 // Baris 4 kosong
            header,             // Baris 5: header
            ...rows             // Baris 6 dst: data
        ]);

        // Formatting kolom numerik (data dimulai baris 4)
        const range = XLSX.utils.decode_range(ws['!ref']);

        for (let R = 3; R <= range.e.r; ++R) { // mulai dari baris data
            // Budget (kolom 3)
            let cellBudget = ws[XLSX.utils.encode_cell({ r: R, c: 2 })];
            if (cellBudget) cellBudget.z = '#,##0.00';

            // Total PO (kolom 4)
            let cellPO = ws[XLSX.utils.encode_cell({ r: R, c: 3 })];
            if (cellPO) cellPO.z = '#,##0.00';

            // % PO (kolom 5)
            let cellPOPct = ws[XLSX.utils.encode_cell({ r: R, c: 4 })];
            if (cellPOPct) cellPOPct.z = '0.00';

            // Total Bayar (kolom 6)
            let cellBayar = ws[XLSX.utils.encode_cell({ r: R, c: 5 })];
            if (cellBayar) cellBayar.z = '#,##0.00';

            // % Bayar (kolom 7)
            let cellBayarPct = ws[XLSX.utils.encode_cell({ r: R, c: 6 })];
            if (cellBayarPct) cellBayarPct.z = '0.00';
        }

        // Set auto width
        const colWidths = header.map((_, i) => ({
            wch: Math.max(
                header[i].length,
                ...rows.map(r => String(r[i]).length)
            ) + 2
        }));
        ws['!cols'] = colWidths;

        XLSX.utils.book_append_sheet(wb, ws, "Summary");

        // Download file
        XLSX.writeFile(wb, "Summary_<?= $IdProjectHd ?>_5000.xlsx");

    }
</script>

<!-- download all detail -->
<script>
    function ExportAllDetail<?= $TabSet ?>(){
    
        let allRows = [];
    
        // ================= HEADER INFORMASI
        const ProjectHd    = "<?= addslashes($NmProjectHd) ?>"; 
        const KeteranganHd = "RAP 5000 Detail";
        const lastUpdate   = "Last Update: " + new Date().toLocaleString();
    
        allRows.push([ProjectHd]);
        allRows.push([KeteranganHd]);
        allRows.push([lastUpdate]);
        allRows.push([]); // spasi
    
        // ================= HEADER COLUMN (HARUS MATCH → 12 kolom)
        const header = [
            "PO No",
            "PO Date",
            "Vendor Code",
            "Vendor Name",
            "Id Dt",
            "Item Code",
            "Item Name",
            "Item Desc",
            "Qty",
            "Unit Price",
            "PO Amount",
            "Paid Amount"
        ];
    
        allRows.push(header);
    
        // ================= READ TABLE DOM
        <?php foreach ($AllTablesMeta as $t): ?>
    
        $("#<?= $t['id'] ?> tbody tr").each(function(){
    
            // skip empty row datatable
            if ($(this).hasClass("dataTables_empty")) return;
    
            if($(this).find("td").length !== 12) return;
    
            let row = [];
    
            $(this).find("td").each(function(i){
    
                let val = $(this).text().trim();
    
                // kolom numerik → Qty, Unit Price, PO Amount, Paid Amount
                if ([8,9,10,11].includes(i)){
    
                    let num = parseFloat(
                        val.replace(/[^0-9.-]/g,'')
                    );
    
                    row.push(isNaN(num) ? 0 : num);
    
                } else {
                    row.push(val);
                }
            });
    
            if(row.length === 12){
                allRows.push(row);
            }
    
        });
    
        <?php endforeach; ?>
    
        // ================= VALIDASI
        if(allRows.length <= 5){
            alert("Tidak ada data untuk di-export");
            return;
        }
    
        // ================= CREATE WORKBOOK
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(allRows);
    
        // ================= FORMAT NUMERIC
        const range = XLSX.utils.decode_range(ws['!ref']);
        const numericCols = [8,9,10,11]; // Qty, Unit Price, PO, Paid
    
        for(let R = 5; R <= range.e.r; R++){
            numericCols.forEach(function(C){
                let cell = ws[XLSX.utils.encode_cell({r:R, c:C})];
                if(cell){
                    cell.t = 'n';
                    cell.z = '#,##0.00';
                }
            });
        }
    
        // ================= AUTO COLUMN WIDTH
        ws['!cols'] = header.map((h,i) => ({
            wch: Math.max(
                h.length,
                ...allRows.slice(5).map(r => String(r[i] ?? '').length)
            ) + 2
        }));
    
        // ================= SAVE FILE
        XLSX.utils.book_append_sheet(wb, ws, "ALL DETAIL");
    
        XLSX.writeFile(
            wb,
            "Detail_<?= $IdProjectHd ?>_5000.xlsx"
        );
    }
</script>
