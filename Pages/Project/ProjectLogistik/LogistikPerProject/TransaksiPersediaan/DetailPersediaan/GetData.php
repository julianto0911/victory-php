<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');

$IdHd = mysqli_real_escape_string($koneksi, trim($_POST['c_IdHd']));
$StatusPersHd = mysqli_real_escape_string($koneksi, trim($_POST['c_StatusPersHd']));


if ($IdHd) {
?>

    <div id="ResultId">
        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-sm table-hover" style="width: 100%;" id="EmpListTableid">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID</th>
                                <th>Item Code</th>
                                <th>Brand</th>
                                <th>Name</th>
                                <th>Desctiption</th>
                                <th>Owner</th>
                                <th class="text-center">In/Out</th>
                                <th class="text-right">Qty</th>
                                <th class="text-right">Unit Price</th>
                                <th class="text-right">Line Amount</th>
                                <th class="text-right" style="width: 3%;"></th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $No = 1;
                            $Gt_all = 0;
                            $q10 = mysqli_query($koneksi, "SELECT
                                                            tr_persediaan_dt.IdDt,
                                                            tr_persediaan_dt.IdBarang,
                                                            ms_inventory_barang.NmBarang,
                                                            ms_inventory_merek.NmMsMerek,
                                                            tr_persediaan_dt.KetPersDt,
                                                            tr_persediaan_dt.Qty,
                                                            tr_persediaan_dt.Hpp,
                                                            tr_persediaan_dt.MasukKeluar,
                                                            tr_persediaan_dt.IdOwner,
                                                            tr_project.NmProject AS NmOwner
                                                        FROM
                                                            tr_persediaan_dt
                                                            JOIN ms_inventory_barang ON tr_persediaan_dt.IdBarang = ms_inventory_barang.IdBarang
                                                            JOIN ms_inventory_merek ON ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek
                                                            JOIN tr_project ON tr_persediaan_dt.IdOwner = tr_project.IdProject
                                                        WHERE
                                                            tr_persediaan_dt.IdHd = '$IdHd'
                                                    ");

                            while ($data_q10 = mysqli_fetch_assoc($q10)) {
                                $IdDt = $data_q10['IdDt'];
                                $IdBarang = $data_q10['IdBarang'];
                                $NmBarang = $data_q10['NmBarang'];
                                $NmMsMerek  = $data_q10['NmMsMerek'];
                                $IdOwner  = $data_q10['IdOwner'];
                                $NmOwner = $data_q10['NmOwner'];

                                $MasukKeluar  = $data_q10['MasukKeluar'];
                                if ($MasukKeluar == 'M') {
                                    $MasukKeluarKata = '<i class="fa-solid fa-square-plus text-success"></i>';
                                } else if ($MasukKeluar == 'K') {
                                    $MasukKeluarKata = '<i class="fa-solid fa-square-minus text-danger"></i>';
                                }

                                $KetPersDt  = $data_q10['KetPersDt'];
                                $Qty  = $data_q10['Qty'];
                                $Hpp  = $data_q10['Hpp'];
                                $LineAmount = $Qty * $Hpp;

                                $Gt_all = $Gt_all + $LineAmount;

                                //id owner


                                echo "
                                        <tr>
                                            <td>$No</td>
                                            <td>$IdDt</td>
                                            <td>$IdBarang</td>
                                            <td>$NmMsMerek</td>
                                            <td>$NmBarang</td>
                                            <td>$KetPersDt</td>
                                            <td>$IdOwner - $NmOwner</td>
                                            <td class='text-center'>$MasukKeluarKata</td>
                                            <td class='text-right'>" . number_format($Qty, 2) . "</td>
                                            <td class='text-right'>" . number_format($Hpp, 2) . "</td>
                                            <td class='text-right'>" . number_format($LineAmount, 2) . "</td>
                                            <td class='text-right'>
                                    ";

                                if ($StatusPersHd == 'a') {
                                    echo "<a class='btn btn-danger btn-xs btn-delete-detail' data-id='$IdDt' title='delete'><i class='fa-solid fa-trash-can'></i></a>";
                                }

                                echo "
                                            </td>
                                        </tr>
                                    ";
                                $No++;
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="10">TOTAL</th>
                                <th class='text-right'><?php echo number_format($Gt_all, 2); ?></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <input id="Gt_all" value="<?php echo $Gt_all; ?>" name="Gt_all" hidden readonly>

                <!-- Delete detail data -->
                <script type="text/javascript">
                    $(document).ready(function() {
                        $('.btn-delete-detail').click(function() {
                            let IdDt = $(this).data('id');

                            if (confirm('Yakin ingin menghapus item ini?')) {
                                $.ajax({
                                    url: 'Pages/Project/ProjectLogistik/LogistikPerProject/TransaksiPersediaan/DetailPersediaan/Save_DelDetail.php',
                                    type: 'POST',
                                    data: {
                                        IdDt: IdDt
                                    },
                                    success: function(response) {
                                        if (response.trim() === 'success') {
                                            FetchRecord();
                                            $('#Pesan').html('');
                                            Swal.fire({
                                                position: "top-end",
                                                icon: 'success',
                                                title: 'Success',
                                                timer: 3000, // Menutup otomatis dalam 3 detik
                                                timerProgressBar: true,
                                                showConfirmButton: false,
                                                toast: true,
                                                color: "#ffffff",
                                                html: `<b>Item deleted successfully.<br> 商品已成功删除 </b>`,
                                                customClass: {
                                                    popup: 'swal2-custom-popup'
                                                }
                                            });
                                        } else {
                                            alert('Gagal menghapus data.');
                                        }
                                    },
                                    error: function() {
                                        alert('Terjadi kesalahan AJAX.');
                                    }
                                });
                            }
                        });
                    });
                </script>

            </div>
        </div>
    </div>

<?php
}
