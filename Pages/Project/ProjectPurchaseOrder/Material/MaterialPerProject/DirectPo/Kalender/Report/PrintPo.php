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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');

if (!in_array('109_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    //memotong request url depan
    $var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
    $var2 = substr(($_SERVER['REQUEST_URI']), 33);
    $var5 = $var4 . $var2;

    $IdProject = $_GET['detail_1'];
    $IdDirectPoHd = $_GET['detail_2'];

    //DATA DPO1
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_dpo_1.TglDpo1,
                                        tr_project.NmProject,
                                        tr_project.AlmtProject,
                                        tr_dpo_1.PostBy,
                                        tr_dpo_1.PostDate,
                                        tr_dpo_1.ApproveBy,
                                        tr_dpo_1.ApproveDate
                                    FROM
                                        tr_dpo_1,
                                        tr_project
                                    WHERE
                                        tr_dpo_1.IdDpo1 = '$IdDpo1' and
                                        tr_dpo_1.StatusDpo1 not in ('a','b') AND
                                        tr_dpo_1.IdProject = tr_project.IdProject
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $TglDpo1 = $data_q1['TglDpo1'];
    $NmProject = $data_q1['NmProject'];
    $AlmtProject = $data_q1['AlmtProject'];

    $NoPoHarian = 'DPL/' . $IdDpo1;

    $PostBy = $data_q1['PostBy'];
    $PostDate = $data_q1['PostDate'];
    $ApproveBy = $data_q1['ApproveBy'];
    $ApproveDate = $data_q1['ApproveDate'];

    //approval sign
    $q71 = mysqli_query($koneksi, "SELECT
                                    UserName AS NamaYangApprove,
                                    SignFile
                                FROM
                                    ms_user
                                WHERE
                                    UserId = '" . $ApproveBy . "' AND
                                    StatusUser = 'y'
                            ");
    $data_q71 = mysqli_fetch_array($q71);
    $NamaYangApprove = $data_q71['NamaYangApprove'];
    $SignFile = $data_q71['SignFile'];

    //approval sign
    $q72 = mysqli_query($koneksi, "SELECT
                                    UserName AS NamaYangPost,
                                    SignFile AS SignFilePost
                                FROM
                                    ms_user
                                WHERE
                                    UserId = '" . $PostBy . "' AND
                                    StatusUser = 'y'
                            ");
    $data_q72 = mysqli_fetch_array($q72);
    $NamaYangPost = $data_q72['NamaYangPost'];
    $SignFilePost = $data_q72['SignFilePost'];



    if (!in_array($IdProject, $IdProjectAccess)) {
        echo '<div class="error-content text-center">';
        echo '<br><br>';
        echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Project</h3>';
        echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    } else {
?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>PO # <?php echo $IdDpo1; ?></title>
            <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
            <link rel="stylesheet" href="../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
            <link rel="stylesheet" href="../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">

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
                        <div class="col-4">
                            <img src="../../../../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="100%">
                        </div>
                        <div class="col-8">
                            <div class="row">
                                <div class="col-12 text-right">
                                    <h1 class="display-4 text-bold">Purchase Order</h1>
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
                                    <?php echo $NoPoHarian; ?>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-6">

                                </div>
                                <div class="col-3 text-muted">
                                    Order Date :
                                </div>
                                <div class="col-3 text-right">
                                    <?php echo datetoindo($TglDpo1); ?>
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
                                <strong>a/n cash</strong><br>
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
                        <div class="col-sm-12">
                            <table class="table table-sm small" style="width: 100%;">
                                <thead>
                                    <tr style="background-color: #08204d;" class="text-white">
                                        <th>No</th>
                                        <th>Code</th>
                                        <th>Brand</th>
                                        <th>Product Description</th>
                                        <th>Unit</th>
                                        <th class='text-right'>Qty</th>
                                        <th class='text-right'>Unit Price</th>
                                        <th class='text-right'>Subtotal</th>
                                        <th class='text-right'>Ppn</th>
                                        <th class='text-right'>Pph</th>
                                        <th class='text-right'>Net Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;

                                    $Gt_SubtotalDpp = 0;
                                    $Gt_Ppn = 0;
                                    $Gt_Pph = 0;


                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                        tr_dpo_3.IdBarang,
                                                                        ms_inventory_barang.NmBarang,
                                                                        ms_inventory_merek.NmMsMerek,
                                                                        ms_item_satuan.NmMsItemSat,
                                                                        tr_dpo_3.Qty AS QtyOrder,
                                                                        tr_dpo_3.NilaiDpp AS HargaSatuan,
                                                                        tr_dpo_1.Total AS TotalAll,
                                                                        tr_dpo_3.SubtotalDpp,
                                                                        tr_dpo_3.NilaiPpn,
                                                                        tr_dpo_3.NilaiPph,
                                                                        tr_dpo_3.TotalKeluar AS NetAmount
                                                                    FROM
                                                                        tr_dpo_3,
                                                                        tr_dpo_2,
                                                                        tr_dpo_1,
                                                                        ms_inventory_barang,
                                                                        ms_inventory_merek,
                                                                        ms_item_satuan
                                                                    WHERE
                                                                        tr_dpo_1.IdDpo1 = tr_dpo_2.IdDpo1 AND
                                                                        tr_dpo_2.IdDpo2 = tr_dpo_3.IdDpo2 AND
                                                                        tr_dpo_1.StatusDpo1 not in ('a','b','c') AND
                                                                        tr_dpo_1.IdDpo1 = '$IdDpo1' AND
                                                                        tr_dpo_3.StatusDpo3 = 'a' AND
                                                                        tr_dpo_3.IdBarang = ms_inventory_barang.IdBarang AND
                                                                        ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek AND
                                                                        ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat


                                                                        
                                                                ");

                                    while ($data_q2 = mysqli_fetch_array($q2)) {
                                        $IdBarang = $data_q2['IdBarang'];
                                        $NmBarang = $data_q2['NmBarang'];
                                        $NmMsItemSat = $data_q2['NmMsItemSat'];
                                        $NmMsMerek = $data_q2['NmMsMerek'];

                                        $HargaSatuan = $data_q2['HargaSatuan'];
                                        $QtyOrder = $data_q2['QtyOrder'];
                                        $SubtotalDpp = $data_q2['SubtotalDpp'];
                                        $NilaiPpn  = $data_q2['NilaiPpn'];
                                        $NilaiPph  = $data_q2['NilaiPph'];
                                        $NetAmount  = $data_q2['NetAmount'];
                                        $TotalAll  = $data_q2['TotalAll'];


                                        $Gt_SubtotalDpp = $Gt_SubtotalDpp + $SubtotalDpp;
                                        $Gt_Ppn = $Gt_Ppn + $NilaiPpn;
                                        $Gt_Pph = $Gt_Pph + $NilaiPph;

                                        $TotalAll  = $data_q2['TotalAll'];


                                    ?>
                                        <tr>
                                            <td><?php echo $no; ?></td>
                                            <td><?php echo $IdBarang; ?></td>
                                            <td><?php echo $NmMsMerek; ?></td>
                                            <td><?php echo $NmBarang; ?></td>
                                            <td><?php echo $NmMsItemSat; ?></td>
                                            <td class='text-right'><?php echo number_format($QtyOrder, 2, ',', '.'); ?></td>
                                            <td class='text-right'><?php echo number_format($HargaSatuan, 2, ',', '.'); ?></td>
                                            <td class='text-right'><?php echo number_format($SubtotalDpp, 2, ',', '.'); ?></td>
                                            <td class='text-right'><?php echo number_format($NilaiPpn, 2, ',', '.'); ?></td>
                                            <td class='text-right'><?php echo number_format($NilaiPph, 2, ',', '.'); ?></td>
                                            <td class='text-right'><?php echo number_format($NetAmount, 2, ',', '.'); ?></td>
                                        </tr>
                                    <?php
                                        $no++;
                                    }
                                    ?>
                                </tbody>
                                <tfoot>
                                    <tr class="text-right text-bold">
                                        <td colspan="7" class="text-left">TOTAL</td>
                                        <td><?php echo number_format($Gt_SubtotalDpp, 2, ',', '.'); ?></td>
                                        <td><?php echo number_format($Gt_Ppn, 2, ',', '.'); ?></td>
                                        <td><?php echo number_format($Gt_Pph, 2, ',', '.'); ?></td>
                                        <td><?php echo number_format($TotalAll, 2, ',', '.'); ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="row align-items-end">
                        <div class="col-sm">
                            Approved By,
                            <br><br>
                            <img src="../../../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignFile; ?>" width="150px">
                            <br>
                            <b><?php echo ucwords($NamaYangApprove); ?></b><br><i>PT Victory Utama Karya</i>
                        </div>
                        <div class="col-sm text-right">
                            <img src="../../../../../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $NoPoHarian; ?>">
                            <br>
                            Print @ <br><?php echo date('l, d-m-Y  H:i:s'); ?>
                        </div>
                    </div>
                </section>
            </div>
        </body>

        </html>


<?php
    }
}
