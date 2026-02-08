<?php
error_reporting(0);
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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdInvHd = mysqli_real_escape_string($koneksi, trim($_POST['IdInvHd']));
$NilaiPpn = mysqli_real_escape_string($koneksi, trim($_POST['NilaiPpn_Index']));
$NilaiPph = mysqli_real_escape_string($koneksi, trim($_POST['NilaiPph_Index']));
$StatusInvHd = mysqli_real_escape_string($koneksi, trim($_POST['StatusInvHd_Index']));
$KoefDpp_Index = mysqli_real_escape_string($koneksi, trim($_POST['KoefDpp_Index']));
$NmTax_Index = mysqli_real_escape_string($koneksi, trim($_POST['NmTax_Index']));
$KetTax_Index = mysqli_real_escape_string($koneksi, trim($_POST['KetTax_Index']));
//$DppNilaiLain  = mysqli_real_escape_string($koneksi, trim($_POST['DppNilaiLain_Index']));


//echo 'DppNilaiLain = ' . $DppNilaiLain . '<br>';
//echo 'StatusInvHd = ' . $StatusInvHd . '<br>';
//echo 'KetTax_Index = ' . $KetTax_Index . '<br>';

$q10 = mysqli_query($koneksi, "SELECT
                                    tr_inv_dt.IdInvDt,
                                    tr_inv_dt.KdCoaInvDt,
                                    mscoa4_detail.NmCoaDetail,
                                    tr_inv_dt.NmInvDt,
                                    ms_item_satuan.NmMsItemSat,
                                    tr_inv_dt.QtyInvDt,
                                    tr_inv_dt.UnitPriceInvDt,
                                    tr_inv_dt.SubtotalInvDt,
                                    tr_inv_dt.NoKontrak
                                FROM
                                    tr_inv_dt,
                                    mscoa4_detail,
                                    ms_item_satuan
                                WHERE
                                    tr_inv_dt.IdInvHd = '$IdInvHd' AND
                                    mscoa4_detail.KdCoaDetail = tr_inv_dt.KdCoaInvDt AND
                                    ms_item_satuan.IdMsItemSat  = tr_inv_dt.IdMsItemSat
                                ");
$Ada_q10 = mysqli_num_rows($q10);

if ($Ada_q10 <= 0) {
    echo 'No detail data';
} else {

?>
    <table class="table table-sm table-hover" style="width: 100%;">
        <thead>
            <tr>
                <th>No</th>
                <th>Account</th>
                <th>Description</th>
                <th>Contract</th>
                <th>Uom</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Unit Price</th>
                <th class="text-right">Line Amount</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <input type="text" id="IdInvHd_v_detail" value="<?php echo $IdInvHd; ?>" readonly hidden>
            <?php
            $No = 1;
            $Gt_Dpp = 0;
            while ($data_q10 = mysqli_fetch_assoc($q10)) {
                $IdInvDt = $data_q10['IdInvDt'];
                $KdCoaInvDt = $data_q10['KdCoaInvDt'];
                $NmCoaDetail = $data_q10['NmCoaDetail'];
                $NmInvDt = $data_q10['NmInvDt'];
                $NmMsItemSat  = $data_q10['NmMsItemSat'];

                $QtyInvDt  = $data_q10['QtyInvDt'];
                $UnitPriceInvDt  = $data_q10['UnitPriceInvDt'];
                $SubtotalInvDt  = $data_q10['SubtotalInvDt'];

                $NoKontrak  = $data_q10['NoKontrak'];

                $Gt_Dpp = $Gt_Dpp + $SubtotalInvDt;

                $TotalInvoice = $Gt_Dpp + $NilaiPpn + $NilaiPph;

            ?>
                <tr>
                    <td scope="row"><?php echo $No; ?></td>
                    <td><?php echo $KdCoaInvDt . ' - ' . $NmCoaDetail; ?></td>
                    <td><?php echo $NmInvDt; ?></td>
                    <td><?php echo $NoKontrak; ?></td>
                    <td><?php echo $NmMsItemSat; ?></td>
                    <td class="text-right"><?php echo number_format($QtyInvDt, 2, ',', '.'); ?></td>
                    <td class="text-right"><?php echo number_format($UnitPriceInvDt, 2, ',', '.'); ?></td>
                    <td class="text-right"><?php echo number_format($SubtotalInvDt, 2, ',', '.'); ?></td>
                    <td class="text-right">
                        <?php
                        if ($StatusInvHd == 'a') {
                        ?>
                            <a class="btn btn-danger btn-xs" id="DelDetail-<?php echo $No; ?>"><i class="fa-regular fa-trash-can"></i></a>
                        <?php
                        }
                        ?>
                    </td>
                </tr>

                <input type="number" id="IdInvDt_v_detail-<?php echo $No; ?>" value="<?php echo $IdInvDt; ?>" readonly hidden>

                <!-- delete detail -->
                <script>
                    $(document).ready(function() {
                        $('#DelDetail-<?php echo $No; ?>').click(function() {
                            var conf = confirm('are you sure want to delete this data?');
                            var IdInvDt_v_detail = $('#IdInvDt_v_detail-<?php echo $No; ?>').val();
                            var IdInvHd_v_detail = $('#IdInvHd_v_detail').val();


                            if (conf) {
                                if (IdInvDt_v_detail == '') {
                                    $('#alertDt').html('<div class="text-danger">Detail tidak boleh kosong</div><br>');
                                } else {
                                    $.ajax({
                                        type: 'post',
                                        url: 'Pages/Finance/SalesInvoice/NewInv/Save_DelDetailInv.php',
                                        data: {
                                            c_IdInvDt: IdInvDt_v_detail,
                                            c_IdInvHd: IdInvHd_v_detail,
                                        },
                                        success: function(data) {
                                            if (data == 'kosong') {
                                                $('#alertDt').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Empty Data !)</div><br>');
                                            } else if (data == 'true') {
                                                FetchRecord();
                                                $('#alertDt').html('<div class="text-success"><i class="fa-solid fa-square-check"></i> Data deleted successfully</div><br>');
                                            } else if (data == 'StatusBerubah') {
                                                $('#alertDt').html('<div class="text-danger"><i class="fa-solid fa-square-xmark"></i> FAILED (Status Transaksi Berubah)</div><br>');
                                            } else {
                                                $('#alertDt').html('<div class="text-danger">Add Data Failed</div><br>');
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
            <?php
            $DppNilaiLainCek =  ($Gt_Dpp * $KoefDpp_Index);
            $PersenPpnNew = filter_var($KetTax_Index, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) / 100;
            $NilaiPpnNew = $DppNilaiLainCek * $PersenPpnNew;
            $SelisihPpnNew = $NilaiPpn - $NilaiPpnNew;
            $PembulatanDppLain = $SelisihPpnNew / $PersenPpnNew;
            $DppNilaiLain = round($DppNilaiLainCek + $PembulatanDppLain);
            
             $DppNilaiLainCek2 =  round($Gt_Dpp * $KoefDpp_Index);
            ?>
            <tr>
                <th colspan="7" class="text-right">
                    <div class="row text-right">
                        <div class="col-sm">
                            Untaxed Amount / 未含税金额
                        </div>
                    </div>
                    <?php
                    if ($StatusInvHd != 'a') {
                    ?>
                        <div class="row text-right">
                            <div class="col-sm">
                                DPP Nilai Lain
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col-sm">
                                PPN / 税
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col-sm">
                                PPh / 税
                            </div>
                        </div>
                    <?php
                    }
                    if ($StatusInvHd == 'c' or $StatusInvHd == 'd' or $StatusInvHd == 'e') {
                    ?>
                        <div class="row text-right">
                            <div class="col-sm">
                                Total / 总计
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </th>
                <th class="text-right">
                    <div class="row text-right">
                        <div class="col-sm">
                            <?php echo number_format($Gt_Dpp, 2, ',', '.'); ?>
                        </div>
                    </div>
                    <?php
                    if ($StatusInvHd != 'a') {
                    ?>
                        <div class="row text-right">
                            <div class="col-sm">
                                <div id="DppLainDiv"><?php echo number_format($DppNilaiLainCek2, 2, ',', '.'); ?><input type="number" id="DppNilaiLain" value="<?php echo $DppNilaiLainCek2; ?>" name="DppNilaiLain" hidden readonly></div>
                                <span id="DetailDppNilaiLain"></span>
                                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailDppNilaiLain" style="display:none" />
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col-sm">
                                <div id="PpnDiv"><?php echo number_format($NilaiPpn, 2, ',', '.'); ?><input type="number" id="NilaiPpn" value="<?php echo $NilaiPpn; ?>" name="NilaiPpn" hidden readonly></div>
                                <span id="DetailPpn"></span>
                                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPpn" style="display:none" />
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col-sm">
                                <div id="PphDiv"><?php echo number_format($NilaiPph, 2, ',', '.'); ?><input type="number" id="NilaiPph" value="<?php echo $NilaiPph; ?>" name="NilaiPph" hidden readonly></div>
                                <span id="DetailPph"></span>
                                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPph" style="display:none" />
                            </div>
                        </div>
                    <?php
                    }
                    if ($StatusInvHd == 'c' or $StatusInvHd == 'd' or $StatusInvHd == 'e') {
                    ?>
                        <div class="row text-right">
                            <div class="col-sm">
                                <?php echo number_format($TotalInvoice, 2, ',', '.'); ?>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </th>
                <th></th>
            </tr>
        </tfoot>
    </table>

    <input type="number" id="Gt_Dpp" value="<?php echo $Gt_Dpp; ?>" name="Gt_Dpp" readonly required hidden>



<?php
}
?>