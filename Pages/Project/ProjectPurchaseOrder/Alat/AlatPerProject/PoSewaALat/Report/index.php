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
$IdSpkSewaHd = $_GET['detail_1'];
$IdProjectDefault  = $_GET['detail_2'];
$TypeTransaksiAlat  = $_GET['detail_3'];


//mengambil data
$q3 = mysqli_query($koneksi, "SELECT
                                        tr_spk_finalsewaalat_hd.TglSpKSewaHd,
                                        tr_spk_finalsewaalat_hd.IdMsAlat,
                                        tr_spk_finalsewaalat_hd.AwalSewa,
                                        tr_spk_finalsewaalat_hd.AkhirSewa,
                                        tr_spk_finalsewaalat_hd.KetSpkSewaHd,
                                        tr_spk_finalsewaalat_hd.IdSupplier,
                                        tr_spk_finalsewaalat_hd.TotalDpp as TotalDppHeader,
                                        tr_spk_finalsewaalat_hd.TotalPpn,
                                        tr_spk_finalsewaalat_hd.TotalPph,
                                        tr_spk_finalsewaalat_hd.ApproveBy,
                                        tr_project.NmProject,
                                        tr_project.AlmtProject,
                                        ms_supplier.NmSupplier,
                                        ms_supplier.AlmtSupplier,
                                        ms_supplier.Pic,
                                        ms_supplier.PicContact,
                                        tr_spk_finalsewaalat_hd.GrandTotal,
                                        tr_spk_finalsewaalat_hd.TotalDppLain,
                                        tr_spk_finalsewaalat_hd.IdPaymentTerm,
                                        tr_spk_finalsewaalat_hd.KetPayTerm
                                    FROM
                                        tr_spk_finalsewaalat_hd,
                                        tr_project,
                                        ms_supplier
                                    WHERE
                                        tr_spk_finalsewaalat_hd.IdSpkSewaHd = '$IdSpkSewaHd' AND
                                        tr_spk_finalsewaalat_hd.IdProject = '$IdProjectDefault' AND
                                        tr_spk_finalsewaalat_hd.StatusSpkSewaHd not in ('a','b') AND
                                        tr_spk_finalsewaalat_hd.IdProject = tr_project.IdProject AND
                                        tr_spk_finalsewaalat_hd.IdSupplier = ms_supplier.IdSupplier
                                    ");
$data_q3 = mysqli_fetch_array($q3);
$TglSpKSewaHd = $data_q3['TglSpKSewaHd'];
$IdMsAlat = $data_q3['IdMsAlat'];
$AwalSewa = $data_q3['AwalSewa'];
$AkhirSewa = $data_q3['AkhirSewa'];
$KetSpkSewaHd = $data_q3['KetSpkSewaHd'];
$IdSupplier = $data_q3['IdSupplier'];
$TotalPpn = $data_q3['TotalPpn'];
$TotalDppHeader = $data_q3['TotalDppHeader'];
$TotalPph = $data_q3['TotalPph'];

$GrandTotal = $data_q3['GrandTotal'];



$NmMsAlat = $data_q3['NmMsAlat'];
$NmProject = $data_q3['NmProject'];
$AlmtProject = $data_q3['AlmtProject'];

$NmSupplier = $data_q3['NmSupplier'];
$AlmtSupplier = $data_q3['AlmtSupplier'];

$Pic = $data_q3['Pic'];
$PicContact = $data_q3['PicContact'];

$TotalDppLain = $data_q3['TotalDppLain'];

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

    $KetPayTerm  = $data_q3['KetPayTerm'];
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
    <title>SPK | <?php echo $IdSpkSewaHd; ?></title>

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
                                    <h3 class="text-bold">SURAT PERINTAH KERJA</h3>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3">

                                </div>
                                <div class="col-3 text-muted">
                                    Document No :
                                </div>
                                <div class="col-6 text-right">
                                    <?php echo $IdSpkSewaHd; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3">

                                </div>
                                <div class="col-3 text-muted">
                                    Document Date :
                                </div>
                                <div class="col-6 text-right">
                                    <?php echo datetoindo($TglSpKSewaHd); ?>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-3">

                                </div>
                                <div class="col-3 text-muted">
                                    Alat :
                                </div>
                                <div class="col-6 text-right">
                                    <?php echo $IdMsAlat . ' - ' . $NmMsAlat; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3">

                                </div>
                                <div class="col-3 text-muted">
                                    Status :
                                </div>
                                <div class="col-6 text-right">
                                    Sewa
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3">

                                </div>
                                <div class="col-3 text-muted">
                                    Periode :
                                </div>
                                <div class="col-6 text-right">
                                    <?php echo datetoindo($AwalSewa) . ' - ' . datetoindo($AkhirSewa); ?>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-3">

                                </div>
                                <div class="col-3 text-muted">
                                    Payment Term :
                                </div>
                                <div class="col-6 text-right">
                                    <?php echo $NmPaymentTerm; ?>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-3">

                                </div>
                                <div class="col-3 text-muted">
                                    Payment Desc :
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

                                    $q1 = mysqli_query($koneksi, "SELECT
                                                                        tr_spk_finalsewaalat_dt.NmAlatSewaDt,
                                                                        tr_spk_finalsewaalat_dt.QtySewaDt,
                                                                        tr_spk_finalsewaalat_dt.UraianSewaDt,
                                                                        tr_spk_finalsewaalat_dt.DppSatuan,
                                                                        tr_spk_finalsewaalat_dt.DppSatuan,
                                                                        tr_spk_finalsewaalat_dt.IdPpn,
                                                                        tr_spk_finalsewaalat_dt.IdPph,
                                                                        tr_spk_finalsewaalat_dt.IdSpkSewaDt,
                                                                        ms_item_satuan.NmMsItemSat,
                                                                        tr_spk_finalsewaalat_dt.NetAmountDt,
                                                                        tr_spk_finalsewaalat_dt.TotalDpp,
                                                                        tr_spk_finalsewaalat_dt.UrutanDt
                                                                    FROM
                                                                        tr_spk_finalsewaalat_dt,
                                                                        ms_item_satuan
                                                                    WHERE
                                                                        tr_spk_finalsewaalat_dt.IdSpkSewaHd = '" . $IdSpkSewaHd . "' AND
                                                                        tr_spk_finalsewaalat_dt.IdMsItemSat  = ms_item_satuan.IdMsItemSat 
                                                                    ORDER BY
                                                                        tr_spk_finalsewaalat_dt.UrutanDt
                                                                ");

                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $NmAlatSewaDt = $data_q1['NmAlatSewaDt'];
                                        $UraianSewaDt  = $data_q1['UraianSewaDt'];
                                        $QtySewaDt  = $data_q1['QtySewaDt'];
                                        $DppSatuan = $data_q1['DppSatuan'];
                                        $IdSpkSewaDt = $data_q1['IdSpkSewaDt'];
                                        $NmMsItemSat = $data_q1['NmMsItemSat'];
                                        $TotalDpp = $data_q1['TotalDpp'];
                                        $UrutanDt  = $data_q1['UrutanDt'];


                                        //ppn
                                        $IdPpn = $data_q1['IdPpn'];
                                        $qPpn = mysqli_query($koneksi, "SELECT
                                                                            KetTax AS KetPpn,
                                                                            NilaiTax AS PersenPpn
                                                                        FROM
                                                                            ms_tax
                                                                        WHERE
                                                                            ms_tax.IdTax = '" . $IdPpn . "'
                                                                        ");

                                        $data_qPpn = mysqli_fetch_array($qPpn);
                                        $KetPpn = $data_qPpn['KetPpn'];
                                        $PersenPpn = $data_qPpn['PersenPpn'];

                                        if ($PersenPpn == 0) {
                                            $KetPpn = 'NO PPN';
                                        }
                                        $NilaiPpn = ($PersenPpn * $TotalDpp) / 100;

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

                                        if ($PersenPph == 0) {
                                            $KetPph = 'NO PPH';
                                        }

                                        $NilaiPph = ($PersenPph * $TotalDpp) / 100;

                                        $NetAmount  = $data_q1['NetAmountDt'];




                                    ?>
                                        <tr>
                                            <td><?php echo $UrutanDt; ?></td>
                                            <td>
                                                ID # <?php echo $IdSpkSewaDt; ?><br>
                                                <?php echo ucwords($NmAlatSewaDt); ?><br>
                                                <quote class="text-muted"><?php echo ucwords($UraianSewaDt); ?></quote>
                                            </td>
                                            <td class="text-right">
                                                <?php echo number_format($QtySewaDt, 2, ',', '.'); ?><br>
                                                <quote class="text-muted"><?php echo $NmMsItemSat; ?></quote>
                                            </td>
                                            <td class="text-right">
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
                                                        Subtotal (DPP)
                                                    </div>
                                                    <div class="col-sm">
                                                        <?php echo number_format($TotalDpp, 2, ',', '.'); ?>
                                                    </div>
                                                </div>
                                                <div class="row text-success">
                                                    <div class="col-sm">
                                                        <?php echo $KetPpn; ?>
                                                    </div>
                                                    <div class="col-sm">
                                                        <?php echo number_format($NilaiPpn, 2, ',', '.'); ?>
                                                    </div>
                                                </div>
                                                <div class="row text-danger">
                                                    <div class="col-sm">
                                                        <?php echo $KetPph; ?>
                                                    </div>
                                                    <div class="col-sm">
                                                        <?php echo number_format($NilaiPph, 2, ',', '.'); ?>
                                                    </div>
                                                </div>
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


                    <div class="row">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-12">
                                    <h6 class="text-bold">Comments or Special Instructions</h6>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <?php echo $KetSpkSewaHd; ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="table-responsive">
                                <table class="table">
                                    <tr>
                                        <td style="width:50%">DPP Full</td>
                                        <td class='text-right'><?php echo number_format($TotalDppHeader, 2, ',', '.'); ?></td>
                                    </tr>
                                    <tr>
                                        <td style="width:50%">DPP Atas PPN</td>
                                        <td class='text-right'><?php echo number_format($TotalDppLain, 2, ',', '.'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><?php echo $KetPpn; ?></td>
                                        <td class='text-right'><?php echo number_format($TotalPpn, 2, ',', '.'); ?></td>
                                    </tr>
                                    <tr>
                                        <td><?php echo $KetPph; ?></td>
                                        <td class='text-right'><?php echo number_format($TotalPph, 2, ',', '.'); ?></td>
                                    </tr>
                                    <tr class="text-bold">
                                        <td>Grand Total</td>
                                        <td class='text-right'><?php echo number_format($GrandTotal, 2, ',', '.'); ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm text-left">
                            <div class="row">
                                <div class="col-sm">
                                    Pemberi Tugas,
                                    <br>
                                    <br>
                                    <br>
                                    <img src="../../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignFile; ?>" width="100px">
                                    <br>
                                    <b><?php echo $NamaYangApprove; ?></b>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm text-left">
                            <div class="row">
                                <div class="col-sm">
                                    Penerima Tugas,
                                    <br>
                                    <br>
                                    <br>
                                    <br>
                                    <br>
                                    <b><?php echo $NmSupplier; ?></b>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm text-right">

                            <img src="../../../../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $IdSpkSewaHd; ?>"><br>
                            Print @ <?php echo date('l, d-m-Y  H:i:s'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- term and cond -->
        <section class="invoice">
            <div class="row">
                <div class="col-12">
                    <b><u>Syarat dan Ketentuan Untuk Surat Perintah Kerja No <?php echo $IdSpkSewaHd; ?> : </u></b>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-12">
                    <?php
                    $no = 1;
                    $q9 = mysqli_query($koneksi, "SELECT
                                                                            ms_term_condition_dt.NmTermCondDt
                                                                        FROM
                                                                            ms_term_condition_dt,
                                                                            tr_spk_alat_tc
                                                                        WHERE
                                                                            ms_term_condition_dt.IdTermCondDt  = tr_spk_alat_tc.IdTermCondDt AND
                                                                            tr_spk_alat_tc.IdSpkAlatHd = '" . $IdSpkSewaHd . "'
                                            
                                                                        ");
                    while ($data_q9 = mysqli_fetch_array($q9)) {
                        $NmTermCondDt = $data_q9['NmTermCondDt'];
                    ?>
                        <div class="row">
                            <div class="col-sm-1">
                                <?php echo $no; ?>
                            </div>
                            <div class="col-sm">
                                <?php echo $NmTermCondDt; ?>
                            </div>

                        </div>
                    <?php
                        $no++;
                    }
                    ?>

                </div>
            </div>
        </section>
    </div>
</body>

</html>