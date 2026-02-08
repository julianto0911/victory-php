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
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
<?php
} else {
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
    //default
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

    //Approve 2
    $Ho_ApproveBy = $data_q1['Ho_ApproveBy'];
    $Ho_ApproveDate = $data_q1['Ho_ApproveDate'];
    $q10 = mysqli_query($koneksi, "SELECT
                                            UserName AS NmYangApprove2
                                        from
                                            ms_user
                                        where
                                            UserId = '" . $Ho_ApproveBy . "'
                                        ");
    $data_q10 = mysqli_fetch_assoc($q10);
    $NmYangApprove2 = $data_q10['NmYangApprove2'];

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
                                        <h3 class="text-bold">PACKING LIST</h3>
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
                                        Document Date :
                                    </div>
                                    <div class="col-6 text-right">
                                        <?php echo datetoindo($TglMacHd); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">

                                    </div>
                                    <div class="col-3 text-muted">
                                        Create By :
                                    </div>
                                    <div class="col-6 text-right">
                                        <?php echo $NmYangCreate . '@' . $Asal_LastUpdateDate; ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">

                                    </div>
                                    <div class="col-3 text-muted">
                                        Approve 1 By :
                                    </div>
                                    <div class="col-6 text-right">
                                        <?php echo $NmYangApprove1 . '@' . $Asal_PostDate; ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">

                                    </div>
                                    <div class="col-3 text-muted">
                                        Approve 2 By :
                                    </div>
                                    <div class="col-6 text-right">
                                        <?php echo $NmYangApprove2 . '@' . $Ho_ApproveDate; ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">

                                    </div>
                                    <div class="col-3 text-muted">
                                        Approve 3 By :
                                    </div>
                                    <div class="col-6 text-right">
                                        <?php echo $NmYangApprove3 . '@' . $Tujuan_ApproveDate; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <br><br>

                        <div class="row invoice-info col-12">
                            <div class="col-sm-6 invoice-col">
                                From
                                <address>
                                    <strong><?php echo '#' . $IdProjectTujuan . '-' . $NmProjectTujuan; ?></strong><br>
                                    <?php echo $AlmtTujuan; ?>
                                </address>
                            </div>


                            <div class="col-sm-5 invoice-col ">
                                To
                                <address>
                                    <strong><?php echo '#' . $IdProjectAsal . '-' . $NmProjectAsal; ?></strong><br>
                                    <?php echo $AlmtTujuan; ?>
                                </address>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 table-responsive">
                                <table class="table table-sm" style="width: 100%;">
                                    <thead>
                                        <tr style="background-color: #08204d;" class="text-white">
                                            <th>No</th>
                                            <th>Item Code</th>
                                            <th>Brand</th>
                                            <th>Item Name</th>
                                            <th>Uom</th>
                                            <th class="text-right">Qty</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        $Gt = 0;
                                        $q6 = mysqli_query($koneksi, "SELECT
                                                                                            tr_mac_dt.IdBarang,
                                                                                            ms_inventory_barang.NmBarang,
                                                                                            ms_inventory_merek.NmMsMerek,
                                                                                            ms_item_satuan.NmMsItemSat,
                                                                                            tr_mac_dt.Qty
                                                                                        FROM
                                                                                            tr_mac_dt,
                                                                                            ms_inventory_barang,
                                                                                            ms_inventory_merek,
                                                                                            ms_item_satuan
                                                                                        WHERE
                                                                                            tr_mac_dt.IdMacHd = '" . $IdMacHd . "' AND
                                                                                            ms_inventory_barang.IdBarang = tr_mac_dt.IdBarang AND
                                                                                            ms_inventory_merek.IdMsMerek = ms_inventory_barang.IdMsMerek AND
                                                                                            ms_item_satuan.IdMsItemSat = ms_inventory_barang.IdMsItemSat
                                                                                        ");
                                        while ($data_q6 = mysqli_fetch_assoc($q6)) {
                                            $IdBarang = $data_q6['IdBarang'];
                                            $NmBarang = $data_q6['NmBarang'];
                                            $NmMsMerek = $data_q6['NmMsMerek'];
                                            $NmMsItemSat = $data_q6['NmMsItemSat'];
                                            $Qty = $data_q6['Qty'];

                                            $Gt = $Gt + $Qty;
                                        ?>

                                            <tr>
                                                <td><?php echo $no; ?></td>
                                                <td><?php echo $IdBarang; ?></td>
                                                <td><?php echo $NmMsMerek; ?></td>
                                                <td><?php echo $NmBarang; ?></td>
                                                <td><?php echo $NmMsItemSat; ?></td>
                                                <td class="text-right"><?php echo $Qty; ?></td>
                                            </tr>
                                        <?php
                                            $no++;
                                        }

                                        ?>
                                    </tbody>
                                    <foot>
                                        <tr class="text-right text-bold">
                                            <td colspan="4">TOTAL ITEMS</td>
                                            <td colspan="2"><?php echo number_format($no - 1); ?></td>
                                        </tr>
                                        <tr class="text-right text-bold">
                                            <td colspan="4">TOTAL QUANTITY</td>
                                            <td colspan="2"><?php echo number_format($Gt); ?></td>
                                        </tr>
                                    </foot>
                                </table>
                            </div>
                        </div>

                        <br>


                        <div class="row text-center">
                            <table class="table table-bordered" style="width: 100%; border: 1px solid black;">
                                <tr style="height: 150px;">
                                    <td style="width: 33%;" class="align-bottom text-bold"><i>Logistic Head of <?php echo $NmProjectTujuan; ?></i></td>
                                    <td style="width: 34%;" class="align-bottom text-bold"><i>Logistic Head of <?php echo $NmProjectAsal; ?></i></td>
                                    <td style="width: 33%;" class="align-bottom text-bold"><i>Forwarder</i></td>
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
