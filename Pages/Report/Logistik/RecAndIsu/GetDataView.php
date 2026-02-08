<?php

use Dompdf\FrameDecorator\Table;

ini_set('session.cookie_lifetime', 0);
session_start();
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

//DETAIL BARANG

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');


date_default_timezone_set('Asia/Jakarta');


$TypePilihan = mysqli_real_escape_string($koneksi, trim($_POST['c_TypePilihan']));
$TglAwalFilter = mysqli_real_escape_string($koneksi, trim($_POST['c_TglAwalFilter']));
$TglAkhirFilter = mysqli_real_escape_string($koneksi, trim($_POST['c_TglAkhirFilter']));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['c_IdProject']));
//$IdOwner = mysqli_real_escape_string($koneksi, trim($_POST['c_IdOwner']));

$TglAwal = TglMysql_Vuk($TglAwalFilter);
$TglAkhir = TglMysql_Vuk($TglAkhirFilter);

/*
echo '$TypePilihan = ' . $TypePilihan . '<br>';
echo '$TglAwalFilter = ' . $TglAwalFilter . '<br>';
echo '$TglAkhirFilter = ' . $TglAkhirFilter . '<br>';
echo '$IdProject = ' . $IdProject . '<br>';
echo '$TglAwal = ' . $TglAwal . '<br>';
echo '$TglAkhir = ' . $TglAkhir . '<br>';
*/

//pengeluaran barang 

