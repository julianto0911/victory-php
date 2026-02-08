<?php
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

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['b_IdPoHd']));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['b_IdProject']));

//echo 'IdProject = ' . $IdProject;

?>

<br>

<div class="card border border-info">
    <div class="card-body">
        <div class="row">
            <div class="col-sm">
                <div class="form-group text-warning">
                    Purchase Order Document Checking .....
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Item Code</th>
                                <th>Brand</th>
                                <th>Item Name</th>
                                <th class="text-right">Qty</th>
                                <th class="text-right">Unit Price</th>
                                <th class="text-right">Qoh</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $q1 = mysqli_query($koneksi, "SELECT
                                                        tr_po_dt.IdBarang,
                                                        tr_po_dt.QtyOrder,
                                                        tr_po_dt.HargaSatuan,
                                                        ms_inventory_barang.NmBarang,
                                                        ms_inventory_merek.NmMsMerek
                                                    FROM
                                                        tr_po_dt,
                                                        ms_inventory_barang,
                                                        ms_inventory_merek
                                                    WHERE
                                                        tr_po_dt.IdPoHd = '" . $IdPoHd . "' AND
                                                        tr_po_dt.StatusPoDt != 'a'  AND
                                                        ms_inventory_barang.IdBarang = tr_po_dt.IdBarang AND
                                                        ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek
                                                ");

                            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                $IdBarang = $data_q1['IdBarang'];
                                $QtyOrder = $data_q1['QtyOrder'];
                                $HargaSatuan = $data_q1['HargaSatuan'];

                                $NmBarang =  $data_q1['NmBarang'];
                                $NmMsMerek  =  $data_q1['NmMsMerek'];

                                //mengambil stock on hand
                                $q2 = mysqli_query($koneksi, "SELECT
                                                                SUM(Qty) AS Qoh
                                                            FROM
                                                                rpt_stockcard
                                                            WHERE
                                                                IdBarang = '" . $IdBarang . "' AND
                                                                IdProject = '" . $IdProject . "'
                                                            ");
                                $data_q2 = mysqli_fetch_assoc($q2);
                                $Qoh = $data_q2['Qoh'];




                            ?>
                                <tr>
                                    <td><?php echo $no; ?></td>
                                    <td><?php echo $IdBarang; ?></td>
                                    <td><?php echo $NmMsMerek; ?></td>
                                    <td><?php echo $NmBarang; ?></td>
                                    <td class="text-right"><?php echo number_format($QtyOrder, 2, ',', '.'); ?></td>
                                    <td class="text-right"><?php echo number_format($HargaSatuan, 2, ',', '.'); ?></td>
                                    <td class="text-right"><?php echo number_format($Qoh, 2, ',', '.'); ?></td>
                                </tr>
                            <?php
                                $no++;
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>