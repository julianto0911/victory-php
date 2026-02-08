<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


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
$MyIdJabatan  = $IdUserLevel;

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include('../../../../../../../Function/NotifTelegramVuk.php');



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
$IdSpkMainAlatHd = $_GET['detail_1'];
$IdProjectDefault  = $_GET['detail_2'];
$TypeTransaksiAlat  = $_GET['detail_3'];



//mengambil data
$q3 = mysqli_query($koneksi, "SELECT
                                        tr_spk_maintainalat_hd.TglSpkAlatMainHd,
                                        tr_spk_maintainalat_hd.KetAlatMainHd,
                                        tr_spk_maintainalat_hd.IdSupplier,
                                        tr_spk_maintainalat_hd.TotalDpp as TotalDppHeader,
                                        tr_spk_maintainalat_hd.TotalPpn,
                                        tr_spk_maintainalat_hd.TotalPph,
                                        tr_spk_maintainalat_hd.TotalBea,
                                        tr_spk_maintainalat_hd.TotalMiscCost,
                                        tr_spk_maintainalat_hd.TotalSpkMain,
                                        tr_spk_maintainalat_hd.ApproveBy,
                                        tr_project.NmProject,
                                        tr_project.AlmtProject,
                                        ms_supplier.NmSupplier,
                                        ms_supplier.AlmtSupplier,
                                        ms_supplier.Pic,
                                        ms_supplier.PicContact,
                                        tr_spk_maintainalat_hd.IdPaymentTerm,
                                        tr_spk_maintainalat_hd.KetPayTerm
                                    FROM
                                        tr_spk_maintainalat_hd,
                                        tr_project,
                                        ms_supplier
                                    WHERE
                                        tr_spk_maintainalat_hd.IdSpkMainAlatHd  = '" . $IdSpkMainAlatHd . "' AND
                                        tr_spk_maintainalat_hd.IdProject = '" . $IdProjectDefault . "' and
                                        tr_spk_maintainalat_hd.StatusSpkAlatMainHd not in ('a','b') AND
                                        tr_spk_maintainalat_hd.IdProject = tr_project.IdProject AND
                                        tr_spk_maintainalat_hd.IdSupplier = ms_supplier.IdSupplier

                                    ");

$data_q3 = mysqli_fetch_array($q3);
$TglSpkAlatMainHd = $data_q3['TglSpkAlatMainHd'];
$KetAlatMainHd = $data_q3['KetAlatMainHd'];
$IdSupplier = $data_q3['IdSupplier'];
$TotalPpn = $data_q3['TotalPpn'];
$TotalDppHeader = $data_q3['TotalDppHeader'];
$TotalPph = $data_q3['TotalPph'];
$TotalBea = $data_q3['TotalBea'];
$TotalMiscCost = $data_q3['TotalMiscCost'];
$GrandTotal = $data_q3['TotalSpkMain'];



$NmProject = $data_q3['NmProject'];
$AlmtProject = $data_q3['AlmtProject'];

$NmSupplier = $data_q3['NmSupplier'];
$AlmtSupplier = $data_q3['AlmtSupplier'];

$Pic = $data_q3['Pic'];
$PicContact = $data_q3['PicContact'];


$ApproveBy = $data_q3['ApproveBy'];
$q7 = mysqli_query($koneksi, "SELECT
                                        UserName AS NamaYangApprove,
                                        SignFile
                                    FROM
                                        ms_user
                                    WHERE
                                        UserId = '" . $ApproveBy . "' AND
                                        StatusUser = 'y'
                                ");
$data_q7 = mysqli_fetch_array($q7);
$NamaYangApprove = $data_q7['NamaYangApprove'];
$SignFile = $data_q7['SignFile'];

$IdPaymentTerm  = $data_q3['IdPaymentTerm'];
if ($IdPaymentTerm > 0) {
    $q2 = mysqli_query($koneksi, "SELECT
                                        NmPaymentTerm
                                    from
                                        ms_payment_term
                                    where
                                        IdPaymentTerm = '$IdPaymentTerm'
                                ");
    $data_q2 = mysqli_fetch_assoc($q2);
    $NmPaymentTerm = $data_q2['NmPaymentTerm'];

    $KetPayTerm =  $data_q3['KetPayTerm'];
} else {
    $KetPayTerm  = '--';
    $NmPaymentTerm = '--';
}



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SPK | <?php echo $IdSpkMainAlatHd; ?></title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
    <script src="../../../../../../../JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>
    <style>
        @media print {
            .table th {
                background-color: #08204d !important;
                -webkit-print-color-adjust: exact;
            }

            .invoice,
            col-12 {
                page-break-after: always;
                page-break-inside: avoid;
                -webkit-column-break-inside: avoid;
                break-inside: avoid;

                display: block !important;
            }
        }
    </style>

</head>

<body>
    <div class="wrapper">
        <section class="invoice">
            <div class="row">
                <div class="col-12">
                    <div class="row">
                        <div class="col-4">
                            <img src="../../../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="100%">
                        </div>
                        <div class="col-8">
                            <div class="row">
                                <div class="col-12 text-right">
                                    <h3 class="text-bold">WORK ORDER</h3>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3">

                                </div>
                                <div class="col-3 text-muted">
                                    Document No :
                                </div>
                                <div class="col-6 text-right">
                                    <?php echo $IdSpkMainAlatHd; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3">

                                </div>
                                <div class="col-3 text-muted">
                                    Document Date :
                                </div>
                                <div class="col-6 text-right">
                                    <?php echo datetoindo($TglSpkAlatMainHd); ?>
                                </div>
                            </div>
                            <br>

                            <div class="row">
                                <div class="col-3">

                                </div>
                                <div class="col-3 text-muted">
                                    Payment term :
                                </div>
                                <div class="col-6 text-right">
                                    <?php echo $NmPaymentTerm; ?>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-3">

                                </div>
                                <div class="col-3 text-muted">
                                    Payment Detail :
                                </div>
                                <div class="col-6 text-right">
                                    <?php echo $KetPayTerm; ?>
                                </div>
                            </div>



                        </div>
                    </div>

                    <br><br>

                    <div class="row invoice-info">
                        <div class="col-sm invoice-col">
                            From
                            <address>
                                <strong>PT VICTORY UTAMA KARYA</strong><br>
                                Jl Prof Dr Latumeten No 33. Seasons City Unit SH/A No. 19 - 20. Jakarta Barat, 11320<br>
                                Phone: (021) 296-18073<br>
                                Email: office@victoryutamakarya.com
                            </address>
                        </div>

                        <div class="col-sm invoice-col">
                            To
                            <address>
                                <strong><?php echo strtoupper($NmSupplier); ?></strong><br>
                                <?php echo $AlmtSupplier; ?><br>
                                <?php echo 'Pic : ' . $Pic . ' (' . $PicContact . ')'; ?>
                            </address>
                        </div>

                        <div class="col-sm invoice-col">
                            Project
                            <address>
                                <strong><?php echo $NmProject; ?></strong><br>
                                <?php echo $AlmtProject; ?>
                            </address>
                        </div>

                    </div>

                    <br>

                    <div class="row">
                        <div class="col-12 table-responsive">
                            <table class="table">
                                <thead>
                                    <tr style="background-color: #08204d;" class="text-white">
                                        <th>No</th>
                                        <th>Desciption</th>
                                        <th class="text-right">Qty</th>
                                        <th class="text-center">Amount</th>
                                        <th class="text-right">Net Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    //$Gt_Dpp = 0;
                                    //$Gt_Ppn = 0;
                                    //$Gt_Pph = 0;
                                    //$Gt_Bea = 0;

                                    $q1 = mysqli_query($koneksi, "SELECT
                                                                        tr_spk_maintainalat_dt.IdAssetProject,
                                                                        tr_spk_maintainalat_dt.Qty,
                                                                        tr_spk_maintainalat_dt.UraianMainAlatDt,
                                                                        tr_spk_maintainalat_dt.DppSatuan,
                                                                        tr_spk_maintainalat_dt.TotalDpp,
                                                                        tr_spk_maintainalat_dt.IdPpn,
                                                                        tr_spk_maintainalat_dt.IdPph,
                                                                        tr_spk_maintainalat_dt.IdBea,
                                                                        tr_spk_maintainalat_dt.NilaiPpn,
                                                                        tr_spk_maintainalat_dt.NilaiPph,
                                                                        tr_spk_maintainalat_dt.NilaiBea,
                                                                        tr_spk_maintainalat_dt.IdMainAlatDt,
                                                                        ms_item_satuan.NmMsItemSat,
                                                                        ms_maintain_alat.NmMsMainAlat,
                                                                        tr_spk_maintainalat_dt.UrutanDt
                                                                    FROM
                                                                        tr_spk_maintainalat_dt,
                                                                        ms_item_satuan,
                                                                        ms_maintain_alat
                                                                    WHERE
                                                                        IdSpkMainAlatHd = '" . $IdSpkMainAlatHd . "' AND
                                                                        ms_item_satuan.IdMsItemSat = tr_spk_maintainalat_dt.IdMsItemSat AND
                                                                        tr_spk_maintainalat_dt.IdMsMainAlat = ms_maintain_alat.IdMsMainAlat
                                                                    ORDER BY
                                                                        tr_spk_maintainalat_dt.UrutanDt
                                                                ");

                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $IdAssetProject = $data_q1['IdAssetProject'];
                                        $UraianAlatDt  = $data_q1['UraianMainAlatDt'];
                                        $Qty  = $data_q1['Qty'];
                                        $DppSatuan = $data_q1['DppSatuan'];
                                        $TotalDpp = $data_q1['TotalDpp'];
                                        $IdAlatBeliDt = $data_q1['IdMainAlatDt'];
                                        $NmMsItemSat = $data_q1['NmMsItemSat'];

                                        $NilaiPpn = $data_q1['NilaiPpn'];
                                        $NilaiPph = $data_q1['NilaiPph'];
                                        $NilaiBea = $data_q1['NilaiBea'];

                                        $NmMsMainAlat = $data_q1['NmMsMainAlat'];
                                        $UrutanDt  = $data_q1['UrutanDt'];

                                        if ($IdAssetProject == '0') {
                                            $NmAsset = 'Asset milik pihak ketiga';
                                        } else {
                                            $q4 = mysqli_query($koneksi, "SELECT
                                                                                NmAsset
                                                                            FROM
                                                                                tr_asset_project_hd
                                                                            WHERE
                                                                                IdAssetProject = '" . $IdAssetProject . "'
                                                                            ");

                                            $data_q4 = mysqli_fetch_assoc($q4);
                                            $NmAsset = $data_q4['NmAsset'];
                                        }


                                        $NetAmount = $TotalDpp + $NilaiPpn + $NilaiPph + $NilaiBea;


                                        //ppn
                                        $IdPpn = $data_q1['IdPpn'];
                                        //echo '$IdPpn = '.$IdPpn.'<br>';
                                        $qPpn = mysqli_query($koneksi, "SELECT
                                                                            KetTax AS KetPpn,
                                                                            NilaiTax AS PersenPpn,
                                                                            KoefDpp
                                                                        FROM
                                                                            ms_tax
                                                                        WHERE
                                                                            ms_tax.IdTax = '" . $IdPpn . "'
                                                                        ");

                                        $data_qPpn = mysqli_fetch_array($qPpn);
                                        $KetPpn = $data_qPpn['KetPpn'];
                                        $PersenPpn = $data_qPpn['PersenPpn'];
                                        $KoefDpp = $data_qPpn['KoefDpp'];


                                        //echo 'PersenPpn = '.$PersenPpn.'<br>';
                                        //echo '$KoefDpp = '.$KoefDpp.'<br>';
                                        /*
                                        if ($PersenPpn == 0) {
                                            $KetPpnBwh = 'NO PPN';
                                        } else {
                                            $KetPpnBwh = 'PPN';
                                        }
                                        */


                                        //pph
                                        $IdPph = $data_q1['IdPph'];
                                        $qPph = mysqli_query($koneksi, "SELECT
                                                                            KetTax AS KetPph,
                                                                            NilaiTax AS PersenPph
                                                                        FROM
                                                                            ms_tax
                                                                        WHERE
                                                                            ms_tax.IdTax = '" . $IdPph . "'
                                                                        ");
                                        $data_qPph = mysqli_fetch_array($qPph);
                                        $KetPph = $data_qPph['KetPph'];
                                        $PersenPph = $data_qPph['PersenPph'];

                                        /*
                                        if ($PersenPph == 0) {
                                            $KetPph = 'NO PPH';
                                        }
                                        */

                                        //bea
                                        $IdBea = $data_q1['IdBea'];
                                        $qBea = mysqli_query($koneksi, "SELECT
                                                                            KetTax AS KetBea,
                                                                            NilaiTax AS PersenBea
                                                                        FROM
                                                                            ms_tax
                                                                        WHERE
                                                                            ms_tax.IdTax = '" . $IdBea . "'
                                                                        ");
                                        $data_qBea = mysqli_fetch_array($qBea);
                                        $KetBea = $data_qBea['KetBea'];
                                        $PersenBea = $data_qBea['PersenBea'];

                                        /*
                                        if ($PersenBea == 0) {
                                            $KetBea = 'NO BEA';
                                        }
                                        */
                                        
                                        $TotalDpplainItem = $TotalDpp * $KoefDpp;

                                    ?>
                                        <tr>
                                            <td><?php echo $UrutanDt; ?></td>
                                            <td>
                                                ID # <?php echo $IdAlatBeliDt; ?><br>
                                                <?php echo $NmMsMainAlat; ?><br>
                                                <?php echo $IdAssetProject . ' - ' . ucwords($NmAsset); ?><br>
                                                <quote class="text-muted"><?php echo ucwords($UraianAlatDt); ?></quote>
                                            </td>
                                            <td class="text-right">
                                                <?php echo number_format($Qty, 2, ',', '.'); ?><br>
                                                <quote class="text-muted"><?php echo ucwords($NmMsItemSat); ?></quote>
                                            </td>
                                            <td class="text-right" style="width: 30%;">
                                                <div class="row">
                                                    <div class="col-sm">
                                                        Unit Price (DPP)
                                                    </div>
                                                    <div class="col-sm">
                                                        <?php echo number_format($DppSatuan, 2, ',', '.'); ?>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm">
                                                        Subtotal (DPP Full)
                                                    </div>
                                                    <div class="col-sm">
                                                        <?php echo number_format($TotalDpp, 2, ',', '.'); ?>
                                                    </div>
                                                </div>
                                                <!--
                                                <div class="row">
                                                    <div class="col-sm">
                                                        Subtotal (DPP Atas PPN)
                                                    </div>
                                                    <div class="col-sm">
                                                        <?php echo number_format($TotalDpplainItem, 2, ',', '.'); ?>
                                                    </div>
                                                </div>
                                                -->
                                                <div class="row text-success">
                                                    <div class="col-sm">
                                                        <?php echo $KetPpn; ?>
                                                    </div>
                                                    <div class="col-sm">
                                                        <?php echo number_format($NilaiPpn, 2, ',', '.'); ?>
                                                    </div>
                                                </div>

                                                <?php
                                                //if ($NilaiPph != 0) {
                                                ?>
                                                    <div class="row text-danger">
                                                        <div class="col-sm">
                                                            <?php echo $KetPph; ?>
                                                        </div>
                                                        <div class="col-sm">
                                                            <?php echo number_format($NilaiPph, 2, ',', '.'); ?>
                                                        </div>
                                                    </div>
                                                <?php
                                                //}
                                                ?>
                                                <?php
                                                //if ($NilaiBea != 0) {

                                                ?>
                                                    <div class="row text-danger">
                                                        <div class="col-sm">
                                                            <?php echo $KetBea; ?>
                                                        </div>
                                                        <div class="col-sm">
                                                            <?php echo number_format($NilaiBea, 2, ',', '.'); ?>
                                                        </div>
                                                    </div>
                                                <?php
                                                //}
                                                ?>
                                            </td>
                                            <td class="text-right"><?php echo number_format($NetAmount, 2, ',', '.'); ?></td>
                                        </tr>
                                    <?php
                                        $no++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <br>

                    <div class="row">
                        <!-- untuk other cost -->
                        <div class="col-6">
                            <caption>
                                <quote><i>Other Cost</i></quote>
                            </caption>
                            <table class="table table-sm">
                                <tbody>
                                    <?php
                                    $NoCost = 1;
                                    $Gt_Cost_Bersih = 0;
                                    $Gt_Cost = 0;
                                    $Gt_Ppn = 0;
                                    $Gt_Pph = 0;
                                    $Gt_NetAmount = 0;
                                    $Gt_Amount = 0;
                                    $q3 = mysqli_query($koneksi, "SELECT
                                                                            ms_general_cost.NmGeneralCost,
                                                                            tr_alat_cost_dt.JumlahKotor,
                                                                            tr_alat_cost_dt.JumlahTax AS JumlahTaxCost,
                                                                            tr_alat_cost_dt.IdAlatCostDt,
                                                                            tr_alat_cost_dt.KetCostDt,
                                                                            tr_alat_cost_dt.StatusCostDt,
                                                                            tr_alat_cost_dt.NilaiPph AS NilaiPphCost,
                                                                            tr_alat_cost_dt.IdTax AS IdPpn,
                                                                            tr_alat_cost_dt.IdPph,
                                                                            tr_alat_cost_dt.JumlahBersih
                                                                        FROM
                                                                            tr_alat_cost_dt,
                                                                            ms_general_cost
                                                                        WHERE
                                                                            tr_alat_cost_dt.IdSpkAlatbeliHd = '" . $IdSpkMainAlatHd . "' AND
                                                                            tr_alat_cost_dt.IdGeneralCost = ms_general_cost.IdGeneralCost 
                                                                        ");

                                    while ($data_q3 = mysqli_fetch_array($q3)) {
                                        $NmGeneralCost = $data_q3['NmGeneralCost'];
                                        $JumlahKotor = $data_q3['JumlahKotor'];
                                        $JumlahTaxCost = $data_q3['JumlahTaxCost'];

                                        $IdPoCostDt = $data_q3['IdAlatCostDt'];
                                        $KetCostDt = $data_q3['KetCostDt'];

                                        $StatusCostDt = $data_q3['StatusCostDt'];
                                        $JumlahBersihCost  = $data_q3['JumlahBersih'];
                                        $NilaiPphCost = $data_q3['NilaiPphCost'];

                                        //menghitung nilai PPN
                                        $IdPpn = $data_q3['IdPpn'];
                                        $qPpn = mysqli_query($koneksi, "SELECT
                                                                                                                            KetTax AS KetPpn
                                                                                                                        FROM
                                                                                                                            ms_tax
                                                                                                                        WHERE
                                                                                                                            ms_tax.IdTax = '" . $IdPpn . "'
                                                                                                                        ");

                                        $data_qPpn = mysqli_fetch_array($qPpn);
                                        $KetPpn = $data_qPpn['KetPpn'];

                                        //menghitung nilai PPH
                                        $IdPph = $data_q3['IdPph'];
                                        $qPph = mysqli_query($koneksi, "SELECT
                                                                                                                            KetTax AS KetPph
                                                                                                                        FROM
                                                                                                                            ms_tax
                                                                                                                        WHERE
                                                                                                                            ms_tax.IdTax = '" . $IdPph . "'
                                                                                                                        ");

                                        $data_qPph = mysqli_fetch_array($qPph);
                                        $KetPph = $data_qPph['KetPph'];


                                        $Gt_Amount = $Gt_Amount + $JumlahKotor;
                                        $Gt_Ppn = $Gt_Ppn + $JumlahTaxCost;
                                        $Gt_Pph = $Gt_Pph + $NilaiPphCost;
                                        $Gt_Cost = $Gt_Cost + $JumlahBersihCost;




                                    ?>
                                        <tr>

                                            <td>
                                                <?php echo $NmGeneralCost; ?><br>
                                                <quote class="text-muted"><?php echo $KetCostDt; ?></quote>
                                            </td>
                                            <td class="text-right"><?php echo number_format($JumlahKotor, 2, ',', '.'); ?></td>
                                            <td class="text-right">
                                                <?php echo $KetPpn; ?><br>
                                                <?php echo $KetPph; ?>
                                            </td>
                                            <td class="text-right">
                                                <?php echo number_format($JumlahTaxCost, 2, ',', '.'); ?><br>
                                                <?php echo number_format($NilaiPphCost, 2, ',', '.'); ?>
                                            </td>


                                            <td class="text-right"><?php echo number_format($JumlahBersihCost, 2, ',', '.'); ?></td>

                                        </tr>

                                    <?php
                                    }

                                    $Gt_DppLainItem =  round($TotalDppHeader * $KoefDpp);
                                    /*
                                    $PersenPpnNew = filter_var($KetPpn, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) / 100;
                                    $NilaiPpnNew = $Gt_DppLainItem * $PersenPpnNew;
                                    $SelisihPpnNew = $TotalPpn - $NilaiPpnNew;
                                    $PembulatanDppLain = $SelisihPpnNew / $PersenPpnNew;
                                    $Gt_DppLainItemFinal = round($Gt_DppLainItem + $PembulatanDppLain);

                                    if ($Gt_DppLainItemFinal) {
                                        $Gt_DppLainItemFinal = 0;
                                    } else {
                                        $Gt_DppLainItemFinal = $Gt_DppLainItemFinal;
                                    }
                                    */

                                    //echo '$TotalDppHeader = '.$TotalDppHeader.'<br>';
                                    //echo '$KoefDpp = '.$KoefDpp.'<br>';

                                    ?>
                                    <tr class="text-bold">
                                        <td colspan="4">Total</td>
                                        <td class="text-right"><?php echo number_format($Gt_Cost, 2, ',', '.'); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>


                        <div class="col-6">
                            <caption>
                                <quote><i> &nbsp; </i></quote>
                            </caption>
                            <table class="table text-bold">
                                <tr>
                                    <td style="width:50%">DPP full</td>
                                    <td class='text-right'><?php echo number_format($TotalDppHeader, 2, ',', '.'); ?></td>
                                </tr>
                                <tr>
                                    <td style="width:50%">DPP Atas PPN</td>
                                    <td class='text-right'><?php echo number_format($Gt_DppLainItem, 2, ',', '.'); ?></td>
                                </tr>
                                <tr>
                                    <td><?php echo $KetPpnBwh; ?></td>
                                    <td class='text-right'><?php echo number_format($TotalPpn, 2, ',', '.'); ?></td>
                                </tr>
                                <tr>
                                    <?php
                                    if ($TotalPph != 0) {
                                    ?>
                                        <td>PPh</td>
                                        <td class='text-right'><?php echo number_format($TotalPph, 2, ',', '.'); ?></td>
                                    <?php
                                    }
                                    ?>
                                </tr>
                                <tr>
                                    <?php
                                    if ($TotalBea != 0) {
                                    ?>
                                        <td><?php echo $KetBea; ?></td>
                                        <td class='text-right'><?php echo number_format($TotalBea, 2, ',', '.'); ?></td>
                                    <?php
                                    }
                                    ?>
                                </tr>
                                <tr>
                                    <?php
                                    if ($TotalMiscCost != 0) {
                                    ?>
                                        <td><?php echo 'Total Cost'; ?></td>
                                        <td class='text-right'><?php echo number_format($TotalMiscCost, 2, ',', '.'); ?></td>
                                    <?php
                                    }
                                    ?>
                                </tr>
                                <tr>
                                    <td>Grand Total</td>
                                    <td class='text-right'><?php echo number_format($GrandTotal, 2, ',', '.'); ?></td>
                                </tr>
                            </table>
                        </div>

                    </div>

                    <br>

                    <div class="row">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-12">
                                    <h6 class="text-bold">Comments or Special Instructions</h6>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <?php echo $KetAlatMainHd; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <br>

                    <div class="row">
                        <div class="col-sm text-left">
                            <div class="row">
                                <div class="col-sm">
                                    Buyer,
                                    <br>
                                    <br>
                                    <br>
                                    <img src="../../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignFile; ?>" width="100px">
                                    <br>
                                    <br>
                                    <b><?php echo $NamaYangApprove; ?></b><br>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm text-left">
                            <div class="row">
                                <div class="col-sm">
                                    Vendor/Suppliers,
                                    <br>
                                    <br>
                                    <br>
                                    <br>
                                    <br>
                                    <br>
                                    <b><?php echo $NmSupplier; ?></b><br><i>Operational Director</i>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm text-right">
                            <br>
                            <img src="../../../../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $IdSpkMainAlatHd; ?>"><br>
                            Print @ <?php echo date('l, d-m-Y  H:i:s'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
</body>

</html>