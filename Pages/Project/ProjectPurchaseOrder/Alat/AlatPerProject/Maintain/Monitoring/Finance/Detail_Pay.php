<?php session_start(); ?>
<div id="DetailPay_Div">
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

    include('../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../Function/DatePendek.php');
    include('../../../../../../../../Function/NotifTelegramVuk.php');
    include('../../../../../../../../Function/DateTigaDigit.php');
    include('../../../../../../../../Function/MixFuncAll.php');

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi']));

    if ($NilaiValidasi == 1) {
        $IdSpkUpahHd_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormAddPay']));
        $IdProjectDefault_FormAddPay  = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddPay']));
        $IdTaskHd_FormAddPay  = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddPay']));

        //mengambil data dari tr_spk_finalsewaalat_hd
        $q1 = mysqli_query($koneksi, "SELECT
                                        TotalDpp,
                                        TotalPpn,
                                        TotalPph,
                                        TotalBea,
                                        TotalMiscCost,
                                        TotalSpkMain
                                    FROM
                                        tr_spk_maintainalat_hd
                                    WHERE
                                        IdSpkMainAlatHd   = '" . $IdSpkUpahHd_FormAddPay . "' and
                                        IdProject = '" . $IdProjectDefault_FormAddPay . "'  
                                    ");

        $data_q1 = mysqli_fetch_array($q1);
        $TotalDpp = $data_q1['TotalDpp'];
        $TotalPpn = $data_q1['TotalPpn'];
        $TotalPph = $data_q1['TotalPph'];
        $TotalBea = $data_q1['TotalBea'];
        $TotalCost = $data_q1['TotalMiscCost'];
        $TotalSpkAlat = $data_q1['TotalSpkMain'];


        //cek pembayaran sebelumbnya dari spk ini
        $q2 = mysqli_query($koneksi, "SELECT
                                            IdSewaPayment
                                        FROM
                                            tr_sewaalat_payment
                                        WHERE
                                            IdSpkSewaHd = '" . $IdSpkUpahHd_FormAddPay . "' 
                                        ");
        $Ada_q2 = mysqli_num_rows($q2);

    ?>
        <!-- NILAI SPK -->

        <div class="card card-danger">
            <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
                <h3 class="card-title text-sm mb-0">Nilai SPK</h3>
            </div>
            <div class="card-body border border-danger">
                <div class="row">
                    <div class="col-sm">
                        DPP <br>
                        PPN<br>
                        PPH<br>
                        BEA<br>
                        Total Other Cost<br>
                        Grand Total
                    </div>
                    <div class="col-sm text-right">
                        <?php echo number_format($TotalDpp, 2, ',', '.'); ?> <br>
                        <?php echo number_format($TotalPpn, 2, ',', '.'); ?><br>
                        <?php echo number_format($TotalPph, 2, ',', '.'); ?><br>
                        <?php echo number_format($TotalBea, 2, ',', '.'); ?><br>
                        <?php echo number_format($TotalCost, 2, ',', '.'); ?><br>
                        <?php echo number_format($TotalSpkAlat, 2, ',', '.'); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Pembayaran -->
        <div class="card card-success">
            <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
                <h3 class="card-title text-sm mb-0">Pembayran Saat Ini</h3>
            </div>
            <div class="card-body border border-success">
                <div class="row">
                    <div class="col-sm-3">
                        <label class="text-muted">Type Pembayaran</label>
                    </div>
                    <div class="col-sm">
                        <div class="form-group">
                            <select class="form-control form-control-sm" id="TipePembayaran_FormAddPay" required>
                                <option value="" selected disabled>Choose One</option>
                                <option value="1">Down To Vendor</option>
                                <option value="2">Single Payment</option>
                            </select>
                        </div>
                    </div>
                </div>

                <span id="DetailTipePayment"></span>
                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailTipePayment" style="display:none" />

            </div>
        </div>

    <?php
    }

    ?>

    <script type="text/javascript">
        $(document).ready(function() {
            $('#TipePembayaran_FormAddPay').change(function() {

                var TipePembayaran_FormAddPay = $('#TipePembayaran_FormAddPay').val();
                var IdSpkUpahHd_FormAddPay = $('#IdSpkUpahHd_FormAddPay').val();
                var IdProjectDefault_FormAddPay = $('#IdProjectDefault_FormAddPay').val();
                var IdTaskHd_FormAddPay = $('#IdTaskHd_FormAddPay').val();

                $("#loaderIcon-DetailTipePayment").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/Maintain/Monitoring/Finance/DetailTipePayment.php',
                    data: 'TipePembayaran_FormAddPay=' + TipePembayaran_FormAddPay + '&IdProjectDefault_FormAddPay=' + IdProjectDefault_FormAddPay + '&IdSpkUpahHd_FormAddPay=' + IdSpkUpahHd_FormAddPay + '&IdTaskHd_FormAddPay=' + IdTaskHd_FormAddPay,
                    success: function(data) {

                        $("#DetailTipePayment").html(data);
                        $("#loaderIcon-DetailTipePayment").hide();
                    }
                });
            });
        });
    </script>