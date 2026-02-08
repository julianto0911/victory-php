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
include('../../../../../../../Function/CompressImage.php');
include('../../../../../../../Function/Terbilang.php');

//memotong request url depan
$var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
$var2 = substr(($_SERVER['REQUEST_URI']), 35);
$var5 = $var4 . $var2;

$IdAlatReturHd = $_GET['detail_1'];

$q1 = mysqli_query($koneksi, "SELECT
                                    tr_alatretur_payment.TglReturPaymant,
                                    tr_alat_retur_hd.IdSupplier,
                                    ms_supplier.NmSupplier,
                                    ms_supplier.AlmtSupplier,
                                    ms_supplier.OfficeTelp,
                                    ms_supplier.Pic,
                                    ms_supplier.PicContact,
                                    tr_project.NmProject,
                                    tr_alat_retur_hd.IdProject,
                                    tr_project.AlmtProject,
                                    tr_alatretur_payment.IdSpkHd,
                                    tr_alat_retur_hd.DppReturHd,
                                    tr_alat_retur_hd.PpnReturHd,
                                    tr_alat_retur_hd.GrandTotalRetur,
                                    tr_alatretur_payment.ApproveBy,
                                    tr_alatretur_payment.TotalDpp,
                                    tr_alatretur_payment.TotalPpn,
                                    tr_alatretur_payment.TotalPph,
                                    tr_alatretur_payment.TotalRetur,
                                    tr_alatretur_payment.InvReturNo
                                FROM
                                    tr_alatretur_payment
                                    JOIN tr_alat_retur_hd ON tr_alatretur_payment.IdSpkReturHd = tr_alat_retur_hd.IdAlatReturHd
                                    JOIN ms_supplier ON tr_alat_retur_hd.IdSupplier = ms_supplier.IdSupplier 
                                    JOIN tr_project ON tr_alat_retur_hd.IdProject = tr_project.IdProject
                                WHERE
                                    tr_alatretur_payment.IdSpkReturHd = '$IdAlatReturHd'

                            ");
$data_q1 = mysqli_fetch_assoc($q1);
$TglReturPaymant = $data_q1['TglReturPaymant'];
$IdSupplier = $data_q1['IdSupplier'];
$NmSupplier = $data_q1['NmSupplier'];
$AlmtSupplier = $data_q1['AlmtSupplier'];
$OfficeTelp = $data_q1['OfficeTelp'];
$Pic = $data_q1['Pic'];
$PicContact = $data_q1['PicContact'];

$IdProject = $data_q1['IdProject'];
$NmProject = $data_q1['NmProject'];
$AlmtProject = $data_q1['AlmtProject'];


$IdSpkHd = $data_q1['IdSpkHd'];
$TipeSpk = substr($IdSpkHd, 4, 3);

$DppReturHd = $data_q1['DppReturHd'];
$PpnReturHd = $data_q1['PpnReturHd'];
$PpnReturHd = $data_q1['PpnReturHd'];
$GrandTotalRetur = $data_q1['GrandTotalRetur'];

//payment
$TotalDpp = $data_q1['TotalDpp'];
$TotalPpn = $data_q1['TotalPpn'];
$TotalPph = $data_q1['TotalPph'];
$TotalRetur = $data_q1['TotalRetur'];
$InvReturNo = $data_q1['InvReturNo'];

$ApproveBy = $data_q1['ApproveBy'];
$q7 = mysqli_query($koneksi, "SELECT
                                    UserName AS NamaYangApprove,
                                    SignFile
                                FROM
                                    ms_user
                                WHERE
                                    UserId = '" . $ApproveBy . "' 
                            ");
$data_q7 = mysqli_fetch_array($q7);
$NamaYangApprove = $data_q7['NamaYangApprove'];
$SignFile = $data_q7['SignFile'];



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Report | <?php echo $IdAlatReturHd; ?></title>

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
                    <img src="../../../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="100%">
                </div>

                <div class="col-8">
                    <div class="row">
                        <div class="col-12 text-right">
                            <h1 class="display-4 text-bold">Credit Memo</h1>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-6">

                        </div>
                        <div class="col-3 text-muted">
                            Document No :
                        </div>
                        <div class="col-3 text-right">
                            <?php echo $IdAlatReturHd; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">

                        </div>
                        <div class="col-3 text-muted">
                            Date :
                        </div>
                        <div class="col-3 text-right">
                            <?php echo datetoindo($TglReturPaymant); ?>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-6">

                        </div>
                        <div class="col-3 text-muted">
                            SPK No :
                        </div>
                        <div class="col-3 text-right">
                            <?php echo $IdSpkHd; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">

                        </div>
                        <div class="col-3 text-muted">
                            Invoice No :
                        </div>
                        <div class="col-3 text-right">
                            <?php echo $InvReturNo; ?>
                        </div>
                    </div>
                </div>
            </div>

            <br><br>

            <div class="row invoice-info">
                <div class="col-sm-4 invoice-col">
                    From
                    <address>
                        <strong>PT VICTORY UTAMA KARYA</strong><br>
                        Jl Prof Dr Latumeten No 33. Seasons City Unit SH/A No. 19 - 20. Jakarta Barat, 11320<br>
                        Phone: (021) 296-18073<br>
                        Email: office@victoryutamakarya.com
                    </address>
                </div>

                <div class="col-sm-4 invoice-col">
                    To
                    <address>
                        <strong><?php echo $IdSupplier . ' - ' . $NmSupplier; ?></strong><br>
                        <?php echo $AlmtSupplier; ?><br>
                        Phone: <?php echo $OfficeTelp; ?><br>
                        Pic: <?php echo $Pic . ' ( ' . $PicContact . ' )'; ?>
                    </address>
                </div>

                <div class="col-sm-4 invoice-col">
                    Project
                    <address>
                        <strong><?php echo $NmProject; ?></strong><br>
                        <?php echo $AlmtProject; ?>
                    </address>
                </div>
            </div>

            <div class="row">
                <div class="col-12 table-responsive">
                    <table class="table">
                        <thead>
                            <tr style="background-color: #08204d;" class="text-white">
                                <th>No</th>
                                <th>Description</th>
                                <th>Unit</th>
                                <th class='text-right'>Qty</th>
                                <th class='text-right'>Unit Price</th>
                                <th class='text-right col-2'>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $No = 1;
                            $q2 = mysqli_query($koneksi, "SELECT
                                                                tr_alat_retur_dt.IdSpkDt,
                                                                tr_alat_retur_dt.QtyRetur,
                                                                tr_alat_retur_dt.DppRetur,
                                                                tr_alat_retur_dt.SubtotalDpp
                                                            FROM
                                                                tr_alat_retur_dt
                                                            WHERE
                                                                tr_alat_retur_dt.IdAlatReturHd = '$IdAlatReturHd'
                                                        ");
                            while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                $IdSpkDt = $data_q2['IdSpkDt'];
                                $QtyRetur  = $data_q2['IdSpkDt'];
                                $DppRetur = $data_q2['DppRetur'];
                                $SubtotalDpp = $data_q2['SubtotalDpp'];

                                if ($TipeSpk == 'SBA') {
                                    $q3 = mysqli_query($koneksi, "SELECT
                                                                    tr_spk_alatbeli_dt.NmAsset AS NmBarang,
                                                                    tr_spk_alatbeli_dt.UraianAlatDt AS UraianBarang,
                                                                    ms_item_satuan.NmMsItemSat
                                                                from
                                                                    tr_spk_alatbeli_dt
                                                                    JOIN ms_item_satuan ON tr_spk_alatbeli_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                                                WHERE
                                                                    IdAlatBeliDt = '$IdSpkDt'
                                                                ");
                                } else if ($TipeSpk == 'SSA') {
                                    $q3 = mysqli_query($koneksi, "SELECT
                                                                    tr_spk_finalsewaalat_dt.NmAlatSewaDt AS NmBarang,
                                                                    tr_spk_finalsewaalat_dt.UraianSewaDt AS UraianBarang,
                                                                    ms_item_satuan.NmMsItemSat
                                                                from
                                                                    tr_spk_finalsewaalat_dt
                                                                    JOIN ms_item_satuan ON tr_spk_finalsewaalat_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                                                WHERE
                                                                    IdSpkSewaDt = '$IdSpkDt'
                                                                ");
                                } else if ($TipeSpk == 'SMA') {
                                    $q3 = mysqli_query($koneksi, "SELECT
                                                                    tr_spk_maintainalat_dt.UraianMainAlatDt AS UraianBarang,
                                                                    ms_item_satuan.NmMsItemSat
                                                                from
                                                                    tr_spk_maintainalat_dt
                                                                    JOIN ms_item_satuan ON tr_spk_maintainalat_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                                                WHERE
                                                                    tr_spk_maintainalat_dt.IdMainAlatDt  = '$IdSpkDt'
                                                                ");
                                }




                                $data_q3 = mysqli_fetch_assoc($q3);
                                $UraianBarang  = $data_q3['UraianBarang'];
                                $NmMsItemSat = $data_q3['NmMsItemSat'];


                                echo "
                                        <tr>
                                            <td>$No</td>
                                            <td>$UraianBarang</td>
                                            <td>$NmMsItemSat</td>
                                            <td class='text-right'>" . number_format($QtyRetur, 2, ',', '.') . "</td>
                                            <td class='text-right'>" . number_format($DppRetur, 2, ',', '.') . "</td>
                                            <td class='text-right'>" . number_format($SubtotalDpp, 2, ',', '.') . "</td>
                                        </tr>
                                    ";
                                $No++;
                            }

                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row">
                <div class="col-6"></div>
                <div class="col mr-1">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <tr>
                                <td style="width:50%">Subtotal</td>
                                <td class="text-right"><?php echo number_format($TotalDpp, 2, ',', '.'); ?></td>
                            </tr>
                            <tr>
                                <td>PPN</td>
                                <td class="text-right"><?php echo number_format($TotalPpn, 2, ',', '.'); ?></td>
                            </tr>
                            <tr>
                                <td>PPH</td>
                                <td class="text-right"><?php echo number_format($TotalPph, 2, ',', '.'); ?></td>
                            </tr>
                            <tr>
                                <td>Total</td>
                                <td class="text-right"><?php echo number_format($TotalRetur, 2, ',', '.'); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <br>

            <div class="row align-items-end">
                <div class="col-sm text-center">
                    <br>
                    <img src="../../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignFile; ?>" width="150px">
                    <br>
                    <b><?php echo ucwords($NamaYangApprove); ?></b><br><i>Finance Head</i>
                </div>
                <div class="col-sm text-right">
                    <img src="../../../../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $IdSpkHd; ?>">
                    <br>
                    Print @ <?php echo date('l, d-m-Y  H:i:s'); ?>
                </div>
            </div>
        </section>
    </div>
</body>

</html>