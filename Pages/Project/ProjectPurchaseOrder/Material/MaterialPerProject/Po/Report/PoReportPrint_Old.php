<?php session_start(); ?>
<style>
    .corner-ribbon {
        font-weight: bold;
        width: 200px;
        background: #e43;
        position: absolute;
        top: 25px;
        left: -50px;
        text-align: center;
        line-height: 100px;
        letter-spacing: 1px;
        color: #f0f0f0;
        transform: rotate(-45deg);
        -webkit-transform: rotate(-45deg);
    }


    /* Custom styles */

    .corner-ribbon.shadow {
        box-shadow: 0 0 3px rgba(0, 0, 0, .3);
    }


    /* Different positions */

    .corner-ribbon.top-left {
        top: -10px;
        left: -103px;
        transform: rotate(-45deg);
        -webkit-transform: rotate(-45deg);
        background-color: red;
        width: 256px;
        height: 75px;
    }

    .card {
        overflow: hidden;
    }
</style>
<?php
$UserId = $_SESSION['UserId'];
$UserName = $_SESSION['UserName'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$IdSysUserLoc = $_SESSION['IdSysUserLoc'];

$IdMenu = $_SESSION['IdMenu'];
$ValidasiAccess = $_SESSION['ValidasiAccess'];
$ValidasiInput = $_SESSION['ValidasiInput'];
$ValidasiPost = $_SESSION['ValidasiPost'];
$ValidasiApprove = $_SESSION['ValidasiApprove'];

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');

if (!in_array('10_y', $ValidasiAccess)) {
    session_destroy();
    echo ("<script>window.location = 'logout';</script>");
    exit();
} else {
    //memotong request url depan
    $var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
    //echo 'var4 = '.$var4.'<br>';

    //memotong REQUEST_URI belakang
    $var2 = substr(($_SERVER['REQUEST_URI']), 33);
    //echo 'var2 = '.$var2.'<br>';

    //menggabungkan url
    $var5 = $var4 . $var2;
    //echo 'var5 = '.$var5.'<br>';	

    //untuk mendecode url yang di enrypsi
    $IdProject = $_GET['detail_1'];
    $KdMsCoaProjectHd = $_GET['detail_2'];
    $IdPoHd = $_GET['detail_3'];

    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_project.NmProject,
                                        tr_project.AlmtProject,
                                        tr_po_hd_old.TglPoHd,
                                        tr_po_hd_old.CatatanPoHd,
                                        tr_po_hd_old.Ppn,
                                        tr_po_hd_old.GrandTotalPoHd,
                                        ms_supplier.NmSupplier,
                                        ms_supplier.AlmtSupplier,
                                        ms_supplier.OfficeTelp,
                                        ms_supplier.Pic,
                                        ms_supplier.PicContact,
                                        ms_payment_term.NmPaymentTerm,
                                        tr_po_hd_old.ApprovedBy,
                                        tr_po_hd_old.TotalDpp,
                                        tr_po_hd_old.NilaiPpn,
                                        tr_po_hd_old.NilaiPph,
                                        tr_po_hd_old.PphId,
                                        tr_po_hd_old.IdPaymentTerm,
                                        tr_po_hd_old.TermPaymentPersen,
                                        tr_po_hd_old.TermPaymentHari
                                    FROM
                                       tr_po_hd_old,
                                       tr_project,
                                       ms_supplier,
                                       ms_payment_term
                                    WHERE
                                        tr_po_hd_old.IdPoHd = '" . $IdPoHd . "' AND
                                        tr_po_hd_old.ShipTo =  tr_project.IdProject AND
                                        tr_po_hd_old.IdSupplier = ms_supplier.IdSupplier AND
                                        tr_po_hd_old.IdPaymentTerm = ms_payment_term.IdPaymentTerm
        
                                    ");
    $data_q1 = mysqli_fetch_array($q1);
    $TglPoHd = $data_q1['TglPoHd'];
    $NmSupplier = $data_q1['NmSupplier'];
    $AlmtSupplier = $data_q1['AlmtSupplier'];
    $OfficeTelp  = $data_q1['OfficeTelp'];
    $Pic  = $data_q1['Pic'];
    $PicContact  = $data_q1['PicContact'];
    $NmProject = $data_q1['NmProject'];
    $AlmtProject = $data_q1['AlmtProject'];
    $NmPaymentTerm = $data_q1['NmPaymentTerm'];
    $CatatanPoHd = $data_q1['CatatanPoHd'];
    $Ppn = $data_q1['Ppn'];
    $GrandTotalPoHd = $data_q1['GrandTotalPoHd'];

    $TotalDpp = $data_q1['TotalDpp'];
    $NilaiPpn = $data_q1['NilaiPpn'];
    $NilaiPph = $data_q1['NilaiPph'];

    $TotalItemOrder = $TotalDpp + $NilaiPpn - $NilaiPph;

    //term
    $IdPaymentTerm = $data_q1['IdPaymentTerm'];
    $TermPaymentPersen = $data_q1['TermPaymentPersen'];
    $TermPaymentHari = $data_q1['TermPaymentHari'];

    if ($IdPaymentTerm == 3) {
        //pembayaran dengan dp
        $KetPembayaran = 'Pembayaran uang muka Rp. ' . number_format(($GrandTotalPoHd * $TermPaymentPersen) / 100) . '.<br> Sisa dibayarkan ' . $TermPaymentHari . ' hari setelah jatuh tempo dan tukar faktur.';
    } else {
        $KetPembayaran = '';
    }


    //PPH
    $PphId = $data_q1['PphId'];


    if ($PphId == 0) {
        $PersenPph = 0;
        $NmTax = 'PPH';
        $KetPph = 'PPH';
    } else {
        $q8 = mysqli_query($koneksi, "SELECT
                                                    NilaiTax AS PersenPph,
                                                    NmTax AS NmPph,
                                                    KetTax AS KetPph
                                                FROM
                                                    ms_tax
                                                WHERE
                                                    IdTax = '" . $PphId . "'
                                                ");
        $data_q8 = mysqli_fetch_array($q8);
        $PersenPph = $data_q8['PersenPph'];
        $NmTax = $data_q8['NmPph'];
        $KetPph = $data_q8['KetPph'];
    }

    //approval sign
    $ApproveBy = $data_q1['ApprovedBy'];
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


    if ($Ppn != 0) {
        $q2 = mysqli_query($koneksi, "SELECT NilaiTax AS PersenPpn FROM ms_tax WHERE IdTax = " . $Ppn . " AND StatusTax = 'y'");
        $data_q2 = mysqli_fetch_array($q2);
        $PersenPpn = $data_q2['PersenPpn'];
    }

?>


    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>PO | <?php echo $IdPoHd; ?></title>

        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
        <link rel="stylesheet" href="../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
        <link rel="stylesheet" href="../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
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
        <!--
                <style>
                    .card-header {
                        background-color: #08204d;
                    }
                </style>
                -->
    </head>

    <body>
        <div class="wrapper">
            <!-- Invoice -->
            <section class="invoice">
                <div class="corner-ribbon top-left sticky shadow text-sm">Revised</div>
                <div class="row">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-4">
                                <img src="../../../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="100%">
                            </div>
                            <div class="col-8">
                                <div class="row">
                                    <div class="col-12 text-right">
                                        <h1 class="display-4 text-bold">Purchase order</h1>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-6">

                                    </div>
                                    <div class="col-3 text-muted">
                                        Purchase order no :
                                    </div>
                                    <div class="col-3 text-right">
                                        <?php echo $IdPoHd; ?>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-6">

                                    </div>
                                    <div class="col-3 text-muted">
                                        Order Date :
                                    </div>
                                    <div class="col-3 text-right">
                                        <?php echo datetoindo($TglPoHd); ?>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-6">

                                    </div>
                                    <div class="col-3 text-muted">
                                        Status :
                                    </div>
                                    <div class="col-3 text-right">
                                        Release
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
                                    <strong><?php echo $NmSupplier; ?></strong><br>
                                    <?php echo $AlmtSupplier; ?><br>
                                    Phone: <?php echo $OfficeTelp; ?><br>
                                    Pic: <?php echo $Pic . ' ( ' . $PicContact . ' )'; ?>
                                </address>
                            </div>

                            <div class="col-sm-4 invoice-col">
                                Ship to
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
                                            <th>Code</th>
                                            <th>Product</th>
                                            <th>Unit</th>
                                            <th class='text-right'>Qty</th>
                                            <th class='text-right'>Unit Price</th>
                                            <th class='text-right col-2'>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        $q2 = mysqli_query($koneksi, "SELECT
                                                                                    tr_po_dt_old.IdBarang,
                                                                                    ms_inventory_barang.NmBarang,
                                                                                    ms_item_satuan.NmMsItemSat,
                                                                                    tr_po_dt_old.QtyOrder,
                                                                                    tr_po_dt_old.HargaSatuan,
                                                                                    tr_po_dt_old.Subtotal
                                                                                FROM
                                                                                    tr_po_dt_old,
                                                                                    ms_inventory_barang,
                                                                                    ms_item_satuan
                                                                                WHERE
                                                                                    tr_po_dt_old.IdPoHd = '" . $IdPoHd . "' AND
                                                                                    tr_po_dt_old.IdBarang = ms_inventory_barang.IdBarang AND
                                                                                    ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat

                                                    
                                                                                ");
                                        while ($data_q2 = mysqli_fetch_array($q2)) {
                                            $IdBarang = $data_q2['IdBarang'];
                                            $NmBarang = $data_q2['NmBarang'];
                                            $NmMsItemSat = $data_q2['NmMsItemSat'];
                                            $QtyOrder = $data_q2['QtyOrder'];
                                            $HargaSatuan = $data_q2['HargaSatuan'];
                                            $Subtotal = $data_q2['Subtotal'];

                                        ?>
                                            <tr>
                                                <td><?php echo $no; ?></td>
                                                <td><?php echo $IdBarang; ?></td>
                                                <td><?php echo $NmBarang; ?></td>
                                                <td><?php echo $NmMsItemSat; ?></td>
                                                <td class='text-right'><?php echo number_format($QtyOrder, 2, ',', '.'); ?></td>
                                                <td class='text-right'><?php echo number_format($HargaSatuan, 2, ',', '.'); ?></td>
                                                <td class='text-right'><?php echo number_format($Subtotal, 2, ',', '.'); ?></td>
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
                                        $q3 = mysqli_query($koneksi, "SELECT
                                                                                            tr_po_cost_dt.JumlahKotor,
                                                                                            ms_tax.KetTax,
                                                                                            ms_general_cost.NmGeneralCost,
                                                                                            tr_po_cost_dt.KetCostDt,
                                                                                            tr_po_cost_dt.JumlahTax,
                                                                                            tr_po_cost_dt.JumlahBersih
                                                                                        FROM
                                                                                            tr_po_cost_dt,
                                                                                            ms_tax,
                                                                                            ms_general_cost
                                                                                        WHERE
                                                                                            tr_po_cost_dt.IdPoHd = '" . $IdPoHd . "' AND
                                                                                            tr_po_cost_dt.IdTax = ms_tax.IdTax AND
                                                                                            ms_general_cost.IdGeneralCost = tr_po_cost_dt.IdGeneralCost
                                                            
                                                                                        ");
                                        while ($data_q3 = mysqli_fetch_array($q3)) {
                                            $NmGeneralCost = $data_q3['NmGeneralCost'];
                                            $KetCostDt = $data_q3['KetCostDt'];
                                            $JumlahTax  = $data_q3['JumlahTax'];
                                            $JumlahBersih  = $data_q3['JumlahBersih'];
                                            $JumlahKotor  = $data_q3['JumlahKotor'];
                                            $KetTax = $data_q3['KetTax'];

                                            $Gt_Cost_Bersih = $Gt_Cost_Bersih + $JumlahBersih;

                                        ?>
                                            <tr>
                                                <td>
                                                    <?php echo $NmGeneralCost; ?><br>
                                                    <?php echo number_format($JumlahKotor, 0, ',', '.'); ?>
                                                </td>
                                                <td>
                                                    <?php echo $KetTax; ?><br>
                                                    <?php echo number_format($JumlahTax, 0, ',', '.'); ?>
                                                </td>
                                                <td class="text-right"><?php echo number_format($JumlahBersih, 2, ',', '.'); ?></td>
                                            </tr>

                                        <?php
                                        }

                                        ?>
                                        <tr class="">
                                            <td colspan="2">Total Cost</td>
                                            <td class="text-right"><?php echo number_format($Gt_Cost_Bersih, 2, ',', '.'); ?></td>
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
                                        <td class="">DPP</td>
                                        <td class="text-right"><?php echo number_format($TotalDpp, 2, ',', '.'); ?></td>
                                    </tr>
                                    <tr>
                                        <td class="">PPN</td>
                                        <td class="text-right"><?php echo number_format($NilaiPpn, 2, ',', '.'); ?></td>
                                    </tr>
                                    <tr>
                                        <td class=""><?php echo $KetPph; ?></td>
                                        <td class="text-right">(<?php echo number_format($NilaiPph, 2, ',', '.'); ?>)</td>
                                    </tr>
                                    <tr>
                                        <td class="">Total</td>
                                        <td class="text-right"><?php echo number_format($TotalItemOrder, 2, ',', '.'); ?></td>
                                    </tr>
                                    <tr>
                                        <td class="">Total Cost</td>
                                        <td class="text-right"><?php echo number_format($Gt_Cost_Bersih, 2, ',', '.'); ?></td>
                                    </tr>
                                    <tr>
                                        <td class="">Grand Total</td>
                                        <td class="text-right"><?php echo number_format($GrandTotalPoHd, 2, ',', '.'); ?></td>
                                    </tr>
                                </table>
                            </div>

                        </div>

                        <br>

                        <div class="row">
                            <div class="col-12">
                                <div class="col-sm">
                                    <h6 class="text-bold">Comments or Special Instructions</h6>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="col-sm">
                                    Payment Term : <?php echo $NmPaymentTerm; ?><br>
                                    <?php echo $KetPembayaran; ?>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="col-sm">
                                    Other :
                                    <?php echo $CatatanPoHd; ?>
                                </div>
                            </div>
                        </div>

















                        <br>
                        <div class="row align-items-end">
                            <div class="col-sm text-left">
                                <br>
                                <img src="../../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignFile; ?>" width="150px">
                                <br>
                                <b><?php echo ucwords($NamaYangApprove); ?></b><br><i></i>
                            </div>
                            <div class="col-sm text-right">
                                <img src="../../../../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $IdPoHd; ?>">
                                <br>
                                Print @ <br><?php echo date('l, d-m-Y  H:i:s'); ?>
                            </div>
                        </div>
                    </div>
                </div>

            </section>









            <!-- term and cond -->
            <section class="invoice">
                <div class="row">
                    <div class="col-12">
                        <b><u>Syarat dan Ketentuan Untuk Purchase Order No <?php echo $IdPoHd; ?> : </u></b>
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
                                                                    tr_spk_material_tc
                                                                WHERE
                                                                    ms_term_condition_dt.IdTermCondDt  = tr_spk_material_tc.IdTermCondDt AND
                                                                    tr_spk_material_tc.IdPoMaterialHd = '" . $IdPoHd . "'
                                    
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


        <!--
                <script>
                    window.addEventListener("load", window.print());
                </script>
                -->

    </body>

    </html>

<?php
}
?>
?>