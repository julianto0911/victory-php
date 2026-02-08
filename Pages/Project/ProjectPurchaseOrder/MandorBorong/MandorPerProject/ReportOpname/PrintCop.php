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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/Terbilang.php');


//

//memotong request url depan
$var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
//echo 'var4 = '.$var4.'<br>';

//memotong REQUEST_URI belakang
$var2 = substr(($_SERVER['REQUEST_URI']), 35);
//echo 'var2 = '.$var2.'<br>';

//menggabungkan url
$var5 = $var4 . $var2;
//echo 'var5 = '.$var5.'<br>';	

//untuk mendecode url yang di enrypsi
$IdProjectDefault = $_GET['detail_1'];
$IdSpkUpahHd = $_GET['detail_2'];
$IdOpnameUpahHd = $_GET['detail_3'];
$TabWindow = $_GET['detail_4'];

//echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
//echo 'IdSpkUpahHd = '.$IdSpkUpahHd.'<br>';
//echo 'IdOpnameUpahHd = '.$IdOpnameUpahHd.'<br>';
//echo 'TabWindow = '.$TabWindow.'<br>';

$q1 = mysqli_query($koneksi, "SELECT NmProject FROM tr_project WHERE IdProject = '" . $IdProjectDefault . "'");
$data_q1 = mysqli_fetch_array($q1);
$NmProject = $data_q1['NmProject'];

