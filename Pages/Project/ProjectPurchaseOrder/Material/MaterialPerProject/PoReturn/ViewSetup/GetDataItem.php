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

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');



$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['b_IdProject']));
$IdPoReturHd = mysqli_real_escape_string($koneksi, trim($_POST['b_IdPoReturHd']));
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['b_IdPoHd']));
$StatusPoReturHd = mysqli_real_escape_string($koneksi, trim($_POST['b_StatusPoReturHd']));


//echo 'IdPoHd = ' . $IdPoHd . '<br>';
//echo 'IdPoReturHd = ' . $IdPoReturHd . '<br>';

//MENGAMBIL TAX COMP DARI PO INDUKL
$q41 = mysqli_query($koneksi, "SELECT
                                    Ppn AS IdPpn_Po,
                                    PphId AS IdPph_Po
                                FROM
                                    tr_po_hd
                                WHERE
                                    IdPoHd = '" . $IdPoHd . "'
                            ");
$data_q41 = mysqli_fetch_assoc($q41);

//PPN
$IdPpn_Po = $data_q41['IdPpn_Po'];
$qPpn = mysqli_query($koneksi, "SELECT
                                    NilaiTax AS PersenPpn,
                                    PotPut AS PotPutPpn,
                                    KetTax AS KetPpn
                                FROM
                                    ms_tax
                                WHERE
                                    ms_tax.IdTax = '" . $IdPpn_Po . "'
                            ");
$data_qPpn = mysqli_fetch_assoc($qPpn);

$PotPutPpn = $data_qPpn['PotPutPpn'];
$KetPpn = $data_qPpn['KetPpn'];

$PersenPpnDba = $data_qPpn['PersenPpn'];
if ($PotPutPpn == 'potong') {
    $PersenPpn = 0 - $PersenPpnDba;
} else if ($PotPutPpn == 'pungut') {
    $PersenPpn = $PersenPpnDba;
}

//PPH
$IdPph_Po = $data_q41['IdPph_Po'];
$qPph = mysqli_query($koneksi, "SELECT
                                    NilaiTax AS PersenPph,
                                    PotPut AS PotPutPph,
                                    KetTax AS KetPph
                                FROM
                                    ms_tax
                                WHERE
                                    ms_tax.IdTax = '" . $IdPph_Po . "'
                            ");
$data_qPph = mysqli_fetch_assoc($qPph);
$PersenPphDba = $data_qPph['PersenPph'];
$KetPph = $data_qPph['KetPph'];

$PotPutPph = $data_qPph['PotPutPph'];
if ($PotPutPph == 'potong') {
    $PersenPph = 0 - $PersenPphDba;
} else if ($PotPutPph == 'pungut') {
    $PersenPph = $PersenPphDba;
}







?>


<br>
<table class="table table-sm table-hover" style="width: 100%;">

    <thead>
        <tr>
            <th>No</th>
            <th>Item Code</th>
            <th>Brand</th>
            <th>Item Name</th>
            <th class="text-right">Qty</th>
            <th class="text-right">Unit Price</th>
            <th class="text-right">Amount</th>
            <th class="text-right" style="width: 3%;"></th>
        </tr>
    </thead>
    <tbody>
        <?php
        //MENGAMBIL DETAIL po retur
        $No = 1;
        $Gt_Dpp = 0;
        $q40 = mysqli_query($koneksi, "SELECT
                                            tr_po_retur_dt.IdBarang,
                                            ms_inventory_barang.NmBarang,
                                            ms_inventory_merek.NmMsMerek,
                                            tr_po_retur_dt.QtyRetur,
                                            tr_po_retur_dt.DppSatuan,
                                            tr_po_retur_dt.IdPoReturDt
                                        FROM
                                            tr_po_retur_dt,
                                            ms_inventory_barang,
                                            ms_inventory_merek
                                        WHERE
                                            tr_po_retur_dt.IdPoReturHd = '" . $IdPoReturHd . "' AND
                                            tr_po_retur_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                            ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek
                                        ORDER BY
                                            tr_po_retur_dt.IdPoReturDt

                                    ");
        while ($data_q40 = mysqli_fetch_assoc($q40)) {
            $IdPoReturDt = $data_q40['IdPoReturDt'];
            $IdBarang = $data_q40['IdBarang'];
            $NmBarang = $data_q40['NmBarang'];
            $NmMsMerek = $data_q40['NmMsMerek'];

            $QtyRetur = $data_q40['QtyRetur'];
            $DppSatuan = $data_q40['DppSatuan'];
            $Subtotal = $QtyRetur * $DppSatuan;

            $Gt_Dpp = $Gt_Dpp + $Subtotal;




        ?>
            <tr>
                <td><?php echo $No; ?></td>
                <td><?php echo $IdBarang; ?></td>
                <td><?php echo $NmMsMerek; ?></td>
                <td><?php echo $NmBarang; ?></td>
                <td class="text-right"><?php echo number_format($QtyRetur, 2, ',', '.'); ?></td>
                <td class="text-right"><?php echo number_format($DppSatuan, 2, ',', '.'); ?></td>
                <td class="text-right"><?php echo number_format($Subtotal, 2, ',', '.'); ?></td>
                <td class="text-right">
                    <?php
                    if ($StatusPoReturHd == 'a') {
                    ?>
                        <a class="btn btn-danger btn-xs" id="DelItem-<?php echo $No; ?>"><i class="fa-regular fa-trash-can"></i></a>
                    <?php
                    }
                    ?>
                </td>
            </tr>

            <input type="number" id="IdProject-<?php echo $No; ?>" value="<?php echo $IdProject; ?>" readonly hidden>
            <input type="text" id="IdPoReturHd-<?php echo $No; ?>" value="<?php echo $IdPoReturHd; ?>" readonly hidden>
            <input type="text" id="IdBarang-<?php echo $No; ?>" value="<?php echo $IdBarang; ?>" readonly hidden>
            <input type="number" id="IdPoReturDt-<?php echo $No; ?>" value="<?php echo $IdPoReturDt; ?>" readonly hidden>

            <!-- delete items -->
            <script>
                $(document).ready(function() {
                    $('#DelItem-<?php echo $No; ?>').click(function() {
                        var conf = confirm('are you sure want to delete this item?');
                        var c_IdPoReturHd = $('#IdPoReturHd-<?php echo $No; ?>').val();
                        var c_IdProject = $('#IdProject-<?php echo $No; ?>').val();
                        var c_IdBarang = $('#IdBarang-<?php echo $No; ?>').val();
                        var c_IdPoReturDt = $('#IdPoReturDt-<?php echo $No; ?>').val();


                        if (conf) {
                            if (c_IdBarang == '') {
                                $('#alert').html('<div class="text-warning">Id Barang tidak boleh kosong</div><br>');
                            } else {
                                $.ajax({
                                    type: 'post',
                                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/PoReturn/ViewSetup/Save_DelBarang.php',
                                    data: {
                                        c_IdPoReturHd: c_IdPoReturHd,
                                        c_IdProject: c_IdProject,
                                        c_IdBarang: c_IdBarang,
                                        c_IdPoReturDt: c_IdPoReturDt,
                                    },
                                    success: function(data) {
                                        if (data == 'kosong') {
                                            $('#alertItem').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Empty Data !)</div><br>');
                                        } else if (data == 'true') {
                                            FetchRecord();
                                            $('#alertItem').html('<div class="text-success"><i class="fa-solid fa-square-check"></i> Data Deleted successfully</div><br>');
                                        } else if (data == 'StatusBerubah') {
                                            $('#alertItem').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Delete gagal karena status sudah berubah)</div><br>');
                                        } else {
                                            $('#alertItem').html('<div class="text-danger">Delete Data Failed</div><br>');
                                        }
                                    }
                                });
                            }
                        }
                    });
                });
            </script>

        <?php
            $No++;
        }

        $Gt_Ppn = ($Gt_Dpp * $PersenPpn) / 100;
        $Gt_Pph = ($Gt_Dpp * $PersenPph) / 100;

        $Gt_All = $Gt_Dpp + $Gt_Ppn + $Gt_Pph;

        ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="6" class="text-right">
                Subtotal<br>
                <?php echo $KetPpn; ?><br>
                <?php echo $KetPph; ?><br>
                Total Retur
            </th>
            <th class="text-right">
                <?php echo number_format($Gt_Dpp, 2, ',', '.'); ?><br>
                <?php echo number_format($Gt_Ppn, 2, ',', '.'); ?><br>
                <?php echo number_format($Gt_Pph, 2, ',', '.'); ?><br>
                <?php echo number_format($Gt_All, 2, ',', '.'); ?>
            </th>
            <th></th>
        </tr>
    </tfoot>
</table>

<input type="number" name="DppReturHd" value="<?php echo $Gt_Dpp; ?>" readonly hidden>
<input type="number" name="PpnReturHd" value="<?php echo $Gt_Ppn; ?>" readonly hidden>
<input type="number" name="PphReturHd" value="<?php echo $Gt_Pph; ?>" readonly hidden>
<input type="number" name="GrandTotalRetur" value="<?php echo $Gt_All; ?>" readonly hidden>