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
$IdHeaderRap = 1;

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
$PrelimOnPoList = [];
$t01 = mysqli_query($koneksi, "SELECT 
                                    ms_project_prelim.KdMsCoaProjectDt AS KdCoaDtList,
                                    tr_prelim_request_dt.JumlahKeluar AS NilaiBayarList,
                                    tr_prelim_request_dt.IdMsPrelim AS IdBarangList,
                                    tr_prelim_request_dt.IdPrelimReqDt AS IdPrelimReqDtList,
                                    ms_project_prelim.NmMsPrelim AS NmBarangList,
                                    tr_prelim_request_dt.KetPrelimReq AS KetBarangList,
                                    tr_prelim.TglDoc AS TglPoList,
                                    tr_prelim.IdPrelimReqHd AS IdReimPpoList,
                                    tr_prelim_1.NmPenerima AS NmLawanTransaksiList
                                FROM 
                                    tr_prelim_request_dt
                                    JOIN ms_project_prelim ON tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim
                                    JOIN tr_prelim_1 ON tr_prelim_request_dt.IdPrelim1 = tr_prelim_1.IdPrelim1
                                    JOIN tr_prelim ON tr_prelim_1.IdPrelimTgl = tr_prelim.IdPrelimTgl
                                WHERE
                                    tr_prelim_request_dt.IdProject = '$IdProjectHd' AND
                                    tr_prelim_request_dt.StatusPrelimReq != 'z' AND
                                    tr_prelim.StatusTrPrelim != 'v'
                                ");
while ($row = mysqli_fetch_assoc($t01)) {
    $PrelimOnPoList[$row['KdCoaDtList']][] = [
        'NilaiBayarList'        => $row['NilaiBayarList'],
        'IdBarangList'          => $row['IdBarangList'],
        'IdPrelimReqDtList'     => $row['IdPrelimReqDtList'],
        'NmBarangList'          => $row['NmBarangList'],
        'KetBarangList'         => $row['KetBarangList'],
        'TglPoList'             => $row['TglPoList'],
        'IdReimPpoList'         => $row['IdReimPpoList'],
        'NmLawanTransaksiList'  => $row['NmLawanTransaksiList'],
    ];
}

$ReimList = [];
$t02 = mysqli_query($koneksi, "SELECT 
                                    IdPrelimPayment,
                                    IdPrelimHd,
                                    IdProject,
                                    TglPrelimPay AS TglBayarPayment
                                FROM
                                    tr_prelim_payment
                                WHERE
                                    TipePembayaran = '2' AND
                                    StatusPrelimPay in('d','w')
                                ");

while ($row = mysqli_fetch_assoc($t02)) {
    $entry = [
        'IdPrelimPayment'   => $row['IdPrelimPayment'],
        'IdPrelimHd'        => $row['IdPrelimHd'],
        'IdProject'         => $row['IdProject'],
        'TglBayarPayment'   => $row['TglBayarPayment'],
    ];

    $ReimList[$row['IdPrelimHd']][$row['IdProject']] = $entry;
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


//$AllTableIds = [];

//===================> Function
function getTotalPoPerCode($PrelimOnPoList, $MvbList, $KdCoaDt, $IdProjectHd)
{
    $total = 0;

    // PRELIM
    if (!empty($PrelimOnPoList[$KdCoaDt])) {
        foreach ($PrelimOnPoList[$KdCoaDt] as $row) {
            $total += (float)$row['NilaiBayarList'];
        }
    }

    // MVB
    if (!empty($MvbList[$KdCoaDt][$IdProjectHd])) {
        foreach ($MvbList[$KdCoaDt][$IdProjectHd] as $row) {
            $total += (float)$row['NilaiDpp_MvbList'];
        }
    }

    return $total;
}

function getTotalBayarPerCode($PrelimOnPoList, $ReimList, $MvbList, $NcbList, $KdCoaDt, $IdProjectHd)
{
    $total = 0;

    /* ================= PRELIM PAYMENT ================= */
    if (!empty($PrelimOnPoList[$KdCoaDt])) {

        foreach ($PrelimOnPoList[$KdCoaDt] as $row) {

            $NilaiPo = (float)$row['NilaiBayarList'];
            $IdReim  = $row['IdReimPpoList'];

            // Jika sudah ada reimbursement
            if (isset($ReimList[$IdReim][$IdProjectHd])) {
                $total += $NilaiPo;
            }
        }
    }

    /* ================= MVB PAYMENT ================= */
    if (!empty($MvbList[$KdCoaDt][$IdProjectHd])) {

        foreach ($MvbList[$KdCoaDt][$IdProjectHd] as $row) {

            $NilaiPo = (float)$row['NilaiDpp_MvbList'];
            $NoReff  = $row['NoReffBayar_MvbList'];

            // Jika sudah ada NCB Payment
            if (isset($NcbList[$NoReff])) {
                $total += $NilaiPo;
            }
        }
    }

    return $total;
}


function getGrandTotalPo($q0, $PrelimOnPoList, $MvbList, $IdProject)
{
    $totalPo = 0;

    mysqli_data_seek($q0, 0);
    while ($row = mysqli_fetch_assoc($q0)) {

        $KdCoaDt = $row['KdCoaDt'];

        $totalPo += getTotalPoPerCode(
            $PrelimOnPoList,
            $MvbList,
            $KdCoaDt,
            $IdProject
        );
    }
    mysqli_data_seek($q0, 0);

    return $totalPo;
}


function getGrandTotalPaid($q0, $PrelimOnPoList, $ReimList, $MvbList, $NcbList, $IdProject)
{
    $totalPaid = 0;

    mysqli_data_seek($q0, 0);
    while ($row = mysqli_fetch_assoc($q0)) {

        $KdCoaDt = $row['KdCoaDt'];

        $totalPaid += getTotalBayarPerCode(
            $PrelimOnPoList,
            $ReimList,
            $MvbList,
            $NcbList,
            $KdCoaDt,
            $IdProject
        );
    }
    mysqli_data_seek($q0, 0);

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



//grand total
$Gt_Po   = getGrandTotalPo($q0, $PrelimOnPoList, $MvbList, $IdProjectHd);
$Gt_Paid = getGrandTotalPaid($q0, $PrelimOnPoList, $ReimList, $MvbList, $NcbList, $IdProjectHd);

$Gt_Budget = getGrandTotalBudgetFromLoop($q0);

//$Persen_Gt_PoVsBudget = ($Gt_Po / $Gt_Budget) * 100;
//$Persen_Gt_PaidVsBudget = ($Gt_Paid / $Gt_Budget) * 100;

$Persen_Gt_PoVsBudget   = ($Gt_Budget > 0) ? (($Gt_Po / $Gt_Budget) * 100) : 0;
$Persen_Gt_PaidVsBudget = ($Gt_Budget > 0) ? (($Gt_Paid / $Gt_Budget) * 100) : 0;



?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="<?php echo ADMINLTE3_BASE_PATH; ?>/dist/js/adminlte.min.js"></script>

<div id="WrapperTab<?= $TabSet ?>" class="row form-group">
    <div class='col'>
        <div class="card border border-warning" style="box-shadow: 0 0 10px 3px rgba(153, 197, 48, 0.8);">

            <div class="card-header py-2 px-3 d-flex align-items-center ">
                <h3 class="card-title w-100 text-sm mb-0 mt-2">
                    <div class="row">

                        <div class="col-sm-2"><b>RESUME 1000</b></div>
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

    $TotalPoPerCode = getTotalPoPerCode($PrelimOnPoList, $MvbList, $KdCoaDt, $IdProjectHd);
    $TotalBayarPerCode = getTotalBayarPerCode($PrelimOnPoList, $ReimList, $MvbList, $NcbList, $KdCoaDt, $IdProjectHd);


    //$PersenPoVsBudget = ($TotalPoPerCode / $TotalBudgetRap) * 100;
    //$PersenBayarVsBudget = ($TotalBayarPerCode / $TotalBudgetRap) * 100;
    $PersenPoVsBudget = ($TotalBudgetRap > 0) ? (($TotalPoPerCode / $TotalBudgetRap) * 100) : 0;
    $PersenBayarVsBudget = ($TotalBudgetRap > 0) ? (($TotalBayarPerCode / $TotalBudgetRap) * 100) : 0;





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
    echo '                          <th>Id Dt</th>';
    echo '                          <th>PO Date</th>';
    echo '                          <th>Id Barang</th>';
    echo '                          <th>Nm Barang</th>';
    echo '                          <th>Ket Permintaan</th>';
    echo '                          <th>Counterparty</th>';
    echo '                          <th class ="text-right">PO Amount</th>';
    echo '                          <th>Doc No</th>';
    echo '                          <th>Paid Date</th>';
    echo '                          <th class ="text-right">Paid Amount</th>';
    echo '                      </tr>';
    echo '                  </thead>';
    echo '                  <tbody>';

    $TotalPoPerCode = 0;
    $TotalBayarPerCode = 0;


    /* ================= PRELIM ================= */
    if (!empty($PrelimOnPoList[$KdCoaDt])) {

        foreach ($PrelimOnPoList[$KdCoaDt] as $detailOp) {

            $IdDtOnPoList        = $detailOp['IdPrelimReqDtList'];
            $IdBarangList       = $detailOp['IdBarangList'];
            $NmBarangList       = $detailOp['NmBarangList'];
            $KetBarangList      = $detailOp['KetBarangList'];
            $NilaiBayarList     = (float)$detailOp['NilaiBayarList'];
            $TglPoList          = $detailOp['TglPoList'];

            $IdReimPpoList      = $detailOp['IdReimPpoList'];
            $NmLawanTransaksiList = $detailOp['NmLawanTransaksiList'];

            $TotalPoPerCode += $NilaiBayarList;

            // payment
            if (isset($ReimList[$IdReimPpoList][$IdProjectHd])) {

                $data = $ReimList[$IdReimPpoList][$IdProjectHd];

                $TglBayarPayment   = $data['TglBayarPayment'];
                $NilaiReimPayment = $NilaiBayarList;
                $IdReimPpoListTampil = $IdReimPpoList;
            } else {

                $TglBayarPayment = '-';
                $NilaiReimPayment = 0;
                $IdReimPpoListTampil = '-';
            }

            $TotalBayarPerCode += $NilaiReimPayment;

            echo "
            <tr>
                <td>$IdDtOnPoList</td>
                <td data-order='$TglPoList'>" . DateTigaDigit($TglPoList) . "</td>
                <td>$IdBarangList</td>
                <td>$NmBarangList</td>
                <td>$KetBarangList</td>
                <td>$NmLawanTransaksiList</td>
                
                <td class='text-right'>" . fmtQty2($NilaiBayarList) . "</td>
                <td>$IdReimPpoListTampil</td>
                <td data-order='$TglBayarPayment'>" . DateTigaDigit($TglBayarPayment) . "</td>
                <td class='text-right'>" . fmtQty2($NilaiReimPayment) . "</td>
            </tr>
        ";
        }
    }

    /* ================= MVB ================= */
    if (!empty($MvbList[$KdCoaDt][$IdProjectHd])) {

        foreach ($MvbList[$KdCoaDt][$IdProjectHd] as $detailMvb) {

            $IdDtOnPoList   = $detailMvb['IdMvbDt_MvbList'];
            $IdBarangList  = '-';
            $NmBarangList  = $detailMvb['NmBarangMvbList'];
            $KetBarangList = '-';

            $IdSupplierList = $detailMvb['IdSupplier_MvbList'];
            $NmSupplierList = $detailMvb['NmSupplier_MvbList'];

            $NmLawanTransaksiList = "$IdSupplierList - $NmSupplierList";

            $TglPoList      = $detailMvb['InvDate_MvbList'];
            $NilaiBayarList = (float)$detailMvb['NilaiDpp_MvbList'];

            $IdReimPpoListTampil = $detailMvb['IdMvb'];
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

            $TotalBayarPerCode += $NilaiReimPayment;

            echo "
                <tr>
                    <td>$IdDtOnPoList</td>
                    <td data-order='$TglPoList'>" . DateTigaDigit($TglPoList) . "</td>
                    <td>$IdBarangList</td>
                    <td>$NmBarangList</td>
                    <td>$KetBarangList</td>
                    <td>$NmLawanTransaksiList</td>
                    <td class='text-right'>" . fmtQty2($NilaiBayarList) . "</td>
                    <td>$IdReimPpoListTampil</td>
                    <td data-order='$TglBayarPayment'>" . DateTigaDigit($TglBayarPayment) . "</td>
                    <td class='text-right'>" . fmtQty2($NilaiReimPayment) . "</td>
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
    echo '                          <th class ="text-right">' . fmtQty2($TotalPoPerCode) . '</th>';
    echo '                          <th></th>';
    echo '                          <th></th>';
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



    $Gt_Budget = $Gt_Budget + $TotalBudgetRap;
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
        const KeteranganHd = "RAP 1000 Summary";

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
        XLSX.writeFile(wb, "Summary_<?= $IdProjectHd ?>_1000.xlsx");

    }
</script>

<!-- download all detail -->
<script>
    function ExportAllDetail<?= $TabSet ?>(){
    
        let dataRows = [];
    
        // ================= HEADER KOLOM DETAIL
        const header = [
            "Id Dt",
            "PO Date",
            "Item Code",
            "Item Name",
            "Item Desc",
            "Counterparty",
            "PO Amount",
            "Doc No",
            "Paid Date",
            "Paid Amount"
        ];
    
        // ================= HEADER INFORMASI
        const ProjectHd    = "<?= addslashes($NmProjectHd) ?>";
        const KeteranganHd = "RAP 1000 Detail";
        const lastUpdate   = "Last Update: " + new Date().toLocaleString();
    
    
        // ================= READ TABLE DOM
        <?php foreach ($AllTablesMeta as $t): ?>
    
        $("#<?= $t['id'] ?> tbody tr").each(function(){
    
            let row = [];
    
            $(this).find("td").each(function(idx){
    
                let text = $(this).text().trim();
    
                // kolom numeric => PO Amount & Paid Amount
                if(idx === 6 || idx === 9){
    
                    row.push(
                        parseFloat(
                            text.replace(/[^0-9.-]+/g,'')
                        ) || 0
                    );
    
                }else{
                    row.push(text);
                }
    
            });
    
            if(row.length){
                dataRows.push(row);
            }
    
        });
    
        <?php endforeach; ?>
    
    
        // ================= VALIDASI
        if (dataRows.length === 0){
            alert("Tidak ada data untuk di-export");
            return;
        }
    
    
        // ================= BUILD DATA EXCEL
        const allRows = [
            [ProjectHd],       // Baris 1
            [KeteranganHd],    // Baris 2
            [lastUpdate],      // Baris 3
            [],                // Baris 4 kosong
            header,            // Baris 5 header kolom
            ...dataRows        // Baris 6+ data
        ];
    
    
        // ================= CREATE WORKBOOK
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(allRows);
    
    
        // ================= FORMAT ANGKA
        const range = XLSX.utils.decode_range(ws['!ref']);
    
        for(let R = range.s.r + 5; R <= range.e.r; ++R){
            // start dari row data sebenarnya (row excel index 6 => js index 5)
    
            // PO Amount
            let c6 = ws[XLSX.utils.encode_cell({r:R, c:6})];
            if(c6) c6.z = '#,##0.00';
    
            // Paid Amount
            let c9 = ws[XLSX.utils.encode_cell({r:R, c:9})];
            if(c9) c9.z = '#,##0.00';
        }
    
    
        // ================= AUTO WIDTH
        const colWidths = header.map((h, i) => ({
            wch: Math.max(
                h.length,
                ...dataRows.map(r => String(r[i] ?? '').length)
            ) + 2
        }));
    
        ws['!cols'] = colWidths;
    
    
        // ================= SAVE FILE
        XLSX.utils.book_append_sheet(wb, ws, "ALL DETAIL");
    
        XLSX.writeFile(
            wb,
            "Detail_<?= $IdProjectHd ?>_1000.xlsx"
        );
    
    }
</script>


