<?php
header('Content-Type: application/json');
ini_set('session.cookie_lifetime', 0);
session_start();
date_default_timezone_set('Asia/Jakarta');
include('../../../../../Connection/DbaConnection.php');
include('../../../../../Function/DateTigaDigit.php');

$IdProjectIndex = $_GET['projectIndex']; // Menerima data dari JavaScript

//=========> week PPO
$w1 = mysqli_query($koneksi, "SELECT 
                                    tr_ncb_payment.TglBayar AS TglBayarAwal_PPOweek
                                FROM tr_prelim_request_dt
                                JOIN ms_project_prelim ON tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim
                                JOIN tr_prelim_1 ON tr_prelim_request_dt.IdPrelim1 = tr_prelim_1.IdPrelim1
                                JOIN tr_prelim ON tr_prelim_1.IdPrelimTgl = tr_prelim.IdPrelimTgl
                                JOIN tr_prelim_payment ON tr_prelim.IdPrelimReqHd = tr_prelim_payment.IdPrelimHd
                                JOIN tr_ncb_payment ON tr_prelim_payment.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                WHERE 
                                    tr_prelim_request_dt.IdProject = '$IdProjectIndex' 
                                    AND tr_prelim.StatusTrPrelim = 'h' 
                                    AND tr_ncb_payment.StatusNcbPayment = 'b'
                                ORDER BY 
                                tr_ncb_payment.TglBayar
                            ");
$data_w1 = mysqli_fetch_assoc($w1);
$TglBayarAwal_PPOweek = $data_w1['TglBayarAwal_PPOweek'];

//=========> week MVB
$w2 = mysqli_query($koneksi, "SELECT 
                                    tr_ncb_payment.TglBayar AS TglBayarAwal_MVBweek
                                FROM tr_manualbill
                                JOIN tr_manualbill_dt ON tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb
                                JOIN ms_coa_project_dt ON tr_manualbill_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                JOIN tr_ncb_payment ON tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_manualbill.NoReffBayar
                                WHERE 
                                    tr_manualbill.IdProject = '$IdProjectIndex' 
                                    AND ms_coa_project_dt.KdMsCoaProjectHd = '1' 
                                    AND tr_ncb_payment.StatusNcbPayment = 'b'
                                ORDER BY 
                                    tr_ncb_payment.TglBayar
                            ");

$data_w2 = mysqli_fetch_assoc($w2);
$TglBayarAwal_MVBweek = $data_w2['TglBayarAwal_MVBweek'];

$TglAwalWeek = min($TglBayarAwal_PPOweek, $TglBayarAwal_MVBweek); //format yyyy-mm-dd

$start_date = strtotime($TglAwalWeek); // Tanggal mulai (17 September 2024)
$first_sunday = strtotime("next Sunday", $start_date); // Hari Minggu pertama setelah 17 September 2024
$first_sunday_format =  date("Y-m-d", $first_sunday);

$end_date = time(); // Hari ini (tanggal saat script dijalankan)
$TglSekarang = date("Y-m-d", $end_date); //format yyyy-mm-dd


//chart
$data_chart = array();
$data_chart['cols'] = array(
    array('label' => 'Week', 'type' => 'number'),
    array('label' => 'Acwp 1000', 'type' => 'number'),
);

$rows = array();


//========> tr_budget_bantu sebelum system
$w9 = mysqli_query($koneksi,"SELECT
                                SUM(Amount) as TotalDet1000_Bantu
                            FROM
                                tr_budget_bantu
                            WHERE
                                IdProject = '$IdProjectIndex' AND
                                KdMsCoaProjectHd = '1' 
                            ");
$data_w9 = mysqli_fetch_assoc($w9);
$TotalDet1000_Bantu = $data_w9['TotalDet1000_Bantu'];

if($TotalDet1000_Bantu >0){
    $rows[] = array('c' => array(
        array('v' => 0),
        array('v' => $TotalDet1000_Bantu),
        array('v' => 'Unsystem'),
        array('v' => $TotalDet1000_Bantu),
    ));
}


//first peridoe
if ($start_date != $first_sunday) {
    $w5 = mysqli_query($koneksi, "SELECT 
                                        SUM(tr_prelim_request_dt.NilaiDpp) AS TotalWeekPeriodBefore_PPO
                                    FROM tr_prelim_request_dt
                                    JOIN ms_project_prelim ON tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim
                                    JOIN tr_prelim_1 ON tr_prelim_request_dt.IdPrelim1 = tr_prelim_1.IdPrelim1
                                    JOIN tr_prelim ON tr_prelim_1.IdPrelimTgl = tr_prelim.IdPrelimTgl
                                    JOIN tr_prelim_payment ON tr_prelim.IdPrelimReqHd = tr_prelim_payment.IdPrelimHd
                                    JOIN tr_ncb_payment ON tr_prelim_payment.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                    WHERE 
                                        tr_prelim_request_dt.IdProject = '$IdProjectIndex' 
                                        AND tr_prelim.StatusTrPrelim = 'h' 
                                        AND tr_ncb_payment.StatusNcbPayment = 'b' 
                                        AND tr_ncb_payment.TglBayar < '$first_sunday_format';
                                ");

    $data_w5 = mysqli_fetch_assoc($w5);
    $TotalWeekPeriodBefore_PPO = $data_w5['TotalWeekPeriodBefore_PPO'];

    //mengambil data pembauaran sesuai range waktu MVB
    $w6 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_manualbill_dt.NilaiDpp) AS TotalWeekPeriodBefore_MVB
                                    FROM
                                        tr_manualbill,
                                        tr_manualbill_dt,
                                        ms_coa_project_dt,
                                        tr_ncb_payment
                                    WHERE
                                        tr_manualbill.IdProject = '$IdProjectIndex' AND
                                        tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb AND
                                        tr_manualbill_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                        ms_coa_project_dt.KdMsCoaProjectHd = '1' AND
                                        tr_ncb_payment.IdNcbHd = tr_manualbill.NoReffBayar AND
                                        tr_ncb_payment.StatusNcbPayment = 'b' AND
                                        tr_ncb_payment.TglBayar < '$first_sunday_format'
                                ");

    $data_w6 = mysqli_fetch_assoc($w6);
    $TotalWeekPeriodBefore_MVB = $data_w6['TotalWeekPeriodBefore_MVB'];

    $TotalWeekPeriodBefore_ALL = $TotalWeekPeriodBefore_PPO + $TotalWeekPeriodBefore_MVB;
    
    $rows[] = array('c' => array(
        array('v' => 1),
        array('v' => $TotalWeekPeriodBefore_ALL+$TotalDet1000_Bantu),
        array('v' => 'Before ' . DateTigaDigit($first_sunday_format)),
        array('v' => $TotalWeekPeriodBefore_ALL),
    ));
}




//START PERIODIK
$UrutanWeek = 2;
$SubKumulatif = $TotalWeekPeriodBefore_ALL+$TotalDet1000_Bantu;

while ($first_sunday <= $end_date) {
    $WeekStart = date("Y-m-d", $first_sunday);
    $WeekEnd = date("Y-m-d", strtotime("+6 days", $first_sunday)); // Tambah 6 hari

    //mengambil data pembauaran sesuai range waktu PPO
    $w3 = mysqli_query($koneksi, "SELECT 
                                        SUM(tr_prelim_request_dt.NilaiDpp) AS TotalWeekPeriod_PPO
                                    FROM tr_prelim_request_dt
                                    JOIN ms_project_prelim ON tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim
                                    JOIN tr_prelim_1 ON tr_prelim_request_dt.IdPrelim1 = tr_prelim_1.IdPrelim1
                                    JOIN tr_prelim ON tr_prelim_1.IdPrelimTgl = tr_prelim.IdPrelimTgl
                                    JOIN tr_prelim_payment ON tr_prelim.IdPrelimReqHd = tr_prelim_payment.IdPrelimHd
                                    JOIN tr_ncb_payment ON tr_prelim_payment.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                    WHERE 
                                        tr_prelim_request_dt.IdProject = '$IdProjectIndex' 
                                        AND tr_prelim.StatusTrPrelim = 'h' 
                                        AND tr_ncb_payment.StatusNcbPayment = 'b' 
                                        AND tr_ncb_payment.TglBayar BETWEEN '$WeekStart' AND '$WeekEnd'
                                ");


    $data_w3 = mysqli_fetch_assoc($w3);
    $TotalWeekPeriod_PPO = $data_w3['TotalWeekPeriod_PPO'];


    //mengambil data pembauaran sesuai range waktu MVB
    $w4 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_manualbill_dt.NilaiDpp) AS TotalWeekPeriod_MVB
                                    FROM
                                        tr_manualbill,
                                        tr_manualbill_dt,
                                        ms_coa_project_dt,
                                        tr_ncb_payment
                                    WHERE
                                        tr_manualbill.IdProject = '$IdProjectIndex' AND
                                        tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb AND
                                        tr_manualbill_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                        ms_coa_project_dt.KdMsCoaProjectHd = '1' AND
                                        tr_ncb_payment.IdNcbHd = tr_manualbill.NoReffBayar AND
                                        tr_ncb_payment.StatusNcbPayment = 'b' AND
                                        tr_ncb_payment.TglBayar between '$WeekStart' and '$WeekEnd'
                                ");

    $data_w4 = mysqli_fetch_assoc($w4);
    $TotalWeekPeriod_MVB = $data_w4['TotalWeekPeriod_MVB'];

    $TotalWeekPeriod_ALL =  $TotalWeekPeriod_PPO + $TotalWeekPeriod_MVB;
    $SubKumulatif = $SubKumulatif + $TotalWeekPeriod_ALL;
    
    $PeriodeTampil =  DateTigaDigit($WeekStart) . ' - ' . DateTigaDigit($WeekEnd);

    // Simpan dalam format Google Chart
    $rows[] = array('c' => array(
        array('v' => $UrutanWeek),
        array('v' => $SubKumulatif),
        array('v' => $PeriodeTampil),
        array('v' => $TotalWeekPeriod_ALL),
    ));

    $first_sunday = strtotime("+1 week", $first_sunday); // Tambah 1 minggu
    $UrutanWeek++;
}

$data_chart['rows'] = $rows;
$json_chart_data = json_encode($data_chart);
echo $json_chart_data;
