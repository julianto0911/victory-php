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
    //header
    $IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['b_IdPoHd']));
    $PilihanFakturPajak = mysqli_real_escape_string($koneksi, trim($_POST['b_PilihanFakturPajak']));

    //amount
    $NilaiDppInvKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_NilaiDppInv']));
    $NilaiDppInvKotor1 = trim(preg_replace("/[^0-9,]/", "", $NilaiDppInvKotor), ".,");
    $NilaiDppInv = trim(preg_replace("/[,]/", ".", $NilaiDppInvKotor1), ".,");

    $NilaiDppCostKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_NilaiDppCost']));
    $NilaiDppCostKotor1 = trim(preg_replace("/[^0-9,]/", "", $NilaiDppCostKotor), ".,");
    $NilaiDppCost = trim(preg_replace("/[,]/", ".", $NilaiDppCostKotor1), ".,");

    $NilaiPpnInvKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_NilaiPpnInv']));
    $NilaiPpnInvKotor1 = trim(preg_replace("/[^0-9,]/", "", $NilaiPpnInvKotor), ".,");
    $NilaiPpnInv = trim(preg_replace("/[,]/", ".", $NilaiPpnInvKotor1), ".,");

    $Misc = mysqli_real_escape_string($koneksi, trim($_POST['b_Misc']));

    $GtInvKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_GtInv']));
    $GtInvKotor1 = trim(preg_replace("/[^0-9,]/", "", $GtInvKotor), ".,");
    $GtInv = trim(preg_replace("/[,]/", ".", $GtInvKotor1), ".,");

    //references
    $NoInv = mysqli_real_escape_string($koneksi, trim($_POST['b_NoInv']));
    $TglInv = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['b_TglInv'])));
    $InvDueDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['b_DueDate'])));
    $PaySchDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['b_PaySchDate'])));

    //tax
    $NoFp = mysqli_real_escape_string($koneksi, trim($_POST['b_NoFp']));
    $DppLain = mysqli_real_escape_string($koneksi, trim($_POST['b_DppLain']));
    $TglFp = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['b_TglFp'])));

    //echo 'NilaiDppInv = ' . $NilaiDppInv;


    if ($PilihanFakturPajak != 'null' and $NilaiDppInv >= 0 and $NilaiDppCost >= 0 and $NilaiPpnInv >= 0 and $Misc != '' and  $GtInv > 0 and $NoInv != '' and $TglInv != '--' and $InvDueDate != '--' and $PaySchDate != '--') {
        if ($PilihanFakturPajak == 'y') {
            if ($NoFp != '' and $DppLain > 0 and $TglFp != '--') {
                //echo 'NoFp = ' . $NoFp . '<br>';
                //echo 'DppLain = ' . $DppLain . '<br>';
                //echo 'TglFp = ' . $TglFp . '<br>';

                //ada ppn
                //$NomorSaja = str_replace("_", "-", "", $NoFp);
                $NomorSaja = trim(preg_replace("/[-_.]/", "", $NoFp), ".,");
                $DigitFp = strlen($NomorSaja);

                //if ($DigitFp == 17) {
                if ($DigitFp <= 17) {
                    //cek apa fp sudah ada di databnase
                    $q10 = mysqli_query($koneksi, "SELECT
                                                    IdTaxHd
                                                FROM
                                                    tr_tax_hd
                                                WHERE
                                                    NoFaktur = '$NoFp' AND
                                                    StatusTaxHd != 'v'
                                            ");

                    $ada_q10 = mysqli_num_rows($q10);

                    if ($ada_q10 == 0) {
                        $CekFp = 1;
                    } else {
                        $CekFp = 0;
                    }
                } else {
                    $CekFp = 0;
                }
            } else {
                $CekFp = 0;
            }
        } else {
            $CekFp = 1;
        }

        if ($CekFp == 1) {
            $q200 = mysqli_query($koneksi, "SELECT
                                                tr_gr_hd.IdGrHd  AS IdGrAlatHd,
                                                tr_gr_hd.TglSuratJalan as TglSj,
                                                tr_gr_hd.NoSuratJalan as NoSj
                                            FROM
                                                tr_gr_hd
                                            WHERE
                                                tr_gr_hd.IdPoHd = '$IdPoHd' AND
                                                tr_gr_hd.StatusGrHd = 'b'
                                            ORDER BY
                                                tr_gr_hd.TglGrHd
                                        ");
?>
            <table class="table table-sm ">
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
                                            Delivery No : <?php echo strtoupper($NoSj); ?>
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
                                                                        tr_gr_dt.QtyTerima,
                                                                        tr_gr_dt.IdBarang,
                                                                        ms_inventory_barang.NmBarang,
                                                                        tr_po_dt.HargaSatuan AS DppSpkDt
                                                                    FROM
                                                                        tr_gr_dt
                                                                        JOIN ms_inventory_barang ON ms_inventory_barang.IdBarang = tr_gr_dt.IdBarang
                                                                        JOIN tr_po_dt ON tr_gr_dt.IdPoReqDt = tr_po_dt.IdPoReqDt
                                                                    WHERE
                                                                        tr_gr_dt.IdGrHd = '$IdGrAlatHd' 
                                                                    ");

                                while ($data_q201 = mysqli_fetch_assoc($q201)) {
                                    $QtyTerima = $data_q201['QtyTerima'];
                                    $IdBarang = $data_q201['IdBarang'];
                                    $NmBarang  = $data_q201['NmBarang'];

                                    $DppSpkDt   = $data_q201['DppSpkDt'];
                                    $SubtotalDppGr = fixFloat2($DppSpkDt * $QtyTerima);
                                    $Gt_AmountGr = $Gt_AmountGr + $SubtotalDppGr;

                                    if ($QtyTerima > 0) {
                                        echo '<div class="row">';
                                        echo '  <div class="col">';
                                        echo        $IdBarang . '<br>';
                                        echo        $NmBarang;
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

            <input type="text" value="<?php echo $IdPoHd; ?>" id="IdPoHd_det12" hidden readonly>

            <div class="row">
                <div class="col-sm">
                    <div class="form-group">
                        <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                            <input type="checkbox" class="custom-control-input" id="Next2">
                            <label class="custom-control-label" for="Next2">Step 2</label>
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
                            var IdPoHd_det12 = $('#IdPoHd_det12').val();

                            var JumlahDataGra = $('#JumlahDataGra').val();
                            var JumlahCek = 0;

                            var Dpp_FormAddPay = $('#NilaiDppInv_FormAddPay').val();
                            var Gt_AmountGr = 0;

                            for (j = 1; j <= JumlahDataGra; j++) {
                                if ($('#IdGrAlatHd-' + j).is(':checked')) {
                                    let IdGrAlatHd = $('#IdGrAlatHd-' + j).val();
                                    let AmountGr = $('#Gt_AmountGr-' + j).val();

                                    if (IdGrAlatHd != null && IdGrAlatHd.trim() !== "") {
                                        Gt_AmountGr = parseFloat(Gt_AmountGr) + parseFloat(AmountGr);
                                        JumlahCek++;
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
                            url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Finance/SinglePayment/Step2.php',
                            data: 'NilaiValidasi2=' + NilaiValidasi2 + '&JumlahDataGra=' + JumlahDataGra + '&JumlahCekTampil=' + JumlahCekTampil + '&IdPoHd_det12=' + IdPoHd_det12 + '&Gt_AmountGr=' + Gt_AmountGr + '&DppFullInput=' + Dpp_FormAddPay,
                            success: function(data) {

                                $("#DetailNext2").html(data);
                                $("#loaderIcon-DetailNext2").hide();
                            }
                        });
                    });
                });
            </script>
<?php
        } else {
            echo 'Faktur pajak harus numerik 17 digit dan belum pernah digunakan sebelumnya';
        }
    } else {
        echo 'Silahkan isi data yang diperlukan2';
    }
}