if ($TypePilihan == 2) {
    //pengelurean barang ==> tr_project_stockout
    $q2 = mysqli_query($koneksi, "
                                SELECT
                                    tr_project_stockout.IdProjectStockOut,
                                    tr_project_stockout.TglStockOut,
                                    tr_project_stockout.IdBarang,
                                    tr_project_stockout.QtyMinta,
                                    tr_project_stockout.KetStockOut,
                                    tr_project_stockout.StatusStockOut,
                                    tr_project_stockout.LastUpdateBy,
                                    tr_project_stockout.LastUpdateDate,
                                    tr_project_stockout.ApproveBy,
                                    tr_project_stockout.ApproveDate,
                                    ms_inventory_barang.NmBarang,
                                    ms_inventory_merek.NmMsMerek,
                                    ms_item_satuan.NmMsItemSat,
                                    'PROJECT' AS SourceType
                                FROM
                                    tr_project_stockout
                                    JOIN ms_inventory_barang ON tr_project_stockout.IdBarang = ms_inventory_barang.IdBarang
                                    JOIN ms_inventory_merek ON ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek
                                    JOIN ms_item_satuan ON ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                WHERE
                                    tr_project_stockout.IdProject like '$IdProject' AND
                                    tr_project_stockout.TglStockOut BETWEEN '$TglAwal' AND '$TglAkhir'
                                UNION ALL

                                SELECT
                                    tr_stockout_hd.IdProjectStockOut,
                                    tr_stockout_hd.TglStockOut,
                                    tr_stockout_dt.IdBarang,
                                    tr_stockout_dt.QtyMinta,
                                    tr_stockout_hd.KetHeader AS KetStockOut,
                                    tr_stockout_hd.StatusStockOut,
                                    tr_stockout_hd.LastUpdateBy,
                                    tr_stockout_hd.LastUpdateDate,
                                    tr_stockout_hd.ApproveBy,
                                    tr_stockout_hd.ApproveDate,
                                    ms_inventory_barang.NmBarang,
                                    ms_inventory_merek.NmMsMerek,
                                    ms_item_satuan.NmMsItemSat,
                                    'STOCKOUT' AS SourceType
                                FROM
                                    tr_stockout_hd
                                    JOIN tr_stockout_dt ON tr_stockout_hd.IdProjectStockOut = tr_stockout_dt.IdProjectStockOut
                                    JOIN ms_inventory_barang ON tr_stockout_dt.IdBarang = ms_inventory_barang.IdBarang
                                    JOIN ms_inventory_merek ON ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek
                                    JOIN ms_item_satuan ON ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                WHERE
                                    tr_stockout_hd.IdProject = '$IdProject'
                                    AND tr_stockout_hd.TglStockOut BETWEEN '$TglAwal' AND '$TglAkhir'
                                    
                                ORDER BY TglStockOut
                            ");
    $adaDataIssued = mysqli_num_rows($q2);

    if ($adaDataIssued <= 0) {
        echo '
            <div class="error-content text-center">
                <br><br>
                <h3><i class="fas fa-exclamation-triangle text-warning"></i> No Data Found</h3>
                <p>Please Check your filter field.</p>
            </div>
        ';

        echo '<script>$("#loaderIcon-Broker").hide();</script>';
    } else {
?>
        <br>
        <div class="row">
            <div class="col-sm text-center">
                <h3> - ISSUED - </h3>
            </div>
        </div>
        <br>
        <div class="card">
            <div class="card-body">
                <div id="table-responsive">
                    <table class="table table-sm table-hover" style="width: 100%;" id="example1">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Date</th>
                                <th>Document No</th>
                                <th>Item Code</th>
                                <th>Brand</th>
                                <th>Item Name</th>
                                <th>Unit</th>
                                <th>Description</th>
                                <th class="text-right">Qty</th>
                                <th class="text-right">Input</th>
                                <th class="text-right">Posting</th>
                                <th class="text-right">Approved</th>
                                <th class="text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $NoUrut = 1;
                            while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                $IdProjectStockOut = $data_q2['IdProjectStockOut'];
                                $IdBarang = $data_q2['IdBarang'];
                                $NmBarang = $data_q2['NmBarang'];
                                $NmMsMerek = $data_q2['NmMsMerek'];
                                $NmMsItemSat = $data_q2['NmMsItemSat'];
                                $QtyMinta = $data_q2['QtyMinta'];
                                $InputBy = $data_q2['LastUpdateBy'];
                                $InputDate = $data_q2['LastUpdateDate'];
                                $PostBy = $data_q2['PostBy'];
                                $PostDate = $data_q2['PostDate'];
                                $ApproveBy = $data_q2['ApproveBy'];
                                $ApproveDate = $data_q2['ApproveDate'];
                                $StatusStockOut = $data_q2['StatusStockOut'];
                                $TglStockOut = $data_q2['TglStockOut'];

                                if ($StatusStockOut == 'a') {
                                    $StatusStockOutKata = '<span class="text-success">Inputed</span>';
                                } else if ($StatusStockOut == 'b') {
                                    $StatusStockOutKata = '<span class="text-warning">Posted</span>';
                                } else if ($StatusStockOut == 'c') {
                                    $StatusStockOutKata = '<span class="text-danger">Approved</span>';
                                }


                                $KetStockOut = $data_q2['KetStockOut'];


                            ?>
                                <tr>
                                    <td><?php echo $NoUrut; ?></td>
                                    <td><?php echo datetoindo($TglStockOut); ?></td>
                                    <td><?php echo $IdProjectStockOut; ?></td>
                                    <td><?php echo $IdBarang; ?></td>
                                    <td><?php echo $NmMsMerek; ?></td>
                                    <td><?php echo $NmBarang; ?></td>
                                    <td><?php echo $NmMsItemSat; ?></td>
                                    <td><?php echo $KetStockOut; ?></td>
                                    <td class="text-right"><?php echo $QtyMinta; ?></td>
                                    <td class="text-right"><?php echo $InputBy . ' @' . $InputDate; ?></td>
                                    <td class="text-right"><?php echo $PostBy . ' @' . $PostDate; ?></td>
                                    <td class="text-right"><?php echo $ApproveBy . ' @' . $ApproveDate; ?></td>
                                    <td class="text-right"><?php echo $StatusStockOutKata; ?></td>
                                </tr>
                            <?php
                                $NoUrut++;
                            }
                            ?>
                        </tbody>

                    </table>
                </div>

                <script>
                    $(function() {
                        $("#example1").DataTable({
                            "paging": false,
                            "lengthChange": true,
                            "searching": true,
                            "ordering": true,
                            "info": true,
                            "autoWidth": true,
                            "responsive": true,
                            "buttons": ["copy", "csv", "excel", "pdf", "print"]
                        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

                        $("#loaderIcon-Broker").hide();
                    });
                </script>
            </div>
        </div>


    <?php }
}

//Penerimaan bvarang
if ($TypePilihan == 1) {
    //cek tr_gr_hd 
    $q1 = mysqli_query($koneksi, "SELECT
                                    tr_gr_hd.IdGrHd,
                                    tr_gr_hd.TglGrHd,
                                    tr_gr_hd.LastUpdateBy,
                                    tr_gr_hd.LastUpdateDate,
                                    tr_gr_hd.PostingBy,
                                    tr_gr_hd.PostingDate,
                                    tr_gr_dt.IdBarang,
                                    ms_inventory_barang.NmBarang,
                                    ms_inventory_merek.NmMsMerek,
                                    tr_gr_dt.QtyTerima,
                                    tr_gr_hd.StatusGrHd,
                                    ms_item_satuan.NmMsItemSat
                                FROM
                                    tr_gr_hd,
                                    tr_gr_dt,
                                    ms_inventory_barang,
                                    ms_inventory_merek,
                                    ms_item_satuan
                                WHERE
                                    tr_gr_hd.IdProject like '$IdProject' AND
                                    tr_gr_hd.IdGrHd = tr_gr_dt.IdGrHd AND
                                    tr_gr_hd.TglGrHd between '" . $TglAwal . "' AND '" . $TglAkhir . "' AND
                                    tr_gr_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                    ms_inventory_merek.IdMsMerek = ms_inventory_barang.IdMsMerek AND
                                    ms_item_satuan.IdMsItemSat = ms_inventory_barang.IdMsItemSat 
                                ");
    $AdaDataQ1 = mysqli_num_rows($q1);

    if ($AdaDataQ1 <= 0) {
        echo '
            <div class="error-content text-center">
                <br><br>
                <h3><i class="fas fa-exclamation-triangle text-warning"></i> No Data Found</h3>
                <p>Please Check your filter field.</p>
            </div>
            ';

        echo '<script>$("#loaderIcon-Broker").hide();</script>';
    } else {
    ?>
        <br>
        <div class="row">
            <div class="col-sm text-center">
                <h3> - RECEIVED - </h3>
            </div>
        </div>
        <br>
        <div class="card">
            <div class="card-body">
                <table class="table table-sm table-hover" style="width: 100%;" id="example2">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Date</th>
                            <th>Document No</th>
                            <th>Item Code</th>
                            <th>Brand</th>
                            <th>item Name</th>
                            <th>Unit</th>
                            <th class="text-right">Qty</th>
                            <th class="text-right">Input By</th>
                            <th class="text-right">Approved By</th>
                            <th class="text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $NoUrut = 1;
                        while ($data_q1 = mysqli_fetch_assoc($q1)) {
                            $IdGrHd = $data_q1['IdGrHd'];
                            $TglGrHd =  $data_q1['TglGrHd'];
                            $IdBarang =  $data_q1['IdBarang'];
                            $NmBarang =  $data_q1['NmBarang'];
                            $NmMsMerek =  $data_q1['NmMsMerek'];
                            $QtyTerima =  $data_q1['QtyTerima'];
                            $NmMsItemSat =  $data_q1['NmMsItemSat'];
                            $StatusGrHd =   $data_q1['StatusGrHd'];

                            $InputBy =   $data_q1['LastUpdateBy'];
                            $InputDate =   $data_q1['LastUpdateDate'];

                            $ApproveBy =   $data_q1['PostingBy'];
                            $ApproveDate =   $data_q1['PostingDate'];

                            if ($StatusGrHd == 'a') {
                                $StatusGrHdKata = '<quote class="text-success">Inputed</quote>';
                            } else if ($StatusGrHd == 'b') {
                                $StatusGrHdKata = '<quote class="text-danger">Approved</quote>';
                            }

                        ?>
                            <tr>
                                <td><?php echo $NoUrut; ?></td>
                                <td><?php echo datetoindo($TglGrHd); ?></td>
                                <td><?php echo $IdGrHd; ?></td>
                                <td><?php echo $IdBarang; ?></td>
                                <td><?php echo $NmMsMerek; ?></td>
                                <td><?php echo $NmBarang; ?></td>
                                <td><?php echo $NmMsItemSat; ?></td>
                                <td class="text-right"><?php echo $QtyTerima; ?></td>
                                <td class="text-right"><?php echo $InputBy . ' @' . $InputDate; ?></td>
                                <td class="text-right"><?php echo $ApproveBy . ' @' . $ApproveDate; ?></td>
                                <td class="text-right"><?php echo $StatusGrHdKata; ?></td>
                            </tr>
                        <?php
                            $NoUrut++;
                        }
                        ?>
                    </tbody>
                </table>

                <script>
                    $(function() {
                        $("#example2").DataTable({
                            "paging": false,
                            "lengthChange": true,
                            "searching": true,
                            "ordering": true,
                            "info": true,
                            "autoWidth": true,
                            "responsive": true,
                            "buttons": ["copy", "csv", "excel", "pdf", "print"]
                        }).buttons().container().appendTo('#example2_wrapper .col-md-6:eq(0)');

                        $("#loaderIcon-Broker").hide();
                    });
                </script>

            </div>
        </div>

<?php
    }
}













//echo 'TypePilihan = ' . $TypePilihan . '<br>';
//echo 'TglAwal = ' . $TglAwal . '<br>';
//echo 'TglAkhir = ' . $TglAkhir . '<br>';
//echo 'IdProject = ' . $IdProject . '<br>';
