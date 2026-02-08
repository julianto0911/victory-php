<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

//mengambil session login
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
$MyIdJabatan = $IdUserLevel;

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');

$KdMsCoaProjectDtMix = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDtMix']));
$IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd']));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject']));

//pecah
$Pecah = explode(",", $KdMsCoaProjectDtMix);
$CoaDt = $Pecah[0];
$CoaHd = $Pecah[1];


//===============> CEK BUDGET RAP
$q0 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_project_rap_dt.SubtotalRapDetail) AS TotalBudgetRap
                                    FROM
                                        tr_project_rap_dt
                                    WHERE
                                        tr_project_rap_dt.IdTrRapHd = '$IdTrRapHd' and
                                        tr_project_rap_dt.KdMsCoaProjectDt = '$CoaDt'
                                    ");
$data_q0 = mysqli_fetch_assoc($q0);
$TotalBudgetRap = $data_q0['TotalBudgetRap'];


//===============> CEK SEMUA DULU DI MANUAL BILLS
$q1 = mysqli_query($koneksi, "SELECT
                                    SUM(tr_manualbill_dt.NilaiDpp) AS BudgetTerpakai_MVB
                                FROM
                                    tr_manualbill_dt,
                                    tr_manualbill
                                WHERE
                                    tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb AND
                                    tr_manualbill.IdTrRapHd = '$IdTrRapHd' AND
                                    tr_manualbill.IdProject = '$IdProject' AND
                                    tr_manualbill_dt.KdMsCoaProjectDt = '$CoaDt' AND
                                    tr_manualbill.StatusMvb != 'y'
                                ");
$data_q1 = mysqli_fetch_assoc($q1);
$BudgetTerpakai_MVBcek = $data_q1['BudgetTerpakai_MVB'];
if ($BudgetTerpakai_MVBcek == '') {
    $BudgetTerpakai_MVB = 0;
} else {
    $BudgetTerpakai_MVB = $BudgetTerpakai_MVBcek;
}

//===============> RETUR MANUAL BIL
$q10 = mysqli_query($koneksi, "SELECT
                                    SUM(tr_returbill_dt.NilaiDpp) AS BudgetTerpakaiRetur_MVB
                                FROM
                                    tr_returbill_dt
                                    JOIN tr_returbill_hd ON tr_returbill_dt.IdReturBillHd = tr_returbill_hd.IdReturBillHd AND StatusReturBill = 'b'
                                    JOIN tr_manualbill ON tr_returbill_hd.IdMvb = tr_manualbill.IdMvb AND tr_manualbill.StatusMvb != 'y'
                                WHERE
                                    tr_manualbill.IdTrRapHd = '$IdTrRapHd' AND
                                    tr_manualbill.IdProject = '$IdProject' AND
                                    tr_returbill_dt.KdMsCoaProjectDt = '$CoaDt' 
                            ");
$data_q10 = mysqli_fetch_assoc($q10);
$BudgetTerpakaiRetur_MVB = !empty($data_q10['BudgetTerpakaiRetur_MVB']) ? $data_q10['BudgetTerpakaiRetur_MVB'] : 0;

//===============> CEK BUDGET DARI TEMPAT LAIN
if ($CoaHd == 1) {
    //tr_prelim_request_dt
    $q2 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_prelim_request_dt.NilaiDpp) AS BudgetTerpakai_SUB
                                    FROM
                                        tr_prelim_request_dt,
                                        ms_project_prelim
                                    WHERE
                                        tr_prelim_request_dt.IdProject = '$IdProject' AND
                                        tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim AND
                                        ms_project_prelim.KdMsCoaProjectDt = '$CoaDt' 
                                ");

    $data_q2 = mysqli_fetch_assoc($q2);
    $BudgetTerpakai_SUBcek = $data_q2['BudgetTerpakai_SUB'];
    if ($BudgetTerpakai_SUBcek == '') {
        $BudgetTerpakai_SUB = 0;
    } else {
        $BudgetTerpakai_SUB = $BudgetTerpakai_SUBcek;
    }
} else if ($CoaHd == 2) {
    //tr_po_dt
    $q3 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_po_dt.Subtotal) AS BudgetTerpakai_SUB_PoDt
                                    FROM
                                        tr_po_hd,
                                        tr_po_dt,
                                        ms_inventory_barang
                                    WHERE
                                        tr_po_hd.IdPoHd = tr_po_dt.IdPoHd AND
                                        tr_po_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                        tr_po_hd.IdProject = '$IdProject' AND
                                        ms_inventory_barang.KdMsCoaProjectDt = '$CoaDt' AND
                                        tr_po_hd.StatusPoHd not in ('r','y')
                                ");

    $data_q3 = mysqli_fetch_assoc($q3);
    $BudgetTerpakai_SUB_PoDt_Cek = $data_q3['BudgetTerpakai_SUB_PoDt'];
    if ($BudgetTerpakai_SUB_PoDt_Cek == '') {
        $BudgetTerpakai_SUB_PoDt = 0;
    } else {
        $BudgetTerpakai_SUB_PoDt = $BudgetTerpakai_SUB_PoDt_Cek;
    }

    //tr_dpo_3
    $q4 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_dpo_3.SubtotalDpp) AS BudgetTerpakai_SUB_Dpo
                                    FROM
                                        tr_dpo_3,
                                        ms_inventory_barang
                                    WHERE
                                        tr_dpo_3.IdBarang = ms_inventory_barang.IdBarang AND
                                        tr_dpo_3.IdProject = '$IdProject' AND
                                        ms_inventory_barang.KdMsCoaProjectDt = '$CoaDt'
                                ");
    $data_q4 = mysqli_fetch_assoc($q4);
    $BudgetTerpakai_SUB_Dpo_Cek = $data_q4['BudgetTerpakai_SUB_Dpo'];
    if ($BudgetTerpakai_SUB_Dpo_Cek == '') {
        $BudgetTerpakai_SUB_Dpo = 0;
    } else {
        $BudgetTerpakai_SUB_Dpo = $BudgetTerpakai_SUB_Dpo_Cek;
    }

    //tr_po_cost_dt
    $q5 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_po_cost_dt.JumlahKotor) AS BudgetTerpakai_SUB_Cost
                                    FROM
                                        tr_po_hd,
                                        tr_po_cost_dt
                                    WHERE
                                        tr_po_hd.IdPoHd = tr_po_cost_dt.IdPoHd AND
                                        tr_po_hd.IdProject = '$IdProject' AND
                                        tr_po_cost_dt.KdMsCoaProjectDt = '$CoaDt' AND
                                        tr_po_hd.StatusPoHd not in ('r','y')
                                ");
    $data_q5 = mysqli_fetch_assoc($q5);
    $BudgetTerpakai_SUB_Cost_Cek = $data_q5['BudgetTerpakai_SUB_Cost'];
    if ($BudgetTerpakai_SUB_Cost_Cek == '') {
        $BudgetTerpakai_SUB_Cost = 0;
    } else {
        $BudgetTerpakai_SUB_Cost = $BudgetTerpakai_SUB_Cost_Cek;
    }


    $BudgetTerpakai_SUB = $BudgetTerpakai_SUB_PoDt + $BudgetTerpakai_SUB_Dpo + $BudgetTerpakai_SUB_Cost;

    //echo 'BudgetTerpakai_SUB_PoDt = ' . $BudgetTerpakai_SUB_PoDt . '<br>';
    //echo 'BudgetTerpakai_SUB_Dpo = ' . $BudgetTerpakai_SUB_Dpo . '<br>';
    //echo 'BudgetTerpakai_SUB_Cost = ' . $BudgetTerpakai_SUB_Cost . '<br>';
} else if ($CoaHd == 3) {
    //tr_spk_subkon_dt
    $q5 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_spk_subkon_dt.AllTotalSubkonDt) AS BudgetTerpakai_SUB
                                    FROM
                                        tr_spk_subkon_hd,
                                        tr_spk_subkon_dt
                                    WHERE
                                        tr_spk_subkon_hd.IdProject = '$IdProject' AND
                                        tr_spk_subkon_hd.IdSpkSubkonHd = tr_spk_subkon_dt.IdSpkSubkonHd AND
                                        tr_spk_subkon_hd.IdTrRapHd = '$IdTrRapHd' AND
                                        tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt = '$CoaDt'
                                ");
    $data_q5 = mysqli_fetch_assoc($q5);
    $BudgetTerpakai_SUBcek = $data_q5['BudgetTerpakai_SUB'];
    if ($BudgetTerpakai_SUBcek == '') {
        $BudgetTerpakai_SUB = 0;
    } else {
        $BudgetTerpakai_SUB = $BudgetTerpakai_SUBcek;
    }
} else if ($CoaHd == 4) {
    //tr_spk_upah_dt
    $q6 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_spk_upah_dt.Subtotal) AS BudgetTerpakai_SUB
                                    FROM
                                        tr_spk_upah_dt
                                    WHERE
                                        tr_spk_upah_dt.IdTrRapHd = '$IdTrRapHd' AND
                                        tr_spk_upah_dt.KdMsCoaProjectDt = '$CoaDt' AND
                                        tr_spk_upah_dt.StatusSpkUpahDt = 'b'
                                ");
    $data_q6 = mysqli_fetch_assoc($q6);
    $BudgetTerpakai_SUBcek = $data_q6['BudgetTerpakai_SUB'];
    if ($BudgetTerpakai_SUBcek == '') {
        $BudgetTerpakai_SUB = 0;
    } else {
        $BudgetTerpakai_SUB = $BudgetTerpakai_SUBcek;
    }
} else if ($CoaHd == 5) {
    //=====> BELI 
    $q7 = mysqli_query($koneksi, "SELECT
                                            SUM(tr_spk_alatbeli_dt.TotalDpp) AS BudgetTerpakai_SUB_Sba
                                        FROM
                                            tr_spk_alatbeli_hd,
                                            tr_spk_alatbeli_dt
                                        WHERE
                                            tr_spk_alatbeli_hd.IdProject = '$IdProject' AND
                                            tr_spk_alatbeli_hd.IdTrRapHd = '$IdTrRapHd' AND
                                            tr_spk_alatbeli_hd.IdSpkAlatbeliHd = tr_spk_alatbeli_dt.IdSpkAlatbeliHd AND
                                            tr_spk_alatbeli_dt.KdMsCoaProjectDt = '$CoaDt'
                                        ");
    $data_q7 = mysqli_fetch_assoc($q7);
    $BudgetTerpakai_SUB_Sba_Cek = $data_q7['BudgetTerpakai_SUB_Sba'];
    if ($BudgetTerpakai_SUB_Sba_Cek == '') {
        $BudgetTerpakai_SUB_Sba = 0;
    } else {
        $BudgetTerpakai_SUB_Sba = $BudgetTerpakai_SUB_Sba_Cek;
    }


    //=====> SEWA
    $q8 = mysqli_query($koneksi, "SELECT
                                            SUM(tr_spk_finalsewaalat_dt.TotalDpp) AS BudgetTerpakai_SUB_Ssa
                                        FROM
                                            tr_spk_finalsewaalat_hd,
                                            tr_spk_finalsewaalat_dt
                                        WHERE
                                            tr_spk_finalsewaalat_hd.IdProject = '$IdProject' AND
                                            tr_spk_finalsewaalat_hd.IdTrRapHd = '$IdTrRapHd' AND
                                            tr_spk_finalsewaalat_hd.IdSpkSewaHd = tr_spk_finalsewaalat_dt.IdSpkSewaHd AND
                                            tr_spk_finalsewaalat_dt.KdMsCoaProjectDt = '$CoaDt'
                                        ");
    $data_q8 = mysqli_fetch_assoc($q8);
    $BudgetTerpakai_SUB_Ssa_Cek = $data_q8['BudgetTerpakai_SUB_Ssa'];
    if ($BudgetTerpakai_SUB_Ssa_Cek == '') {
        $BudgetTerpakai_SUB_Ssa = 0;
    } else {
        $BudgetTerpakai_SUB_Ssa = $BudgetTerpakai_SUB_Ssa_Cek;
    }

    //=====> MAINTAIN
    $q9 = mysqli_query($koneksi, "SELECT
                                            SUM(tr_spk_maintainalat_dt.TotalDpp) AS BudgetTerpakai_SUB_Sma
                                        FROM
                                            tr_spk_maintainalat_hd,
                                            tr_spk_maintainalat_dt
                                        WHERE
                                            tr_spk_maintainalat_hd.IdProject = '$IdProject' AND
                                            tr_spk_maintainalat_hd.IdTrRapHd = '$IdTrRapHd' AND
                                            tr_spk_maintainalat_hd.IdSpkMainAlatHd = tr_spk_maintainalat_dt.IdSpkMainAlatHd AND
                                            tr_spk_maintainalat_dt.KdMsCoaProjectDt = '$CoaDt'
                                        ");

    $data_q9 = mysqli_fetch_assoc($q9);
    $BudgetTerpakai_SUB_Sma_Cek = $data_q9['BudgetTerpakai_SUB_Sma'];
    if ($BudgetTerpakai_SUB_Sma_Cek == '') {
        $BudgetTerpakai_SUB_Sma = 0;
    } else {
        $BudgetTerpakai_SUB_Sma = $BudgetTerpakai_SUB_Sma_Cek;
    }


    //=====> COST
    $q4_4 = mysqli_query($koneksi, "SELECT
                                                SUM(tr_alat_cost_dt.JumlahKotor) AS TotalBudgetTerpakai_CostBeli
                                            FROM
                                                tr_alat_cost_dt,
                                                tr_spk_alatbeli_hd
                                            WHERE
                                                tr_spk_alatbeli_hd.IdTrRapHd = '" . $IdTrRapHd . "' AND
                                                tr_spk_alatbeli_hd.IdProject = '" . $IdProject . "' AND
                                                tr_spk_alatbeli_hd.IdSpkAlatbeliHd  = tr_alat_cost_dt.IdSpkAlatbeliHd  AND
                                                tr_alat_cost_dt.KdMsCoaProjectDt = '" . $CoaDt . "' 
                                        ");

    $data_q4_4 = mysqli_fetch_array($q4_4);
    $TotalBudgetTerpakai_CostBeli_Cek = $data_q4_4['TotalBudgetTerpakai_CostBeli'];

    if ($TotalBudgetTerpakai_CostBeli_Cek == '') {
        $TotalBudgetTerpakai_CostBeli = 0;
    } else {
        $TotalBudgetTerpakai_CostBeli = $TotalBudgetTerpakai_CostBeli_Cek;
    }


    $BudgetTerpakai_SUB = $BudgetTerpakai_SUB_Sba + $BudgetTerpakai_SUB_Ssa + $BudgetTerpakai_SUB_Sma + $TotalBudgetTerpakai_CostBeli;

    /*
    echo 'TotalBudgetRap = ' . $TotalBudgetRap . '<br>';
    echo 'BudgetTerpakai_SUB_Sba = ' . $BudgetTerpakai_SUB_Sba . '<br>';
    echo 'BudgetTerpakai_SUB_Ssa = ' . $BudgetTerpakai_SUB_Ssa . '<br>';
    echo 'BudgetTerpakai_SUB_Sma = ' . $BudgetTerpakai_SUB_Sma . '<br>';
    */
}


$TotalBudgetTerpakai = $BudgetTerpakai_MVB + $BudgetTerpakai_SUB - $BudgetTerpakaiRetur_MVB;

//===============> AVAILABLE BUDGET
$TotalBudgetTersedia = $TotalBudgetRap - $TotalBudgetTerpakai;

echo '<div class="row">';
echo '<div class="col-sm">';
echo '<input type="text" value="' . number_format($TotalBudgetTersedia, 0, ',', '.') . '" class="form-control form-control-sm  text-right border-warning" readonly>';
echo '<input type="text" value="' . $TotalBudgetTersedia . '" name="TotalBudgetTersedia" id="TotalBudgetTersedia" hidden>';
echo '</div>';
echo '</div>';


/*
echo 'IdTrRapHd = ' . $IdTrRapHd . '<br>';
echo 'IdProject = ' . $IdProject . '<br>';
echo 'CoaHd = ' . $CoaHd . '<br>';
echo 'CoaDt = ' . $CoaDt . '<br>';
echo 'TotalBudgetRap = ' . $TotalBudgetRap . '<br>';
echo 'BudgetTerpakai_MVB = ' . $BudgetTerpakai_MVB . '<br>';
echo 'BudgetTerpakai_SUB = ' . $BudgetTerpakai_SUB . '<br>';
echo 'TotalBudgetTerpakai = ' . $TotalBudgetTerpakai . '<br>';
echo 'TotalBudgetTersedia = ' . $TotalBudgetTersedia . '<br>';
*/