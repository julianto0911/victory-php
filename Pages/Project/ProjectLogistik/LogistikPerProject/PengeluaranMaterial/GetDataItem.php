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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['b_IdProject']));
$TabWindow = 2;
$IdTaskHd = 0;
$IdProjectStockOut = mysqli_real_escape_string($koneksi, trim($_POST['b_IdProjectStockOut']));

//content
$StatusStockOutCek = mysqli_real_escape_string($koneksi, trim($_POST['b_StatusStockOutCek']));

//cek
$q1 = mysqli_query($koneksi, "SELECT
                                tr_stockout_dt.IdStockoutDt,
                                tr_stockout_dt.IdBarang,
                                tr_stockout_dt.QtyMinta,
                                tr_stockout_dt.KetStockOut,
                                ms_inventory_barang.NmBarang,
                                ms_inventory_merek.NmMsMerek,
                                ms_item_satuan.NmMsItemSat,
                                mscoa4_detail.NmCoaDetail,
                                tr_stockout_dt.KdCoaDetail
                            FROM
                                tr_stockout_dt,
                                ms_inventory_barang,
                                ms_inventory_merek,
                                ms_item_satuan,
                                mscoa4_detail
                            WHERE
                                tr_stockout_dt.IdProjectStockOut = '" . $IdProjectStockOut . "' AND
                                tr_stockout_dt.IdBarang = ms_inventory_barang.IdBarang  AND
                                ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek AND
                                ms_item_satuan.IdMsItemSat = ms_inventory_barang.IdMsItemSat AND
                                mscoa4_detail.KdCoaDetail = tr_stockout_dt.KdCoaDetail
                            ORDER BY
                                IdStockoutDt asc
                            ");
?>
<table class="table table-sm table-hover" style="width: 100%;" id="TableItemDetail">
    <thead>
        <tr>
            <td>No</td>
            <td>Item Code</td>
            <td>Brand</td>
            <td>Item Name</td>
            <td class="text-right">Unit</td>
            <td class="text-right">Qty</td>
            <td class="text-right">Description</td>
            <td class="text-right">Acc COA</td>
            <td></td>
        </tr>
    </thead>
    <tbody>
        <?php
        $NoDetail = 1;
        while ($data_q1 = mysqli_fetch_assoc($q1)) {
            $IdStockoutDt = $data_q1['IdStockoutDt'];
            $IdBarang = $data_q1['IdBarang'];
            $QtyMinta = $data_q1['QtyMinta'];
            $KetStockOut = $data_q1['KetStockOut'];
            $NmBarang  = $data_q1['NmBarang'];
            $NmMsMerek = $data_q1['NmMsMerek'];
            $NmMsItemSat = $data_q1['NmMsItemSat'];

            $KdCoaDetail = $data_q1['KdCoaDetail'];
            $NmCoaDetail = $data_q1['NmCoaDetail'];
        ?>

            <tr>
                <td><?php echo $NoDetail; ?></td>
                <td><?php echo $IdBarang; ?></td>
                <td><?php echo $NmMsMerek; ?></td>
                <td><?php echo $NmBarang; ?></td>
                <td class="text-right"><?php echo $NmMsItemSat; ?></td>
                <td class="text-right"><?php echo $QtyMinta; ?></td>
                <td class="text-right"><?php echo $KetStockOut; ?></td>
                <td class="text-right"><?php echo $KdCoaDetail . ' - ' . $NmCoaDetail; ?></td>
                <td class="text-right">
                    <?php
                    if ($StatusStockOutCek == 'a') {
                        if (in_array('30_y', $ValidasiInput)) {
                    ?>
                            <a class="btn btn-danger btn-xs" id="DelDetail-<?php echo $NoDetail; ?>"><i class="fa-regular fa-trash-can"></i></a>
                    <?php
                        }
                    }
                    ?>
                </td>
            </tr>

            <input type="number" id="IdStockoutDt_viewDetailData-<?php echo $NoDetail; ?>" value="<?php echo $IdStockoutDt; ?>" readonly hidden>
            <input type="number" id="IdProject_viewDetailData-<?php echo $NoDetail; ?>" value="<?php echo $IdProject; ?>" readonly hidden>
            <input type="text" id="IdProjectStockOut_viewDetailData-<?php echo $NoDetail; ?>" value="<?php echo $IdProjectStockOut; ?>" readonly hidden>

            <!-- delete detail -->
            <script>
                $(document).ready(function() {
                    $('#DelDetail-<?php echo $NoDetail; ?>').click(function() {
                        var conf = confirm('are you sure want to delete this data?');
                        var c_IdStockoutDt = $('#IdStockoutDt_viewDetailData-<?php echo $NoDetail; ?>').val();
                        var c_IdProject = $('#IdProject_viewDetailData-<?php echo $NoDetail; ?>').val();
                        var c_IdProjectStockOut = $('#IdProjectStockOut_viewDetailData-<?php echo $NoDetail; ?>').val();

                        if (conf) {
                            if (c_IdStockoutDt == '') {
                                $('#alert').html('<div class="text-warning">Data Biaya tidak boleh kosong</div><br>');
                            } else {
                                $.ajax({
                                    type: 'post',
                                    url: 'Pages/Project/ProjectLogistik/LogistikPerProject/PengeluaranMaterial/SaveDeleteDetailItem.php',
                                    data: {
                                        c_IdStockoutDt: c_IdStockoutDt,
                                        c_IdProject: c_IdProject,
                                        c_IdProjectStockOut: c_IdProjectStockOut,
                                    },
                                    success: function(data) {
                                        if (data == 'kosong') {
                                            $('#alert').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Empty Data !)</div><br>');
                                        } else if (data == 'true') {
                                            FetchRecord();
                                            $('#alert').html('<div class="text-success"><i class="fa-solid fa-square-check"></i> Data Deleted successfully</div><br>');
                                        } else if (data == 'StatusHdBerubah') {
                                            $('#alert').html('<div class="text-warning"><i class="fa-solid fa-square-xmark"></i> FAILED (Delete gagal karena status sudah berubah)</div><br>');
                                        } else {
                                            $('#alert').html('<div class="text-warning">Delete Data Failed</div><br>');
                                        }
                                    }
                                });
                            }
                        }
                    });
                });
            </script>
        <?php
            $NoDetail++;
        }
        ?>
    </tbody>
    <input type="number" id="JumlahDataDetailCek" name="JumlahDataDetailCek" value="<?php echo $NoDetail-1; ?>" readonly hidden>
</table>
<!-- table properties -->
<script>
    $(function() {
        $('#TableItemDetail').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": false,
            "autoWidth": true,
            "responsive": true,
        });
    });
</script>



<?php
