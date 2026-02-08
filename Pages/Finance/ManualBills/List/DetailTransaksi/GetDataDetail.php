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

//DETAIL BARANG

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');


date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

$IdMvb = mysqli_real_escape_string($koneksi, trim($_POST['f_IdMvb_Index']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['f_TabWindow']));
$StatusMvbDba = mysqli_real_escape_string($koneksi, trim($_POST['f_StatusMvbDba']));

?>

<div class="card card-outline card-warning">
    <div class="card-header">
        <h3 class="card-title text-sm">Transaction Detail</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times fa-xs"></i>
            </button>
        </div>
    </div>

    <div class="card-body">
        <table class="table table-sm table-hover" style="width: 100%;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Description</th>
                    <th>Account</th>
                    <th>Budgeting</th>
                    <th class="text-right">Dpp Full</th>
                    <th class="text-right">Dpp Atas PPN</th>
                    <th class="text-right">Ppn</th>
                    <th class="text-right">Pph</th>
                    <th class="text-right">Subtotal</th>
                    <th class="text-right"></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $No = 1;
                $Gt_Dpp = 0;
                $Gt_Ppn = 0;
                $Gt_Pph = 0;
                $Gt_Subtotal = 0;
                $Gt_DppLain = 0;

                $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_manualbill_dt.IdMvbDt,
                                                    tr_manualbill_dt.NmDetailMvb,
                                                    tr_manualbill_dt.KdCoaDetail,
                                                    tr_manualbill_dt.NilaiDpp,
                                                    tr_manualbill_dt.IdPpn,
                                                    tr_manualbill_dt.IdPph,
                                                    tr_manualbill_dt.NilaiPpn,
                                                    tr_manualbill_dt.NilaiPph,
                                                    mscoa4_detail.NmCoaDetail,
                                                    tr_manualbill_dt.Subtotal,
                                                    tr_manualbill_dt.KdMsCoaProjectDt,
                                                    tr_manualbill.IdTrRapHd,
                                                    tr_manualbill_dt.NilaiDppLain
                                                FROM
                                                    tr_manualbill_dt,
                                                    mscoa4_detail,
                                                    tr_manualbill
                                                WHERE
                                                    tr_manualbill_dt.IdMvb = '$IdMvb' AND
                                                    mscoa4_detail.KdCoaDetail = tr_manualbill_dt.KdCoaDetail AND
                                                    tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb
                                            ");

                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $IdMvbDt = $data_q1['IdMvbDt'];
                    $NmDetailMvb = $data_q1['NmDetailMvb'];
                    $KdCoaDetail = $data_q1['KdCoaDetail'];
                    $NilaiDpp = $data_q1['NilaiDpp'];
                    $IdPpn = $data_q1['IdPpn'];
                    $IdPph = $data_q1['IdPph'];
                    $NilaiPpn = $data_q1['NilaiPpn'];
                    $NilaiPph = $data_q1['NilaiPph'];
                    $NilaiPph = $data_q1['NilaiPph'];
                    $NmCoaDetail = $data_q1['NmCoaDetail'];
                    $Subtotal = $data_q1['Subtotal'];

                    $IdTrRapHd = $data_q1['IdTrRapHd'];
                    $KdMsCoaProjectDt = $data_q1['KdMsCoaProjectDt'];
                    //filter

                    $NilaiDppLain = $data_q1['NilaiDppLain'];


                    if ($IdTrRapHd != 'NoRap') {
                        $q10 = mysqli_query($koneksi, "SELECT
                                                            NmMsCoaProjectDt
                                                        FROM
                                                            ms_coa_project_dt
                                                        WHERE
                                                            KdMsCoaProjectDt  = '$KdMsCoaProjectDt'
                                                    ");
                        $data_q10 = mysqli_fetch_assoc($q10);
                        $NmMsCoaProjectDt = $data_q10['NmMsCoaProjectDt'];
                    } else {
                        $NmMsCoaProjectDt = $data_q1['NmMsCoaProjectDt'];
                    }

                    $qPpn = mysqli_query($koneksi, "SELECT
                                                    KetTax AS KetPpn
                                                FROM
                                                    ms_tax
                                                WHERE
                                                    ms_tax.IdTax = '" . $IdPpn . "'
                                                ");
                    $data_qPpn = mysqli_fetch_array($qPpn);
                    $KetPpn = $data_qPpn['KetPpn'];

                    //PPH
                    $qPph = mysqli_query($koneksi, "SELECT
                                                    KetTax AS KetPph
                                                FROM
                                                    ms_tax
                                                WHERE
                                                    ms_tax.IdTax = '" . $IdPph . "'
                                                ");
                    $data_qPph = mysqli_fetch_array($qPph);
                    $KetPph = $data_qPph['KetPph'];

                    $Gt_Dpp =  $Gt_Dpp + $NilaiDpp;
                    $Gt_Ppn = $Gt_Ppn + $NilaiPpn;
                    $Gt_Pph = $Gt_Pph + $NilaiPph;
                    $Gt_Subtotal = $Gt_Subtotal + $Subtotal;

                    $Gt_DppLain = $Gt_DppLain +  $NilaiDppLain;

                ?>
                    <tr>
                        <td scope="row"><?php echo $No; ?></td>
                        <td><?php echo $NmDetailMvb; ?></td>
                        <td>
                            <?php echo $KdCoaDetail; ?><br>
                            <quote class="text-muted"><?php echo $NmCoaDetail; ?></quote>
                        </td>
                        <td>
                            <?php
                            if ($KdMsCoaProjectDt == 0) {
                                echo 'Open Budget';
                            } else {
                                echo $KdMsCoaProjectDt . '<br>';
                                echo '<quote class="text-muted">' . ucfirst(strtolower($NmMsCoaProjectDt)) . '</quote>';
                            }
                            ?>
                        </td>
                        <td class="text-right"><?php echo number_format($NilaiDpp, 2, ',', '.'); ?></td>
                        <td class="text-right"><?php echo number_format($NilaiDppLain, 2, ',', '.'); ?></td>
                        <td class="text-right">
                            <?php echo number_format($NilaiPpn, 2, ',', '.'); ?><br>
                            <quote class="text-muted"><?php echo $KetPpn; ?></quote>
                        </td>
                        <td class="text-right">
                            <?php echo number_format($NilaiPph, 2, ',', '.'); ?><br>
                            <quote class="text-muted"><?php echo $KetPph; ?></quote>
                        </td>
                        <td class="text-right"><?php echo number_format($Subtotal, 2, ',', '.'); ?></td>
                        <td class="text-right">
                            <?php
                            if ($StatusMvbDba == 'a') {
                            ?>
                                <a class="btn btn-danger btn-xs" id="DelDetail-<?php echo $No; ?>"><i class="fa-regular fa-trash-can"></i></a>
                            <?php
                            }
                            ?>
                        </td>
                    </tr>

                    <input type="text" id="IdMvbDt_view-<?php echo $No; ?>" name="IdMvbDt_view-<?php echo $No; ?>" value="<?php echo $IdMvbDt; ?>" hidden readonly>

                    <!-- delete detail -->
                    <script>
                        $(document).ready(function() {
                            $('#DelDetail-<?php echo $No; ?>').click(function() {
                                var conf = confirm('are you sure want to delete this data?');

                                //default
                                var TabWindow = $('#TabWindow_Index').val();
                                var IdMvb = $('#IdMvb_Index').val();

                                //content
                                var IdMvbDt = $('#IdMvbDt_view-<?php echo $No; ?>').val();


                                if (conf) {
                                    if (IdMvbDt == '') {
                                        $('#alertDetail').html('<div class="text-danger">Data tidak boleh kosong</div>');
                                    } else {
                                        $.ajax({
                                            type: 'post',
                                            url: 'Pages/Finance/ManualBills/List/DetailTransaksi/Save_DelDetailData.php',
                                            data: {
                                                c_TabWindow: TabWindow,
                                                c_IdMvb: IdMvb,
                                                c_IdMvbDt: IdMvbDt,
                                            },
                                            success: function(data) {
                                                if (data == 'kosong') {
                                                    $('#alertDetail').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Empty Data !)</div>');
                                                } else if (data == 'true') {
                                                    FetchRecord();
                                                    $('#alertDetail').html('<div class="text-success"><i class="fa-solid fa-square-check"></i> Data deleted successfully</div>');
                                                } else if (data == 'StatusBerubah') {
                                                    $('#alertDetail').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Status transaksi berubah)</div>');
                                                } else {
                                                    $('#alertDetail').html('<div class="text-danger">Add Data Failed</div>');
                                                }

                                                $("#BtnReset_AddDetail-<?php echo $IdPrelim1; ?>").click();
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
                    <th colspan="4">TOTAL</th>
                    <th class="text-right"><?php echo number_format($Gt_Dpp, 2, ',', '.'); ?></th>
                    <th class="text-right"><?php echo number_format($Gt_DppLain, 2, ',', '.'); ?></th>
                    <th class="text-right"><?php echo number_format($Gt_Ppn, 2, ',', '.'); ?></th>
                    <th class="text-right"><?php echo number_format($Gt_Pph, 2, ',', '.'); ?></th>
                    <th class="text-right"><?php echo number_format($Gt_Subtotal, 2, ',', '.'); ?></th>
                    <th></th>
                </tr>
            </tfoot>

            <input type="text" id="Gt_DppLain" name="Gt_DppLain" value="<?php echo $Gt_DppLain; ?>" hidden readonly>
            <input type="text" id="Gt_Dpp" name="Gt_Dpp" value="<?php echo $Gt_Dpp; ?>" hidden readonly>
            <input type="text" id="Gt_Ppn" name="Gt_Ppn" value="<?php echo $Gt_Ppn; ?>" hidden readonly>
            <input type="text" id="Gt_Pph" name="Gt_Pph" value="<?php echo $Gt_Pph; ?>" hidden readonly>
            <input type="text" id="Gt_Subtotal" name="Gt_Subtotal" value="<?php echo $Gt_Subtotal; ?>" hidden readonly>
        </table>
    </div>
</div>