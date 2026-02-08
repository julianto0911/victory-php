<?php session_start(); ?>
<div id="DetailPay_Div">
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

    include('../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../Function/DatePendek.php');
    include('../../../../../../../../Function/CompressImage.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi']));

    if ($NilaiValidasi == 1) {
        $IdSpkSubkonHd_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonHd_FormAddPay']));
        $IdProjectDefault_FormAddPay  = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddPay']));
        $IdTaskHd_FormAddPay  = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddPay']));

        //mengambil data dari tr_spk_subkon_hd
        $q1 = mysqli_query($koneksi, "SELECT
                                        tr_spk_subkon_hd.TotalDpp,
                                        tr_spk_subkon_hd.TotalPpn,
                                        tr_spk_subkon_hd.TotalPph,
                                        tr_spk_subkon_hd.Retensi,
                                        tr_subkon_komp_hd.DocToPay
                                    FROM
                                        tr_spk_subkon_hd,
                                        tr_subkon_komp_hd
                                    WHERE
                                        tr_spk_subkon_hd.IdSpkSubkonHd = '" . $IdSpkSubkonHd_FormAddPay . "' and
                                        tr_spk_subkon_hd.IdProject = '" . $IdProjectDefault_FormAddPay . "'  and
                                        tr_spk_subkon_hd.IdSpkSubkonHd = tr_subkon_komp_hd.IdSpkSubkonHd AND
                                        tr_spk_subkon_hd.IdSupplier = tr_subkon_komp_hd.IdSupplier and
                                        tr_subkon_komp_hd.StatusSubkonKompHd = 'b'
                                    ");

        $data_q1 = mysqli_fetch_array($q1);
        $TotalDpp = $data_q1['TotalDpp'];

        //echo 'TotalDpp = '.$TotalDpp;

        $Ppn = $data_q1['TotalPpn'];
        $Pph = $data_q1['TotalPph'];

        $Gt_Tagihan = $TotalDpp + $Ppn + $Pph;

        $Retensi = $data_q1['Retensi'];
        $TotalRetensi = 0 - floor((($TotalDpp * $Retensi) / 100));

        $Gt_PotongRetensi =  $Gt_Tagihan +  $TotalRetensi;

        //echo 'TotalDpp = '.$TotalDpp;
        //echo 'Retensi = '.$Retensi;
        $DocToPay = $data_q1['DocToPay'];


        //cek pembayaran sebelumbnya dari spk ini
        $q2 = mysqli_query($koneksi, "SELECT
                                            IdSubkonPayment
                                        FROM
                                            tr_subkon_payment
                                        WHERE
                                            IdSpkSubkonHd = '" . $IdSpkSubkonHd_FormAddPay . "' 
                                        ");
        $Ada_q2 = mysqli_num_rows($q2);

        //echo 'Ada_q2 = '.$Ada_q2;



    ?>
        <!-- SPK -->
        <div class="card card-danger">
            <div class="card-header">
                <h3 class="card-title">Nilai SPK</h3>
            </div>
            <div class="card-body border border-danger">
                <div class="row">
                    <div class="col-sm">
                        DPP Full <br>
                        Total PPN <br>
                        Total PPh <br>
                        Total Tagihan <br><br>

                        Retensi <?php echo $Retensi; ?> %
                    </div>
                    <div class="col-sm text-right">
                        <?php echo number_format($TotalDpp, 2, ',', '.'); ?> <br>
                        <?php echo number_format($Ppn, 2, ',', '.'); ?> <br>
                        <?php echo number_format($Pph, 2, ',', '.'); ?> <br>
                        <?php echo number_format($Gt_Tagihan, 2, ',', '.'); ?> <br>
                    </div>
                </div>
            </div>
        </div>


        <!-- pembayaran saat ini -->
        <div class="card card-success">
            <div class="card-header">
                <h3 class="card-title">Pembayran Saat Ini</h3>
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
                                <option value="1">Down Payment</option>
                                <option value="2">Progress Payment</option>
                                <option value="3">Credit Note Payment</option>
                                <option value="4">Last Payment / Single Payment / retension Payment (This option will close SPK)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <br>

                <span id="DetailTipePayment"></span>
                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailTipePayment" style="display:none" />



            </div>
        </div>

        <input type="text" id="IdSpkSubkonHd_FormAddPayDetail" value="<?php echo $IdSpkSubkonHd_FormAddPay; ?>" readonly hidden>
        <input type="number" id="IdProject_FormAddPayDetail" value="<?php echo $IdProjectDefault_FormAddPay; ?>" readonly hidden>
        <input type="number" id="DocToPay_FormAddPayDetail" value="<?php echo $DocToPay; ?>" readonly hidden>
        <input type="number" id="IdTaskHd_FormAddPay" value="<?php echo $IdTaskHd_FormAddPay; ?>" readonly hidden>
        <input type="number" id="PpnSpk_FormAddPay" value="<?php echo $Ppn; ?>" readonly hidden>

    <?php
    }
    ?>
</div>

<!-- DppTagihan_FormAddPay -->
<script type="text/javascript">
    var rupiah = document.getElementById('DppTagihan_FormAddPay');
    rupiah.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiah.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? '' + rupiah : '');
    }
