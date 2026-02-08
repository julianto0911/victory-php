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

include('../../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../../Library/inc.session.php');
include('../../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../../Function/MixFuncAll.php');


$NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['b_NilaiValidasi']));

if ($NilaiValidasi == 1) {
    $IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['b_IdPoHd']));

    $q200 = mysqli_query($koneksi, "SELECT
                                        tr_gr_alat_hd.IdGrAlatHd AS IdGrAlatHd,
                                        tr_gr_alat_hd.TglSj as TglSj,
                                        tr_gr_alat_hd.NoSj as NoSj
                                    FROM
                                        tr_gr_alat_hd
                                    WHERE
                                        tr_gr_alat_hd.IdPoHd = '$IdPoHd' AND
                                        tr_gr_alat_hd.StatusGrAlatHd = 'd'
                                    ORDER BY
                                        tr_gr_alat_hd.TglGrAlatHd
                                    ");

?>
    <div class="table-responsive">
        <table class="table table-xs">
            <thead>
                <tr class="bg-primary">
                    <th>Delivery Order</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $NoGra = 1;
                while ($data_q200 = mysqli_fetch_assoc($q200)) {
                    $IdGrAlatHd = $data_q200['IdGrAlatHd'];
                    $NoSj = $data_q200['NoSj'];
                    $TglSj = $data_q200['TglSj'];

                ?>
                    <tr>
                        <td>
                            <div id="wasa3">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="IdGrAlatHd-<?php echo $NoGra; ?>" value="<?php echo $IdGrAlatHd; ?>" id="IdGrAlatHd-<?php echo $NoGra; ?>" class="custom-control-input">
                                    <label for="IdGrAlatHd-<?php echo $NoGra; ?>" class="custom-control-label">
                                        No : <?php echo strtoupper($NoSj); ?>
                                        <br>
                                        Date : <?php echo DateTigaDigit($TglSj); ?>
                                        <br>
                                        ID :<?php echo $IdGrAlatHd; ?>
                                    </label>
                                </div>
                            </div>
                        </td>
                        <td>
                            <?php
                            $Gt_AmountGr = 0;
                            $q201 = mysqli_query($koneksi, "SELECT
                                                            g.QtyTerima,
                                                            g.KdCoaDetail AS KdCoaDetail,
                                                            c.NmCoaDetail AS NmCoaDetail,
                                                            s.UraianMainAlatDt AS KetBarang,
                                                            s.IdAssetProject,
                                                            COALESCE(a.NmAsset, 'Asset Pihak Ketiga') AS NmAsset,
                                                            s.DppSatuan AS DppSpkDt
                                                        FROM 
                                                            tr_gr_alat_dt AS g
                                                            INNER JOIN mscoa4_detail AS c ON c.KdCoaDetail = g.KdCoaDetail
                                                            INNER JOIN tr_spk_maintainalat_dt AS s ON s.IdMainAlatDt = g.IdTransaksiDt
                                                            LEFT JOIN tr_asset_project_hd AS a ON a.IdAssetProject = s.IdAssetProject
                                                        WHERE g.IdGrAlatHd = '$IdGrAlatHd'
                                                    ");

                            while ($data_q201 = mysqli_fetch_assoc($q201)) {
                                $QtyTerima  = $data_q201['QtyTerima'];
                                $KdCoaDetail   = $data_q201['KdCoaDetail'];
                                $NmCoaDetail   = $data_q201['NmCoaDetail'];
                                $KetBarang  = $data_q201['KetBarang'];
                                $NmAsset    = $data_q201['NmAsset'];
                                $IdAsset    = $data_q201['IdAssetProject'];

                                $DppSpkDt   = $data_q201['DppSpkDt'];
                                $SubtotalDppGr = fixFloat2($DppSpkDt * $QtyTerima);
                                $Gt_AmountGr = $Gt_AmountGr + $SubtotalDppGr;

                                if ($IdAsset == 0) {
                                    $IdAssetTampil = $NmAsset;
                                } else {
                                    $IdAssetTampil = $IdAsset . ' <br> ' . $NmAsset;
                                }


                                if ($QtyTerima > 0) {

                                    echo '<div class="row">';
                                    echo '  <div class="col">';
                                    echo        $IdAssetTampil;
                                    echo '  </div>';

                                    echo '  <div class="col">';
                                    echo        $KdCoaDetail . ' <br> ' . $NmCoaDetail;
                                    echo '  </div>';

                                    echo '  <div class="col-2 text-right">';
                                    echo        fmtQty2($QtyTerima);
                                    echo '  </div>';

                                    echo '  <div class="col-2 text-right">';
                                    echo        fmtQty2($DppSpkDt);
                                    echo '  </div>';

                                    echo '  <div class="col-2 text-right">';
                                    echo        fmtQty2($SubtotalDppGr);
                                    echo '  </div>';

                                    echo '</div>';
                                }
                            }
                            ?>
                        </td>
                    </tr>
                    <tr style="border-top: none; border-bottom: none;">
                        <th colspan="1" style="border: none;"></th>
                        <th class="text-right text-lg" style="border: none;">
                            <?php echo fmtQty2($Gt_AmountGr); ?>
                        </th>
                    </tr>

                    <input type="number" value="<?php echo $Gt_AmountGr; ?>" name="Gt_AmountGr-<?php echo $NoGra; ?>" id="Gt_AmountGr-<?php echo $NoGra; ?>" readonly hidden>
                <?php
                    $NoGra++;
                }
                ?>
                <input type="number" value="<?php echo $NoGra - 1; ?>" name="JumlahDataGra" id="JumlahDataGra" readonly hidden>
            </tbody>
        </table>
    </div>

    <br>

    <div class="row">
        <div class="col-sm">
            <div class="form-group">
                <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                    <input type="checkbox" class="custom-control-input" id="Next2">
                    <label class="custom-control-label" for="Next2">Next 2</label>
                </div>
            </div>
        </div>
    </div>

    <span id="DetailNext2"></span>
    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailNext2" style="display:none" />

    <!--switch next2 -->
    <script type="text/javascript">
        $(document).ready(function() {
            $("#Next2").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi2 = 1;

                    var JumlahDataGra = $('#JumlahDataGra').val();
                    var JumlahCek = 0;

                    var Dpp_FormAddPay = $('#Dpp_FormAddPay').val();
                    var Gt_AmountGr = 0;


                    for (j = 1; j <= JumlahDataGra; j++) {
                        if ($('#IdGrAlatHd-' + j).is(':checked')) {
                            let IdGrAlatHd = $('#IdGrAlatHd-' + j).val();
                            let AmountGr = $('#Gt_AmountGr-' + j).val();

                            if (IdGrAlatHd != null && IdGrAlatHd.trim() !== "") {
                                JumlahCek++;
                                Gt_AmountGr = parseFloat(Gt_AmountGr) + parseFloat(AmountGr);
                            }
                        }
                    }

                    var JumlahCekTampil = JumlahCek;


                    //disable
                    $('#wasa3 input[type="checkbox"]').on('click', function(e) {
                        e.preventDefault(); // Mencegah perubahan status centang
                    });

                } else {
                    var NilaiValidasi2 = 0;

                    //enable
                    $('#wasa3 input[type="checkbox"]').off('click');
                }

                $("#loaderIcon-DetailNext2").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/Maintain/Monitoring/Finance/Matching/Detail_Pay_Matching_2.php',
                    data: 'NilaiValidasi2=' + NilaiValidasi2 + '&JumlahDataGra=' + JumlahDataGra + '&JumlahCekTampil=' + JumlahCekTampil + '&Gt_AmountGr=' + Gt_AmountGr + '&DppFullInput=' + Dpp_FormAddPay,
                    success: function(data) {

                        $("#DetailNext2").html(data);
                        $("#loaderIcon-DetailNext2").hide();
                    }
                });
            });
        });
    </script>


<?php
}