//mengambil data header
$q2 = mysqli_query($koneksi, "SELECT
                                        tr_opname_upah_hd.TglMulaiOpname,
                                        tr_opname_upah_hd.TglSelesaiOpname,
                                        ms_mandor.NmMandor,
                                        tr_spk_upah_hd.NmPekerjaan,
                                        tr_project.NmProject,
                                        tr_opname_upah_hd.InputBy,
                                        tr_opname_upah_hd.PostBy,
                                        tr_opname_upah_hd.ApproveBy,
                                        tr_opname_upah_hd.ApproveDate,
                                        tr_opname_upah_hd.TglDoc,
                                        tr_spk_upah_hd.TglMulai AS TglMulai_Project,
                                        tr_spk_upah_hd.TglSelesai AS TglSelesai_Project,
                                        ms_mandor.NoHpMandor,
                                        tr_spk_upah_hd.IdMandor,
                                        tr_project.AlmtProject,
                                        tr_opname_upah_hd.TotalOpname AS TotalDppSpkUpah,
                                        tr_spk_upah_hd.TotalSpk,
                                        tr_spk_upah_hd.DppSpk,
                                        tr_spk_upah_hd.IdPph,
                                        tr_spk_upah_hd.IdPpn,
                                        tr_opname_upah_hd.TotalPotongCn
                                    from
                                        tr_opname_upah_hd,
                                        tr_spk_upah_hd,
                                        ms_mandor,
                                        tr_project
                                    WHERE
                                        tr_opname_upah_hd.IdOpnameUpahHd = '" . $IdOpnameUpahHd . "' AND
                                        tr_opname_upah_hd.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                        tr_opname_upah_hd.StatusOpnameUpahHd = 'c' AND
                                        tr_opname_upah_hd.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd AND
                                        tr_spk_upah_hd.IdProject = '" . $IdProjectDefault . "' AND
                                        tr_spk_upah_hd.KdMsCoaProjectHd = 4 AND
                                        tr_spk_upah_hd.IdMandor = ms_mandor.IdMandor AND
                                        tr_spk_upah_hd.IdProject = tr_project.IdProject 

                                    ");

$data_q2 = mysqli_fetch_array($q2);
$TglMulaiOpname = $data_q2['TglMulaiOpname'];
$TglSelesaiOpname = $data_q2['TglSelesaiOpname'];
$NmMandor = $data_q2['NmMandor'];
$NmPekerjaan = $data_q2['NmPekerjaan'];
$NmProject = $data_q2['NmProject'];
$TglDoc = $data_q2['TglDoc'];

$InputBy = $data_q2['InputBy'];
$PostBy = $data_q2['PostBy'];
$ApproveBy = $data_q2['ApproveBy'];
$ApproveDate = $data_q2['ApproveDate'];

$TglMulai_Project = $data_q2['TglMulai_Project'];
$TglSelesai_Project = $data_q2['TglSelesai_Project'];

$NoHpMandor = $data_q2['NoHpMandor'];
$IdMandor = $data_q2['IdMandor'];

$TotalSpk = $data_q2['TotalSpk'];

$AlmtProject = $data_q2['AlmtProject'];

$DppSpk = $data_q2['DppSpk'];
$TotalPotongCn =  $data_q2['TotalPotongCn'];
$TotalCreditNote = $TotalPotongCn;

//mengambil NamaYangInput
$q100 = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangInput,
                                            SignFile AS SignFileYangInput
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $InputBy . "' 
                                    ");
$data_q100 = mysqli_fetch_array($q100);
$NamaYangInput = $data_q100['NamaYangInput'];
$SignYangInput = $data_q100['SignFileYangInput'];

//mengambil NamaYangPosting
$q200 = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangPosting,
                                            SignFile AS SignFileYangPosting
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $PostBy . "' 
                                    ");
$data_q200 = mysqli_fetch_array($q200);
$NamaYangPosting = $data_q200['NamaYangPosting'];
$SignYangPosting = $data_q200['SignFileYangPosting'];

//mengambil NamaYangApprove
$q300 = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangApprove,
                                            SignFile AS SignFileYangApprove
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $ApproveBy . "' 
                                    ");
$data_q300 = mysqli_fetch_array($q300);
$NamaYangApprove = $data_q300['NamaYangApprove'];
$SignYangApprove = $data_q300['SignFileYangApprove'];


//for cop
//MENGAMBIL dpp tr_subkon_payment
$q11 = mysqli_query($koneksi, "SELECT
                                            DppTagihan AS DppTagihanPaymentAtas
                                        FROM
                                            tr_upah_payment
                                        WHERE
                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                            StatusUpahPay = 'd' AND
                                            TipePembayaran = 1
                                    ");

$data_q11 = mysqli_fetch_array($q11);
$DppUangMuka = $data_q11['DppTagihanPaymentAtas'];


//MENGEAMBIL DATA JUMLAH URUTAN PAYMENT NUMBER
$q14 = mysqli_query($koneksi, "SELECT
                                                IdUpahPayment
                                            FROM
                                                tr_upah_payment
                                            WHERE
                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                StatusUpahPay = 'd' AND
                                                IdOpnameUpahHd < '" . $IdOpnameUpahHd . "'
                                        ");
$JumlahDataPembayaran = mysqli_num_rows($q14);




//meengambil opname ke berapa dari spk
$q13 = mysqli_query($koneksi, "SELECT
                                               IdOpnameUpahHd
                                            FROM
                                                tr_opname_upah_hd
                                            where
                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                IdOpnameUpahHd <= '" . $IdOpnameUpahHd . "'
                                        ");
$JumlahDataOpname = mysqli_num_rows($q13);


$TotalDppSpkUpah = $data_q2['TotalDppSpkUpah'];

//tax
$IdPphNew =  $data_q2['IdPph'];
$qPph = mysqli_query($koneksi, "SELECT
                                                KetTax AS KetPph,
                                                NilaiTax AS PersenPph
                                            FROM
                                                ms_tax
                                            WHERE
                                                ms_tax.IdTax = '" . $IdPphNew . "'
                                            ");
$data_qPph = mysqli_fetch_array($qPph);
$KetPph = $data_qPph['KetPph'];
$PersenPphNew = $data_qPph['PersenPph'];

$IdPpnNew =  $data_q2['IdPpn'];
$qPpn = mysqli_query($koneksi, "SELECT
                                            KetTax AS KetPpn,
                                            NilaiTax AS PersenPpn
                                        FROM
                                            ms_tax
                                        WHERE
                                            ms_tax.IdTax = '" . $IdPpnNew . "'
                                        ");
$data_qPpn = mysqli_fetch_array($qPpn);
$KetPpn = $data_qPpn['KetPpn'];
$PersenPpnNew = $data_qPpn['PersenPpn'];


//OPNAME DETAIL DATA
//Grandtotal

//mengambil data
//Grandtotal
$gt_spk = 0;
$gt_last = 0;
$gt_opname = 0;
$gt_current = 0;
$gt_sisa = 0;

$no = 1;
$q1 = mysqli_query($koneksi, "SELECT
                                                                                    tr_opname_upah_dt.IdOpnameUpahDt,
                                                                                    tr_spk_upah_dt.KdPekerjaan,
                                                                                    tr_spk_upah_dt.NmPekerjaan,
                                                                                    ms_item_satuan.NmMsItemSat,
                                                                                    tr_spk_upah_dt.Volume,
                                                                                    tr_spk_upah_dt.HargaSatuan,
                                                                                    tr_spk_upah_dt.IdSpkUpahDt,
                                                                                    tr_opname_upah_dt.OpnameVolume,
                                                                                    tr_spk_upah_hd.Retensi,
                                                                                    tr_spk_upah_dt.KdMsCoaProjectDt,
                                                                                    ms_coa_project_dt.NmMsCoaProjectDt,
                                                                                    tr_spk_upah_hd.TotalSpk
                                                                                FROM
                                                                                    tr_opname_upah_dt,
                                                                                    tr_spk_upah_dt,
                                                                                    ms_item_satuan,
                                                                                    tr_spk_upah_hd,
                                                                                    ms_coa_project_dt
                                                                                WHERE
                                                                                    tr_opname_upah_dt.IdOpnameUpahHd = '" . $IdOpnameUpahHd . "' AND
                                                                                    tr_spk_upah_dt.IdSpkUpahDt = tr_opname_upah_dt.IdSpkUpahDt AND
                                                                                    tr_spk_upah_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat  AND
                                                                                    tr_spk_upah_dt.StatusSpkUpahDt = 'b' AND
                                                                                    tr_spk_upah_dt.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd AND
                                                                                    tr_spk_upah_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                                                                ORDER BY
                                                                                    tr_opname_upah_dt.IdOpnameUpahDt
                                                                                ");

while ($data_q1 = mysqli_fetch_array($q1)) {
    $IdOpnameUpahDt = $data_q1['IdOpnameUpahDt'];
    $KdPekerjaan = $data_q1['KdPekerjaan'];
    $NmPekerjaan = $data_q1['NmPekerjaan'];
    $NmMsItemSat = $data_q1['NmMsItemSat'];
    $VolSpk = $data_q1['Volume'];
    $IdSpkUpahDt = $data_q1['IdSpkUpahDt'];
    $VolOpname =  $data_q1['OpnameVolume'];
    $HargaSatuan =  $data_q1['HargaSatuan'];
    $KdMsCoaProjectDt  =  $data_q1['KdMsCoaProjectDt'];
    $NmMsCoaProjectDt =  $data_q1['NmMsCoaProjectDt'];
    $TotalSpk =  $data_q1['TotalSpk'];


    //mengambil last vol
    $q2 =  mysqli_query($koneksi, "SELECT
                                                                                    SUM(tr_opname_upah_dt.OpnameVolume) AS LastVol
                                                                                FROM
                                                                                    tr_opname_upah_dt,
                                                                                    tr_spk_upah_dt
                                                                                WHERE
                                                                                    tr_opname_upah_dt.IdSpkUpahDt = '" . $IdSpkUpahDt . "' AND
                                                                                    tr_opname_upah_dt.IdSpkUpahDt =  tr_spk_upah_dt.IdSpkUpahDt AND
                                                                                    tr_spk_upah_dt.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                                    tr_opname_upah_dt.IdOpnameUpahHd < '" . $IdOpnameUpahHd . "' 

                                                                            ");

    $data_q2 = mysqli_fetch_array($q2);
    $LastVol_cek = $data_q2['LastVol'];

    if ($LastVol_cek) {
        $LastVol = $LastVol_cek;
    } else {
        $LastVol = 0;
    }

    $MaxVol = $VolSpk - $LastVol;


    $VolSisa = $VolSpk - $LastVol - $VolOpname;

    $SubtotalSpk = floor($VolSpk * $HargaSatuan);
    $SubtotalLast = floor($LastVol * $HargaSatuan);
    $SubtotalOpname = floor($VolOpname * $HargaSatuan);

    //CURRENT
    $CurrentVol = $LastVol + $VolOpname;
    $CurrentSubtotal = $SubtotalLast + $SubtotalOpname;

    $SubtotalSisa = $SubtotalSpk - $CurrentSubtotal;

    //PROGFRESS
    $ProgLast = ($LastVol / $VolSpk) * 100;
    $ProgOpname = ($VolOpname / $VolSpk) * 100;
    $ProgCurrent = ($CurrentVol / $VolSpk) * 100;
    $ProgSisa = 100 - $ProgCurrent;



    //HEADER
    $Retensi = $data_q1['Retensi'];
    $gt_spk = $TotalSpk;
    $gt_last = $gt_last + $SubtotalLast;
    $gt_opname = round($TotalDppSpkUpah);
    $gt_current = $gt_last + $gt_opname;
    $gt_sisa = $DppSpk - $gt_current;







    $no++;
}

$gt_retensi_spk = ($Retensi * $DppSpk) / 100;
$gt_TotalBesar_spk = $DppSpk - $gt_retensi_spk;

$gt_retensi_last = ($Retensi * $gt_last) / 100;
$gt_TotalBesar_last = $gt_last - $gt_retensi_last;

$gt_retensi_opname = (($Retensi * $gt_opname) / 100);
$gt_TotalBesar_opname = $gt_opname - $gt_retensi_opname;

$gt_retensi_current = (($Retensi * $gt_current) / 100);
$gt_TotalBesar_current = $gt_current - $gt_retensi_current;

$gt_retensi_sisa = $gt_retensi_spk - $gt_retensi_current;
$gt_TotalBesar_sisa = $gt_sisa - $gt_retensi_sisa;


$ProgressYangDiakui = ($gt_opname / $DppSpk) * 100;



//CN DATA

$NoCn = 1;


/*
$q8 = mysqli_query($koneksi, "SELECT
                                    JumlahBayar AS TotalUpahCnDt
                                FROM
                                    tr_upah_cn_pay
                                WHERE
                                    tr_upah_cn_pay.IdSpkUpahHd = '$IdSpkUpahHd' AND
                                    tr_upah_cn_pay.NoTransaksi = '$IdOpnameUpahHd'
                            ");
$data_q8 = mysqli_fetch_array($q8);
$TotalCreditNote = $data_q8['TotalUpahCnDt'];
*/


?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>COP | <?php echo $IdOpnameUpahHd; ?></title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
    <script src="../../../../../../JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>

    <style>
        @media print {
            .table th {
                background-color: #08204d !important;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>

    <!-- kertas print -->
    <style media="print">
        @page {
            size: auto;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <section class="invoice">
            <div class="row">
                <div class="col-4">
                    <img src="../../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="100%">
                </div>
                <div class="col-8">
                    <div class="row">
                        <div class="col-12 text-right">
                            <h3 class="text-bold">PROGRESS PAYMENT CERTIFICATE</h3>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            Payment Number :
                        </div>
                        <div class="col-6 text-right">
                            <?php echo $JumlahDataPembayaran + 1; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            Work Description :
                        </div>
                        <div class="col-6 text-right">
                            <?php echo $NmPekerjaan; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            Work Order No :
                        </div>
                        <div class="col-6 text-right">
                            <?php echo $IdSpkUpahHd; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            Work Periode :
                        </div>
                        <div class="col-6 text-right">
                            <?php echo datetoindo($TglMulai_Project) . ' to ' . datetoindo($TglSelesai_Project); ?>
                        </div>
                    </div>

                    <br>

                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            Opname No :
                        </div>
                        <div class="col-6 text-right">
                            <?php echo $JumlahDataOpname; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            Opname Doc :
                        </div>
                        <div class="col-6 text-right">
                            <?php echo $IdOpnameUpahHd; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            Opname Periode :
                        </div>
                        <div class="col-6 text-right">
                            <?php echo datetoindo($TglMulaiOpname) . ' to ' . datetoindo($TglSelesaiOpname); ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            Opname Approve date:
                        </div>
                        <div class="col-6 text-right">
                            <?php echo datetoindo($ApproveDate); ?>
                        </div>
                    </div>
                </div>
            </div>

            <br>

            <div class="row invoice-info">
                <div class="col-sm-4 invoice-col">
                    Main Contractor :
                    <address>
                        <strong>PT VICTORY UTAMA KARYA</strong><br>
                        Jl Prof Dr Latumeten No 33. Seasons City Unit SH/A No. 19 - 20. Jakarta Barat, 11320<br>
                        Phone: (021) 296-18073<br>
                        Email: office@victoryutamakarya.com
                    </address>
                </div>

                <div class="col-sm-4 invoice-col">
                    Mandor :
                    <address>
                        <strong><?php echo $IdMandor; ?></strong><br>
                        <?php echo $NmMandor; ?><br>
                        Phone: <?php echo $NoHpMandor; ?><br>
                    </address>
                </div>

                <div class="col-sm-4 invoice-col">
                    Project :
                    <address>
                        <strong><?php echo $NmProject; ?></strong><br>
                        <?php echo $AlmtProject; ?><br>
                    </address>
                </div>
            </div>

            <br>

            <!-- table pekerjaan -->
            <div class="row">
                <!-- Previous Payments -->
                <div class="col-6">
                    <table class="table table-sm">
                        <thead>
                            <tr style="background-color: #08204d;" class="text-white text-center">
                                <th colspan="5">Previous Payments</th>
                            </tr>
                            <tr class="text-bold">
                                <td>No</td>
                                <td>Payment date</td>
                                <td>Description</td>
                                <td class='text-right'>Amount</td>
                            </tr>
                        </thead>
                        <tbody>

                            <?php

                            //jumlahb pemayaran
                            $NoPrevPay = 1;
                            $Gt_DppTagihan = 0;
                            $q12 = mysqli_query($koneksi, "SELECT 
                                                                                        TglUpahPay,
                                                                                        DppTagihan,
                                                                                        TotalTagihan AS TotalTagihan_Prev,
                                                                                        TipePembayaran AS TipePembayaran_Prev,
                                                                                        NoReffBayar AS NoReffBayar_Prev
                                                                                    FROM
                                                                                        tr_upah_payment
                                                                                    WHERE
                                                                                        IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                                        StatusUpahPay = 'd' AND
                                                                                        TipePembayaran != 1 AND
                                                                                        TipePembayaran != 3 AND
                                                                                        IdOpnameUpahHd < '" . $IdOpnameUpahHd . "' 
                                                                                        OR
                                                                                        IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                                        StatusUpahPay = 'd' AND
                                                                                        TipePembayaran = 1 AND
                                                                                        TipePembayaran != 3 AND
                                                                                        IdOpnameUpahHd =''
                                                                                ");


                            while ($data_q12 = mysqli_fetch_array($q12)) {
                                $TglUpahPay = $data_q12['TglUpahPay'];
                                $DppTagihan = round($data_q12['DppTagihan']);
                                $TotalTagihan_Prev = $data_q12['TotalTagihan_Prev'];
                                $NoReffBayar_Prev = $data_q12['NoReffBayar_Prev'];

                                $Gt_DppTagihan = $Gt_DppTagihan + $DppTagihan;

                                //mengambil Tanggal Pembayaran
                                $q15 = mysqli_query($koneksi, "SELECT
                                                                    TglBayar
                                                                FROM
                                                                    tr_ncb_payment
                                                                WHERE
                                                                    IdNcbHd = '$NoReffBayar_Prev' AND
                                                                    StatusNcbPayment  = 'b'
                                                                ");
                                $data_q15 = mysqli_fetch_array($q15);
                                $TglCashBank = $data_q15['TglBayar'];

                                $TipePembayaran_Prev = $data_q12['TipePembayaran_Prev'];
                                if ($TipePembayaran_Prev == 1) {
                                    $TipePembayaran_PrevKata = 'Down Payment';
                                } else if ($TipePembayaran_Prev == 2) {
                                    $TipePembayaran_PrevKata = 'Progress Payment';
                                }




                            ?>

                                <tr>
                                    <td><?php echo $NoPrevPay; ?></td>
                                    <td><?php echo datetoindo($TglCashBank); ?></td>
                                    <td><?php echo $TipePembayaran_PrevKata; ?></td>
                                    <td class="text-right"><?php echo number_format($DppTagihan, 2, ',', '.'); ?></td>
                                </tr>
                            <?php
                                $NoPrevPay++;
                            }

                            //echo 'DppUangMuka = '.$DppUangMuka.'<br>';
                            //echo 'Gt_DppTagihan = '.$Gt_DppTagihan.'<br>';


                            $PersenUangMuka = ($DppUangMuka / $TotalSpk) * 100;

                            $SisaTagihanKontrak = $TotalDppSpkUpah - $DppUangMuka;

                            $PengembalianUangMuka = Round(($DppUangMuka * $ProgressYangDiakui) / 100);

                            $NilaiRetensiCop = Round(($Retensi * $gt_opname) / 100);

                            $TotalDeduction = $PengembalianUangMuka + $NilaiRetensiCop;

                            $PembayaranKotorSaatIni = $gt_opname - $TotalDeduction;
                            $Ppn_PembayaranSaatIni = 0;

                            //persen ppn
                            $PersenPpn = ($PersenPpnNew / 100);
                            $Ppn_PembayaranSaatIni = Round($PersenPpn * $PembayaranKotorSaatIni);


                            //persen pph
                            $PersenPph = ($PersenPphNew / 100);

                            $Pph_PembayaranSaatIni = Round($PersenPph * $PembayaranKotorSaatIni);


                            $TotalYangDitrensfer = $PembayaranKotorSaatIni + $Ppn_PembayaranSaatIni - $Pph_PembayaranSaatIni - $TotalCreditNote;


                            //pembulatan
                            $TotalYangDitrensfer_Bulat = ceil($TotalYangDitrensfer);
                            $BiayaLainLain = $TotalYangDitrensfer_Bulat - $TotalYangDitrensfer;

                            ?>

                        </tbody>
                        <tfoot>
                            <tr class="text-bold">
                                <td colspan="3">TOTAL(exclude taxes)</td>
                                <td class="text-right"><?php echo number_format($Gt_DppTagihan, 2, ',', '.'); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- spk history -->
                <div class="col-6">
                    <!-- SPK History -->
                    <?php
                    $q40 = mysqli_query($koneksi, "SELECT
                                                            Max(RevisiKe) As MaxRev
                                                        FROM
                                                            tr_spk_upah_hd
                                                        WHERE
                                                            IdSpkUpahHd  = '" . $IdSpkUpahHd . "' AND
                                                            StatusSpkUpahHd = 'd'
                                                    ");
                    $data_q40 = mysqli_fetch_assoc($q40);
                    $MaxRev = $data_q40['MaxRev'];
                    ?>

                    <div class="col-sm">
                        <table class="table table-sm" id="example1">
                            <thead>
                                <tr style="background-color: #08204d;" class="text-white text-center">
                                    <th colspan="5">Spk History</th>
                                </tr>
                                <tr class="text-bold">
                                    <td>No</td>
                                    <td>Description</td>
                                    <td class='text-right'>Amount(DPP)</td>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                for ($i = 0; $i < $MaxRev; $i++) {
                                    //mengambil data 
                                    $q110 = mysqli_query($koneksi, "SELECT
                                                                        DppSpk AS TotalDpp_Rev,
                                                                        NilaiPpn AS TotalPpn_Rev,
                                                                        NilaiPph AS TotalPph_Rev,
                                                                        TotalSpk AS TotalSubkonHd_Rev
                                                                    FROM
                                                                        tr_spk_upah_rev_hd
                                                                    WHERE
                                                                        RevKe = '" . $i . "' AND
                                                                        IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                        IdProject = '" . $IdProjectDefault . "' AND
                                                                        StatusSpkUpahHd = 'b'
                                                                    ");
                                    $data_q110 = mysqli_fetch_assoc($q110);
                                    $TotalDpp_Rev = $data_q110['TotalDpp_Rev'];
                                ?>
                                    <tr>
                                        <td><?php echo $i + 1; ?></td>
                                        <td>
                                            <?php if ($i == 0) {
                                                echo 'SPK Induk';
                                            } else {
                                                echo 'Addendum ke ' . $i;
                                            }
                                            ?>
                                        </td>
                                        <td class="text-right"><?php echo number_format($TotalDpp_Rev, 2, ',', '.'); ?></td>
                                    </tr>
                                <?php
                                }
                                ?>
                                <tr>
                                    <td><?php echo $MaxRev + 1; ?></td>
                                    <td>SPK Akhir</td>
                                    <td class="text-right">
                                        <?php echo number_format($DppSpk, 2, ',', '.'); ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>


                <!-- current payment -->
                <div class="col-12">
                    <table class="table table-sm">
                        <thead>
                            <tr style="background-color: #08204d;" class="text-white text-center">
                                <th colspan="5">Current Payments</th>
                            </tr>
                            <tr class="text-bold">
                                <td>Description</td>
                                <td class="text-right">Amount</td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="row">
                                        <div class="col-sm text-bold">CONTRACT</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm">Contract Value</div>
                                        <div class="col-sm text-right">100,00 %</div>
                                        <div class="col-sm text-right"><?php echo number_format($DppSpk, 2, ',', '.'); ?></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm">Down Payment</div>
                                        <div class="col-sm text-right"><?php echo number_format($PersenUangMuka, 2, ',', '.'); ?> %</div>
                                        <div class="col-sm text-right"><?php echo number_format($DppUangMuka, 2, ',', '.'); ?></div>
                                    </div>
                                </td>
                                <td></td>
                            </tr>

                            <tr>
                                <td>
                                    <div class="row">
                                        <div class="col-sm text-bold">PROGRESS</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm">Opname Progress</div>
                                        <div class="col-sm text-right">
                                            <?php
                                            /*
                                            //number pembulatan
                                            if (strpos($ProgressYangDiakui, ".") !== false) {
                                                // Is float
                                                $decimals = strlen($ProgressYangDiakui) - (strpos($ProgressYangDiakui, ".") + 1);
                                            } else {
                                                // Is integer == no decimals
                                                $decimals = 0;
                                            }
                                            echo number_format($ProgressYangDiakui, $decimals, ',', '.') . ' %';
                                            */
                                            echo number_format($ProgressYangDiakui,2) . ' %';
                                            ?>
                                        </div>
                                        <div class="col-sm text-right"><?php echo number_format($gt_opname, 2, ',', '.'); ?></div>
                                    </div>
                                </td>
                                <td class="text-right align-bottom"><?php echo number_format($gt_opname, 2, ',', '.'); ?></td>
                            </tr>

                            <tr>
                                <td>
                                    <div class="row">
                                        <div class="col-sm text-bold">DEDUCTIONS</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm">Advance Repayment</div>
                                        <div class="col-sm text-right"></div>
                                        <div class="col-sm text-right"><?php echo number_format($PengembalianUangMuka, 2, ',', '.'); ?></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm">Retension</div>
                                        <div class="col-sm text-right"><?php echo number_format($Retensi, 2, ',', '.'); ?> %</div>
                                        <div class="col-sm text-right"><?php echo number_format($NilaiRetensiCop, 2, ',', '.'); ?></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm"><i>Total Deductions</i></div>
                                    </div>
                                </td>

                                <td class="text-right align-bottom"><?php echo number_format(0 - $TotalDeduction, 2, ',', '.'); ?></td>
                            </tr>

                            <tr>
                                <td colspan="2">
                                    <div class="row">
                                        <div class="col-sm text-bold">PAYMENT</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm">Net sum due to subcontractor (exclude taxes)</div>
                                        <div class="col-sm text-right"></div>
                                        <div class="col-sm text-right"><?php echo number_format($PembayaranKotorSaatIni, 2, ',', '.'); ?></div>
                                    </div>




                                    <div class="row">
                                        <div class="col-sm"><?php echo 'PPN'; ?></div>
                                        <div class="col-sm text-right"></div>
                                        <div class="col-sm text-right"><?php echo number_format($Ppn_PembayaranSaatIni, 2, ',', '.'); ?></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm"><?php echo $KetPph; ?></div>
                                        <div class="col-sm text-right"></div>
                                        <div class="col-sm text-right"><?php echo number_format(0 - $Pph_PembayaranSaatIni, 2, ',', '.'); ?></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm">Other Deductions</div>
                                        <div class="col-sm text-right"></div>
                                        <div class="col-sm text-right"><?php echo number_format(0 - $TotalCreditNote, 2, ',', '.'); ?></div>
                                    </div>

                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <div class="row">
                                        <div class="col-sm">Sum Including Taxes</div>
                                        <div class="col-sm text-right"></div>
                                        <div class="col-sm text-right"><?php echo number_format($TotalYangDitrensfer, 2, ',', '.'); ?></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm">Miscellaneous expense</div>
                                        <div class="col-sm text-right"></div>
                                        <div class="col-sm text-right"><?php echo number_format($BiayaLainLain, 2, ',', '.'); ?></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm text-bold text-lg">Net Sum Including Taxes</div>
                                        <div class="col-sm text-right"></div>
                                        <div class="col-sm text-right text-lg text-bold">Rp. <?php echo number_format($TotalYangDitrensfer_Bulat, 2, ',', '.'); ?></div>
                                    </div>
                                </td>
                            </tr>

                        </tbody>



                    </table>
                </div>

            </div>

            <!-- table tandatangan -->
            <div class="row">
                <div class="col-sm">
                    <div class="row">
                        <div class="col-sm">
                            Prepared,
                            <br>
                            <br>
                            <img src="../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangInput; ?>" width="100px">
                            <br>
                            <b><?php echo $NamaYangInput; ?></b><br><i>Quantity Surveyor</i>
                        </div>

                        <div class="col-sm">
                            Certified,
                            <br>
                            <br>
                            <img src="../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangPosting; ?>" width="100px">
                            <br>
                            <b><?php echo $NamaYangPosting ?></b><br><i>Project Manager</i>
                        </div>
                        <div class="col-sm">
                            Authorized,
                            <br>
                            <br>
                            <img src="../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangApprove; ?>" width="100px">
                            <br>
                            <b><?php echo $NamaYangApprove; ?></b><br><i>Operational Director</i>
                        </div>
                        <div class="col-sm-2 text-right">
                            <img src="../../../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $IdOpnameUpahHd; ?>"><br>
                            Print @ <?php echo date('l, d-m-Y  H:i:s'); ?>
                        </div>
                    </div>
                </div>
            </div>






        </section>
    </div>
</body>