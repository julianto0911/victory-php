<?php session_start(); ?>
<div id="DetailPay_Div">
    <script src="../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <?php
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

    include('../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../Function/DatePendek.php');


    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi']));

    if ($NilaiValidasi == 1) {
        $IdPoHd_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormAddPay']));
        $IdProjectDefault_FormAddPay  = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddPay']));
        //$KoefDpp = mysqli_real_escape_string($koneksi, trim($_POST['KoefDpp_FormAddPay']));

    ?>
        <input type="text" id="IdPoHd_View" value="<?php echo $IdPoHd_FormAddPay; ?>" readonly hidden>
        <?php

        //echo 'IdPoHd_FormAddPay = '.$IdPoHd_FormAddPay.'<br>';
        //echo 'IdProjectDefault_FormAddPay = '.$IdProjectDefault_FormAddPay.'<br>';

        //mengambil data dari tr_spk_subkon_hd
        $q1 = mysqli_query($koneksi, "SELECT
                                        tr_po_hd.TotalDpp,
                                        NilaiPpn,
                                        NilaiPph,
                                        tr_po_hd.GrandTotalPoHd,
                                        Ppn AS IdPpn,
                                        PphId AS IdPph,
                                        TotalCost,
                                        sys_currency.NmCurrency,
                                        sys_currency.KetCurrency,
                                        tr_po_hd.IdPaymentTerm
                                    FROM
                                        tr_po_hd,
                                        sys_currency
                                    WHERE
                                        IdPoHd = '" . $IdPoHd_FormAddPay . "' and
                                        IdProject = '" . $IdProjectDefault_FormAddPay . "'  AND
                                        tr_po_hd.IdCurrency = sys_currency.IdCurrency
                                    ");

        $data_q1 = mysqli_fetch_array($q1);
        $TotalDpp = $data_q1['TotalDpp'];
        $NilaiPpn = $data_q1['NilaiPpn'];
        $NilaiPph = $data_q1['NilaiPph'];
        $GrandTotalPoHd = $data_q1['GrandTotalPoHd'];
        $TotalCost = $data_q1['TotalCost'];
        $NmCurrency = $data_q1['NmCurrency'];
        $KetCurrency = $data_q1['KetCurrency'];
        $IdPaymentTerm = $data_q1['IdPaymentTerm'];

        //echo 'KoefDpp = ' . $KoefDpp . '<br>';
        //echo 'TotalCost = ' . $TotalCost . '<br>';

        $DppLainItem = $TotalDpp * $KoefDpp;


        //PPN
        $IdPpn = $data_q1['IdPpn'];
        $q6 = mysqli_query($koneksi, "SELECT
                                            NilaiTax AS PersenPpn,
                                            KetTax AS KetPpn
                                        FROM
                                            ms_tax
                                        WHERE
                                            IdTax = '" . $IdPpn . "'
                                        ");
        $data_q6 = mysqli_fetch_assoc($q6);
        //$PersenPpn = ($data_q6['PersenPpn']) / 100;
        $KetPpn = $data_q6['KetPpn'];

        //PPH
        $IdPph = $data_q1['IdPph'];
        $q7 = mysqli_query($koneksi, "SELECT
                                            NilaiTax AS PersenPph,
                                            KetTax AS KetPph
                                        FROM
                                            ms_tax
                                        WHERE
                                            IdTax = '" . $IdPph . "'
                                        ");
        $data_q7 = mysqli_fetch_array($q7);
        //$PersenPph = ($data_q7['PersenPph']) / 100;
        $KetPph = $data_q7['KetPph'];

        //cek pembayaran sebelumbnya dari spk ini
        $q2 = mysqli_query($koneksi, "SELECT
                                            IdMaterialPayment
                                        FROM
                                            tr_material_payment
                                        WHERE
                                            IdPoHd = '" . $IdPoHd_FormAddPay . "' 
                                        ");
        $Ada_q2 = mysqli_num_rows($q2);

        $TotalPoMaterial = $TotalDpp + $NilaiPpn + $NilaiPph;

        //OTHER COST ITEMS
        $q8 = mysqli_query($koneksi, "SELECT
                                            SUM(tr_po_cost_dt.JumlahKotor) AS DppOthCost,
                                            SUM(tr_po_cost_dt.JumlahTax) AS PpnOthCost,
                                            SUM(tr_po_cost_dt.JumlahPph) AS PphOthCost,
                                            SUM(tr_po_cost_dt.JumlahBersih) AS TotalOthCost
                                        FROM
                                            tr_po_cost_dt
                                        WHERE
                                            tr_po_cost_dt.IdPoHd = '" . $IdPoHd_FormAddPay . "'
                                    ");

        $data_q8 = mysqli_fetch_assoc($q8);
        $DppOthCost = $data_q8['DppOthCost'];
        $PpnOthCost = $data_q8['PpnOthCost'];
        $PphOthCost = $data_q8['PphOthCost'];
        $TotalOthCost = $data_q8['TotalOthCost'];

        $DppLainCost = $DppOthCost  * $KoefDpp;



        ?>
        <!-- Purchase Order Document -->
        <div class="card card-danger">
            <div class="card-header">
                <h3 class="card-title text-sm">Purchase Order Document</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <quote class="text-warning"><i><?php echo $NmCurrency . ' - ' . $KetCurrency; ?></i></quote>
                    </div>
                </div>

                <br>

                <div class="row">
                    <div class="col-sm">
                        <div class="row border border-danger">
                            <div class="col-sm">
                                <b>Material Items</b> <br>
                                DPP Full <br>
                                DPP Atas PPN
                                <?php echo $KetPpn; ?><br>
                                <?php
                                if ($KetPph != '') {
                                    echo $KetPph;
                                } else {
                                    echo 'PPH';
                                }
                                ?><br>
                                Total Material Purchase <br>
                            </div>
                            <div class="col-sm text-right">
                                <br>
                                <?php echo number_format($TotalDpp, 2, ',', '.'); ?> <br>
                                <?php echo number_format($DppLainItem, 2, ',', '.'); ?> <br>
                                <?php echo number_format($NilaiPpn, 2, ',', '.'); ?> <br>
                                <?php echo number_format($NilaiPph, 2, ',', '.'); ?> <br>
                                <?php echo number_format($TotalPoMaterial, 2, ',', '.'); ?> <br>
                            </div>
                        </div>

                        <br>

                        <div class="row border border-danger">
                            <div class="col-sm">
                                <b>Other Cost Items</b> <br>
                                DPP Full<br>
                                DPP Atas PPN<br>
                                PPN<br>
                                PPH<br>
                                Total Other Costs <br>
                            </div>
                            <div class="col-sm text-right">
                                <br>
                                <?php echo number_format($DppOthCost, 2, ',', '.'); ?> <br>
                                <?php echo number_format($DppLainCost, 2, ',', '.'); ?> <br>
                                <?php echo number_format($PpnOthCost, 2, ',', '.'); ?> <br>
                                <?php echo number_format($PphOthCost, 2, ',', '.'); ?> <br>
                                <?php echo number_format($TotalCost, 2, ',', '.'); ?> <br>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <b>GRAND TOTAL</b>
                            </div>
                            <div class="col-sm text-right">
                                <?php echo number_format($GrandTotalPoHd, 2, ',', '.'); ?>
                            </div>
                        </div>

                    </div>
                </div>


            </div>
        </div>

        <!-- pembayaran sebeluumnya 
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Pembayaran Sebelumnya</h3>
            </div>
            <div class="card-body border border-primary">
                <?php
                if ($Ada_q2 == 0) {
                ?>
                    <div class="row">
                        <div class="col-sm">
                            Belum ada record pembayaran untuk PO ini.
                        </div>
                    </div>
                <?php
                } else {
                    //sudah ada pembayran
                    $q3 = mysqli_query($koneksi, "SELECT
                                                        SUM(TotalTagihan) AS TotalTagihan_Terbayar
                                                    FROM
                                                        tr_material_payment
                                                    WHERE
                                                        IdPoHd = '" . $IdPoHd_FormAddPay . "' 
                                                    ");

                    $data_q3 = mysqli_fetch_array($q3);
                    $TotalTagihan_Terbayar = $data_q3['TotalTagihan_Terbayar'];

                ?>
                    <div class="row">
                        <div class="col-sm">
                            Total Pembayaran
                        </div>
                        <div class="col-sm text-right">
                            <?php echo number_format($TotalTagihan_Terbayar, 2, ',', '.'); ?> <br>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
        -->

        <?php
        $TotalBayar_Bulat = ceil($GrandTotalPoHd);
        $MiscCost = $TotalBayar_Bulat - $GrandTotalPoHd;

        $MaxPembayaran = ceil($GrandTotalPoHd + $MiscCost);
        ?>

        <!-- Detail Pembayaran -->
        <div class="card card-success">
            <div class="card-header">
                <h3 class="card-title">Pembayran Saat Ini</h3>
            </div>
            <div class="card-body border border-success">
                <div id='wasa'>
                    <div class="row">
                        <div class="col-sm-3">
                            <label class="text-muted">Payment Type</label>
                        </div>
                        <div class="col-sm">
                            <div class="form-group">
                                <select class="form-control form-control-sm" id="TipePembayaran_FormAddPay" required>
                                    <option value="" selected disabled>Choose One</option>
                                    <option value="2">Down Payment</option>
                                    <option value="1">Single Payment</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <span id="DetailTipePayment"></span>
                    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailTipePayment" style="display:none" />

                </div>
            </div>
        </div>


        <input type="number" id="MaxPembayaran_FormAddPay" value="<?php echo $MaxPembayaran; ?>" hidden>


        <input type="number" id="IdPpn_FormAddPay" value="<?php echo $IdPpn; ?>" hidden>
        <input type="number" id="IdPph_FormAddPay" value="<?php echo $IdPph; ?>" hidden>





</div>
<?php
    }
?>

<input type="number" id="NilaiValidasiSatu" value="<?php echo $NilaiValidasi; ?>" hidden>

</div>

<script type="text/javascript">
    $(document).ready(function() {
        $('#TipePembayaran_FormAddPay').change(function() {

            var TipePembayaran_FormAddPay = $('#TipePembayaran_FormAddPay').val();
            var IdSpkUpahHd_FormAddPay = $('#IdPoHd_FormAddPay').val();
            var IdProjectDefault_FormAddPay = $('#IdProjectDefault_FormAddPay').val();
            var IdTaskHd_FormAddPay = $('#IdTaskHd_FormAddPay').val();

            var IdPpn_FormAddPay = $('#IdPpn_FormAddPay').val();
            var IdPph_FormAddPay = $('#IdPph_FormAddPay').val();

            $("#loaderIcon-DetailTipePayment").show();

            $.ajax({
                cache: false,
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Finance/DetailTipePayment.php',
                data: 'TipePembayaran_FormAddPay=' + TipePembayaran_FormAddPay + '&IdProjectDefault_FormAddPay=' + IdProjectDefault_FormAddPay + '&IdSpkUpahHd_FormAddPay=' + IdSpkUpahHd_FormAddPay + '&IdTaskHd_FormAddPay=' + IdTaskHd_FormAddPay + '&IdPpn_FormAddPay=' + IdPpn_FormAddPay + '&IdPph_FormAddPay=' + IdPph_FormAddPay,
                success: function(data) {

                    $("#DetailTipePayment").html(data);
                    $("#loaderIcon-DetailTipePayment").hide();
                }
            });
        });
    });
</script>