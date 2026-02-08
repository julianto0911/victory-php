<?php
session_start();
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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


$NilaiValidasi = trim($_POST['NilaiValidasi']);
$IdBarang = trim($_POST['IdBarang']);
$HargaSatuanOrder = trim($_POST['HargaSatuanOrder']);
$QtyOrder = trim($_POST['QtyOrder']);
$IdPoHd_Default_FormAdd = trim($_POST['IdPoHd_Default_FormAdd']);
$Ppn_Default_FormAdd = trim($_POST['Ppn_Default_FormAdd']);
$IdProject = trim($_POST['IdProject']);

$PphId_FormAdd = trim($_POST['PphId_FormAdd']);

//echo 'Ppn_Default_FormAdd = '.$Ppn_Default_FormAdd.'<br>';

if ($NilaiValidasi == 1) {
    //validasi checked
    //cek harga satuan belum diisi
    if (($HargaSatuanOrder != 'null') or ($HargaSatuanOrder > 0)) {
        //mengambil coa barang
        $q1 = mysqli_query($koneksi, "SELECT 
                                                ms_inventory_barang.KdMsCoaProjectDt
                                            FROM
                                                ms_inventory_barang
                                            WHERE
                                                ms_inventory_barang.IdBarang = '" . $IdBarang . "'
                                            ");

        $data_q1 = mysqli_fetch_array($q1);
        $KdMsCoaProjectDt = $data_q1['KdMsCoaProjectDt'];

        //mengambil budget rap
        $q2 = mysqli_query($koneksi, "SELECT
                                                SUM(tr_project_rap_dt.SubtotalRapDetail) as TotalRap
                                            FROM
                                                tr_project_rap_dt,
                                                tr_project_rap_hd
                                            WHERE
                                                tr_project_rap_hd.IdTrRapHd = tr_project_rap_dt.IdTrRapHd AND
                                                tr_project_rap_hd.IdProject = '" . $IdProject . "' AND
                                                tr_project_rap_hd.StatusTrRapHd = 'd' AND
                                                tr_project_rap_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "'
                                            ");

        $data_q2 = mysqli_fetch_array($q2);
        $TotalRap_Dba = $data_q2['TotalRap'];

        if ($TotalRap_Dba == '') {
            $TotalRap = 0;
        } else {
            $TotalRap = $TotalRap_Dba;
        }

        //====> PO
            $TotalBudgetTerpakai_dba = 0;
            $q3 = mysqli_query($koneksi, "SELECT
                                                tr_po_dt.Subtotal AS BudgetTerpakai,
                                                tr_po_hd.Ppn As PpnTerpakai
                                            FROM
                                                tr_po_dt,
                                                ms_inventory_barang,
                                                tr_po_hd
                                            WHERE
                                                tr_po_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                ms_inventory_barang.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                                tr_po_dt.IdPoHd = tr_po_hd.IdPoHd AND
                                                tr_po_hd.IdProject = '" . $IdProject . "' AND
                                                tr_po_hd.StatusPoHd not in ('r','y')
                                            ");
                                            
            while ($data_q3 = mysqli_fetch_array($q3)) {
                $BudgetTerpakai = $data_q3['BudgetTerpakai'];
                $PpnTerpakai = $data_q3['PpnTerpakai'];
    
                if ($PpnTerpakai == 'n') {
                    //ppn
                    $q5 = mysqli_query($koneksi, "SELECT NilaiTax FROM ms_tax where NmTax = 'PPN' and StatusTax = 'y'");
                    $data_q5 = mysqli_fetch_array($q5);
                    $NilaiPpn_terpakai = $data_q5['NilaiTax'];
    
                    $DppTerpakai = floor($BudgetTerpakai / ((100 + $NilaiPpn_terpakai) / 100));
                } else {
                    $DppTerpakai = $BudgetTerpakai;
                }
    
                $TotalBudgetTerpakai_dba = $TotalBudgetTerpakai_dba + $DppTerpakai;
            }
    
            if ($TotalBudgetTerpakai_dba == '') {
                $TotalBudgetTerpakai_PoDt = 0;
            } else {
                $TotalBudgetTerpakai_PoDt = $TotalBudgetTerpakai_dba;
            }

        //====> COST
            $q3_1 = mysqli_query($koneksi, "SELECT
                                                            SUM(tr_po_cost_dt.JumlahKotor) AS BudgetTerpakaiCost
                                                        FROM
                                                            tr_po_cost_dt,
                                                            tr_po_hd
                                                        where
                                                            tr_po_cost_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                                            tr_po_cost_dt.IdPoHd = tr_po_hd.IdPoHd AND
                                                            tr_po_hd.IdProject = '" . $IdProject . "' AND
                                                            tr_po_hd.StatusPoHd not in ('r','y')
                                                    ");
            $data_q3_1 = mysqli_fetch_array($q3_1);
            $BudgetTerpakaiCost_dba = $data_q3_1['BudgetTerpakaiCost'];
    
            if ($BudgetTerpakaiCost_dba == '') {
                $BudgetTerpakaiCost = 0;
            } else {
                $BudgetTerpakaiCost = $BudgetTerpakaiCost_dba;
            }
        
        
        //====> DPO
            $q2_Dpo = mysqli_query($koneksi, "SELECT
                                                SUM(tr_dpo_3.SubtotalDpp) AS UsedBudget_Dpo
                                            FROM
                                                tr_dpo_3,
                                                ms_inventory_barang
                                            WHERE
                                                tr_dpo_3.IdProject = '$IdProject' AND
                                                tr_dpo_3.IdBarang = ms_inventory_barang.IdBarang AND
                                                ms_inventory_barang.KdMsCoaProjectDt = '$KdMsCoaProjectDt' 
                                        ");
    
            $Data_Dpo = mysqli_fetch_array($q2_Dpo);
            $UsedBudget_DpoCek = $Data_Dpo['UsedBudget_Dpo'];
            
            if ($UsedBudget_DpoCek == '') {
                $UsedBudget_Dpo = 0;
            } else {
                $UsedBudget_Dpo = $UsedBudget_DpoCek;
            }
            
        //=====> MVB
            $q2_Mvb = mysqli_query($koneksi, "SELECT
                                            SUM(tr_manualbill_dt.NilaiDpp) AS UsedBudget_Mvb
                                        FROM
                                            tr_manualbill,
                                            tr_manualbill_dt
                                        WHERE
                                            tr_manualbill.IdProject = '$IdProject_FormAdd3' AND
                                            tr_manualbill.IdMvb  = tr_manualbill_dt.IdMvb  AND
                                            tr_manualbill_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_FormAdd3 . "' 
                                    ");
            $Data_Mvb = mysqli_fetch_array($q2_Mvb);
            $UsedBudget_MvbCek = $Data_Mvb['UsedBudget_Mvb'];
            
            if ($UsedBudget_MvbCek == '') {
                $UsedBudget_Mvb = 0;
            } else {
                $UsedBudget_Mvb = $UsedBudget_MvbCek;
            }
            
            
        
            //echo '$UsedBudget_Dpo = '.$UsedBudget_Dpo;

        //====> TOTAL
        $TotalBudgetTerpakai = $TotalBudgetTerpakai_PoDt + $BudgetTerpakaiCost + $UsedBudget_Dpo + $UsedBudget_Mvb;

        //echo 'TotalBudgetTerpakai_PoDt = '.$TotalBudgetTerpakai_PoDt.'<br>';
        //echo 'BudgetTerpakaiCost = '.$BudgetTerpakaiCost.'<br>';
        //echo 'TotalBudgetTerpakai = '.$TotalBudgetTerpakai.'<br>';



        //mengambil PPN
        if ($Ppn_Default_FormAdd == 'n') {
            //mengambil ppn
            $q4 = mysqli_query($koneksi, "SELECT NilaiTax FROM ms_tax where NmTax = 'PPN' and StatusTax = 'y'");
            $data_q4 = mysqli_fetch_array($q4);
            $NilaiPpn = $data_q4['NilaiTax'];
            $PpnMuncul = 'PPN tidak dapat dikreditkan / tidak ada faktur pajak';
            $PpnPo = (($QtyOrder * $HargaSatuanOrder) * $NilaiPpn) / 100;
            $SubtotalPo = ($QtyOrder * $HargaSatuanOrder) + $PpnPo;
        } else {
            $NilaiTax = 0;
            $PpnMuncul = 'PPN dapat dikreditkan / ada faktur pajak';
            $SubtotalPo = $QtyOrder * $HargaSatuanOrder;
        }

        $LimitBudget = $TotalRap - $TotalBudgetTerpakai;



        $SelisihPemakaian = $LimitBudget - $SubtotalPo;
?>
        <div class="row">
            <div class="col-sm"><i class="fa-solid fa-caret-right"></i> &nbsp; <?php echo $PpnMuncul; ?></div>
        </div>
        <div class="row">
            <div class="col-sm"><i class="fa-solid fa-caret-right"></i> &nbsp; COA Connected</div>
            <div class="col-sm text-right text-bold"><?php echo $KdMsCoaProjectDt; ?></div>
        </div>
        <div class="row">
            <div class="col-sm"><i class="fa-solid fa-caret-right"></i> &nbsp; RAP Full Budget</div>
            <div class="col-sm text-right"><?php echo number_format($TotalRap, 2, ',', '.'); ?></div>
        </div>
        <div class="row">
            <div class="col-sm"><i class="fa-solid fa-caret-right"></i> &nbsp; RAP Budget Used</div>
            <div class="col-sm text-right"><?php echo number_format($TotalBudgetTerpakai, 2, ',', '.'); ?></div>
        </div>
        <div class="row">
            <div class="col-sm"><i class="fa-solid fa-caret-right"></i> &nbsp; Open RAP Limit</div>
            <div class="col-sm text-right"><?php echo number_format($LimitBudget, 2, ',', '.'); ?></div>
        </div>
        <div class="row">
            <div class="col-sm"><i class="fa-solid fa-caret-right"></i> &nbsp; Total This Order</div>
            <div class="col-sm text-right"><?php echo number_format($SubtotalPo, 2, ',', '.'); ?></div>
        </div>

        <div class="row">
            <div class="col-sm"><i class="fa-solid fa-caret-right"></i> &nbsp; Open Limit(After This Order)</div>
            <div class="col-sm text-right"><?php echo number_format($SelisihPemakaian, 2, ',', '.'); ?></div>
        </div>
        <?php

        if ($SelisihPemakaian >= 0) {
            echo '<li><i class="fa-solid fa-square-check text-success"></i> <i class = "text-success">Validation Passed !!</i></li>';
        ?>
            <input type="number" Id="NilaiValidasi" value="<?php echo $NilaiValidasi; ?>" hidden>
            <input type="number" Id="TotalSummary" value="<?php echo $SelisihPemakaian; ?>" hidden>
            <input type="number" Id="TotalThisOrder" value="<?php echo $SubtotalPo; ?>" hidden>
<?php
        } else {
            echo '<li><i class="fa-solid fa-circle-xmark text-danger"></i> <i class = "text-danger">Validation Failed !!</i></li>';
        }
    } else {
        echo '<i class="fa-solid fa-triangle-exclamation text-danger"></i> Pilih/isi dulu harga satuan';
    }
} else {
    echo 'belum validasi';
}
?>