<?php
header('Content-Type: application/json');
ini_set('session.cookie_lifetime', 0);
session_start();
date_default_timezone_set('Asia/Jakarta');
include('../../../../../Connection/DbaConnection.php');

$IdProjectIndex = $_GET['projectIndex']; // Menerima data dari JavaScript
$KdCoaHd = '2';

//====================> BUDGET
$query = "SELECT 
                SUM(tr_project_rap_dt.SubtotalRapDetail) AS TotalBudget2000,
                tr_project_rap_dt.KdMsCoaProjectDt AS CoaBudget2000,
                tr_project_rap_hd.IdTrRapHd,
                ms_coa_project_dt.NmMsCoaProjectDt  AS NmCoaBudget2000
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
    $CoaBudget2000 = $row['CoaBudget2000'];

    //====================> MPO : ini masih ngaco hasilnya double
    $query2 = "SELECT 
                	SUM(DISTINCT tr_material_payment.TotalDpp) AS Paid2000_Mpo
                FROM tr_ncb_payment
                JOIN tr_material_payment 
                    ON tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_material_payment.NoReffBayar
                JOIN tr_po_hd 
                    ON tr_material_payment.IdPoHd = tr_po_hd.IdPoHd
                JOIN tr_po_dt 
                    ON tr_po_hd.IdPoHd = tr_po_dt.IdPoHd
                JOIN ms_inventory_barang 
                    ON tr_po_dt.IdBarang = ms_inventory_barang.IdBarang
                WHERE
                    tr_ncb_payment.StatusNcbPayment = 'b' 
                    AND tr_material_payment.StatusMaterialPay = 'd' 
                    AND tr_po_hd.IdProject = '$IdProjectIndex'
                    AND ms_inventory_barang.KdMsCoaProjectDt = '$CoaBudget2000'
            ";

    $result2 = $koneksi->query($query2);
    $row2 = $result2->fetch_assoc();

    //====================> DPO
    $query3 = "SELECT  
                        SUM(tr_dpo_3.SubtotalDpp) AS Paid2000_Dpo
                    FROM
                        tr_dpo_3
                        JOIN ms_inventory_barang ON tr_dpo_3.IdBarang = ms_inventory_barang.IdBarang
                        JOIN tr_dpo_2 ON tr_dpo_3.IdDpo2 = tr_dpo_2.IdDpo2
                        JOIN tr_dpo_1 ON tr_dpo_2.IdDpo1 = tr_dpo_1.IdDpo1
                        JOIN tr_dpo_reim_hd ON tr_dpo_1.IdDpoReimHd = tr_dpo_reim_hd.IdDpoReimHd
                        JOIN tr_ncb_payment ON tr_dpo_reim_hd.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                    WHERE
                        tr_dpo_3.IdProject = '$IdProjectIndex' AND
                        tr_dpo_3.KdMsCoaProjectHd = '$KdCoaHd' AND
                        ms_inventory_barang.KdMsCoaProjectDt = '$CoaBudget2000' AND
                        tr_dpo_1.StatusDpo1 = 'h' AND
                        tr_ncb_payment.StatusNcbPayment = 'b'
                    ";
    $result3 = $koneksi->query($query3);
    $row3 = $result3->fetch_assoc();

    //====================> MVB
    $query4 = "SELECT  
                    SUM(tr_manualbill_dt.NilaiDpp) AS Paid2000_Mvb
                FROM 
                    tr_manualbill_dt,
                    tr_manualbill
                WHERE 
                    tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb AND
                    tr_manualbill.IdProject = '$IdProjectIndex' AND
                    tr_manualbill.StatusMvb = 'd' AND
                    tr_manualbill_dt.KdMsCoaProjectDt = '$CoaBudget2000'
                ";

    $result4 = $koneksi->query($query4);
    $row4 = $result4->fetch_assoc();

    //====================> COST
    $query5 = "SELECT  
                    SUM(tr_po_cost_dt.JumlahKotor) AS Paid2000_Cost
                FROM
                    tr_po_cost_dt
                    JOIN tr_po_hd ON tr_po_cost_dt.IdPoHd = tr_po_hd.IdPoHd
                    JOIN tr_material_payment ON tr_po_hd.IdPoHd = tr_material_payment.IdPoHd
                    JOIN tr_ncb_payment ON tr_material_payment.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                WHERE
                    tr_po_cost_dt.KdMsCoaProjectDt = '$CoaBudget2000' AND
                    tr_po_hd.IdProject = '$IdProjectIndex' AND
                    tr_ncb_payment.StatusNcbPayment = 'b'
                ";
    $result5 = $koneksi->query($query5);
    $row5 = $result5->fetch_assoc();

    $AllUsedBudget2000 = 0 - $row2['Paid2000_Mpo'] - $row3['Paid2000_Dpo'] -  $row4['Paid2000_Mvb'] - $row5['Paid2000_Cost'];
    $Selisih2000 = number_format(($row['TotalBudget2000'] + $AllUsedBudget2000), 0); //untuk parse ke table


    //table
    $temp = array();
    $temp[] = array('v' => $row['CoaBudget2000'] . ' ' . strtolower($row['NmCoaBudget2000']));
    $temp[] = array('v' => (int)$row['TotalBudget2000']);
    $temp[] = array('v' => (int)$AllUsedBudget2000);
    $temp[] = array('v' => $Selisih2000); //parse to table
    $rows[] = array('c' => $temp);
}


$table['rows'] = $rows;
echo json_encode($table);
