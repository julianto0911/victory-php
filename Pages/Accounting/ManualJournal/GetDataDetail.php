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

include('../../../Connection/DbaConnection.php');
include('../../../Library/inc.session.php');
include('../../../Function/DateToIndo.php');
include('../../../Function/TglMysql_Vuk.php');
include('../../../Function/Enkripsi/function.php');
include('../../../Function/DatePendek.php');
include('../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdGlHd = mysqli_real_escape_string($koneksi, trim($_POST['IdGlHd_view']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindow_view']));
$StatusGlHd = mysqli_real_escape_string($koneksi, trim($_POST['StatusGlHd_Index']));

$q1 = mysqli_query($koneksi, "SELECT
                                    tr_gl_dt.IdGlDt,
                                    tr_gl_dt.KdCoaDetail,
                                    tr_gl_dt.IdProject,
                                    tr_gl_dt.Posisi,
                                    tr_gl_dt.NilaiDt,
                                    tr_gl_dt.KetGlDt,
                                    mscoa4_detail.NmCoaDetail,
                                    tr_project.NmProject
                                FROM
                                    tr_gl_dt,
                                    mscoa4_detail,
                                    tr_project
                                WHERE
                                    tr_gl_dt.IdGlHd = '$IdGlHd' AND
                                    tr_gl_dt.KdCoaDetail = mscoa4_detail.KdCoaDetail AND
                                    tr_gl_dt.IdProject = tr_project.IdProject
                                ORDER BY 
                                    tr_gl_dt.IdGlDt
                            ");
$ada_datadetail = mysqli_num_rows($q1);



if ($ada_datadetail <= 0) {
    echo '<input type="checkbox" value="true" name="Balance" onclick="return false;" required>';
    echo 'There is no record for this section';
} else {
?>
    <table class="table table-sm table-hover" style="width: 100%;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Description</th>
                <th>Project</th>
                <th>Acc No</th>
                <th>Acc Name</th>
                <th class="text-right text-success">DEBIT</th>
                <th class="text-right text-danger">CREDIT</th>
                <th class="text-right"></th>
            </tr>
        </thead>
        <tbody>
            <?php
            $Gt_D = 0;
            $Gt_C = 0;
            $No = 1;
            while ($data_q2 = mysqli_fetch_array($q1)) {
                $IdGlDt = $data_q2['IdGlDt'];
                $KdCoaDetail = $data_q2['KdCoaDetail'];
                $NmCoaDetail = $data_q2['NmCoaDetail'];
                $IdProject = $data_q2['IdProject'];
                $NmProject = $data_q2['NmProject'];
                $KetGlDt = $data_q2['KetGlDt'];
                $Posisi = $data_q2['Posisi'];
                $NilaiDt = $data_q2['NilaiDt'];

                if ($Posisi == 'D') {
                    $Logo = '<i class="fa-solid fa-bookmark text-success"></i> ';
                } else {
                    $Logo = '<i class="fa-solid fa-bookmark text-danger"></i> ';
                }

            ?>
                <tr>
                    <td><?php echo $IdGlDt; ?></td>
                    <td><?php echo $KetGlDt; ?></td>
                    <td><?php echo $IdProject . '-' . $NmProject; ?></td>
                    <td><?php echo $Logo . ' ' . $KdCoaDetail; ?></td>
                    <td><?php echo $NmCoaDetail; ?></td>
                    <td class=" text-right">
                        <?php
                        if ($Posisi == 'D') {
                            $Gt_D = $Gt_D + $NilaiDt;
                            echo number_format($NilaiDt, 2, ',', '.');
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>
                    <td class="text-right">
                        <?php
                        if ($Posisi == 'C') {
                            $Gt_C = $Gt_C + $NilaiDt;
                            echo number_format($NilaiDt, 2, ',', '.');
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>
                    <td class="text-right">
                        <?php
                        if ($StatusGlHd == 'a' or $StatusGlHd == 'b') {
                        ?>
                            <a class="btn btn-danger btn-xs" id="DelDetail-<?php echo $No; ?>"><i class="fa-regular fa-trash-can"></i></a>
                        <?php
                        }
                        ?>
                    </td>
                </tr>

                <input type="text" id="IdGlDt_view-<?php echo $No; ?>" value="<?php echo $IdGlDt; ?>" hidden readonly>

                <!-- delete detail -->
                <script>
                    $(document).ready(function() {
                        $('#DelDetail-<?php echo $No; ?>').click(function() {
                            var conf = confirm('are you sure want to delete this data?');
                            var IdGlDt_view = $('#IdGlDt_view-<?php echo $No; ?>').val();
                            var IdGlHd_view = $('#IdGlHd_view').val();


                            if (conf) {
                                if (IdGlDt_view == '') {
                                    $('#alertDt').html('<div class="text-danger">Detail tidak boleh kosong</div><br>');
                                } else {
                                    $.ajax({
                                        type: 'post',
                                        url: 'Pages/Accounting/ManualJournal/DeleteDetail.php',
                                        data: {
                                            c_IdGlDt: IdGlDt_view,
                                            c_IdGlHd: IdGlHd_view,
                                        },
                                        success: function(data) {
                                            if (data == 'kosong') {
                                                $('#alert').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Empty Data !)</div><br>');
                                            } else if (data == 'true') {
                                                FetchRecord();
                                                $('#alert').html('<div class="text-success"><i class="fa-solid fa-square-check"></i> Data deleted successfully</div><br>');
                                            } else if (data == 'StatusBerubah') {
                                                $('#alert').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Status Transaksi Berubah)</div><br>');
                                            } else {
                                                $('#alert').html('<div class="text-danger">Data Delete Failed</div><br>');
                                            }

                                            $("#BtnResetDt").click();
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
            ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5">TOTAL</th>
                <th class="text-right"><?php echo number_format($Gt_D, 2, ',', '.'); ?></th>
                <th class="text-right"><?php echo number_format($Gt_C, 2, ',', '.'); ?></th>
                <th class="text-right">
                    <?php
                    if (abs($Gt_C - $Gt_D) < 0.00001 && $Gt_C > 0) {
                        echo '<input type="checkbox" value="true" name="Balance" checked onclick="return false;" required>';
                    } else {
                        echo '<input type="checkbox" value="true" name="Balance" onclick="return false;" required>';
                    }
                    ?>
                </th>
            </tr>
        </tfoot>
    </table>

<?php
}
