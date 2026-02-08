<?php
header('Content-Type: application/json');
ini_set('session.cookie_lifetime', 0);
session_start();
date_default_timezone_set('Asia/Jakarta');
include('../../../../../Connection/DbaConnection.php');
include('../../../../../Function/DateTigaDigit.php');

$IdProjectIndex = $_GET['projectIndex']; // Menerima data dari JavaScript

//=========> week MPO
$w1 = mysqli_query($koneksi, "SELECT
                                    tr_ncb_payment.TglBayar AS TglBayarAwal_MPOweek
                                FROM
                                    tr_ncb_payment
                                    JOIN tr_material_payment ON  tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_material_payment.NoReffBayar
                                    JOIN tr_po_hd ON tr_material_payment.IdPoHd = tr_po_hd.IdPoHd 
                                WHERE
                                    tr_po_hd.IdProject = '$IdProjectIndex' AND
                                        tr_ncb_payment.StatusNcbPayment = 'b'
                                    ORDER BY 
                                        tr_ncb_payment.TglBayar
                                ");
$ada_w1 = mysqli_num_rows($w1);
if ($ada_w1 == 0) {
    $TglBayarAwal_MPOweek = true;
} else {
    $ada_w1 = mysqli_fetch_assoc($w1);
    $TglBayarAwal_MPOweek = $ada_w1['TglBayarAwal_MPOweek'];
}


//=========> week DPO
$w2 = mysqli_query($koneksi, "SELECT
                                    tr_ncb_payment.TglBayar AS TglBayarAwal_DPOweek
                                FROM
                                    tr_dpo_3
                                    JOIN ms_inventory_barang ON tr_dpo_3.IdBarang = ms_inventory_barang.IdBarang
                                    JOIN tr_dpo_2 ON tr_dpo_3.IdDpo2 = tr_dpo_2.IdDpo2
                                    JOIN tr_dpo_1 ON tr_dpo_2.IdDpo1 = tr_dpo_1.IdDpo1
                                    JOIN tr_dpo_reim_hd ON tr_dpo_1.IdDpoReimHd = tr_dpo_reim_hd.IdDpoReimHd
                                    JOIN tr_ncb_payment ON tr_dpo_reim_hd.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                WHERE
                                    tr_dpo_3.IdProject = '$IdProjectIndex' AND
                                    tr_dpo_1.StatusDpo1 = 'h' AND
                                    tr_ncb_payment.StatusNcbPayment = 'b' AND
                                    tr_dpo_3.KdMsCoaProjectHd = '2'
                                ORDER BY 
                                    tr_ncb_payment.TglBayar
                                ");
$ada_w2 = mysqli_num_rows($w2);
if ($ada_w2 == 0) {
    $TglBayarAwal_DPOweek = true;
} else {
    $data_w2 = mysqli_fetch_assoc($w2);
    $TglBayarAwal_DPOweek = $data_w2['TglBayarAwal_DPOweek'];
}


//=========> week MVB
$w3 = mysqli_query($koneksi, "SELECT 
                                    tr_ncb_payment.TglBayar AS TglBayarAwal_MVB2000week
                                FROM tr_manualbill
                                    JOIN tr_manualbill_dt ON tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb
                                    JOIN ms_coa_project_dt ON tr_manualbill_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                    JOIN tr_ncb_payment ON tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_manualbill.NoReffBayar
                                WHERE 
                                    tr_manualbill.IdProject = '$IdProjectIndex' 
                                    AND ms_coa_project_dt.KdMsCoaProjectHd = '2' 
                                    AND tr_ncb_payment.StatusNcbPayment = 'b'
                                ORDER BY 
                                    tr_ncb_payment.TglBayar
                                ");
$ada_w3 = mysqli_num_rows($w3);


if ($ada_w3 <= 0) {
    $TglBayarAwal_MVB2000week = true;
} else {
    $data_w3 = mysqli_fetch_assoc($w3);
    $TglBayarAwal_MVB2000week = $data_w3['TglBayarAwal_MVB2000week'];
}


$TglAwalWeek2000 = min($TglBayarAwal_MPOweek, $TglBayarAwal_DPOweek, $TglBayarAwal_MVB2000week); //format yyyy-mm-dd //tgl awal seleuruh transaksi bayar
$start_date2000 = strtotime($TglAwalWeek2000); // Tanggal mulai (17 September 2024) //bentuk format angka
$first_sunday2000 = strtotime("next Sunday", $start_date2000); // Hari Minggu pertama setelah 17 September 2024 //berbentuk akngka
$first_sunday_format2000 =  date("Y-m-d", $first_sunday2000); //hari sabtu pertama format yyyy-mm-dd

$end_date2000 = time(); // Hari ini (tanggal saat script dijalankan) format angka
$TglSekarang2000 = date("Y-m-d", $end_date2000); //Hari ini format yyyy-mm-dd

//=======> JIKA TANGGAL AWAL RECORD TIDAK HARI MINGGU
if ($start_date2000 != $first_sunday2000) {
    //MPO
    $w4 = mysqli_query($koneksi, "SELECT 
                                            SUM(tr_material_payment.TotalDpp) AS TotalWeekPeriodBefore_MPO
                                        FROM
                                            tr_ncb_payment
                                            JOIN tr_material_payment 
                                                ON tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_material_payment.NoReffBayar
                                            JOIN tr_po_dt 
                                                ON tr_material_payment.IdPoHd = tr_po_dt.IdPoHd 
                                            JOIN tr_po_hd 
                                                ON tr_po_dt.IdPoHd = tr_po_hd.IdPoHd
                                        WHERE
                                            tr_ncb_payment.StatusNcbPayment = 'b' 
                                            AND tr_po_hd.IdProject = '$IdProjectIndex' 
                                            AND tr_material_payment.StatusMaterialPay = 'd'
                                            AND tr_ncb_payment.TglBayar < '$first_sunday_format2000'
                                ");
    $data_w4 = mysqli_fetch_assoc($w4);
    $TotalWeekPeriodBefore_MPO = $data_w4['TotalWeekPeriodBefore_MPO'];

    //DPO
    $w5 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_dpo_reim_hd.TotalReim) AS TotalWeekPeriodBefore_DPO
                                    FROM
                                        tr_dpo_reim_hd 
                                        JOIN tr_ncb_payment ON tr_dpo_reim_hd.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                    WHERE
                                        tr_dpo_reim_hd.IdProject = '$IdProjectIndex' AND
                                        tr_ncb_payment.StatusNcbPayment = 'b' AND
                                        tr_dpo_reim_hd.StatusDpoReimHd = 'e' AND
                                        tr_ncb_payment.TglBayar < '$first_sunday_format2000'
                                ");
    $data_w5 = mysqli_fetch_assoc($w5);
    $TotalWeekPeriodBefore_DPO = $data_w5['TotalWeekPeriodBefore_DPO'];

    //MVB
    $w6 = mysqli_query($koneksi, "SELECT 
                                        SUM(tr_manualbill_dt.NilaiDpp) AS TotalWeekPeriodBefore_2000Mvb
                                    FROM tr_manualbill
                                        JOIN tr_manualbill_dt ON tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb
                                        JOIN ms_coa_project_dt ON tr_manualbill_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                        JOIN tr_ncb_payment ON tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_manualbill.NoReffBayar
                                    WHERE 
                                        tr_manualbill.IdProject = '$IdProjectIndex' 
                                        AND ms_coa_project_dt.KdMsCoaProjectHd = '2' 
                                        AND tr_ncb_payment.StatusNcbPayment = 'b'
                                        AND tr_ncb_payment.TglBayar < '$first_sunday_format2000'
                                ");
    $data_w6 = mysqli_fetch_assoc($w6);
    $TotalWeekPeriodBefore_2000Mvb = $data_w6['TotalWeekPeriodBefore_2000Mvb'];

    //COST
    $w7 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_po_cost_dt.JumlahKotor) AS TotalWeekPeriodBefore_2000Cost
                                    FROM
                                        tr_po_cost_dt
                                        JOIN tr_po_hd ON tr_po_cost_dt.IdPoHd = tr_po_hd.IdPoHd
                                        JOIN tr_material_payment ON tr_po_hd.IdPoHd = tr_material_payment.IdPoHd
                                        JOIN tr_ncb_payment ON tr_material_payment.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                    WHERE
                                        tr_po_hd.IdProject = '$IdProjectIndex' AND
                                        tr_ncb_payment.StatusNcbPayment = 'b' AND
                                        tr_ncb_payment.TglBayar < '$first_sunday_format2000'
                                ");
    $data_w7 = mysqli_fetch_assoc($w7);
    $TotalWeekPeriodBefore_2000Cost = $data_w7['TotalWeekPeriodBefore_2000Cost'];

    $TotalWeekPeriodBefore_2000ALL = $TotalWeekPeriodBefore_MPO + $TotalWeekPeriodBefore_DPO + $TotalWeekPeriodBefore_2000Mvb + $TotalWeekPeriodBefore_2000Cost;
}

//chart
$data_chart = array();
$data_chart['cols'] = array(
    array('label' => 'Week', 'type' => 'number'),
    array('label' => 'ACWP 2000', 'type' => 'number'),
);

$rows = array();

$rows[] = array('c' => array(
    array('v' => 0),
    array('v' => $TotalWeekPeriodBefore_2000ALL),
    array('v' => 'Before ' . DateTigaDigit($first_sunday_format2000)),
    array('v' => $TotalWeekPeriodBefore_2000ALL),
));

//=======> PERIODE
$UrutanWeek2000 = 1;
$SubKumulatif2000 = $TotalWeekPeriodBefore_2000ALL;

while ($first_sunday2000 <= $end_date2000) {
    $WeekStart2000 = date("Y-m-d", $first_sunday2000);
    $WeekEnd2000 = date("Y-m-d", strtotime("+6 days", $first_sunday2000)); // Tambah 6 hari

    //MPO
    /*
    $w8 = mysqli_query($koneksi, "SELECT 
                                        SUM(tr_material_payment.TotalDpp) AS TotalWeekPeriod_MPO
                                    FROM
                                        tr_ncb_payment
                                        JOIN tr_material_payment 
                                            ON tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_material_payment.NoReffBayar
                                        JOIN tr_po_dt 
                                            ON tr_material_payment.IdPoHd = tr_po_dt.IdPoHd 
                                        JOIN tr_po_hd 
                                            ON tr_po_dt.IdPoHd = tr_po_hd.IdPoHd
                                    WHERE
                                        tr_ncb_payment.StatusNcbPayment = 'b' 
                                        AND tr_po_hd.IdProject = '$IdProjectIndex' 
                                        AND tr_material_payment.StatusMaterialPay = 'd'
                                        AND tr_ncb_payment.TglBayar BETWEEN '$WeekStart2000' AND '$WeekEnd2000'
                                ");
                                
                                
    $data_w8 = mysqli_fetch_assoc($w8);
    $TotalWeekPeriod_MPO = $data_w8['TotalWeekPeriod_MPO'];
    */
    
    
    $TotalWeekPeriod_MPO = 0;
    $w8 = mysqli_query($koneksi, "SELECT 
                                        tr_material_payment.TotalDpp as TotalDpp_MPO,
                                        tr_material_payment.IdMaterialPayment AS IdMaterialPayment_MPO,
                                        tr_material_payment.TypePayment AS TypePayment_MPO,
                                        tr_material_payment.IdPoHd AS IdPoHd_MPO
                                    FROM
                                        tr_ncb_payment
                                        JOIN tr_material_payment 
                                            ON tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_material_payment.NoReffBayar
                                        JOIN tr_po_dt 
                                            ON tr_material_payment.IdPoHd = tr_po_dt.IdPoHd 
                                        JOIN tr_po_hd 
                                            ON tr_po_dt.IdPoHd = tr_po_hd.IdPoHd
                                    WHERE
                                        tr_ncb_payment.StatusNcbPayment = 'b' 
                                        AND tr_po_hd.IdProject = '$IdProjectIndex' 
                                        AND tr_material_payment.StatusMaterialPay = 'd'
                                        AND tr_ncb_payment.TglBayar BETWEEN '$WeekStart2000' AND '$WeekEnd2000'
                                ");

    while($data_w8 = mysqli_fetch_assoc($w8)){
        $TotalDpp_MPO_Mula = $data_w8[TotalDpp_MPO];
        $IdMaterialPayment_MPO = $data_w8[IdMaterialPayment_MPO];
        $TypePayment_MPO = $data_w8[TypePayment_MPO];
        $IdPoHd_MPO = $data_w8[IdPoHd_MPO];
        
       

        if($TypePayment_MPO == '2' AND $TotalDpp_MPO_Mula == 0){
            $q11_split = mysqli_query($koneksi,"SELECT
                                                    tr_material_payment.TotalDpp AS TotalDpp_MPO
                                                FROM
                                                    tr_material_payment
                                                WHERE
                                                    tr_material_payment.IdPoHd = '$IdPoHd_MPO' AND
                                                    tr_material_payment.IdPaymentInduk = '$IdMaterialPayment_MPO' AND
                                                    tr_material_payment.TypePayment = '100'
                                                ");
            $data_q11Split = mysqli_fetch_assoc($q11_split);
            $TotalDpp_MPO = $data_q11Split['TotalDpp_MPO'];
            //$TotalDpp_MPO = 0;
        }
        else {
            $TotalDpp_MPO = $TotalDpp_MPO_Mula;
            //$TotalDpp_MPO = 0;
        }
        
        $TotalWeekPeriod_MPO = $TotalWeekPeriod_MPO + $TotalDpp_MPO;
        
    }
    
    

    //DPO
    $w9 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_dpo_reim_hd.TotalReim) AS TotalWeekPeriod_DPO
                                    FROM
                                        tr_dpo_reim_hd 
                                        JOIN tr_ncb_payment ON tr_dpo_reim_hd.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                    WHERE
                                        tr_dpo_reim_hd.IdProject = '$IdProjectIndex' AND
                                        tr_ncb_payment.StatusNcbPayment = 'b' AND
                                        tr_dpo_reim_hd.StatusDpoReimHd = 'e' AND
                                        tr_ncb_payment.TglBayar BETWEEN '$WeekStart2000' AND '$WeekEnd2000'
                                ");

    $data_w9 = mysqli_fetch_assoc($w9);
    $TotalWeekPeriod_DPO = $data_w9['TotalWeekPeriod_DPO'];


    //MVB
    $w10 = mysqli_query($koneksi, "SELECT 
                                        SUM(tr_manualbill_dt.NilaiDpp) AS TotalWeekPeriod_2000Mvb
                                    FROM tr_manualbill
                                        JOIN tr_manualbill_dt ON tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb
                                        JOIN ms_coa_project_dt ON tr_manualbill_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                        JOIN tr_ncb_payment ON tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_manualbill.NoReffBayar
                                    WHERE 
                                        tr_manualbill.IdProject = '$IdProjectIndex' 
                                        AND ms_coa_project_dt.KdMsCoaProjectHd = '2' 
                                        AND tr_ncb_payment.StatusNcbPayment = 'b'
                                        AND tr_ncb_payment.TglBayar BETWEEN '$WeekStart2000' AND '$WeekEnd2000'
                                    ");
    $data_w10 = mysqli_fetch_assoc($w10);
    $TotalWeekPeriod_2000Mvb = $data_w10['TotalWeekPeriod_2000Mvb'];


    //COST
    $w11 = mysqli_query($koneksi, "SELECT
                                                SUM(tr_po_cost_dt.JumlahKotor) AS TotalWeekPeriod_2000Cost
                                            FROM
                                                tr_po_cost_dt
                                                JOIN tr_po_hd ON tr_po_cost_dt.IdPoHd = tr_po_hd.IdPoHd
                                                JOIN tr_material_payment ON tr_po_hd.IdPoHd = tr_material_payment.IdPoHd
                                                JOIN tr_ncb_payment ON tr_material_payment.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                            WHERE
                                                tr_po_hd.IdProject = '$IdProjectIndex' AND
                                                tr_ncb_payment.StatusNcbPayment = 'b' AND
                                                tr_ncb_payment.TglBayar BETWEEN '$WeekStart2000' AND '$WeekEnd2000'
                                        ");
    $data_w11 = mysqli_fetch_assoc($w11);
    $TotalWeekPeriod_2000Cost = $data_w11['TotalWeekPeriod_2000Cost'];


    $TotalWeekPeriod_ALL =  $TotalWeekPeriod_MPO + $TotalWeekPeriod_DPO + $TotalWeekPeriod_2000Mvb + $TotalWeekPeriod_2000Cost;
    $SubKumulatif2000 = $SubKumulatif2000 + $TotalWeekPeriod_ALL;

    $PeriodeTampil =  DateTigaDigit($WeekStart2000) . ' - ' . DateTigaDigit($WeekEnd2000);


    // Simpan dalam format Google Chart
    $rows[] = array('c' => array(
        array('v' => $UrutanWeek2000),
        array('v' => $SubKumulatif2000),
        array('v' => $PeriodeTampil),
        array('v' => $TotalWeekPeriod_ALL),
    ));

    $first_sunday2000 = strtotime("+1 week", $first_sunday2000); // Tambah 1 minggu
    $UrutanWeek2000++;
}


//lAST
$data_chart['rows'] = $rows;
$json_chart_data = json_encode($data_chart);
echo $json_chart_data;
