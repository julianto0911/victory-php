<?php session_start(); ?>
<div id="DetailPilihanFp_Div">
    <script src="../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <?php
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

    include('../../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../../Function/DatePendek.php');
    include('../../../../../../../../../Function/NotifTelegramVuk.php');
    include('../../../../../../../../../Function/DateTigaDigit.php');
    include('../../../../../../../../../Function/MixFuncAll.php');

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi']));

    //echo 'NilaiValidasi = ' . $NilaiValidasi . '<br>';

    if ($NilaiValidasi == 1) {
        //header
        $IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd']));
        $TipePembayaran = mysqli_real_escape_string($koneksi, trim($_POST['TipePembayaran']));

        //payment amohnt
        $DppFullKotor = mysqli_real_escape_string($koneksi, trim($_POST['DppFull']));
        $DppFullKotor1 = trim(preg_replace("/[^0-9,]/", "", $DppFullKotor), ".,");
        $DppFull = trim(preg_replace("/[,]/", ".", $DppFullKotor1), ".,");

        $PpnKotor = mysqli_real_escape_string($koneksi, trim($_POST['Ppn']));
        $PpnKotor1 = trim(preg_replace("/[^0-9,]/", "", $PpnKotor), ".,");
        $Ppn = trim(preg_replace("/[,]/", ".", $PpnKotor1), ".,");

        $PphKotor = mysqli_real_escape_string($koneksi, trim($_POST['Pph']));
        $PphKotor1 = trim(preg_replace("/[^0-9,]/", "", $PphKotor), ".,");
        $Pph = trim(preg_replace("/[,]/", ".", $PphKotor1), ".,");

        $FixCostsKotor = mysqli_real_escape_string($koneksi, trim($_POST['FixCosts']));
        $FixCostsKotor1 = trim(preg_replace("/[^0-9,]/", "", $FixCostsKotor), ".,");
        $FixCosts = trim(preg_replace("/[,]/", ".", $FixCostsKotor1), ".,");

        $MiscKotor = mysqli_real_escape_string($koneksi, trim($_POST['Misc']));
        $MiscKotor1 = trim(preg_replace("/[^0-9,]/", "", $MiscKotor), ".,");
        $Misc = trim(preg_replace("/[,]/", ".", $MiscKotor1), ".,");

        $TotalTagihanKotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan']));
        $TotalTagihanKotor1 = trim(preg_replace("/[^0-9,]/", "", $TotalTagihanKotor), ".,");
        $TotalTagihan = trim(preg_replace("/[,]/", ".", $TotalTagihanKotor1), ".,");

        //refernces
        $InvNo = mysqli_real_escape_string($koneksi, trim($_POST['InvNo']));
        $InvDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['InvDate'])));
        $InvDueDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['InvDueDate'])));
        $DatePaySchedule = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['DatePaySchedule'])));

        //tax
        $PilihanFakturPajak1 = mysqli_real_escape_string($koneksi, trim($_POST['PilihanFakturPajak1']));

        $NoFp = mysqli_real_escape_string($koneksi, trim($_POST['NoFp']));
        $DppLain = mysqli_real_escape_string($koneksi, trim($_POST['DppLain']));
        $TglFp = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglFp'])));

        //echo 'IdSpkUpahHd = ' . $IdSpkUpahHd . '<br>';

        if (
            $DppFull > 0 and $Ppn != '' and  $Pph != '' and  $FixCosts != '' and $Misc != '' and $TotalTagihan >= 0 and
            $InvNo != '' and $InvDate != '--' and  $InvDueDate != '--' and  $DatePaySchedule != '--' and
            $PilihanFakturPajak1 != 'null'
        ) {
            if ($PilihanFakturPajak1 == 'y') {
                if ($NoFp != '' and $DppLain > 0 and $TglFp != '--') {
                    $LanjutFp = 'OK';
                } else {
                    echo 'Silahkan isi data faktur pajak !';
                }
            } else {
                $LanjutFp = 'OK';
            }

            if ($LanjutFp == 'OK') {
                //Lanjut mengabil gr
                $q200 = mysqli_query($koneksi, "SELECT
                                                    tr_gr_alat_hd.IdGrAlatHd,
                                                    tr_gr_alat_hd.TglSj,
                                                    tr_gr_alat_hd.NoSj
                                                FROM
                                                    tr_gr_alat_hd
                                                WHERE
                                                    tr_gr_alat_hd.IdPoHd = '$IdSpkUpahHd' AND
                                                    tr_gr_alat_hd.StatusGrAlatHd = 'd'
                                                ORDER BY
                                                    tr_gr_alat_hd.TglSj
                                            ");


                //echo 'JumlahGraTotal = ' . $JumlahGraTotal . '<br>';
    ?>

                <table class="table table-sm table-hover">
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
                                                                        tr_gr_alat_dt.QtyTerima,
                                                                        tr_spk_finalsewaalat_dt.NmAlatSewaDt,
                                                                        tr_spk_finalsewaalat_dt.DppSatuan AS DppSpkDt,
                                                                        tr_gr_alat_dt.KdCoaDetail AS KdCoaDetail,
                                                                        mscoa4_detail.NmCoaDetail AS NmCoaDetail
                                                                    FROM
                                                                        tr_gr_alat_dt
                                                                        JOIN tr_spk_finalsewaalat_dt ON tr_spk_finalsewaalat_dt.IdSpkSewaDt = tr_gr_alat_dt.IdTransaksiDt
                                                                        JOIN mscoa4_detail ON tr_gr_alat_dt.KdCoaDetail = mscoa4_detail.KdCoaDetail
                                                                    WHERE
                                                                        tr_gr_alat_dt.IdGrAlatHd = '$IdGrAlatHd' 
                                                                        
                                                                    ");
                                    while ($data_q201 = mysqli_fetch_assoc($q201)) {
                                        $QtyTerima = $data_q201['QtyTerima'];
                                        $NmAlatSewaDt = $data_q201['NmAlatSewaDt'];

                                        $KdCoaDetail = $data_q201['KdCoaDetail'];
                                        $NmCoaDetail = $data_q201['NmCoaDetail'];

                                        $DppSpkDt = $data_q201['DppSpkDt'];
                                        $SubtotalDppGr = fixFloat2($DppSpkDt * $QtyTerima);
                                        $Gt_AmountGr = $Gt_AmountGr + $SubtotalDppGr;

                                        if ($QtyTerima > 0) {
                                            echo '<div class="row">';
                                            echo '  <div class="col">';
                                            echo        $NmAlatSewaDt;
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
                                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Finance/Matching/DetailNext2.php',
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

                /*
                echo 'IdSpkUpahHd = ' . $IdSpkUpahHd . '<br>';
                echo 'TipePembayaran = ' . $TipePembayaran . '<br>';

                echo 'DppFull = ' . $DppFull . '<br>';
                echo 'Ppn = ' . $Ppn . '<br>';
                echo 'Pph = ' . $Pph . '<br>';
                echo 'FixCosts = ' . $FixCosts . '<br>';
                echo 'Misc = ' . $Misc . '<br>';
                echo 'TotalTagihan = ' . $TotalTagihan . '<br>';

                echo 'InvNo = ' . $InvNo . '<br>';
                echo 'InvDate = ' . $InvDate . '<br>';
                echo 'InvDueDate = ' . $InvDueDate . '<br>';
                echo 'DatePaySchedule = ' . $DatePaySchedule . '<br>';

                echo 'PilihanFakturPajak1 = ' . $PilihanFakturPajak1 . '<br>';

                echo 'NoFp = ' . $NoFp . '<br>';
                echo 'DppLain = ' . $DppLain . '<br>';
                echo 'TglFp = ' . $TglFp . '<br>';

                echo 'aaaaa = ' . $aaaaa . '<br>';
                */




            } //LanjutFp
        } else {
            echo 'Silahkan isi data yang diperlukan dulu !';
        }
    }
