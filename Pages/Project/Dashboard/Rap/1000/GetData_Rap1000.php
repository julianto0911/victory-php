<?php
header('Content-Type: application/json');
ini_set('session.cookie_lifetime', 0);
session_start();
date_default_timezone_set('Asia/Jakarta');
include('../../../../../Connection/DbaConnection.php');

$IdProjectIndex = $_GET['projectIndex']; // Menerima data dari JavaScript
$KdCoaHd = '1';

//echo '$IdProjectIndex get = '.$IdProjectIndex.'<br>';

//TOTAL BUDGET
$query = "SELECT 
                SUM(tr_project_rap_dt.SubtotalRapDetail) AS TotalBudget1000,
                tr_project_rap_dt.KdMsCoaProjectDt AS CoaBudget1000,
                tr_project_rap_hd.IdTrRapHd,
                ms_coa_project_dt.NmMsCoaProjectDt  AS NmCoaBudget1000
            FROM 
                tr_project_rap_hd,
                tr_project_rap_dt,
                ms_coa_project_dt
            WHERE 
                tr_project_rap_hd.IdTrRapHd = tr_project_rap_dt.IdTrRapHd AND
                tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                ms_coa_project_dt.KdMsCoaProjectHd = '$KdCoaHd' AND
                tr_project_rap_hd.IdProject = '$IdProjectIndex' 
            GROUP BY
                tr_project_rap_dt.KdMsCoaProjectDt
        ";

$result = $koneksi->query($query);

$rows = array();
$table = array();
$table['cols'] = array(
    array('label' => 'Kategori', 'type' => 'string'),
    array('label' => 'Budget', 'type' => 'number'),
    array('label' => 'Actual', 'type' => 'number'),
);


while ($row = $result->fetch_assoc()) {
    $TotalBudget1000 = $row['TotalBudget1000'];
    $CoaBudget1000 = $row['CoaBudget1000'];
    $NmCoaBudget1000 = $row['NmCoaBudget1000'];

    //BUDGET AWAL YANG BELUM DI SYSTEM tr_budget_bantu
    $query4 = mysqli_query($koneksi, "SELECT
                                        Amount as Total1000_Bantu
                                    FROM
                                        tr_budget_bantu
                                    WHERE
                                        IdProject = '$IdProjectIndex' AND
                                        KdMsCoaProjectHd = '$KdCoaHd' AND
                                        KdMsCoaProjectDt = '$CoaBudget1000'
                                    ");
    $data_q4 = mysqli_fetch_assoc($query4);
    $Total1000_Bantu = $data_q4['Total1000_Bantu'];


    //REALISASI BUDGET YANG SUDAH TERBAYAR tr_prelim_request_dt
    $query2 = "SELECT 
                    SUM(tr_prelim_request_dt.NilaiDpp) AS Paid1000_Ppo
                FROM tr_prelim_request_dt
                    JOIN ms_project_prelim ON tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim
                    JOIN tr_prelim_1 ON tr_prelim_request_dt.IdPrelim1 = tr_prelim_1.IdPrelim1
                    JOIN tr_prelim ON tr_prelim_1.IdPrelimTgl = tr_prelim.IdPrelimTgl
                    JOIN tr_prelim_payment ON tr_prelim.IdPrelimReqHd = tr_prelim_payment.IdPrelimHd
                    JOIN tr_ncb_payment ON tr_prelim_payment.NoReffBayar  = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                WHERE 
                    tr_prelim_request_dt.IdProject = '$IdProjectIndex' 
                    AND tr_prelim.StatusTrPrelim = 'h' 
                    AND ms_project_prelim.KdMsCoaProjectDt = '$CoaBudget1000' 
                    AND tr_ncb_payment.StatusNcbPayment = 'b'
                ";

    $result2 = $koneksi->query($query2);
    $row2 = $result2->fetch_assoc();
    $Paid1000_Ppo = $row2['Paid1000_Ppo'];


    //REALISASI BUDGET YANG SUDAH TERBAYAR tr_prelim_request_dt
    $query3 = "SELECT 
                    SUM(tr_manualbill_dt.NilaiDpp) AS Paid1000_Mvb
                FROM 
                    tr_manualbill_dt,
                    tr_manualbill
                WHERE 
                    tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb AND
                    tr_manualbill.IdProject = '$IdProjectIndex' AND
                    tr_manualbill.StatusMvb = 'd' AND
                    tr_manualbill_dt.KdMsCoaProjectDt = '$CoaBudget1000'
                ";

    $result3 = $koneksi->query($query3);
    $row3 = $result3->fetch_assoc();
    $Paid1000_Mvb = $row3['Paid1000_Mvb'];

    $TotalActual1000 = 0 - $Paid1000_Ppo - $Paid1000_Mvb - $Total1000_Bantu;

    $Selisih = $TotalBudget1000 + $TotalActual1000;

    //table
    $temp = array();
    $temp[] = array('v' => $CoaBudget1000 . ' ' . strtolower($NmCoaBudget1000));
    $temp[] = array('v' => (int)$TotalBudget1000);
    $temp[] = array('v' => (int)$TotalActual1000);
    $temp[] = array('v' => $Selisih);
    $rows[] = array('c' => $temp);
}

$table['rows'] = $rows;
echo json_encode($table);
