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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');


date_default_timezone_set('Asia/Jakarta');


$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FromAddDetail']));
$IdPrelim1 = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelim1_FromAddDetail'])); //IdDpo2
$IdPrelimTgl = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimTgl_FromAddDetail'])); //IdDpo1
$StatusPerTgl = mysqli_real_escape_string($koneksi, trim($_POST['StatusPerTgl_FromAddDetail']));

//echo 'IdProject = ' . $IdProject . '<br>';
//echo 'IdPrelim1 = ' . $IdPrelim1 . '<br>';
//echo 'IdPrelimTgl = ' . $IdPrelimTgl . '<br>';
//echo 'StatusPerTgl = ' . $StatusPerTgl . '<br>';

/*
if ($StatusPerTgl == 'a') {
?>
    <div class="row">
        <div class="col-sm">
            <?php
            include 'View_Saldo.php';
            ?>
        </div>
    </div>
<?php
}
*/

//mengambil data dari tr_dpo_3
$q1 = mysqli_query($koneksi, "SELECT
                                    tr_dpo_3.IdDpo3,
                                    tr_dpo_3.IdBarang,
                                    tr_dpo_3.NilaiDpp,
                                    tr_dpo_3.IdPpn,
                                    tr_dpo_3.IdPph,
                                    tr_dpo_3.NilaiPpn,
                                    tr_dpo_3.NilaiPph,
                                    tr_dpo_3.Totalkeluar,
                                    tr_dpo_3.StatusDpo3,
                                    tr_dpo_3.Qty,
                                    tr_dpo_3.SubtotalDpp,
                                    ms_inventory_barang.KdMsCoaProjectDt AS CoaBudgetRap,
                                    ms_coa_project_dt.NmMsCoaProjectDt AS NmCoaBudgetRap,
                                    ms_inventory_barang.NmBarang,
                                    tr_dpo_3.KetDpo3,
                                    ms_item_satuan.NmMsItemSat,
                                    tr_dpo_3.FotoBarang,
                                    ms_inventory_merek.NmMsMerek,
                                    ms_inventory_barang.KetBarang
                                FROM
                                    tr_dpo_3,
                                    ms_inventory_barang,
                                    ms_coa_project_dt,
                                    ms_item_satuan,
                                    ms_inventory_merek
                                WHERE
                                    tr_dpo_3.IdDpo2 = '" . $IdPrelim1 . "' AND
                                    tr_dpo_3.IdProject = '" . $IdProject . "' AND
                                    tr_dpo_3.StatusDpo3 = 'a' AND
                                    ms_inventory_barang.IdBarang = tr_dpo_3.IdBarang AND
                                    ms_coa_project_dt.KdMsCoaProjectDt = ms_inventory_barang.KdMsCoaProjectDt AND
                                    ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                    ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek  
                                ORDER BY
                                    tr_dpo_3.IdDpo3 DESC
                                ");
$ada_datadetail = mysqli_num_rows($q1);

if ($ada_datadetail <= 0) {
    echo 'There is no record for this section';
} else {
?>
    <table class="table table-sm table-hover" style="width: 100%;">
        <thead>
            <tr>
                <th>No</th>
                <th class="text-left col-sm-2">Picture</th>
                <th>Name</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Unit Price</th>
                <th class="text-right">Amount</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php
            $NoUrutDetail = 1;

            $Gt_Dpp = 0;
            $Gt_Ppn = 0;
            $Gt_Pph = 0;
            $Gt_All = 0;

            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $IdPrelimReqDt = $data_q1['IdDpo3'];
                $IdMsPrelim = $data_q1['IdBarang'];
                $NmMsPrelim  = $data_q1['NmBarang'];
                $NilaiDpp   = $data_q1['NilaiDpp'];
                $JumlahKeluar = $data_q1['Totalkeluar'];
                $KetPrelimReq  = $data_q1['KetDpo3'];

                $CoaBudgetRap = $data_q1['CoaBudgetRap'];
                $NmCoaBudgetRap = $data_q1['NmCoaBudgetRap'];

                $Qty  = $data_q1['Qty'];
                $SubtotalDpp  = $data_q1['SubtotalDpp'];
                $NmMsItemSat  = $data_q1['NmMsItemSat'];

                //PPN
                $NilaiPpn = $data_q1['NilaiPpn'];
                $IdPpn   = $data_q1['IdPpn'];
                $qPpn = mysqli_query($koneksi, "SELECT
                                                    KetTax AS KetPpn,
                                                    NilaiTax AS PersenPpn
                                                FROM
                                                    ms_tax
                                                WHERE
                                                    ms_tax.IdTax = '" . $IdPpn . "'
                                                ");
                $data_qPpn = mysqli_fetch_array($qPpn);
                $KetPpn = $data_qPpn['KetPpn'];
                $PersenPpn = $data_qPpn['PersenPpn'];

                //PPH
                $NilaiPph = $data_q1['NilaiPph'];
                $IdPph   = $data_q1['IdPph'];
                $qPph = mysqli_query($koneksi, "SELECT
                                                    KetTax AS KetPph,
                                                    NilaiTax AS PersenPph
                                                FROM
                                                    ms_tax
                                                WHERE
                                                    ms_tax.IdTax = '" . $IdPph . "'
                                                ");
                $data_qPph = mysqli_fetch_array($qPph);
                $KetPph = $data_qPph['KetPph'];
                $PersenPph = $data_qPph['PersenPph'];

                //grandtotal
                $Gt_Dpp = $Gt_Dpp  + $SubtotalDpp;
                $Gt_Ppn = $Gt_Ppn + $NilaiPpn;
                $Gt_Pph = $Gt_Pph + $NilaiPph;
                $Gt_All = $Gt_All + $JumlahKeluar;

                $FotoBarang = $data_q1['FotoBarang'];
                $NmMsMerek = $data_q1['NmMsMerek'];
                $KetBarang = $data_q1['KetBarang'];


            ?>
                <tr>
                    <td><?php echo $IdPrelimReqDt; ?></td>
                    <td class="text-left">
                        <?php
                        if ($FotoBarang) {
                        ?>
                            <a class="example-image-link text-info" href="UploadFile/Project/Material/Dpo/FotoBarang/<?php echo $IdProject; ?>/<?php echo $FotoBarang; ?>" data-lightbox="example-set"><img class="img-thumbnail" src="UploadFile/Project/Material/Dpo/FotoBarang/<?php echo $IdProject; ?>/<?php echo $FotoBarang; ?>"></a>
                        <?php
                        } else {
                            echo '<img src="<?php echo IMAGES_BASE_PATH; ?>/NoImageRed.jpg" class="img-thumbnail">';
                        }
                        ?>
                    </td>
                    <td>
                        <blockquote class='bg-dark quote-info mt-0'>
                            <div class='row'>
                                <div class='col'><?php echo $IdMsPrelim; ?></div>
                            </div>
                            <div class='row'>
                                <div class='col'><b><?php echo strtoupper($NmMsMerek); ?></b> - <?php echo $NmMsPrelim; ?></div>
                            </div>
                            <div class='row'>
                                <div class='col'>
                                    <quote class="text-muted"><?php echo $KetBarang; ?></quote>
                                </div>
                            </div>
                        </blockquote>

                        <quote class="text-muted"><i><?php echo $KetPrelimReq; ?></i></quote><br>
                        <quote class="text-muted"><i class="fa-solid fa-check text-success"></i> <?php echo $CoaBudgetRap . ' - ' . $NmCoaBudgetRap; ?> </quote>
                    </td>
                    <td class="text-right">
                        <?php echo number_format($Qty, 2, ',', '.'); ?> <?php echo $NmMsItemSat; ?><br>
                    </td>
                    <td class="text-right">
                        <?php echo number_format($NilaiDpp, 2, ',', '.'); ?><br>
                    </td>
                    <td class="text-right">
                        <?php echo number_format($JumlahKeluar, 2, ',', '.'); ?>
                    </td>
                    <td class="text-right">
                        <?php
                        if ($StatusPerTgl == 'a' and in_array('109_y', $ValidasiInput)) {
                        ?>
                            <a class="btn btn-danger btn-xs" id="DelDetail-<?php echo $IdPrelimReqDt; ?>"><i class="fa-regular fa-trash-can"></i></a>
                        <?php
                        }
                        ?>
                    </td>
                </tr>

                <input type="number" id="IdPrelimReqDt_viewDetailData-<?php echo $IdPrelimReqDt; ?>" value="<?php echo $IdPrelimReqDt; ?>" readonly hidden>
                <input type="text" id="FotoBarang_viewDetailData-<?php echo $IdPrelimReqDt; ?>" value="<?php echo $FotoBarang; ?>" readonly hidden>


                <!-- delete detail -->
                <script>
                    $(document).ready(function() {
                        $('#DelDetail-<?php echo $IdPrelimReqDt; ?>').click(function() {
                            var conf = confirm('are you sure want to delete this data?');
                            var IdPrelimReqDt_viewDetailData = $('#IdPrelimReqDt_viewDetailData-<?php echo $IdPrelimReqDt; ?>').val();
                            var IdPrelim1_viewDetailData = $('#IdPrelim1_viewDetailData').val();
                            var IdProject_viewDetailData = $('#IdProject_viewDetailData').val();
                            var IdPrelimTgl_viewDetailData = $('#IdPrelimTgl_viewDetailData').val();
                            var FotoBarang_viewDetailData = $('#FotoBarang_viewDetailData-<?php echo $IdPrelimReqDt; ?>').val();


                            if (conf) {
                                if (IdPrelimReqDt_viewDetailData == '') {
                                    $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-danger">Data Biaya tidak boleh kosong</div><br>');
                                } else {
                                    $.ajax({
                                        type: 'post',
                                        url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/AddNewData/SaveDeleteDetailData.php',
                                        data: {
                                            c_IdPrelimReqDt: IdPrelimReqDt_viewDetailData,
                                            c_IdPrelim1: IdPrelim1_viewDetailData,
                                            c_IdPrelimTgl: IdPrelimTgl_viewDetailData,
                                            c_IdProject: IdProject_viewDetailData,
                                            c_FotoBarang: FotoBarang_viewDetailData,
                                        },
                                        success: function(data) {
                                            if (data == 'kosong') {
                                                $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Empty Data !)</div><br>');
                                            } else if (data == 'true') {
                                                FetchRecord(<?php echo $IdPrelim1; ?>);
                                                $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-success"><i class="fa-solid fa-square-check"></i> Data successfully saved</div><br>');
                                            } else if (data == 'StatusTr_prelim_1Berubah') {
                                                $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Status Tanggal Berubah)</div><br>');
                                            } else if (data == 'StatusTr_prelim_Berubah') {
                                                $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Status Foto Berubah)</div><br>');
                                            } else {
                                                $('#alert-<?php echo $IdPrelim1; ?>').html('<div class="text-danger">Add Data Failed</div><br>');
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
                $NoUrutDetail++;
            }
            ?>

            <input type="number" id="IdPrelim1_viewDetailData" value="<?php echo $IdPrelim1; ?>" readonly hidden>
            <input type="number" id="IdPrelimTgl_viewDetailData" value="<?php echo $IdPrelimTgl; ?>" readonly hidden>
            <input type="number" id="IdProject_viewDetailData" value="<?php echo $IdProject; ?>" readonly hidden>

        </tbody>
        <tfoot>
            <tr>
                <th colspan="5">GRAND TOTAL</th>
                <th class="text-right"><?php echo number_format($Gt_Dpp, 2, ',', '.'); ?></th>
                <th></th>
            </tr>
        </tfoot>
    </table>

    <style>
        blockquote.quote-info {
            border-left: 3px solid #17a2b8;
            padding-left: 1rem;
            margin: 1rem 0;
        }

        blockquote.quote-danger {
            border-left: 3px solid #17a2b8;
            padding-left: 1rem;
            margin: 1rem 0;
        }
    </style>
<?php
}
