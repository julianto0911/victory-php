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

//echo 'IdProjectDefault = ' . $IdProjectDefault . '<br>';
//echo 'IdSpkUpahHd = ' . $IdSpkUpahHd . '<br>';
//echo 'IdOpnameUpahHd = ' . $IdOpnameUpahHd . '<br>';
//echo 'TabWindow = ' . $TabWindow . '<br>';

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
                                        tr_spk_upah_hd.IdPph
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



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OP | <?php echo $IdOpnameUpahHd; ?></title>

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

            <!-- spk -->
            <div class="row">
                <caption><span class="badge badge-warning text-sm">SPK DETAIL</span></caption>
                <table class="table table-sm table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 15%;">Description</th>
                            <th style="width: 15%;">Doc No</th>
                            <th class="text-right" style="width: 13%;">DPP</th>
                            <th class="text-right" style="width: 13%;">PPN</th>
                            <th class="text-right" style="width: 13%;">PPH</th>
                            <th class="text-right" style="width: 13%;">Kasbon</th>
                            <th class="text-right" style="width: 13%;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $NoSpk = 1;

                        $q2 = mysqli_query($koneksi, "SELECT
                                                                DppSpk,
                                                                NilaiPph,
                                                                TotalSpk,
                                                                NilaiPpn
                                                            FROM
                                                                tr_spk_upah_hd
                                                            WHERE
                                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                IdProject = '" . $IdProjectDefault . "' AND
                                                                StatusSpkUpahHd = 'd'
                                                            ");
                        $data_q2 = mysqli_fetch_assoc($q2);
                        $DppSpk = $data_q2['DppSpk'];
                        $NilaiPph = $data_q2['NilaiPph'];
                        $TotalSpk = $data_q2['TotalSpk'];
                        $NilaiPpn = $data_q2['NilaiPpn'];

                        ?>
                        <tr>
                            <td>1</td>
                            <td>SPK Induk</td>
                            <td><?php echo $IdSpkUpahHd; ?></td>
                            <td class="text-right"><?php echo number_format($DppSpk, 2, ',', '.'); ?></td>
                            <td class="text-right"><?php echo number_format($NilaiPpn, 2, ',', '.'); ?></td>
                            <td class="text-right"><?php echo number_format($NilaiPph, 2, ',', '.'); ?></td>
                            <td class="text-right">-</td>
                            <td class="text-right"><?php echo number_format($TotalSpk, 2, ',', '.'); ?></td>
                        </tr>

                    </tbody>

                </table>
            </div>

            <br>

            <!-- kasbon -->
            <div class="row">
                <caption><span class="badge badge-warning text-sm">KASBON RECORD</span></caption>
                <table class="table table-sm table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 15%;">Description</th>
                            <th style="width: 15%;">Doc No</th>
                            <th class="text-right" style="width: 13%;">DPP</th>
                            <th class="text-right" style="width: 13%;">PPN</th>
                            <th class="text-right" style="width: 13%;">PPH</th>
                            <th class="text-right" style="width: 13%;">Kasbon</th>
                            <th class="text-right" style="width: 13%;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;

                        $Gt_DppKasbon = 0;
                        $Gt_PphKasbon = 0;
                        $Gt_CnKasbon = 0;
                        $Gt_AllKasbon = 0;

                        $q1 = mysqli_query($koneksi, "SELECT
                                                                tr_upah_payment.IdOpnameUpahHd AS IdOpnameUpahHd_Kasbon,
                                                                tr_upah_payment.TipePembayaran AS TipePembayaran_Kasbon,
                                                                tr_upah_payment.DppTagihan AS DppTagihan_Kasbon,
                                                                tr_upah_payment.TagihanPph AS TagihanPph_Kasbon,
                                                                tr_upah_payment.TotalPotonganCn AS TotalPotonganCn_Kasbon,
                                                                tr_upah_payment.TotalTagihan AS TotalTagihan_Kasbon
                                                            FROM
                                                                tr_upah_payment
                                                            WHERE
                                                                tr_upah_payment.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                tr_upah_payment.StatusUpahPay = 'd' AND
                                                                tr_upah_payment.TipePembayaran in ('3')
                                                            ");

                        while ($data_q1 = mysqli_fetch_assoc($q1)) {

                            $IdOpnameUpahHd_Kasbon = $data_q1['IdOpnameUpahHd_Kasbon'];
                            $TipePembayaran_Kasbon = $data_q1['TipePembayaran_Kasbon'];

                            if ($TipePembayaran_Kasbon == 1) {
                                $TipePembayaranKata_Kasbon = 'Uang Muka';
                            } else if ($TipePembayaran_Kasbon == 2) {
                                $TipePembayaranKata_Kasbon = 'Pembayaran Progress';
                            } else if ($TipePembayaran_Kasbon == 3) {
                                $TipePembayaranKata_Kasbon = 'Pembayaran Kasbon';
                            } else if ($TipePembayaran_Kasbon == 4) {
                                $TipePembayaranKata_Kasbon = 'Pembayaran Retensi';
                            }

                            $DppTagihan_Kasbon = $data_q1['DppTagihan_Kasbon'];
                            $TagihanPph_Kasbon = $data_q1['TagihanPph_Kasbon'];
                            $TotalPotonganCn_Kasbon = $data_q1['TotalPotonganCn_Kasbon'];
                            $TotalTagihan_Kasbon =  $data_q1['TotalTagihan_Kasbon'];

                            $Gt_DppKasbon = $Gt_DppKasbon + $DppTagihan_Kasbon;
                            $Gt_PphKasbon = $Gt_PphKasbon + $TagihanPph_Kasbon;
                            $Gt_CnKasbon = $Gt_CnKasbon + $TotalPotonganCn_Kasbon;
                            $Gt_AllKasbon = $Gt_AllKasbon + $TotalTagihan_Kasbon;

                        ?>
                            <tr>
                                <td><?php echo $no; ?></td>
                                <td><?php echo $TipePembayaranKata_Kasbon; ?></td>
                                <td>-</td>
                                <td>-</td>
                                <td class="text-right">-</td>
                                <td class="text-right">-</td>
                                <td class="text-right"><?php echo number_format($TotalTagihan_Kasbon, 2, ',', '.'); ?></td>
                                <td class="text-right"><?php echo number_format($TotalTagihan_Kasbon, 2, ',', '.'); ?></td>
                            </tr>
                        <?php
                            $no++;
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3">TOTAL PAYMENT</th>
                            <th class="text-right">-</th>
                            <th class="text-right">-</th>
                            <th class="text-right">-</th>
                            <th class="text-right"><?php echo number_format($Gt_AllKasbon, 2, ',', '.'); ?></th>
                            <th class="text-right"><?php echo number_format($Gt_AllKasbon, 2, ',', '.'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <br>

            <!-- progress recod -->
            <div class="row">
                <caption><span class="badge badge-warning text-sm">PROGRESS RECORD</span></caption>
                <table class="table table-sm table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 15%;">Description</th>
                            <th style="width: 15%;">Doc No</th>
                            <th class="text-right" style="width: 13%;">DPP</th>
                            <th class="text-right" style="width: 13%;">PPN</th>
                            <th class="text-right" style="width: 13%;">PPH</th>
                            <th class="text-right" style="width: 13%;">Kasbon</th>
                            <th class="text-right" style="width: 13%;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;

                        $Gt_DppRetensi = 0;
                        $Gt_PphRetensi = 0;
                        $Gt_PpnRetensi = 0;
                        $Gt_CnRetensi = 0;
                        $Gt_AllRetensi = 0;

                        $q1 = mysqli_query($koneksi, "SELECT
                                                                tr_upah_payment.IdOpnameUpahHd AS IdOpnameUpahHd_Retensi,
                                                                tr_upah_payment.TipePembayaran AS TipePembayaran_Retensi,
                                                                tr_upah_payment.DppTagihan AS DppTagihan_Retensi,
                                                                tr_upah_payment.TagihanPph AS TagihanPph_Retensi,
                                                                tr_upah_payment.TagihanPpn AS TagihanPpn_Retensi,
                                                                tr_upah_payment.TotalPotonganCn AS TotalPotonganCn_Retensi,
                                                                tr_upah_payment.TotalTagihan AS TotalTagihan_Retensi,
                                                                tr_upah_payment.DppRetensi AS DppRetensi_Retensi,
                                                                tr_upah_payment.DppAdvPayment
                                                            FROM
                                                                tr_upah_payment
                                                            WHERE
                                                                tr_upah_payment.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                tr_upah_payment.StatusUpahPay = 'd' AND
                                                                tr_upah_payment.IdOpnameUpahHd != '" . $IdOpnameUpahHd . "' AND
                                                                tr_upah_payment.TipePembayaran in ('2','1')
                                                            ");

                        while ($data_q1 = mysqli_fetch_assoc($q1)) {

                            $IdOpnameUpahHd_Retensi = $data_q1['IdOpnameUpahHd_Retensi'];
                            $TipePembayaran_Retensi = $data_q1['TipePembayaran_Retensi'];

                            $DppAdvPayment = $data_q1['DppAdvPayment'];


                            if ($TipePembayaran_Retensi == 1) {
                                $TipePembayaranKata_Retensi = 'Uang Muka';
                            } else if ($TipePembayaran_Retensi == 2) {
                                $TipePembayaranKata_Retensi = 'Pembayaran Progress';
                            } else if ($TipePembayaran_Retensi == 3) {
                                $TipePembayaranKata_Retensi = 'Pembayaran Kasbon';
                            } else if ($TipePembayaran_Retensi == 4) {
                                $TipePembayaranKata_Retensi = 'Pembayaran Retensi';
                            }

                            $TagihanPpn_Retensi  = $data_q1['TagihanPpn_Retensi'];
                            $DppRetensi_Retensi = $data_q1['DppRetensi_Retensi'];


                            $DppTagihan_Retensi_kotor = $data_q1['DppTagihan_Retensi'];
                            $DppTagihan_Retensi =  $DppTagihan_Retensi_kotor  - $DppRetensi_Retensi - $DppAdvPayment;


                            $TagihanPph_Retensi = $data_q1['TagihanPph_Retensi'];
                            $TotalPotonganCn_Retensi = 0 - $data_q1['TotalPotonganCn_Retensi'];
                            $TotalTagihan_Retensi =  $data_q1['TotalTagihan_Retensi'];



                            $Gt_DppRetensi = $Gt_DppRetensi + $DppTagihan_Retensi;
                            $Gt_PpnRetensi = $Gt_PpnRetensi + $TagihanPpn_Retensi;
                            $Gt_PphRetensi = $Gt_PphRetensi + $TagihanPph_Retensi;
                            $Gt_CnRetensi = $Gt_CnRetensi + $TotalPotonganCn_Retensi;
                            $Gt_AllRetensi = $Gt_AllRetensi + $TotalTagihan_Retensi;




                        ?>
                            <tr>
                                <td><?php echo $no; ?></td>
                                <td><?php echo $TipePembayaranKata_Retensi; ?></td>
                                <td><?php echo $IdOpnameUpahHd_Retensi; ?></td>
                                <td class="text-right"><?php echo number_format($DppTagihan_Retensi, 2, ',', '.'); ?></td>
                                <td class="text-right"><?php echo number_format($TagihanPpn_Retensi, 2, ',', '.'); ?></td>
                                <td class="text-right"><?php echo number_format($TagihanPph_Retensi, 2, ',', '.'); ?></td>
                                <td class="text-right"><?php echo number_format($TotalPotonganCn_Retensi, 2, ',', '.'); ?></td>
                                <td class="text-right"><?php echo number_format($TotalTagihan_Retensi, 2, ',', '.'); ?></td>
                            </tr>
                        <?php
                            $no++;
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3">TOTAL PAYMENT</th>
                            <th class="text-right"><?php echo number_format($Gt_DppRetensi, 2, ',', '.'); ?></th>
                            <th class="text-right"><?php echo number_format($Gt_PpnRetensi, 2, ',', '.'); ?></th>
                            <th class="text-right"><?php echo number_format($Gt_PphRetensi, 2, ',', '.'); ?></th>
                            <th class="text-right"><?php echo number_format($Gt_CnRetensi, 2, ',', '.'); ?></th>
                            <th class="text-right"><?php echo number_format($Gt_AllRetensi, 2, ',', '.'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <br>

            <!-- retensi -->
            <div class="row">
                <caption><span class="badge badge-warning text-sm">RETENSION PAYOUT</span></caption>
                <table class="table table-sm table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 15%;">Description</th>
                            <th style="width: 15%;">Doc No</th>
                            <th class="text-right" style="width: 13%;">DPP</th>
                            <th class="text-right" style="width: 13%;">PPN</th>
                            <th class="text-right" style="width: 13%;">PPH</th>
                            <th class="text-right" style="width: 13%;">Kasbon</th>
                            <th class="text-right" style="width: 13%;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        //perhitungan retensi
                        $DppRetensi = $DppSpk - $Gt_DppRetensi;
                        $PpnRetensi = $NilaiPpn - $Gt_PpnRetensi;
                        $PphRetensi = $NilaiPph - $Gt_PphRetensi;
                        $KasbonRetensi = 0 - ($Gt_AllKasbon + $Gt_CnRetensi);
                        $TotalPayOut_ganjil = $DppRetensi + $PphRetensi + $KasbonRetensi +  $PpnRetensi;

                        $TotalPayOut = ceil($TotalPayOut_ganjil);
                        $BiayaLain =  $TotalPayOut -  $TotalPayOut_ganjil;


                        $PembayranKuitansi = $DppRetensi + $KasbonRetensi;

                        ?>

                        <tr>
                            <td>1</td>
                            <td>RETENSION</td>
                            <td><?php echo $IdOpnameUpahHd; ?></td>
                            <td class="text-right"><?php echo number_format($DppRetensi, 2, ',', '.'); ?></td>
                            <td class="text-right"><?php echo number_format($PpnRetensi, 2, ',', '.'); ?></td>
                            <td class="text-right"><?php echo number_format($PphRetensi, 2, ',', '.'); ?></td>
                            <td class="text-right"><?php echo number_format($KasbonRetensi, 2, ',', '.'); ?></td>
                            <td class="text-right"><?php echo number_format($TotalPayOut_ganjil, 2, ',', '.'); ?></td>
                        </tr>

                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="7">
                                Misc <br>
                                TOTAL RETENSI YANG DIBAYARKAN
                            </th>
                            <th class="text-right">
                                <?php echo number_format($BiayaLain, 2, ',', '.'); ?><br>
                                <?php echo number_format($TotalPayOut, 2, ',', '.'); ?>
                            </th>
                        </tr>
                    </tfoot>

                </table>
            </div>

        </section>
    </div>
</body>

</html>