</script>

<!-- TotalPotonganCn_FormAddPay -->
<script type="text/javascript">
    var rupiah5 = document.getElementById('TotalPotonganCn_FormAddPay');
    rupiah5.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiah5.value = formatRupiah5(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah5(angka, prefix) {
        var number_string5 = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string5.split(','),
            sisa5 = split[0].length % 3,
            rupiah5 = split[0].substr(0, sisa5),
            ribuan5 = split[0].substr(sisa5).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan5) {
            separator5 = sisa5 ? '.' : '';
            rupiah5 += separator5 + ribuan5.join('.');
        }

        rupiah5 = split[1] != undefined ? rupiah5 + ',' + split[1] : rupiah5;
        return prefix == undefined ? rupiah5 : (rupiah5 ? '' + rupiah5 : '');
    }
</script>

<!-- fungsi calculator PPN -->
<script>
    function kalkulator() {
        var DppTagihan_FormAddPay = document.getElementById('DppTagihan_FormAddPay').value;
        var DppTagihanClean = DppTagihan_FormAddPay.replace(/\D/g, '');


        var TotalPotonganCn_FormAddPay = document.getElementById('TotalPotonganCn_FormAddPay').value;
        var TotalPotonganCn_Clean = TotalPotonganCn_FormAddPay.replace(/\D/g, '');



        //grand total
        GrandTotalTagihan = parseInt(DppTagihanClean) - parseInt(TotalPotonganCn_Clean);
        var number_stringGt = GrandTotalTagihan.toString(),
            sisaGt = number_stringGt.length % 3,
            rupiahGt = number_stringGt.substr(0, sisaGt),
            ribuanGt = number_stringGt.substr(sisaGt).match(/\d{3}/g);

        if (ribuanGt) {
            separatorGt = sisaGt ? '.' : '';
            rupiahGt += separatorGt + ribuanGt.join('.');
        }

        document.getElementById('TotalTagihan_FormAddPay').value = '' + rupiahGt;


    }
</script>

<!-- dropdown mode -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#TipePembayaran_FormAddPay').change(function() {

            var TipePembayaran_FormAddPay = $('#TipePembayaran_FormAddPay').val();
            var IdSpkSubkonHd_FormAddPayDetail = $('#IdSpkSubkonHd_FormAddPayDetail').val();
            var IdProject_FormAddPayDetail = $('#IdProject_FormAddPayDetail').val();
            var DocToPay_FormAddPayDetail = $('#DocToPay_FormAddPayDetail').val();
            var IdTaskHd_FormAddPay = $('#IdTaskHd_FormAddPay').val();
            var PpnSpk_FormAddPay = $('#PpnSpk_FormAddPay').val();

            $("#loaderIcon-DetailTipePayment").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Finance/DetailTipePayment.php',
                data: 'TipePembayaran_FormAddPay=' + TipePembayaran_FormAddPay + '&IdSpkUpahHd_FormAddPayDetail=' + IdSpkSubkonHd_FormAddPayDetail + '&IdProject_FormAddPayDetail=' + IdProject_FormAddPayDetail + '&DocToPay_FormAddPayDetail=' + DocToPay_FormAddPayDetail + '&IdTaskHd_FormAddPay=' + IdTaskHd_FormAddPay + '&PpnSpk_FormAddPay=' + PpnSpk_FormAddPay,
                success: function(data) {

                    $("#DetailTipePayment").html(data);
                    $("#loaderIcon-DetailTipePayment").hide();
                }
            });
        });
    });
</script>