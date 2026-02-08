<?php
header('Content-Type: application/json');
ini_set('session.cookie_lifetime', 0);
session_start();
date_default_timezone_set('Asia/Jakarta');
include('../../../../../Connection/DbaConnection.php');

$IdProjectIndex = $_GET['projectIndex'];
$KdCoaHd = '3';


$rows = array();
$table = array();
$table['cols'] = array(
    array('label' => 'Kategori', 'type' => 'string'),
    array('label' => 'Budget', 'type' => 'number'),
    array('label' => 'SPS', 'type' => 'number'),
);



//====================> BUDGET
$query = mysqli_query($koneksi, "SELECT 
                                    SUM(tr_project_rap_dt.SubtotalRapDetail) AS TotalBudget3000,
                                    tr_project_rap_dt.KdMsCoaProjectDt AS CoaBudget3000,
                                    tr_project_rap_hd.IdTrRapHd,
                                    ms_coa_project_dt.NmMsCoaProjectDt  AS NmCoaBudget3000
                                FROM 
                                    tr_project_rap_hd
                                    JOIN tr_project_rap_dt ON tr_project_rap_hd.IdTrRapHd = tr_project_rap_dt.IdTrRapHd
                                    JOIN ms_coa_project_dt on tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                WHERE 
                                    ms_coa_project_dt.KdMsCoaProjectHd = '$KdCoaHd' AND
                                    tr_project_rap_hd.IdProject = '$IdProjectIndex'
                                GROUP BY
                                    tr_project_rap_dt.KdMsCoaProjectDt
                            ");

$rows = array();
$table = array();
$table['cols'] = array(
    array('label' => 'Kategori', 'type' => 'string'),
    array('label' => 'Budget', 'type' => 'number'),
    array('label' => 'Actual', 'type' => 'number'),
);



while ($row = mysqli_fetch_assoc($query)) {
    $CoaBudget3000 = $row['CoaBudget3000'];
    $NmCoaBudget3000 = $row['NmCoaBudget3000'];
    $TotalBudget3000 = $row['TotalBudget3000'];


    //==============> BUDGET AWAL YANG BELUM DI SYSTEM tr_budget_bantu
    $query0 = mysqli_query($koneksi, "SELECT
                                        Amount as Total3000_Bantu
                                    FROM
                                        tr_budget_bantu
                                    WHERE
                                        IdProject = '$IdProjectIndex' AND
                                        KdMsCoaProjectHd = '$KdCoaHd' AND
                                        KdMsCoaProjectDt = '$CoaBudget3000'
                                    ");
    $ada_query0 = mysqli_num_rows($query0);
    if ($ada_query0 > 0) {
        $data_q0 = mysqli_fetch_assoc($query0);
        $Total3000_Bantu = $data_q0['Total3000_Bantu'];
    } else {
        $Total3000_Bantu = 0;
    }


    //==============> PAID FROM SPS
    $query2 = mysqli_query($koneksi, "SELECT
                                            SUM(DISTINCT tr_subkon_payment.DppTagihan) AS PaidDppTag_SPS,
                                            SUM(DISTINCT tr_subkon_payment.DppAdvPayment) AS PaidDppAdv_SPS,
                                            SUM(DISTINCT tr_subkon_payment.DppRetensi) AS PaidDppRet_SPS
                                        FROM
                                            tr_subkon_payment
                                            JOIN tr_ncb_payment ON tr_subkon_payment.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                            JOIN tr_spk_subkon_hd ON tr_subkon_payment.IdSpkSubkonHd = tr_spk_subkon_hd.IdSpkSubkonHd
                                            JOIN ms_supplier ON tr_spk_subkon_hd.IdSupplier = ms_supplier.IdSupplier
                                            JOIN tr_spk_subkon_dt ON tr_spk_subkon_hd.IdSpkSubkonHd =tr_spk_subkon_dt.IdSpkSubkonHd
                                        WHERE
                                            tr_subkon_payment.StatusSubPay = 'd' AND
                                            tr_spk_subkon_hd.IdProject = '$IdProjectIndex' AND
                                            tr_ncb_payment.StatusNcbPayment = 'b' AND
                                            tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt = '$CoaBudget3000'
                                    ");
    $data_query2 = mysqli_fetch_assoc($query2);
    $PaidDppTag_SPS = $data_query2['PaidDppTag_SPS'];
    $PaidDppAdv_SPS = $data_query2['PaidDppAdv_SPS'];
    $PaidDppRet_SPS = $data_query2['PaidDppRet_SPS'];

    $TotalPaid_SPS = $PaidDppTag_SPS + $PaidDppAdv_SPS + $PaidDppRet_SPS;

    //echo 'CoaBudget3000 = ' . $CoaBudget3000 . '<br>';
    //echo 'Total3000_Bantu = ' . $Total3000_Bantu . '<br>';
    //echo 'TotalPaid_SPS = ' . $TotalPaid_SPS . '<br>';


    //==============> PAID FROM MVB
    $query4 = mysqli_query($koneksi, "SELECT  
                                            SUM(tr_manualbill_dt.NilaiDpp) AS Paid3000_Mvb
                                        FROM 
                                            tr_manualbill_dt,
                                            tr_manualbill
                                        WHERE 
                                            tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb AND
                                            tr_manualbill.IdProject = '$IdProjectIndex' AND
                                            tr_manualbill.StatusMvb = 'd' AND
                                            tr_manualbill_dt.KdMsCoaProjectDt = '$CoaBudget3000'
                                        ");

    $ada_query4 = mysqli_num_rows($query4);
    if ($ada_query4 > 0) {
        $data_q4 = mysqli_fetch_assoc($query4);
        $Paid3000_Mvb = $data_q4['Paid3000_Mvb'];
    } else {
        $Paid3000_Mvb = 0;
    }



    $TotalActual3000 = 0 - $Total3000_Bantu - $TotalPaid_SPS - $Paid3000_Mvb;
    $Selisih = $TotalBudget3000 + $TotalActual3000;


    $temp = array();
    $temp[] = array('v' => $CoaBudget3000 . ' ' . strtolower($NmCoaBudget3000));
    $temp[] = array('v' => (int)round($TotalBudget3000));
    $temp[] = array('v' => (int)round($TotalActual3000));
    $temp[] = array('v' => $Selisih);
    $rows[] = array('c' => $temp);
}




//Paling bawah
$table['rows'] = $rows;
echo json_encode($table);
