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

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


$IdSupplier = trim($_POST['IdSupplier']);
$IdProject_FormAdd_PenerimaanMaterial = trim($_POST['IdProject_FormAdd_PenerimaanMaterial']);
$IdPoHd = trim($_POST['IdPoHd']);



?>

<div class="row">
    <div class="col-sm">
        <div class="form-group">
            <div class="progress progress-xxs">
                <div class="progress-bar bg-success progress-bar-striped" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 100%"></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm">
        <table class="table table-sm table-hover" style="width: 100%;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Do</th>
                    <th>Item Code</th>
                    <th>Item Name</th>
                    <th>Brand</th>
                    <th class="text-right">Uom</th>
                    <th class="text-right">Purchase</th>
                    <th class="text-right">Parsial</th>
                    <th class="text-right" class="col-2">Received</th>
                    <th class="col-2 text-center">Photo</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $q3 = mysqli_query($koneksi, "SELECT
                                                    tr_po_dt.IdBarang,
                                                    ms_inventory_barang.NmBarang,
                                                    ms_inventory_merek.NmMsMerek,
                                                    ms_item_satuan.NmMsItemSat,
                                                    tr_po_dt.QtyOrder AS Qty_po,
                                                    tr_po_request_dt.IdPoReqDt,
                                                    tr_po_hd.StatusPoHd,
                                                    tr_po_request_dt.QtyPoReq,
                                                    tr_po_dt.IdPoDt,
                                                    tr_po_dt.QtyOrder
                                                FROM
                                                    tr_po_dt,
                                                    ms_inventory_barang,
                                                    ms_inventory_merek,
                                                    ms_item_satuan,
                                                    tr_po_request_dt,
                                                    tr_po_hd
                                                WHERE
                                                    tr_po_dt.IdPoHd = '" . $IdPoHd . "' AND
                                                    tr_po_dt.StatusPoDt in('a','b') AND
                                                    ms_inventory_barang.IdBarang = tr_po_dt.IdBarang AND
                                                    ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek AND
                                                    ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                                    tr_po_dt.IdPoReqDt = tr_po_request_dt.IdPoReqDt AND
                                                    tr_po_hd.IdPoHd = tr_po_dt.IdPoHd
                                            ");

                while ($data_q3 = mysqli_fetch_array($q3)) {
                    $IdBarang = $data_q3['IdBarang'];
                    $NmBarang = $data_q3['NmBarang'];
                    $NmMsMerek =  $data_q3['NmMsMerek'];
                    $NmMsItemSat =  $data_q3['NmMsItemSat'];
                    $IdPoReqDt  =  $data_q3['IdPoReqDt']; // id po request
                    $QtyPoReq =  $data_q3['QtyPoReq'];
                    $StatusPoHd =  $data_q3['StatusPoHd'];
                    $Qty_po = $data_q3['Qty_po'];

                    $IdPoDt = $data_q3['IdPoDt']; //id po detail
                    $QtyOrder = $data_q3['QtyOrder'];

                    //cek penerimaan sebeumbnya
                    if ($StatusPoHd == 'c' or $StatusPoHd == 'e' or $StatusPoHd == 'd') {
                        //echo 'IdPoHd = ' . $IdPoHd . '<br>';
                        //echo 'IdPoReqDt = ' . $IdPoReqDt . '<br>';

                        // barng sudah diterima sebagian
                        $q4 = mysqli_query($koneksi, "SELECT 
                                                            sum(tr_gr_dt.QtyTerima) AS Qty_terimaSebelumnya
                                                        FROM
                                                            tr_gr_dt,
                                                            tr_gr_hd
                                                        WHERE
                                                            tr_gr_dt.IdGrHd = tr_gr_hd.IdGrHd AND
                                                            tr_gr_hd.IdPoHd = '" . $IdPoHd . "' AND
                                                            tr_gr_dt.IdPoReqDt = '" . $IdPoReqDt . "' AND
                                                            tr_gr_hd.StatusGrHd != 'v'
                                                    ");
                        $data_q4 = mysqli_fetch_array($q4);

                        $Qty_terimaSebelumnya = round($data_q4['Qty_terimaSebelumnya'],2);

                        if ($Qty_terimaSebelumnya == '') {
                            $Qty_terimaSebelumnya = 0;
                        }
                    }

                    //$Qty_backOrder = number_format(($QtyOrder - $Qty_terimaSebelumnya),3);
                    $Qty_backOrder = $QtyOrder - $Qty_terimaSebelumnya;

                ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo $IdPoReqDt; ?></td>
                        <td><?php echo $IdBarang; ?></td>
                        <td><?php echo $NmBarang; ?></td>
                        <td><?php echo $NmMsMerek; ?></td>
                        <td class="text-right"><?php echo $NmMsItemSat; ?></td>
                        <td class="text-right"><?php echo $QtyOrder; ?></td>
                        <td class="text-right"><?php echo $Qty_terimaSebelumnya; ?></td>
                        <td>
                            <input type='number' id='QtyTerima-<?php echo $no; ?>' class="form-control form-control-sm text-right" placeholder="Max <?php echo $Qty_backOrder; ?>" required='true' name='QtyTerima-<?php echo $no; ?>' max='<?php echo $Qty_backOrder; ?>' min='0' step="any">
                            <input type='number' id='Qty_backOrder-<?php echo $no; ?>' value="<?php echo $Qty_backOrder; ?>" readonly hidden name='Qty_backOrder-<?php echo $no; ?>'>
                        </td>
                        <td>
                            <div class="input-group small">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="FotoBarang-<?php echo $no; ?>" name="FotoBarang-<?php echo $no; ?>">
                                    <label class="custom-file-label" for="FotoBarang-<?php echo $no; ?>">Optional</label>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <input type='number' id='IdPoDt-<?php echo $no; ?>' value="<?php echo $IdPoDt; ?>" readonly name='IdPoDt-<?php echo $no; ?>' hidden>
                    <input type="text" id="IdBarang_FormAdd-<?php echo $no; ?>" value="<?php echo $IdBarang; ?>" name="IdBarang_FormAdd-<?php echo $no; ?>" hidden>
                    <input type='number' id='IdPoReqDt-<?php echo $no; ?>' value="<?php echo $IdPoReqDt; ?>" readonly name='IdPoReqDt-<?php echo $no; ?>' hidden>

                <?php
                    $no++;
                }
                ?>
                <input type="text" id="JumlahData" value="<?php echo $no - 1; ?>" hidden readonly name="JumlahData">
            </tbody>
        </table>
    </div>
</div>

<!-- remove arrow @ input text -->
<style>
    /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Firefox */
    input[type=number] {
        -moz-appearance: textfield;
    }
</style>

<style>
    .custom-file-label {
        height: 30px;
    }
</style>

<!-- Page specific script -->
<script>
    $(function() {
        bsCustomFileInput.init();
    });
</script>