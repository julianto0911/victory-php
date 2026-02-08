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
$ValidasiApprove = $_SESSION['ValidasiApprove'];
$IdProjectAccess = $_SESSION['IdProjectAccess'];

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/Terbilang.php');


date_default_timezone_set('Asia/Jakarta');


$var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
$var2 = substr(($_SERVER['REQUEST_URI']), 35);
$var5 = $var4 . $var2;
$IdDraftHd = $_GET['detail_1'];
$Tipe = $_GET['detail_2'];

$q1 = mysqli_query($koneksi, "SELECT
                                        tr_material_sales_hd.IdCustomer,
                                        tr_material_sales_hd.StatusSalesHd,
                                        tr_material_sales_hd.InvoiceNote,
                                        tr_material_sales_hd.InvDate,
                                        tr_material_sales_hd.InvDueDate,
                                        tr_material_sales_hd.IdSalesHd,
                                        tr_material_sales_hd.NilaiPpn,
                                        tr_material_sales_hd.NilaiPph,
                                        ms_customer.NmCustomer,
                                        ms_customer.AlmtCust,
                                        ms_customer.TelpCust,
                                        ms_customer.EmailCust,
                                        ms_customer.Npwp,
                                        ms_customer.Gelar,
                                        tax_ppn.KetTax AS KetPpn,
                                        tax_pph.KetTax AS KetPph,
                                        tr_material_sales_hd.TotalDpp,
                                        tr_material_sales_hd.DppLain,
                                        tr_material_sales_hd.misc,
                                        tr_material_sales_hd.TotalInv
                                    FROM
                                        tr_material_sales_hd
                                        JOIN ms_customer ON tr_material_sales_hd.IdCustomer = ms_customer.IdCustomer
                                        LEFT JOIN ms_tax AS tax_ppn ON tr_material_sales_hd.IdPpn = tax_ppn.IdTax
                                        LEFT JOIN ms_tax AS tax_pph ON tr_material_sales_hd.IdPph = tax_pph.IdTax
                                    WHERE
                                        tr_material_sales_hd.IdDraftHd = '$IdDraftHd'
                                ");
$data_q1 = mysqli_fetch_assoc($q1);
$IdCustomer = $data_q1['IdCustomer'];
$StatusSalesHd = $data_q1['StatusSalesHd'];
$InvoiceNote = $data_q1['InvoiceNote'];
$IdSalesHd = $data_q1['IdSalesHd'] ?? null;

$InvDate = $data_q1['InvDate'];
$InvDueDate = $data_q1['InvDueDate'];

$NmCustomer = $data_q1['NmCustomer'];
$AlmtCust = $data_q1['AlmtCust'];
$TelpCust = $data_q1['TelpCust'];
$EmailCust = $data_q1['EmailCust'];
$Npwp = $data_q1['Npwp'];
$Gelar = $data_q1['Gelar'];

$TotalDpp = $data_q1['TotalDpp'];
$DppLain = $data_q1['DppLain'];
$misc = $data_q1['misc'];
$TotalInv = $data_q1['TotalInv'];

$NilaiPph = $data_q1['NilaiPph'] ?? null;
$KetPph = $data_q1['KetPph'];

//faktur pajak
$NilaiPpn = $data_q1['NilaiPpn'] ?? null;
$KetPpn = $data_q1['KetPpn'];
if ($NilaiPpn > 0) {
    $q2 = mysqli_query($koneksi, "SELECT
                                        NoFaktur As NoFp
                                    FROM
                                        tr_tax_hd
                                    WHERE
                                        NoDoc = '$IdSalesHd' AND
                                        StatusTaxHd in ('b','c') AND
                                        Amount = '$NilaiPpn'
                                ");
    $data_q2 = mysqli_fetch_assoc($q2);
    $NoFp = $data_q2['NoFp'];
}

$ProNo = 'DRAFT/IVM/' . $IdDraftHd;

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Material Inv</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
    <script src="../../../../../../../../JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>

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
            <!-- header -->
            <div class="row">
                <div class="col-4">
                    <img src="../../../../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="100%">
                </div>
                <div class="col-8">
                    <div class="row">
                        <div class="col-12 text-right">
                            <?php
                            if ($Tipe == 'Pro') {
                                echo '<h3 class="text-bold">PROFORMA INVOICE</h3>';
                            } else if ($Tipe == 'Inv') {
                                echo '<h3 class="text-bold">COMMERCIAL INVOICE</h3>';
                            }
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3"></div>
                        <div class="col-3 text-muted">No</div>
                        <div class="col-6 text-right">
                            <?php
                            if ($Tipe == 'Pro') {
                                echo $ProNo;
                            } else  if ($Tipe == 'Inv') {
                                echo $IdSalesHd;
                            }
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3"></div>
                        <div class="col-3 text-muted">Invoice Date</div>
                        <div class="col-6 text-right"><?php echo datetoindo($InvDate); ?></div>
                    </div>
                    <div class="row">
                        <div class="col-3"></div>
                        <div class="col-3 text-muted">Due Date</div>
                        <div class="col-6 text-right"><?php echo datetoindo($InvDueDate); ?></div>
                    </div>

                    <?php
                    if ($Tipe == 'Inv') {
                        if ($NilaiPpn > 0) {
                            echo '
                                    <div class="row">
                                        <div class="col-3"></div>
                                        <div class="col-3 text-muted">Faktur Pajak</div>
                                        <div class="col-6 text-right">' . $NoFp . '</div>
                                    </div>
                                ';
                        }
                    }
                    ?>
                </div>
            </div>

            <br>

            <!-- company information -->
            <div class="row invoice-info">
                <div class="col-sm invoice-col">
                    From
                    <address>
                        <strong>PT VICTORY UTAMA KARYA</strong><br>
                        Jl Prof Dr Latumeten No 33. Seasons City Unit SH/A No. 19 - 20. <br>
                        Jakarta Barat, 11320<br>
                        Phone: (021) 296-18073<br>
                        Email: office@victoryutamakarya.com<br>
                        NPWP : 070.263.671.3-033.000
                    </address>
                </div>

                <div class="col-sm invoice-col">
                    To
                    <address>
                        <strong><?php echo strtoupper($NmCustomer) . $Gelar; ?></strong><br>
                        <?php echo $AlmtCust; ?><br>
                        Phone: <?php echo $TelpCust; ?><br>
                        Email: <?php echo $EmailCust; ?><br>
                        NPWP : <?php echo $Npwp; ?>
                    </address>
                </div>
            </div>

            <!-- detail -->
            <div class="row">
                <div class="col-sm">
                    <table class="table table-sm" style="width: 100%;">
                        <thead>
                            <tr style="background-color: #08204d;" class="text-white">
                                <th>No</th>
                                <th>Item Code</th>
                                <th>Description</th>
                                <th>Unit</th>
                                <th class="text-right">Qty</th>
                                <th class="text-right">Unit Price</th>
                                <th class="text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $No = 1;
                            $q2 = mysqli_query($koneksi, "SELECT
                                                            tr_material_sales_dt.IdBarang,
                                                            ms_inventory_barang.NmBarang,
                                                            ms_inventory_merek.NmMsMerek,
                                                            ms_item_satuan.NmMsItemSat,
                                                            tr_material_sales_dt.QtyOrder,
                                                            tr_material_sales_dt.UnitPrice,
                                                            tr_material_sales_dt.Subtotal
                                                        FROM
                                                            tr_material_sales_dt
                                                            JOIN ms_inventory_barang ON tr_material_sales_dt.IdBarang = ms_inventory_barang.IdBarang
                                                            JOIN ms_inventory_merek ON ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek
                                                            JOIN ms_item_satuan ON ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                                        WHERE
                                                            tr_material_sales_dt.IdDraftHd = '$IdDraftHd' 
                                                        ");
                            while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                $IdBarang = $data_q2['IdBarang'];
                                $NmBarang  = $data_q2['NmBarang'];
                                $NmMsMerek = $data_q2['NmMsMerek'];
                                $NmMsItemSat = $data_q2['NmMsItemSat'];

                                $QtyOrder = $data_q2['QtyOrder'];
                                $UnitPrice = $data_q2['UnitPrice'];
                                $Subtotal = $data_q2['Subtotal'];

                            ?>
                                <tr>
                                    <td><?php echo $No; ?></td>
                                    <td><?php echo $IdBarang; ?></td>
                                    <td><?php echo $NmMsMerek . ' - ' . $NmBarang; ?></td>
                                    <td><?php echo $NmMsItemSat; ?></td>
                                    <td class="text-right"><?php echo number_format($QtyOrder, 2, ',', '.'); ?></td>
                                    <td class="text-right"><?php echo number_format($UnitPrice, 2, ',', '.'); ?></td>
                                    <td class="text-right"><?php echo number_format($Subtotal, 2, ',', '.'); ?></td>
                                </tr>
                            <?php
                                $No++;
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2" class="">

                                </td>
                                <td colspan="4" class="text-right">
                                    Untaxed Amount <br>
                                    Dpp Nilai Lain <br>
                                    <?php echo $KetPpn; ?> <br>
                                    <?php echo $KetPph; ?> <br>
                                    Misc<br>
                                    <b>Total Amount IDR</b>

                                </td>
                                <td class="text-right">
                                    <?php echo number_format($TotalDpp, 2, ',', '.'); ?><br>
                                    <?php echo number_format($DppLain, 2, ',', '.'); ?><br>
                                    <?php echo number_format($NilaiPpn, 2, ',', '.'); ?><br>
                                    <?php echo number_format($NilaiPph, 2, ',', '.'); ?><br>
                                    <?php echo number_format($misc, 2, ',', '.'); ?><br>
                                    <b><?php echo number_format($TotalInv, 2, ',', '.'); ?></b><br>

                                </td>
                            </tr>
                            <tr>
                                <td class="text-center" colspan="7">
                                    <i><?php echo ucwords(Terbilang($TotalInv)) . ' Rupiah'; ?></i><br>
                                    <i><?php echo ucwords(Terbilang_en($TotalInv)) . ' Rupiah'; ?></i><br>
                                    <i><?php echo Terbilang_han($TotalInv) . ' 卢比整'; ?></i>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center" colspan="7"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="row">
                <div class="col-sm">
                    <?php
                    if ($Tipe == 'Inv') {
                        echo '<img src="../../../../../../../../Library/Barcode/barcode.php?s=qrl&d=' . $IdSalesHd . '">';
                    } else if ($Tipe == 'Pro') {
                        echo '<img src="../../../../../../../../Library/Barcode/barcode.php?s=qrl&d=' . $ProNo . '">';
                    }
                    ?>
                </div>
                <div class="col-sm">
                    <div class="row text-center">
                        <div class="col-sm">
                            Jakarta, <?php echo datetoindo($InvDate); ?>
                            <br><br><br><br><br><br>

                            <b> Darma Wijaya Johan </b><br>
                            Director
                        </div>
                    </div>
                </div>
            </div>

        </section>
    </div>
</body>

</html>