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

$IdHeaderRap = 3; //Subkon settings

//echo 'NmProjectHd = '.$NmProjectHd;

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
                                    ms_coa_project_dt.KdMsCoaProjectHd = '$IdHeaderRap' AND
                                    tr_project_rap_hd.StatusTrRapHd = 'd' 
                                GROUP BY
                                    tr_project_rap_dt.KdMsCoaProjectDt
                            ");


//=====================> DATA LOADER
$SpsList = [];
$t01 = mysqli_query($koneksi, "SELECT 
                                    tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt AS KdCoaDtList,
                                    tr_spk_subkon_dt.VolLap AS VolSubkonDtList,
                                    tr_spk_subkon_dt.DppSatuan AS DppSatuanList,
                                    tr_spk_subkon_dt.AllTotalSubkonDt AS DppSubtotalList,
                                    tr_spk_subkon_dt.KdPekerjaanSubkonDt AS KdPekerjaanList,
                                    tr_spk_subkon_dt.NmPekerjaanSubkonDt AS NmPekerjaanList,
                                    tr_spk_subkon_dt.TypePekerjaan AS TypePekerjaanList,
                                    tr_spk_subkon_hd.TglSpkSubkonHd AS TglSpkList,
                                    tr_spk_subkon_hd.IdSupplier AS IdSupplierList,
                                    ms_supplier.NmSupplier AS NmSupplierList,
                                    tr_spk_subkon_hd.IdSpkSubkonHd AS IdSpkSubkonHdList,
                                    tr_spk_subkon_hd.IdProject AS IdProjectList,
                                    tr_spk_subkon_dt.IdSpkSubkonDt AS IdSpkSubkonDtList,
                                    tr_spk_subkon_hd.Retensi AS PersenRetensiList
                                FROM
                                    tr_spk_subkon_hd
                                    JOIN tr_spk_subkon_dt ON tr_spk_subkon_hd.IdSpkSubkonHd = tr_spk_subkon_dt.IdSpkSubkonHd 
                                    JOIN ms_supplier ON tr_spk_subkon_hd.IdSupplier = ms_supplier.IdSupplier
                                WHERE
                                    tr_spk_subkon_hd.IdProject = '$IdProjectHd' AND
                                    tr_spk_subkon_hd.StatusSubkonHd in ('z','c','b') AND
                                    tr_spk_subkon_dt.StatusSubkonDt = 'b'
                                ");
while ($row = mysqli_fetch_assoc($t01)) {
    $SpsList[$row['KdCoaDtList']][] = [
        'KdCoaDtList'               => $row['KdCoaDtList'],
        'VolSubkonDtList'           => $row['VolSubkonDtList'],
        'DppSatuanList'             => $row['DppSatuanList'],
        'DppSubtotalList'           => $row['DppSubtotalList'],
        'KdPekerjaanList'           => $row['KdPekerjaanList'],
        'NmPekerjaanList'           => $row['NmPekerjaanList'],
        'TypePekerjaanList'         => $row['TypePekerjaanList'],
        'TglSpkList'                => $row['TglSpkList'],
        'IdSupplierList'            => $row['IdSupplierList'],
        'NmSupplierList'            => $row['NmSupplierList'],
        'IdSpkSubkonHdList'         => $row['IdSpkSubkonHdList'],
        'IdSpkSubkonDtList'         => $row['IdSpkSubkonDtList'],
        'PersenRetensiList'         => $row['PersenRetensiList'],
    ];
}

$SpsPay = [];
$t02 = mysqli_query($koneksi, "SELECT 
                                    tr_subkon_payment.IdSpkSubkonHd AS IdSpkSubkonHdPay,
                                    SUM(tr_opname_subkon_dt.OpnameVolumeInstall) AS VolOpPay,
                                    tr_opname_subkon_dt.IdSpkSubkonDt AS IdSpkSubkonDtPay,
                                    MAX(tr_subkon_payment.NoReffBayar) AS lastNoReffBayarPay,
                                    tr_subkon_payment.TipePembayaran AS TipePembayaranPay
                                FROM
                                    tr_subkon_payment
                                    JOIN tr_opname_subkon_dt ON tr_subkon_payment.IdOpnameSubkonHd = tr_opname_subkon_dt.IdOpnameSubkonHd
                                WHERE
                                    tr_subkon_payment.StatusSubPay = 'd' AND
                                    tr_subkon_payment.TipePembayaran in ('2','4')
                                GROUP BY
                                    tr_opname_subkon_dt.IdSpkSubkonDt
                            ");
while ($row = mysqli_fetch_assoc($t02)) {
    $entry = [
        'VolOpPay'                  => $row['VolOpPay'],
        'lastNoReffBayarPay'        => $row['lastNoReffBayarPay'],
        'TipePembayaranPay'        => $row['TipePembayaranPay'],
    ];

    $SpsPay[$row['IdSpkSubkonHdPay']][$row['IdSpkSubkonDtPay']] = $entry;
}

$MvbList = [];
$t03 = mysqli_query($koneksi, "SELECT 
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
                                    tr_manualbill.StatusMvb != 'v'
                                ");
while ($row = mysqli_fetch_assoc($t03)) {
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

$NcbList = [];
$t04 = mysqli_query($koneksi, "SELECT 
                                    SUM(tr_ncb_payment.TotalBayar) AS TotalBayar_Ncb,
                                    MAX(TglBayar) AS TglBayar_Ncb,
                                    tr_ncb_payment.IdNcbHd
                                FROM
                                    tr_ncb_payment
                                WHERE
                                    tr_ncb_payment.StatusNcbPayment = 'b'
                                GROUP BY
                                    tr_ncb_payment.IdNcbHd
                                ");
while ($row = mysqli_fetch_assoc($t04)) {
    $entry = [
        'TotalBayar_Ncb'   => $row['TotalBayar_Ncb'],
        'TglBayar_Ncb'     => $row['TglBayar_Ncb'],
    ];

    $NcbList[$row['IdNcbHd']] = $entry;
}


$MvbReturList = [];
$t05 = mysqli_query($koneksi, "SELECT 
                                    tr_manualbill.IdProject AS IdProject_MvbList,
                                    tr_returbill_dt.KdMsCoaProjectDt AS KdCoaDt_MvbList,
                                    tr_returbill_hd.IdMvb,
                                    tr_returbill_dt.NmDetailMvb AS NmBarangMvbList,
                                    tr_returbill_dt.NilaiDpp AS NilaiDpp_MvbList,
                                    tr_returbill_hd.StatusReturBill AS StatusMvb,
                                    tr_returbill_dt.IdReturBillDt AS IdMvbDt_MvbList,
                                    tr_returbill_hd.KetReturBill AS KetMvbHd_MvbList,
                                    tr_manualbill.IdSupplier AS IdSupplier_MvbList,
                                    ms_supplier.NmSupplier AS NmSupplier_MvbList,
                                    tr_returbill_hd.RtrDate AS InvDate_MvbList,
                                    '-' AS PaySchDate_MvbList,
                                    tr_returbill_hd.NoReffBayar AS NoReffBayar_MvbList
                                FROM 
                                    tr_returbill_hd
                                    JOIN tr_returbill_dt ON tr_returbill_hd.IdReturBillHd = tr_returbill_dt.IdReturBillHd
                                    JOIN tr_manualbill ON tr_returbill_hd.IdMvb = tr_manualbill.IdMvb
                                    JOIN ms_supplier ON tr_manualbill.IdSupplier = ms_supplier.IdSupplier
                                WHERE
                                    tr_returbill_hd.StatusReturBill = 'b'
                                ");
while ($row = mysqli_fetch_assoc($t05)) {
    $MvbReturList[$row['KdCoaDt_MvbList']][$row['IdProject_MvbList']][] = [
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




//====================> Function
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


function getTotalPoPerCode($SpsList, $MvbList, $MvbReturList, $KdCoaDt, $IdProject)
{
    $total = 0;

    // ====== SPS PO
    if (isset($SpsList[$KdCoaDt])) {
        foreach ($SpsList[$KdCoaDt] as $row) {
            $total += floatval($row['DppSubtotalList']);
        }
    }

    // ====== MVB PO
    if (isset($MvbList[$KdCoaDt][$IdProject])) {
        foreach ($MvbList[$KdCoaDt][$IdProject] as $row) {
            $total += floatval($row['NilaiDpp_MvbList']);
        }
    }

    // ====== MVB RETUR (PENGURANG PO)
    if (isset($MvbReturList[$KdCoaDt][$IdProject])) {
        foreach ($MvbReturList[$KdCoaDt][$IdProject] as $row) {
            $total -= abs(floatval($row['NilaiDpp_MvbList'])); // kurangi PO
        }
    }

    return $total;
}

function getGrandTotalPaid(
    $SpsList,
    $SpsPay,
    $MvbList,
    $NcbList,
    $MvbReturList,
    $KdCoaDt,
    $IdProject
)
{
    $totalPaid = 0;

    // ================= SPS PAYMENT (NETTO)
    if (isset($SpsList[$KdCoaDt])) {
        foreach ($SpsList[$KdCoaDt] as $row) {

            $IdSpkSubkonHd = $row['IdSpkSubkonHdList'];
            $IdSpkSubkonDt = $row['IdSpkSubkonDtList'];
            $HargaSatuan  = floatval($row['DppSatuanList']);
            $PersenRetensi = floatval($row['PersenRetensiList']);

            $VolOpPay = 0;
            $TipePembayaranPay = 0;

            if (isset($SpsPay[$IdSpkSubkonHd][$IdSpkSubkonDt])) {
                $pay = $SpsPay[$IdSpkSubkonHd][$IdSpkSubkonDt];
                $VolOpPay = floatval($pay['VolOpPay'] ?? 0);
                $TipePembayaranPay = $pay['TipePembayaranPay'] ?? 0;
            }

            // BRUTO
            $TotalDppPaid = $VolOpPay * $HargaSatuan;

            // RETENSI hanya PROGRESS
            if ($TipePembayaranPay == '2') {
                $SubtotalRetensi = -($TotalDppPaid * $PersenRetensi / 100);
            } else {
                $SubtotalRetensi = 0;
            }

            // NETTO SPS
            $totalPaid += ($TotalDppPaid + $SubtotalRetensi);
        }
    }

    // ================= MVB PAYMENT (NCB)
    if (isset($MvbList[$KdCoaDt][$IdProject])) {
        foreach ($MvbList[$KdCoaDt][$IdProject] as $row) {

            $NilaiMvb = floatval($row['NilaiDpp_MvbList']);
            $NoReff   = $row['NoReffBayar_MvbList'];

            if (!empty($NoReff) && isset($NcbList[$NoReff])) {
                $totalPaid += $NilaiMvb;
            }
        }
    }

    // ================= MVB RETUR (PENGURANG PAYMENT)
    if (isset($MvbReturList[$KdCoaDt][$IdProject])) {
        foreach ($MvbReturList[$KdCoaDt][$IdProject] as $row) {
            $totalPaid -= abs(floatval($row['NilaiDpp_MvbList']));
        }
    }

    return $totalPaid;
}


function getGrandTotalPo(
    $q0,
    $SpsList,
    $MvbList,
    $MvbReturList,
    $IdProject
)
{
    $totalPo = 0;

    mysqli_data_seek($q0, 0);

    while ($row = mysqli_fetch_assoc($q0)) {

        $KdCoaDt = $row['KdCoaDt'];

        $totalPo += getTotalPoPerCode(
            $SpsList,
            $MvbList,
            $MvbReturList,
            $KdCoaDt,
            $IdProject
        );
    }

    mysqli_data_seek($q0, 0);

    return $totalPo;
}

function getGrandTotalPaidAll(
    $q0,
    $SpsList,
    $SpsPay,
    $MvbList,
    $NcbList,
    $MvbReturList,
    $IdProject
)
{
    $totalPaid = 0;

    mysqli_data_seek($q0, 0);

    while ($row = mysqli_fetch_assoc($q0)) {

        $KdCoaDt = $row['KdCoaDt'];

        $totalPaid += getGrandTotalPaid(
            $SpsList,
            $SpsPay,
            $MvbList,
            $NcbList,
            $MvbReturList,
            $KdCoaDt,
            $IdProject
        );
    }

    mysqli_data_seek($q0, 0);

    return $totalPaid;
}



$Gt_Budget = getGrandTotalBudgetFromLoop($q0);

$Gt_Po = getGrandTotalPo(
    $q0,
    $SpsList,
    $MvbList,
    $MvbReturList,
    $IdProjectHd
);

$Gt_Paid = getGrandTotalPaidAll(
    $q0,
    $SpsList,
    $SpsPay,
    $MvbList,
    $NcbList,
    $MvbReturList,
    $IdProjectHd
);


// % terhadap Budget
$Persen_Gt_PoVsBudget   = ($Gt_Budget > 0) ? ($Gt_Po / $Gt_Budget) * 100 : 0;
$Persen_Gt_PaidVsBudget = ($Gt_Budget > 0) ? ($Gt_Paid / $Gt_Budget) * 100 : 0;




?>



<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="<?php echo ADMINLTE3_BASE_PATH; ?>/dist/js/adminlte.min.js"></script>


<!-- RESUME FIELD -->
<!--<div class='row form-group'>-->
<div id="WrapperTab<?= $TabSet ?>" class="row form-group">
    <div class='col'>
        <div class="card border border-warning" style="box-shadow: 0 0 10px 3px rgba(153, 197, 48, 0.8);">

            <div class="card-header py-2 px-3 d-flex align-items-center ">
                <h3 class="card-title w-100 text-sm mb-0 mt-2">
                    <div class="row">
                        <div class="col-sm-2"><b>RESUME ALL SUBCON 3000</b></div>
                        <div class="col-sm-1">
                            <button id="ToggleAllCards<?= $TabSet ?>" 
                                    class="btn btn-outline-primary btn-xs col-12"
                                    title="Expand / Collapse All">
                                <i class="fas fa-plus"></i> Expand All
                            </button>
                        </div>
                        <!--<div class="col-sm-1"><button class="btn btn-outline-warning btn-xs col-12" onclick="ExportSummary<?php echo $TabSet; ?>()">Download</button></div>-->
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
                        $SpsList,
                        $MvbList,
                        $MvbReturList,
                        $KdCoaDt,
                        $IdProjectHd
                    );
                    
    $TotalBayarPerCode = getGrandTotalPaid(
                            $SpsList,
                            $SpsPay,
                            $MvbList,
                            $NcbList,
                            $MvbReturList,
                            $KdCoaDt,
                            $IdProjectHd
                        );
               



    if ($TotalBudgetRap > 0) {
        $PersenPoVsBudget = ($TotalPoPerCode / $TotalBudgetRap) * 100;
        $PersenBayarVsBudget = ($TotalBayarPerCode / $TotalBudgetRap) * 100;
    } else {
        $PersenPoVsBudget = 0;
        $PersenBayarVsBudget = 0;
    }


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
    echo '                          <th class ="text-right">Dpp Paid Amount</th>';
    echo '                          <th class ="text-right">Retension</th>';
    echo '                          <th class ="text-right">Paid Amount</th>';
    echo '                      </tr>';
    echo '                  </thead>';
    echo '                  <tbody>';

    $TotalPoPerCode = 0;
    $TotalBayarPerCode = 0;
    $TotalRetensiPerCode = 0;
    $TotalBayarPerCode_netto = 0;

    //SPS
    if (isset($SpsList[$KdCoaDt])) {
        foreach ($SpsList[$KdCoaDt] as $detailSps) {
            $IdSpkSubkonHdList = $detailSps['IdSpkSubkonHdList'];
            $TglSpkList = $detailSps['TglSpkList'];
            $IdLawanTransaksiList = $detailSps['IdSupplierList'];
            $NmLawanTransaksiList = $detailSps['NmSupplierList'];

            $IdPoDtList = $detailSps['IdSpkSubkonDtList'];
            $IdBarangList = $detailSps['KdPekerjaanList'];
            $NmBarangList = $detailSps['NmPekerjaanList'];
            $NmMerekList = $detailSps['TypePekerjaanList'];

            $Qty = $detailSps['VolSubkonDtList'];
            $HargaSatuan = $detailSps['DppSatuanList'];
            $TotalDpp = $detailSps['DppSubtotalList'];

            //RESET
            $VolOpPay = 0;
            $lastNoReffBayarPay = '-';
            
            if (isset($SpsPay[$IdSpkSubkonHdList][$IdPoDtList])) {
            
                $dataPay = $SpsPay[$IdSpkSubkonHdList][$IdPoDtList];
            
                $VolOpPay = $dataPay['VolOpPay'] ?? 0;
                $lastNoReffBayarPay = !empty($dataPay['lastNoReffBayarPay'])
                    ? $dataPay['lastNoReffBayarPay']
                    : '-';
                $TipePembayaranPay = $dataPay['TipePembayaranPay'] ?? 0;
            }

            $TotalDppPaid =  $VolOpPay * $HargaSatuan;
            
            //retensi
            $PersenRetensiList = $detailSps['PersenRetensiList'];
            if($TipePembayaranPay == '2'){
                //progress
                $SubtotalRetensi = 0-(($TotalDppPaid * $PersenRetensiList/100));
            }
            else {
                $SubtotalRetensi = 0;
            }
            $TotalDppNetPaid = $TotalDppPaid+$SubtotalRetensi;

            echo "
                <tr>
                    <td>$IdSpkSubkonHdList</td>
                    <td>" . DateTigaDigit($TglSpkList) . "</td>
                    <td>$IdLawanTransaksiList</td>
                    <td>$NmLawanTransaksiList</td>
                    <td>$IdPoDtList</td>
                    <td>$IdBarangList</td>
                    <td>$NmMerekList</td>
                    <td>$NmBarangList</td>
                    <td class ='text-right'>" . fmtQty2($Qty) . "</td>
                    <td class ='text-right'>" . fmtQty2($HargaSatuan) . "</td>
                    <td class ='text-right'>" . fmtQty2($TotalDpp) . "</td>
                    <td class ='text-right'>" . fmtQty2($TotalDppPaid) . "</td>
                    <td class ='text-right'>" . fmtQty2($SubtotalRetensi) . "</td>
                    <td class ='text-right'>" . fmtQty2($TotalDppNetPaid) . "</td>
                </tr>
            ";

            $TotalPoPerCode    = $TotalPoPerCode +  $TotalDpp;
            $TotalBayarPerCode = $TotalBayarPerCode + $TotalDppPaid;
            $TotalRetensiPerCode = $TotalRetensiPerCode + $SubtotalRetensi;
            $TotalBayarPerCode_netto = $TotalBayarPerCode_netto + $TotalDppNetPaid;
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
            $NilaiBayarList = (float)$detailMvb['NilaiDpp_MvbList'];
            $TotalDppRow =  $QtyMvbList * $NilaiBayarList;

            $NoReffBayar_MvbList = $detailMvb['NoReffBayar_MvbList'];

            $TotalPoPerCode += $NilaiBayarList;

            // payment
            if (isset($NcbList[$NoReffBayar_MvbList])) {

                $data = $NcbList[$NoReffBayar_MvbList];

                $TglBayarPayment   = $data['TglBayar_Ncb'];
                $NilaiReimPayment = $NilaiBayarList;
            } else {

                $TglBayarPayment = '-';
                $NilaiReimPayment = 0;
            }
            
            $SubtotalRetensi = 0;
             $TotalDppNetPaid = $NilaiReimPayment+$SubtotalRetensi;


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
                    <td class='text-right'>" . fmtQty2($NilaiBayarList) . "</td>
                    <td class='text-right'>" . fmtQty2($TotalDppRow) . "</td>
                    <td class='text-right'>" . fmtQty2($NilaiReimPayment) . "</td>
                    <td class='text-right'>" . fmtQty2($SubtotalRetensi) . "</td>
                    <td class='text-right'>" . fmtQty2($NilaiReimPayment) . "</td>
                </tr>
            ";
            
            $TotalBayarPerCode += $NilaiReimPayment;
            $TotalRetensiPerCode = $TotalRetensiPerCode + $SubtotalRetensi;
            $TotalBayarPerCode_netto = $TotalBayarPerCode_netto + $TotalDppNetPaid;
        }
    }
    
    //MVB Return
    if (!empty($MvbReturList[$KdCoaDt][$IdProjectHd])) {

        foreach ($MvbReturList[$KdCoaDt][$IdProjectHd] as $detailMvb) {

            $IdDtOnPoList   = $detailMvb['IdMvbDt_MvbList'];
            $IdBarangList  = '-';
            $NmBarangList  = $detailMvb['NmBarangMvbList'];
            $KetBarangList = '-';

            $IdSupplierList = $detailMvb['IdSupplier_MvbList'];
            $NmSupplierList = $detailMvb['NmSupplier_MvbList'];


            $TglPoList      = $detailMvb['InvDate_MvbList'];

            $IdMvbList = $detailMvb['IdMvb'];
            $QtyMvbList = -1;
            $NilaiBayarList = (float)$detailMvb['NilaiDpp_MvbList'];
            $TotalDppRow =  $QtyMvbList * $NilaiBayarList;

            $NoReffBayar_MvbList = $detailMvb['NoReffBayar_MvbList'];

            $TotalPoPerCode += $TotalDppRow;
            
            
            $NilaiReimPayment = $TotalDppRow;
            

            $SubtotalRetensi = 0;
            $TotalDppNetPaid = $NilaiReimPayment+$SubtotalRetensi;
             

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
                    <td class='text-right'>" . fmtQty2($NilaiBayarList) . "</td>
                    <td class='text-right'>" . fmtQty2($TotalDppRow) . "</td>
                    <td class='text-right'>" . fmtQty2($NilaiReimPayment) . "</td>
                    <td class='text-right'>" . fmtQty2($SubtotalRetensi) . "</td>
                    <td class='text-right'>" . fmtQty2($NilaiReimPayment) . "</td>
                </tr>
            ";
            
            $TotalBayarPerCode += $NilaiReimPayment;
            $TotalRetensiPerCode = $TotalRetensiPerCode + $SubtotalRetensi;
            $TotalBayarPerCode_netto = $TotalBayarPerCode_netto + $TotalDppNetPaid;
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
    echo '                          <th class ="text-right">' . fmtQty2($TotalRetensiPerCode) . '</th>';
    echo '                          <th class ="text-right">' . fmtQty2($TotalBayarPerCode_netto) . '</th>';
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
        'TotalBayar' => $TotalBayarPerCode_netto,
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


<!-- download summary 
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
        XLSX.writeFile(wb, "Summary_<?= $IdProjectHd ?>_3000.xlsx");

    }
</script>
-->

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
        const KeteranganHd = "RAP 3000 Summary";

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
        XLSX.writeFile(wb, "Summary_<?= $IdProjectHd ?>_3000.xlsx");

    }
</script>







<!-- download all detail -->
<script>
    function ExportAllDetail<?= $TabSet ?>(){

        let allRows = [];

        // Tambahkan keterangan dan last update
        const ProjectHd = "<?= addslashes($NmProjectHd) ?>"; 
        const KeteranganHd = "RAP 3000 Detail";
        const lastUpdate = "Last Update: " + new Date().toLocaleString();

        allRows.push([ProjectHd]); // Baris 1
        allRows.push([KeteranganHd]); // Baris 2
        allRows.push([lastUpdate]);   // Baris 3
        allRows.push([]);             // Baris 4 kosong sebelum header

        // ================= HEADER GLOBAL DETAIL EXCEL
        const header = [
            "PO No",
            "PO Date",
            "Vendor Code",
            "Vendor Name",
            "Id Detail",
            "Item Code",
            "Item Name",
            "Item Desc",
            "Qty",
            "Unit Price",
            "PO Amount",
            "DPP Paid",
            "Retension",
            "Paid Amount"
        ];

        allRows.push(header); // Baris 4

        // ================= LOOP SEMUA DATATABLE
        <?php foreach ($AllTablesMeta as $t): ?>
            if($.fn.DataTable.isDataTable("#<?= $t['id'] ?>")){

                let table = $("#<?= $t['id'] ?>").DataTable();

                table.rows().every(function () {

                    let d = this.data();

                    let cleanRow = d.map(function(cell, idx){

                        let text = $('<div>').html(cell).text().trim();

                        // ===== KOLOM NUMERIC =====
                        // Kolom ke 8 s/d 13 (Qty → Paid Amount)
                        if(idx >= 8 && idx <= 13){
                            return parseFloat(
                                text.replace(/[^0-9.-]+/g,'')
                            ) || 0;
                        }

                        return text;
                    });

                    allRows.push(cleanRow);
                });

            }
        <?php endforeach; ?>

        if(allRows.length <= 4){ // hanya keterangan + header
            alert("Tidak ada data untuk di-export");
            return;
        }

        // ================= BUILD WORKBOOK
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(allRows);

        // ================= FORMAT NUMERIC (data mulai baris 5)
        const range = XLSX.utils.decode_range(ws['!ref']);

        for(let R = 4; R <= range.e.r; ++R){ // baris 5 dst
            for(let C = 8; C <= 13; ++C){ // kolom 9-14
                let cell = ws[XLSX.utils.encode_cell({ r:R, c:C })];
                if(cell){
                    cell.v = parseFloat(
                        String(cell.v).replace(/[^0-9.-]+/g,"")
                    ) || 0;
                    cell.z = '#,##0.00';
                }
            }
        }

        // ================= AUTO WIDTH
        const colWidths = header.map((h, i) => ({
            wch: Math.max(
                h.length,
                ...allRows.map(r => String(r[i] ?? '').length)
            ) + 2
        }));
        ws['!cols'] = colWidths;

        XLSX.utils.book_append_sheet(wb, ws, "ALL DETAIL");

        // ================= DOWNLOAD
        XLSX.writeFile(
            wb,
            "Detail_<?= $IdProjectHd ?>_3000.xlsx"
        );
    }
</script>






