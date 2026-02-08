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

$IdHeaderRap = 2; //material settings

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
$MpoOnPoList = [];
$t01 = mysqli_query($koneksi, "SELECT 
                                    ms_inventory_barang.KdMsCoaProjectDt AS KdCoaDtList,
                                    tr_po_dt.Subtotal AS NilaiBayarList,
                                    tr_po_dt.IdBarang AS IdBarangList,
                                    tr_po_dt.QtyOrder AS QtyOrderBarangList,
                                    tr_po_dt.HargaSatuan AS HargaSatuanBarangList,
                                    tr_po_dt.IdPoDt AS IdPoDtList,
                                    ms_inventory_barang.NmBarang AS NmBarangList,
                                    tr_po_request_dt.KetPoReq AS KetReqList,
                                    tr_po_hd.TglPoHd AS TglPoList,
                                    tr_po_hd.IdSupplier AS IdLawanTransaksiList,
                                    ms_supplier.NmSupplier AS NmLawanTransaksiList,
                                    ms_inventory_merek.NmMsMerek AS NmMerekList,
                                    tr_po_hd.IdPoHd AS IdPoHdList
                                FROM
                                    tr_po_hd
                                    JOIN tr_po_dt ON tr_po_hd.IdPoHd = tr_po_dt.IdPoHd 
                                    JOIN ms_inventory_barang ON tr_po_dt.IdBarang = ms_inventory_barang.IdBarang
                                    JOIN tr_po_request_dt ON tr_po_dt.IdPoReqDt = tr_po_request_dt.IdPoReqDt
                                    JOIN ms_supplier ON tr_po_hd.IdSupplier = ms_supplier.IdSupplier
                                    JOIN ms_inventory_merek ON ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek
                                WHERE
                                    tr_po_hd.IdProject = '$IdProjectHd' AND
                                    tr_po_hd.StatusPoHd not in ('v','r')
                                ");

while ($row = mysqli_fetch_assoc($t01)) {
    $MpoOnPoList[$row['KdCoaDtList']][] = [
        'NilaiBayarList'        => $row['NilaiBayarList'],
        'IdBarangList'          => $row['IdBarangList'],
        'QtyOrderBarangList'    => $row['QtyOrderBarangList'],
        'HargaSatuanBarangList' => $row['HargaSatuanBarangList'],
        'IdPoDtList'            => $row['IdPoDtList'],
        'NmBarangList'          => $row['NmBarangList'],
        'KetReqList'            => $row['KetReqList'],
        'TglPoList'             => $row['TglPoList'],
        'IdLawanTransaksiList'  => $row['IdLawanTransaksiList'],
        'NmLawanTransaksiList'  => $row['NmLawanTransaksiList'],
        'NmMerekList'  => $row['NmMerekList'],
        'IdPoHdList'  => $row['IdPoHdList'],
    ];
}

$GrList = [];
$t02 = mysqli_query($koneksi, "SELECT 
                                    tr_gr_hd.IdPoHd AS IdPoHd_Gr,
                                    tr_gr_dt.IdBarang AS IdBarang_Gr,
                                    SUM(tr_gr_dt.QtyTerima) AS TotalQtyTerima_Gr
                                FROM
                                    tr_gr_hd
                                    JOIN tr_gr_dt ON tr_gr_hd.IdGrHd = tr_gr_dt.IdGrHd
                                WHERE
                                    tr_gr_hd.IdProject  = '$IdProjectHd' AND
                                    tr_gr_hd.StatusGrHd = 'c'
                                GROUP BY
                                    tr_gr_hd.IdPoHd,
                                    tr_gr_dt.IdBarang
                                ");

while ($row = mysqli_fetch_assoc($t02)) {
    $entry = [
        'TotalQtyTerima_Gr'   => $row['TotalQtyTerima_Gr'],
    ];

    $GrList[$row['IdPoHd_Gr']][$row['IdBarang_Gr']] = $entry;
}

$PaymentList = [];
$t03 = mysqli_query($koneksi, "SELECT 
                                    MAX(tr_material_payment.TglMaterialPay) AS LastPaidDate_Pay,
                                    tr_material_payment.IdPoHd AS IdPoHd_Pay
                                FROM
                                    tr_material_payment
                                WHERE
                                    tr_material_payment.StatusMaterialPay = 'd'
                                GROUP BY tr_material_payment.IdPoHd
                                ");

while ($row = mysqli_fetch_assoc($t03)) {
    $entry = [
        'LastPaidDate_Pay'   => $row['LastPaidDate_Pay'],
    ];

    $PaymentList[$row['IdPoHd_Pay']] = $entry;
}

$DpoList = [];
$t04 = mysqli_query($koneksi, "SELECT 
                                    ms_inventory_barang.KdMsCoaProjectDt AS KdCoaDt_DpoList,
                                    tr_dpo_3.IdBarang AS IdBarang_DpoList,
                                    ms_inventory_barang.NmBarang AS NmBarang_DpoList,
                                    tr_dpo_3.IdDpo3,
                                    tr_dpo_1.IdDpo1,
                                    tr_dpo_1.TglDpo1,
                                    ms_inventory_merek.NmMsMerek AS NmMsMerek_DpoList,
                                    ms_supplier.NmSupplier AS NmSupplier_DpoList,
                                    tr_dpo_2.IdSupplier AS IdSupplier_DpoList,
                                    tr_dpo_3.KetDpo3 AS KetDpo3_DpoList,
                                    tr_dpo_3.Qty,
                                    tr_dpo_3.SubtotalDpp,
                                    tr_dpo_3.NilaiDpp,
                                    tr_dpo_1.IdDpoReimHd
                                FROM
                                    tr_dpo_1
                                    JOIN tr_dpo_2 ON tr_dpo_1.IdDpo1 = tr_dpo_2.IdDpo1 
                                    JOIN tr_dpo_3 ON tr_dpo_2.IdDpo2 = tr_dpo_3.IdDpo2
                                    JOIN ms_inventory_barang ON tr_dpo_3.IdBarang = ms_inventory_barang.IdBarang
                                    JOIN ms_inventory_merek ON ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek
                                    JOIN ms_supplier ON tr_dpo_2.IdSupplier = ms_supplier.IdSupplier
                                WHERE
                                    tr_dpo_1.IdProject = '$IdProjectHd' AND
                                    tr_dpo_1.StatusDpo1 != 'v'
                                ");

while ($row = mysqli_fetch_assoc($t04)) {
    $DpoList[$row['KdCoaDt_DpoList']][] = [
        'KdCoaDt_DpoList'        => $row['KdCoaDt_DpoList'],
        'IdBarang_DpoList'          => $row['IdBarang_DpoList'],
        'NmBarang_DpoList'          => $row['NmBarang_DpoList'],
        'IdDpo3'          => $row['IdDpo3'],
        'IdDpo1'            => $row['IdDpo1'],
        'TglDpo1'            => $row['TglDpo1'],
        'NmMsMerek_DpoList'            => $row['NmMsMerek_DpoList'],
        'NmSupplier_DpoList'            => $row['NmSupplier_DpoList'],
        'IdSupplier_DpoList'            => $row['IdSupplier_DpoList'],
        'KetDpo3_DpoList'            => $row['KetDpo3_DpoList'],
        'Qty'            => $row['Qty'],
        'SubtotalDpp'            => $row['SubtotalDpp'],
        'NilaiDpp'            => $row['NilaiDpp'],
        'IdDpoReimHd'            => $row['IdDpoReimHd'],
    ];
}

$DpoPayList = [];
$t05 = mysqli_query($koneksi, "SELECT 
                                    tr_dpo_reim_hd.IdDpoReimHd AS IdDpoPay,
                                    tr_dpo_reim_hd.TglReim AS TglDpoPay,
                                    tr_dpo_reim_hd.IdProject AS IdProjectPay
                                FROM
                                    tr_dpo_reim_hd
                                WHERE
                                    tr_dpo_reim_hd.StatusDpoReimHd = 'e'
                                ");

while ($row = mysqli_fetch_assoc($t05)) {
    $entry = [
        'TglDpoPay'   => $row['TglDpoPay'],
    ];

    $DpoPayList[$row['IdDpoPay']][$row['IdProjectPay']] = $entry;
}





//===================> Function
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

function getTotalPoPerCode($MpoOnPoList, $KdCoaDt)
{
    if (!isset($MpoOnPoList[$KdCoaDt])) return 0;

    $total = 0;
    foreach ($MpoOnPoList[$KdCoaDt] as $row) {
        $total += $row['NilaiBayarList'];
    }
    return $total;
}

function getTotalBayarPerCode($MpoOnPoList, $GrList, $PaymentList, $KdCoaDt)
{
    if (!isset($MpoOnPoList[$KdCoaDt])) return 0;

    $total = 0;

    foreach ($MpoOnPoList[$KdCoaDt] as $row) {

        $IdPoHd   = $row['IdPoHdList'];
        $IdBarang = $row['IdBarangList'];
        $Harga    = $row['HargaSatuanBarangList'];

        // harus ada payment & tanggal bayar
        if (!isset($PaymentList[$IdPoHd])) continue;
        if (empty($PaymentList[$IdPoHd]['LastPaidDate_Pay'])) continue;

        // harus ada GR
        if (!isset($GrList[$IdPoHd][$IdBarang])) continue;

        $QtyTerima = $GrList[$IdPoHd][$IdBarang]['TotalQtyTerima_Gr'];

        $total += ($QtyTerima * $Harga);
    }

    return $total;
}

function getGrandTotalPo($MpoOnPoList)
{
    $total = 0;

    foreach ($MpoOnPoList as $KdCoaDt => $items) {
        foreach ($items as $row) {
            $total += $row['NilaiBayarList'];
        }
    }

    return $total;
}

function getGrandTotalPaid($MpoOnPoList, $GrList, $PaymentList)
{
    $total = 0;

    foreach ($MpoOnPoList as $KdCoaDt => $items) {

        foreach ($items as $row) {

            $IdPoHd   = $row['IdPoHdList'];
            $IdBarang = $row['IdBarangList'];
            $Harga    = $row['HargaSatuanBarangList'];

            // HARUS ADA PAYMENT
            if (!isset($PaymentList[$IdPoHd])) continue;
            if (empty($PaymentList[$IdPoHd]['LastPaidDate_Pay'])) continue;

            // HARUS ADA GR
            if (!isset($GrList[$IdPoHd][$IdBarang])) continue;

            $QtyTerima = $GrList[$IdPoHd][$IdBarang]['TotalQtyTerima_Gr'];

            $total += ($QtyTerima * $Harga);
        }
    }

    return $total;
}

//===================> new
function getTotalDpoPerCode($DpoList, $KdCoaDt)
{
    if (!isset($DpoList[$KdCoaDt])) return 0;

    $total = 0;
    foreach ($DpoList[$KdCoaDt] as $row) {
        $total += $row['SubtotalDpp'];
    }

    return $total;
}

function getTotalPaidDpoPerCode($DpoList, $DpoPayList, $KdCoaDt, $IdProjectHd)
{
    if (!isset($DpoList[$KdCoaDt])) return 0;

    $total = 0;

    foreach ($DpoList[$KdCoaDt] as $row) {

        $IdDpoReimHd = $row['IdDpoReimHd'];

        // Cuma yang sudah dibayar
        if (
            isset($DpoPayList[$IdDpoReimHd][$IdProjectHd]) &&
            !empty($DpoPayList[$IdDpoReimHd][$IdProjectHd]['TglDpoPay'])
        ) {
            $total += $row['SubtotalDpp'];
        }
    }

    return $total;
}

// GRAND TOTAL DPO
function getGrandTotalDpo($DpoList)
{
    $total = 0;

    foreach ($DpoList as $items) {
        foreach ($items as $row) {
            $total += $row['SubtotalDpp'];
        }
    }

    return $total;
}

function getGrandTotalDpoPaid($DpoList, $DpoPayList, $IdProjectHd)
{
    $total = 0;

    foreach ($DpoList as $items) {
        foreach ($items as $row) {

            $IdDpoReimHd = $row['IdDpoReimHd'];

            if (
                isset($DpoPayList[$IdDpoReimHd][$IdProjectHd]) &&
                !empty($DpoPayList[$IdDpoReimHd][$IdProjectHd]['TglDpoPay'])
            ) {
                $total += $row['SubtotalDpp'];
            }
        }
    }

    return $total;
}








//===================> GT
/*
$Gt_Po = getGrandTotalPo($MpoOnPoList);
$Gt_Paid  = getGrandTotalPaid($MpoOnPoList, $GrList, $PaymentList);
*/
$Gt_Po =
    getGrandTotalPo($MpoOnPoList)
    + getGrandTotalDpo($DpoList);

$Gt_Paid =
    getGrandTotalPaid($MpoOnPoList, $GrList, $PaymentList)
    + getGrandTotalDpoPaid($DpoList, $DpoPayList, $IdProjectHd);

$Gt_Budget = getGrandTotalBudgetFromLoop($q0);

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
                        
                        
                        <div class="col-sm-2"><b>RESUME 2000</b></div>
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

    //$TotalPoPerCode = getTotalPoPerCode($MpoOnPoList, $KdCoaDt);
    //$TotalBayarPerCode  = getTotalBayarPerCode($MpoOnPoList, $GrList, $PaymentList, $KdCoaDt);
    // PO + DPO
    $TotalPoPerCode =
        getTotalPoPerCode($MpoOnPoList, $KdCoaDt)
        + getTotalDpoPerCode($DpoList, $KdCoaDt);

    // PAID PO + DPO
    $TotalBayarPerCode =
        getTotalBayarPerCode($MpoOnPoList, $GrList, $PaymentList, $KdCoaDt)
        + getTotalPaidDpoPerCode($DpoList, $DpoPayList, $KdCoaDt, $IdProjectHd);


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
    echo '                          <th>PO Date</th>';
    echo '                          <th>PO No</th>';
    echo '                          <th>Vendor Code</th>';
    echo '                          <th>Vendor Name</th>';
    echo '                          <th>Id Dt</th>';
    echo '                          <th>Item Code</th>';
    echo '                          <th>Item Brand</th>';
    echo '                          <th>Item Name</th>';
    echo '                          <th>Request Desc</th>';
    echo '                          <th class ="text-right">Qty</th>';
    echo '                          <th class ="text-right">Unit Price</th>';
    echo '                          <th class ="text-right">PO Amount</th>';
    echo '                          <th>Last Paid</th>';
    echo '                          <th class ="text-right">Paid Amount</th>';
    echo '                      </tr>';
    echo '                  </thead>';
    echo '                  <tbody>';

    $TotalPoPerCode = 0;
    $TotalBayarPerCode = 0;

    //MPO
    if (isset($MpoOnPoList[$KdCoaDt])) {
        foreach ($MpoOnPoList[$KdCoaDt] as $detailOp) {
            $IdPoDtList = $detailOp['IdPoDtList'];

            $IdPoHdList = $detailOp['IdPoHdList'];
            $TglPoList = $detailOp['TglPoList'];

            $IdBarangList = $detailOp['IdBarangList'];
            $NmBarangList = $detailOp['NmBarangList'];
            $NmMerekList = $detailOp['NmMerekList'];
            $KetReqList = $detailOp['KetReqList'];

            $IdLawanTransaksiList = $detailOp['IdLawanTransaksiList'];
            $NmLawanTransaksiList = $detailOp['NmLawanTransaksiList'];

            $Qty = $detailOp['QtyOrderBarangList'];
            $HargaSatuan = $detailOp['HargaSatuanBarangList'];
            $TotalDpp = $detailOp['NilaiBayarList'];

            $TotalPoPerCode = $TotalPoPerCode + $TotalDpp;


            //cek pengambilan $TotalQtyTerima_Gr apa ada yang salah ?
            $TotalQtyTerima_Gr = 0;
            $LastPaidDate_Pay  = '-';

            // CEK ADA PAYMENT ATAU TIDAK
            if (isset($PaymentList[$IdPoHdList])) {

                $dataPay = $PaymentList[$IdPoHdList];

                // CEK TANGGAL BAYAR VALID
                if (!empty($dataPay['LastPaidDate_Pay'])) {

                    $LastPaidDate_Pay = $dataPay['LastPaidDate_Pay'];

                    // CEK ADA GR ATAU TIDAK
                    if (isset($GrList[$IdPoHdList][$IdBarangList])) {
                        $TotalQtyTerima_Gr = $GrList[$IdPoHdList][$IdBarangList]['TotalQtyTerima_Gr'];
                    }
                }
            }

            $TotalDppPaid = $TotalQtyTerima_Gr * $HargaSatuan;
            $TotalBayarPerCode = $TotalBayarPerCode + $TotalDppPaid;



            //helper
            $Selisih = $TotalDpp - $TotalDppPaid;
            if ($Selisih < 0) {
                $SelisihTampil = "<quote class='text-danger'>$Selisih</quote>";
            } else {
                $SelisihTampil = $Selisih;
            }

            echo "
                <tr>
                    <td data-order='$TglPoList'>" . DateTigaDigit($TglPoList) . "</td>
                    <td>$IdPoHdList</td>
                    <td>$IdLawanTransaksiList</td>
                    <td>$NmLawanTransaksiList</td>
                    <td>$IdPoDtList</td>
                    <td>$IdBarangList</td>
                    <td>$NmMerekList</td>
                    <td>$NmBarangList</td>
                    <td>$KetReqList</td>

                    <td class ='text-right'>" . fmtQty2($Qty) . "</td>
                    <td class ='text-right'>" . fmtQty2($HargaSatuan) . "</td>
                    <td class ='text-right'>" . fmtQty2($TotalDpp) . "</td>

                    <td>" . DateTigaDigit($LastPaidDate_Pay) . "</td>
                    <td class ='text-right'>" . fmtQty2($TotalDppPaid) . "</td>
                </tr>
            ";
        }
    }

    //DPO
    if (isset($DpoList[$KdCoaDt])) {
        foreach ($DpoList[$KdCoaDt] as $detailDpo) {
            $IdDpo3 = $detailDpo['IdDpo3'];

            $IdDpo1 =  $detailDpo['IdDpo1'];
            $IdPoHdList = 'DPL/' . $IdDpo1;

            $TglPoList =  $detailDpo['TglDpo1'];
            $IdDpoReimHd =  $detailDpo['IdDpoReimHd'];

            $IdBarangList =  $detailDpo['IdBarang_DpoList'];
            $NmBarangList =  $detailDpo['NmBarang_DpoList'];
            $NmMerekList =  $detailDpo['NmMsMerek_DpoList'];
            $KetReqList =  $detailDpo['KetDpo3_DpoList'];

            $IdLawanTransaksiList =  $detailDpo['IdSupplier_DpoList'];
            $NmLawanTransaksiList =  $detailDpo['NmSupplier_DpoList'];

            $Qty =  $detailDpo['Qty'];
            $HargaSatuan =  $detailDpo['NilaiDpp'];
            $TotalDpp =  $detailDpo['SubtotalDpp'];

            // CEK ADA PAYMENT ATAU TIDAK
            if (isset($DpoPayList[$IdDpoReimHd][$IdProjectHd])) {

                $dataPay = $DpoPayList[$IdDpoReimHd][$IdProjectHd];

                // CEK TANGGAL BAYAR VALID
                if (!empty($dataPay['TglDpoPay'])) {
                    $LastPaidDate_Pay = $dataPay['TglDpoPay'];
                    $TotalDppPaid = $TotalDpp;
                    $PaymentDoc = $IdDpoReimHd;
                }
            } else {
                $LastPaidDate_Pay = '-';
                $TotalDppPaid = 0;
                $PaymentDoc = '-';
            }

            $TotalPoPerCode    += $TotalDpp;
            $TotalBayarPerCode += $TotalDppPaid;

            echo "
                <tr>
                    <td data-order='$TglPoList'>" . DateTigaDigit($TglPoList) . "</td>
                    <td>$IdPoHdList</td>
                    <td>$IdLawanTransaksiList</td>
                    <td>$NmLawanTransaksiList</td>
                    <td>$IdDpo3</td>
                    <td>$IdBarangList</td>
                    <td>$NmMerekList</td>
                    <td>$NmBarangList</td>
                    <td>$KetReqList</td>

                    <td class ='text-right'>" . fmtQty2($Qty) . "</td>
                    <td class ='text-right'>" . fmtQty2($HargaSatuan) . "</td>
                    <td class ='text-right'>" . fmtQty2($TotalDpp) . "</td>

                    <td>" . DateTigaDigit($LastPaidDate_Pay) . "</td>
                    <td class ='text-right'>" . fmtQty2($TotalDppPaid) . "</td>
                </tr>
            ";

            //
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
    echo '                          <th></th>';
    echo '                          <th class ="text-right">' . fmtQty2($TotalPoPerCode) . '</th>';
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
                order: [0, "asc"],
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
        const KeteranganHd = "RAP 2000 Summary";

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
        XLSX.writeFile(wb, "Summary_<?= $IdProjectHd ?>_2000.xlsx");

    }
</script>


<!-- download all detail -->
<script>
    function ExportAllDetail<?= $TabSet ?>(){
    
        let allRows = [];
    
        // ================= HEADER INFORMASI
        const ProjectHd    = "<?= addslashes($NmProjectHd) ?>"; 
        const KeteranganHd = "RAP 2000 Detail";
        const lastUpdate   = "Last Update: " + new Date().toLocaleString();
    
        allRows.push([ProjectHd]);
        allRows.push([KeteranganHd]);
        allRows.push([lastUpdate]);
        allRows.push([]);   // spacer
    
    
        // ================= HEADER KOLUM
        const header = [
            "PO Date",
            "PO No",
            "Vendor Code",
            "Vendor Name",
            "Id Dt",
            "Item Code",
            "Item Brand",
            "Item Name",
            "Request Desc",
            "Qty",
            "Unit Price",
            "PO Amount",
            "Last Paid",
            "Paid Amount"
        ];
    
        allRows.push(header);
    
    
        // ================= BACA LANGSUNG DARI DOM
        <?php foreach ($AllTablesMeta as $t): ?>

            $("#<?= $t['id'] ?> tbody tr").each(function(){
            
                // ================= SKIP DATATABLES EMPTY ROW
                if($(this).hasClass('dataTables_empty')) return;
                if($(this).find("td").length <= 1) return;
            
                let row = [];
            
                $(this).find("td").each(function(i){
            
                    let val = $(this).text().trim();
            
                    // skip row jika memang baris dummy
                    if(val.toLowerCase().includes("no data available")) return;
            
                    // numeric column
                    if([9,10,11,13].includes(i)){
                        row.push(
                            parseFloat(
                                val.replace(/[^0-9.-]+/g,'')
                            ) || 0
                        );
                    } else {
                        row.push(val);
                    }
            
                });
            
                if(row.length){
                    allRows.push(row);
                }
            
            });

        <?php endforeach; ?>

    
    
        // ================= VALIDASI
        if(allRows.length <= 5){
            alert("Tidak ada data untuk di-export");
            return;
        }
    
    
        // ================= CREATE EXCEL
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(allRows);
    
    
        // ================= FORMAT NUMERIC
        const range = XLSX.utils.decode_range(ws['!ref']);
    
        const numericCols = [9,10,11,13];
    
        for(let R = 5; R <= range.e.r; R++){
    
            numericCols.forEach(function(C){
    
                let cell = ws[XLSX.utils.encode_cell({r:R, c:C})];
    
                if(cell){
                    cell.t = 'n';
                    cell.z = '#,##0.00';
                }
    
            });
        }
    
    
        // ================= AUTO WIDTH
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
            "Detail_<?= $IdProjectHd ?>_2000.xlsx"
        );
    }
</script>
