<?php
header('Content-Type: application/json');
ini_set('session.cookie_lifetime', 0);
session_start();
date_default_timezone_set('Asia/Jakarta');
include('../../../../../Connection/DbaConnection.php');
include('../../../../../Function/DateTigaDigit.php');

$IdProjectIndex = $_GET['projectIndex'];

//=========> week MPO
$w1 = mysqli_query($koneksi, "SELECT
                                    tr_ncb_payment.TglBayar AS TglBayarAwal_SPSweek
                                FROM
                                    tr_ncb_payment
                                    JOIN tr_subkon_payment ON  tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_subkon_payment.NoReffBayar
                                    JOIN tr_spk_subkon_hd ON tr_subkon_payment.IdSpkSubkonHd = tr_spk_subkon_hd.IdSpkSubkonHd 
                                WHERE
                                    tr_spk_subkon_hd.IdProject = '$IdProjectIndex' AND
                                    tr_ncb_payment.StatusNcbPayment = 'b' AND
                                    tr_subkon_payment.StatusSubPay = 'd'
                                ORDER BY 
                                    tr_ncb_payment.TglBayar
                                ");
$ada_w1 = mysqli_num_rows($w1);
if ($ada_w1 == 0) {
    $TglBayarAwal_SPSweek = true;
} else {
    $ada_w1 = mysqli_fetch_assoc($w1);
    $TglBayarAwal_SPSweek = $ada_w1['TglBayarAwal_SPSweek'];
}


//=========> week MVB
$w3 = mysqli_query($koneksi, "SELECT 
                                    tr_ncb_payment.TglBayar AS TglBayarAwal_MVB3000week
                                FROM 
                                    tr_manualbill
                                    JOIN tr_manualbill_dt ON tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb
                                    JOIN ms_coa_project_dt ON tr_manualbill_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                    JOIN tr_ncb_payment ON  tr_manualbill.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                WHERE 
                                    tr_manualbill.IdProject = '$IdProjectIndex' AND 
                                    ms_coa_project_dt.KdMsCoaProjectHd = '3'  AND 
                                    tr_ncb_payment.StatusNcbPayment = 'b'
                                ORDER BY 
                                    tr_ncb_payment.TglBayar
                                ");
$ada_w3 = mysqli_num_rows($w3);
if ($ada_w3 <= 0) {
    $TglBayarAwal_MVB3000week = true;
} else {
    $data_w3 = mysqli_fetch_assoc($w3);
    $TglBayarAwal_MVB3000week = $data_w3['TglBayarAwal_MVB3000week'];
}


$TglAwalWeek3000 = min($TglBayarAwal_SPSweek, $TglBayarAwal_MVB3000week); //format yyyy-mm-dd //tgl awal seleuruh transaksi bayar
$start_date3000 = strtotime($TglAwalWeek3000); // Tanggal mulai (17 September 2024) //bentuk format angka
$first_sunday3000 = strtotime("next Sunday", $start_date3000); // Hari Minggu pertama setelah 17 September 2024 //berbentuk akngka
$first_sunday_format3000 =  date("Y-m-d", $first_sunday3000); //hari sabtu pertama format yyyy-mm-dd

$end_date3000 = time(); // Hari ini (tanggal saat script dijalankan) format angka
$TglSekarang3000 = date("Y-m-d", $end_date3000); //Hari ini format yyyy-mm-dd


//chart
$data_chart = array();
$data_chart['cols'] = array(
    array('label' => 'Week', 'type' => 'number'),
    array('label' => 'Cumulative Cost', 'type' => 'number'),
);
$rows = array();


//========> SEBELUM SYSTEM tr_budget_bantu
$w9 = mysqli_query($koneksi, "SELECT
                                SUM(Amount) as TotalDet3000_Bantu
                            FROM
                                tr_budget_bantu
                            WHERE
                                IdProject = '$IdProjectIndex' AND
                                KdMsCoaProjectHd = '3' 
                            ");
$data_w9 = mysqli_fetch_assoc($w9);
$TotalDet3000_Bantu = $data_w9['TotalDet3000_Bantu'];

if ($TotalDet3000_Bantu > 0) {
    $rows[] = array('c' => array(
        array('v' => 0),
        array('v' => (int)round($TotalDet3000_Bantu)),
        array('v' => 'Unsystem'),
        array('v' => (int)round($TotalDet3000_Bantu)),
    ));
}



//=======> JIKA TANGGAL AWAL RECORD TIDAK HARI MINGGU
if ($start_date3000 != $first_sunday3000) {
    //SPS
    $w4 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_subkon_payment.DppTagihan) AS DppTag_SPS,
                                        SUM(tr_subkon_payment.DppAdvPayment) AS DppAdv_SPS,
                                        SUM(tr_subkon_payment.DppRetensi) AS DppRet_SPS
                                    FROM
                                        tr_subkon_payment
                                        JOIN tr_ncb_payment ON tr_subkon_payment.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                        JOIN tr_spk_subkon_hd ON tr_subkon_payment.IdSpkSubkonHd = tr_spk_subkon_hd.IdSpkSubkonHd
                                        JOIN ms_supplier ON tr_spk_subkon_hd.IdSupplier = ms_supplier.IdSupplier
                                    WHERE
                                        tr_subkon_payment.StatusSubPay = 'd' AND
                                        tr_spk_subkon_hd.IdProject = '$IdProjectIndex' AND
                                        tr_ncb_payment.StatusNcbPayment = 'b' AND 
                                        tr_ncb_payment.TglBayar < '$first_sunday_format3000'
                                ");
    $data_w4 = mysqli_fetch_assoc($w4);
    $DppTag_SPS = $data_w4['DppTag_SPS'];
    $DppAdv_SPS = $data_w4['DppAdv_SPS'];
    $DppRet_SPS = $data_w4['DppRet_SPS'];
    $TotalWeekPeriodBefore_SPS = $DppTag_SPS + $DppAdv_SPS + $DppRet_SPS;


    //MVB
    $w6 = mysqli_query($koneksi, "SELECT 
                                        SUM(tr_manualbill_dt.NilaiDpp) AS TotalWeekPeriodBefore_3000Mvb
                                    FROM 
                                        tr_manualbill
                                        JOIN tr_manualbill_dt ON tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb
                                        JOIN ms_coa_project_dt ON tr_manualbill_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                        JOIN tr_ncb_payment ON tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_manualbill.NoReffBayar
                                    WHERE 
                                        tr_manualbill.IdProject = '$IdProjectIndex' 
                                        AND ms_coa_project_dt.KdMsCoaProjectHd = '3' 
                                        AND tr_ncb_payment.StatusNcbPayment = 'b'
                                        AND tr_ncb_payment.TglBayar < '$first_sunday_format3000'
                                ");
    $data_w6 = mysqli_fetch_assoc($w6);
    $TotalWeekPeriodBefore_3000Mvb = $data_w6['TotalWeekPeriodBefore_3000Mvb'];

    $TotalWeekPeriodBefore_3000ALL = $TotalWeekPeriodBefore_SPS + $TotalWeekPeriodBefore_3000Mvb;


    $rows[] = array('c' => array(
        array('v' => 1),
        array('v' => (int)round(($TotalWeekPeriodBefore_3000ALL + $TotalDet3000_Bantu))),
        array('v' => 'Before ' . DateTigaDigit($first_sunday_format3000)),
        array('v' => (int)round($TotalWeekPeriodBefore_3000ALL)),
    ));
}




//=======> PERIODE
$UrutanWeek = 2;
$SubKumulatif = $TotalWeekPeriodBefore_3000ALL + $TotalDet3000_Bantu;

while ($first_sunday3000 <= $end_date3000) {
    $WeekStart = date("Y-m-d", $first_sunday3000);
    $WeekEnd = date("Y-m-d", strtotime("+6 days", $first_sunday3000)); // Tambah 6 hari

    //SPS
    $w5 = mysqli_query($koneksi, "SELECT
                                    SUM(tr_subkon_payment.DppTagihan) AS DppTagPeriode_SPS,
                                    SUM(tr_subkon_payment.DppAdvPayment) AS DppAdvPeriode_SPS,
                                    SUM(tr_subkon_payment.DppRetensi) AS DppRetPeriode_SPS
                                FROM
                                    tr_subkon_payment
                                    JOIN tr_ncb_payment ON tr_subkon_payment.NoReffBayar = tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci
                                    JOIN tr_spk_subkon_hd ON tr_subkon_payment.IdSpkSubkonHd = tr_spk_subkon_hd.IdSpkSubkonHd
                                    JOIN ms_supplier ON tr_spk_subkon_hd.IdSupplier = ms_supplier.IdSupplier
                                WHERE
                                    tr_subkon_payment.StatusSubPay = 'd' AND
                                    tr_spk_subkon_hd.IdProject = '$IdProjectIndex' AND
                                    tr_ncb_payment.StatusNcbPayment = 'b' AND 
                                    tr_ncb_payment.TglBayar between '$WeekStart' and '$WeekEnd'
                                ");
    $data_w5 = mysqli_fetch_assoc($w5);
    $DppTagPeriode_SPS = $data_w5['DppTagPeriode_SPS'];
    $DppAdvPeriode_SPS = $data_w5['DppAdvPeriode_SPS'];
    $DppRetPeriode_SPS = $data_w5['DppRetPeriode_SPS'];
    $TotalWeekPeriod_SPS = $DppTagPeriode_SPS + $DppAdvPeriode_SPS + $DppRetPeriode_SPS;


    //MVB
    $w6 = mysqli_query($koneksi, "SELECT 
                                        SUM(tr_manualbill_dt.NilaiDpp) AS TotalWeekPeriod_3000Mvb
                                    FROM 
                                        tr_manualbill
                                        JOIN tr_manualbill_dt ON tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb
                                        JOIN ms_coa_project_dt ON tr_manualbill_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                        JOIN tr_ncb_payment ON tr_ncb_payment.IdNcbHd COLLATE utf8mb4_general_ci = tr_manualbill.NoReffBayar
                                    WHERE 
                                        tr_manualbill.IdProject = '$IdProjectIndex' 
                                        AND ms_coa_project_dt.KdMsCoaProjectHd = '3' 
                                        AND tr_ncb_payment.StatusNcbPayment = 'b'
                                        AND tr_ncb_payment.TglBayar between '$WeekStart' and '$WeekEnd'
                                ");
    $data_w6 = mysqli_fetch_assoc($w6);
    $TotalWeekPeriod_3000Mvb = $data_w6['TotalWeekPeriod_3000Mvb'];



    //resume
    $TotalWeekPeriod3000_ALL =  $TotalWeekPeriod_SPS + $TotalWeekPeriod_3000Mvb;
    $SubKumulatif = $SubKumulatif + $TotalWeekPeriod3000_ALL;


    $PeriodeTampil =  DateTigaDigit($WeekStart) . ' - ' . DateTigaDigit($WeekEnd);

    $rows[] = array('c' => array(
        array('v' => $UrutanWeek),
        array('v' => (int)round($SubKumulatif)),
        array('v' => $PeriodeTampil),
        array('v' => (int)round($TotalWeekPeriod3000_ALL)),
    ));

    $first_sunday3000 = strtotime("+1 week", $first_sunday3000); // Tambah 1 minggu
    $UrutanWeek++;
}




//lAST
$data_chart['rows'] = $rows;
$json_chart_data = json_encode($data_chart);
echo $json_chart_data;
