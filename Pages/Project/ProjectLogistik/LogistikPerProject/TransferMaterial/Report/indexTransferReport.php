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

//DETAIL BARANG

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/Enkripsi/function.php');


date_default_timezone_set('Asia/Jakarta');



if (!in_array('75_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    //memotong request url depan
    $var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
    $var2 = substr(($_SERVER['REQUEST_URI']), 35);
    $var5 = $var4 . $var2;

    $IdMacHd = $_GET['detail_1'];

    //mengambil data header
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_mac_hd.TglMacHd,
                                        tr_mac_hd.IdProjectAsal,
                                        tr_mac_hd.IdProjectTujuan,
                                        Asal_LastUpdateBy,
                                        Asal_LastUpdateDate,
                                        Asal_PostBy,
                                        Asal_PostDate,
                                        Ho_ApproveBy,
                                        Ho_ApproveDate,
                                        Tujuan_ApproveBy,
                                        Tujuan_ApproveDate
                                    FROM
                                        tr_mac_hd
                                    WHERE
                                        tr_mac_hd.IdMacHd = '" . $IdMacHd . "'
                                    ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $TglMacHd = $data_q1['TglMacHd'];

    $IdProjectAsal = $data_q1['IdProjectAsal'];
    $q2 = mysqli_query($koneksi, "SELECT
                                            NmProject AS NmProjectAsal,
                                            AlmtProject AS AlmtAsal
                                        FROM
                                            tr_project
                                        WHERE
                                            IdProject = '" . $IdProjectAsal . "'
                                        ");
    $data_q2 = mysqli_fetch_assoc($q2);
    $NmProjectAsal = $data_q2['NmProjectAsal'];
    $AlmtAsal  = $data_q2['AlmtAsal'];

    $IdProjectTujuan = $data_q1['IdProjectTujuan'];
    $q3 = mysqli_query($koneksi, "SELECT
                                            NmProject AS NmProjectTujuan,
                                            AlmtProject AS AlmtTujuan
                                        FROM
                                            tr_project
                                        WHERE
                                            IdProject = '" . $IdProjectTujuan . "'
                                        ");
    $data_q3 = mysqli_fetch_assoc($q3);
    $NmProjectTujuan = $data_q3['NmProjectTujuan'];
    $AlmtTujuan  = $data_q3['AlmtTujuan'];

    //asal create
    $Asal_LastUpdateBy = $data_q1['Asal_LastUpdateBy'];
    $Asal_LastUpdateDate = $data_q1['Asal_LastUpdateDate'];
    $q8 = mysqli_query($koneksi, "SELECT
                                            UserName AS NmYangCreate
                                        from
                                            ms_user
                                        where
                                            UserId = '" . $Asal_LastUpdateBy . "'
                                        ");
    $data_q8 = mysqli_fetch_assoc($q8);
    $NmYangCreate = $data_q8['NmYangCreate'];

    //Approve 1
    $Asal_PostBy = $data_q1['Asal_PostBy'];
    $Asal_PostDate = $data_q1['Asal_PostDate'];
    $q9 = mysqli_query($koneksi, "SELECT
                                            UserName AS NmYangApprove1
                                        from
                                            ms_user
                                        where
                                            UserId = '" . $Asal_PostBy . "'
                                        ");
    $data_q9 = mysqli_fetch_assoc($q9);
    $NmYangApprove1 = $data_q9['NmYangApprove1'];

    //Approve 2 //ho
    $Ho_ApproveBy = $data_q1['Ho_ApproveBy'];
    $Ho_ApproveDate = $data_q1['Ho_ApproveDate'];
    $q10 = mysqli_query($koneksi, "SELECT
                                            UserName AS NmYangApprove2,
                                            SignFile as SignFile2
                                        from
                                            ms_user
                                        where
                                            UserId = '" . $Ho_ApproveBy . "'
                                        ");
    $data_q10 = mysqli_fetch_assoc($q10);
    $NmYangApprove2 = $data_q10['NmYangApprove2'];
    $SignFile2 = $data_q10['SignFile2'];

    //Approve 2
    $Tujuan_ApproveBy = $data_q1['Tujuan_ApproveBy'];
    $Tujuan_ApproveDate = $data_q1['Tujuan_ApproveDate'];
    $q11 = mysqli_query($koneksi, "SELECT
                                            UserName AS NmYangApprove3
                                        from
                                            ms_user
                                        where
                                            UserId = '" . $Tujuan_ApproveBy . "'
                                        ");
    $data_q11 = mysqli_fetch_assoc($q11);
    $NmYangApprove3 = $data_q11['NmYangApprove3'];


?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>MAC | <?php echo $IdMacHd; ?></title>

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
                                <img src="../../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="100%">
                            </div>
                            <div class="col-8">
                                <div class="row">
                                    <div class="col-12 text-right">
                                        <h3 class="text-bold">INVENTORY TRANSFER</h3>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">

                                    </div>
                                    <div class="col-3 text-muted">
                                        Document No :
                                    </div>
                                    <div class="col-6 text-right">
                                        <?php echo $IdMacHd; ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">

                                    </div>
                                    <div class="col-3 text-muted">
                                        Date :
                                    </div>
                                    <div class="col-6 text-right">
                                        <?php echo datetoindo($TglMacHd); ?>
                                    </div>
                                </div>

                                <br>

                                <div class="row">
                                    <div class="col-3">

                                    </div>
                                    <div class="col-3 text-muted">
                                        From Location:
                                    </div>
                                    <div class="col-6 text-right">
                                        <?php echo '#' . $IdProjectTujuan . '-' . $NmProjectTujuan; ?>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-3">

                                    </div>
                                    <div class="col-3 text-muted">
                                        To Location:
                                    </div>
                                    <div class="col-6 text-right">
                                        <?php echo '#' . $IdProjectAsal . '-' . $NmProjectAsal; ?>
                                    </div>
                                </div>



                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-12 table-responsive">
                                <table class="table table-sm" style="width: 100%;">
                                    <thead>
                                        <tr style="background-color: #08204d;" class="text-white">
                                            <th>No</th>
                                            <th>Item Code</th>
                                            <th>Brand</th>
                                            <th>Item Name</th>
                                            <th class="text-center">Uom</th>
                                            <th class='text-center'>Batch No</th>
                                            <th class="text-right">Qty</th>
                                            <th class="text-right">Cogs</th>
                                            <th class="text-right">Subtotal</th>
                                            <th class="text-right">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $Gt_all = 0;
                                        $q60 = mysqli_query($koneksi, "SELECT DISTINCT
                                                                            tr_mac_dt.IdOwner,
                                                                            tr_project.NmProject AS NmOwner
                                                                        FROM
                                                                            tr_mac_dt
                                                                            JOIN tr_project ON tr_project.IdProject = tr_mac_dt.IdOwner
                                                                        WHERE
                                                                            tr_mac_dt.IdMacHd = '$IdMacHd' AND
                                                                            tr_mac_dt.StatusMacDt = 'b'
                                                                    ");
                                        while ($data_q60 = mysqli_fetch_assoc($q60)) {
                                            $IdOwner = $data_q60['IdOwner'];
                                            $NmOwner = $data_q60['NmOwner'];

                                            echo "  <tr class = 'text-bold'>
                                                        <td colspan = '10'>OWNER : $IdOwner - $NmOwner</td>
                                                    </tr>
                                                ";

                                            //ambil detail barang
                                            $q61 = mysqli_query($koneksi, "SELECT
                                                                                tr_mac_dt.IdBarang,
                                                                                ms_inventory_barang.NmBarang,
                                                                                ms_inventory_merek.NmMsMerek,
                                                                                ms_item_satuan.NmMsItemSat,
                                                                                tr_mac_dt.Qty,
                                                                                rpt_stockcard.IdStockcard,
                                                                                rpt_stockcard.BatchId,
                                                                                rpt_stockcard.Hpp
                                                                            FROM
                                                                                tr_mac_dt
                                                                                JOIN ms_inventory_barang ON ms_inventory_barang.IdBarang = tr_mac_dt.IdBarang
                                                                                JOIN ms_inventory_merek ON ms_inventory_merek.IdMsMerek = ms_inventory_barang.IdMsMerek
                                                                                JOIN ms_item_satuan ON ms_item_satuan.IdMsItemSat = ms_inventory_barang.IdMsItemSat
                                                                                JOIN rpt_stockcard ON tr_mac_dt.IdBarang = rpt_stockcard.IdBarang AND rpt_stockcard.IdOwner = tr_mac_dt.IdOwner AND rpt_stockcard.KeluarMasuk = 'o' AND rpt_stockcard.DocNo = tr_mac_dt.IdMacHd
                                                                            WHERE
                                                                                tr_mac_dt.IdMacHd = '$IdMacHd' AND
                                                                                tr_mac_dt.StatusMacDt = 'b' AND
                                                                                tr_mac_dt.IdOwner = '$IdOwner'
                                                                            ");

                                            $NoBarang = 1;
                                            $Gt_PerOwner = 0;
                                            while ($data_q61 = mysqli_fetch_assoc($q61)) {
                                                $IdBarang = $data_q61['IdBarang'];
                                                $NmBarang = $data_q61['NmBarang'];
                                                $NmMsMerek = $data_q61['NmMsMerek'];
                                                $NmMsItemSat = $data_q61['NmMsItemSat'];
                                                $Qty = $data_q61['Qty'];

                                                $IdStockcard = $data_q61['IdStockcard'];
                                                $BatchId = $data_q61['BatchId'];
                                                $Hpp = $data_q61['Hpp'];
                                                $Subtotal = $Hpp * $Qty;

                                                $Gt_PerOwner = $Subtotal + $Gt_PerOwner;

                                                echo "  <tr>
                                                            <td>$NoBarang</td>
                                                            <td>$IdBarang</td>
                                                            <td>$NmMsMerek</td>
                                                            <td>$NmBarang</td>
                                                            <td class='text-center'>$NmMsItemSat</td>
                                                            <td class='text-center'>$BatchId</td>
                                                            <td class='text-right'>" . number_format($Qty, 2) . "</td>
                                                            <td class='text-right'>" . number_format($Hpp, 2) . "</td>
                                                            <td class='text-right'>" . number_format($Subtotal, 2) . "</td>
                                                            <td class='text-right'></td>
                                                        </tr>
                                                ";
                                                $NoBarang++;
                                            }



                                            echo "  <tr class='text-bold'>
                                                        <td colspan = '9' class='text-right'><i>Total Transfer From #$IdOwner-$NmOwner to #$IdProjectAsal-$NmProjectAsal</td>
                                                        <td class='text-right'>" . number_format($Gt_PerOwner, 2) . "</i></td>
                                                    </tr>
                                                ";

                                            $Gt_all = $Gt_all + $Gt_PerOwner;
                                        }



                                        ?>


                                    </tbody>
                                    <foot>
                                        <tr class="text-right text-bold">
                                            <td colspan="9">GRAND TOTAL</td>
                                            <td><?php echo number_format($Gt_all, 2); ?></td>
                                        </tr>
                                    </foot>
                                </table>
                            </div>
                        </div>

                        <br>

                        <div class="row text-center">
                            <table class="table table-bordered" style="width: 100%; border: 1px solid black;">
                                <tr style="height: 150px;">
                                    <td style="width: 33%;" class="align-bottom text-bold">
                                        <img src="../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignFile2; ?>" width="150px"><br>
                                        <i><?php echo $NmYangApprove2; ?></i><br>
                                        <i>Purchasing & Logistic head</i>
                                    </td>
                                    <td style="width: 34%;" class="align-bottom text-bold">
                                        <i>Finance Head</i>
                                    </td>
                                    <td style="width: 33%;" class="align-bottom text-bold">
                                        <i>Accounting Head</i>
                                    </td>
                                </tr>
                            </table>
                        </div>

                    </div>
                </div>
            </section>
        </div>
    </body>

    </html>

<?php
}
