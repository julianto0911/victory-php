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
        $IdSpkUpahHd_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormAddPay']));
        $IdProjectDefault_FormAddPay  = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddPay']));
        $IdTaskHd_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddPay']));

        //mengambil data dari tr_spk_upah_hd
        $q1 = mysqli_query($koneksi, "SELECT
                                        DppSpk,
                                        NilaiPpn,
                                        NilaiPph,
                                        TotalSpk,
                                        Retensi,
                                        IdPpn,
                                        IdPph
                                    FROM
                                        tr_spk_upah_hd
                                    WHERE
                                        IdSpkUpahHd = '" . $IdSpkUpahHd_FormAddPay . "' and
                                        IdProject = '" . $IdProjectDefault_FormAddPay . "'  
                                    ");

        $data_q1 = mysqli_fetch_array($q1);
        $DppSpk = $data_q1['DppSpk'];
        $NilaiPpn = $data_q1['NilaiPpn'];
        $NilaiPph = $data_q1['NilaiPph'];
        $TotalSpk = $data_q1['TotalSpk'];
        $Retensi = $data_q1['Retensi'];

        $IdPpn = $data_q1['IdPpn'];
        $IdPph = $data_q1['IdPph'];


        //cek pembayaran sebelumbnya dari spk ini
        $q2 = mysqli_query($koneksi, "SELECT
                                            IdUpahPayment
                                        FROM
                                            tr_upah_payment
                                        WHERE
                                            IdSpkUpahHd = '" . $IdSpkUpahHd_FormAddPay . "' 
                                        ");
        $Ada_q2 = mysqli_num_rows($q2);

        //echo 'Ada_q2 = '.$Ada_q2;

    ?>
        <!-- NILAI SPK -->
        <div class="card card-danger">
            <div class="card-header">
                <h3 class="card-title">Nilai SPK</h3>
            </div>
            <div class="card-body border border-danger">
                <div class="row">
                    <div class="col-sm">
                        Tptal DPP <br>
                        Total PPN <br>
                        Total PPh <br>
                        <b>Total Tagihan</b> <br><br>

                        Retensi <?php echo $Retensi; ?> %
                    </div>
                    <div class="col-sm text-right">
                        <?php echo number_format($DppSpk, 2, ',', '.'); ?> <br>
                        <?php echo number_format($NilaiPpn, 2, ',', '.'); ?> <br>
                        <?php echo number_format($NilaiPph, 2, ',', '.'); ?> <br>
                        <b><?php echo number_format($TotalSpk, 2, ',', '.'); ?></b> <br>
                    </div>
                </div>
            </div>
        </div>


        <!-- PEMBAYARAN SEBELUIMNYA 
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
                            Belum ada record pembayaran untuk SPK subkon ini.
                        </div>
                    </div>
                <?php
                } else {
                    //sudah ada pembayran
                    $q3 = mysqli_query($koneksi, "SELECT
                                                                SUM(DppTagihan) AS TotalDpp_Terbayar,
                                                                SUM(TagihanPpn) AS TotalPpn_Terbayar,
                                                                SUM(TagihanPph) AS TotalPph_Terbayar,
                                                                SUM(TotalPotonganCn) AS TotalPotonganCn_Terbayar,
                                                                SUM(TotalTagihan) AS TotalTagihan_Terbayar
                                                            FROM
                                                                tr_upah_payment
                                                            WHERE
                                                                IdSpkUpahHd = '" . $IdSpkUpahHd_FormAddPay . "'  AND
                                                                TipePembayaran != 3
                                                            ");

                    $data_q3 = mysqli_fetch_array($q3);
                    $TotalDpp_Terbayar = $data_q3['TotalDpp_Terbayar'];
                    $TotalPpn_Terbayar = $data_q3['TotalPpn_Terbayar'];
                    $TotalPph_Terbayar = $data_q3['TotalPph_Terbayar'];
                    $TotalPotonganCn_Terbayar = $data_q3['TotalPotonganCn_Terbayar'];
                    $TotalTagihan_Terbayar = $TotalDpp_Terbayar + $TotalPpn_Terbayar - $TotalPph_Terbayar;

                ?>
                    <div class="row">
                        <div class="col-sm">
                            DPP <br>
                            PPN <br>
                            PPH <br>
                            Total <br>
                        </div>
                        <div class="col-sm text-right">
                            <?php echo number_format($TotalDpp_Terbayar, 0, ',', '.'); ?> <br>
                            <?php echo number_format($TotalPpn_Terbayar, 0, ',', '.'); ?> <br>
                            <?php echo number_format($TotalPph_Terbayar, 0, ',', '.'); ?> <br>
                            <?php echo number_format($TotalTagihan_Terbayar, 0, ',', '.'); ?> <br>
                        </div>
                    </div>
                <?php
                }
                ?>

            </div>
        </div>
        -->

        <!-- PEMBAYARAN SAAT INI -->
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
                                <option value="1">Uang Muka / Down Payment</option>
                                <option value="2">Pembayaran Progress</option>
                                <option value="3">Pembayaran Kasbon</option>
                                <option value="4">Retensi</option>
                            </select>
                        </div>
                    </div>
                </div>

                <span id="DetailTipePayment"></span>
                <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailTipePayment" style="display:none" />

            </div>
        </div>



        <input type="number" id="PersenPpn" value="<?php echo $PersenPpn; ?>" hidden>
        <input type="number" id="PersenPph" value="<?php echo $PersenPph; ?>" hidden>
        <input type="text" id="IdSpkUpahHd_FormAddPayDetail" value="<?php echo $IdSpkUpahHd_FormAddPay; ?>" hidden>
        <input type="text" id="IdProjectDefault_FormAddPayDetail" value="<?php echo $IdProjectDefault_FormAddPay; ?>" hidden>

        <input type="text" id="IdTaskHd_FormAddPay" value="<?php echo $IdTaskHd_FormAddPay; ?>" hidden>
        <input type="number" id="IdPpn_FormAddPay" value="<?php echo $IdPpn; ?>" hidden>
        <input type="number" id="IdPph_FormAddPay" value="<?php echo $IdPph; ?>" hidden>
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
        var PersenPpn = document.getElementById('PersenPpn').value;
        var PersenPph = document.getElementById('PersenPph').value;

        var DppTagihan_FormAddPay = document.getElementById('DppTagihan_FormAddPay').value;

        var DppTagihanClean = DppTagihan_FormAddPay.replace(/\D/g, '');


        var TotalPotonganCn_FormAddPay = document.getElementById('TotalPotonganCn_FormAddPay').value;
        var TotalPotonganCn_Clean = TotalPotonganCn_FormAddPay.replace(/\D/g, '');

        //ppn
        BesarPpn = Math.floor(DppTagihanClean * PersenPpn);
        var number_stringPpn = BesarPpn.toString(),
            sisaPpn = number_stringPpn.length % 3,
            rupiahPpn = number_stringPpn.substr(0, sisaPpn),
            ribuanPpn = number_stringPpn.substr(sisaPpn).match(/\d{3}/g);

        if (ribuanPpn) {
            separatorPpn = sisaPpn ? '.' : '';
            rupiahPpn += separatorPpn + ribuanPpn.join('.');
        }
        document.getElementById('TagihanPpn_FormAddPay').value = '' + rupiahPpn;

        //pph
        BesarPph = Math.floor(DppTagihanClean * PersenPph);
        var number_stringPph = BesarPph.toString(),
            sisaPph = number_stringPph.length % 3,
            rupiahPph = number_stringPph.substr(0, sisaPph),
            ribuanPph = number_stringPph.substr(sisaPph).match(/\d{3}/g);

        if (ribuanPph) {
            separatorPph = sisaPph ? '.' : '';
            rupiahPph += separatorPph + ribuanPph.join('.');
        }
        document.getElementById('TagihanPph_FormAddPay').value = '' + rupiahPph;

        //grand total
        GrandTotalTagihan = parseInt(DppTagihanClean) + parseInt(BesarPpn) - parseInt(BesarPph) - parseInt(TotalPotonganCn_Clean);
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

<!-- Tipe pembayaran -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#TipePembayaran_FormAddPay').change(function() {

            var TipePembayaran_FormAddPay = $('#TipePembayaran_FormAddPay').val();
            var IdSpkUpahHd_FormAddPayDetail = $('#IdSpkUpahHd_FormAddPayDetail').val();
            var IdProjectDefault_FormAddPayDetail = $('#IdProjectDefault_FormAddPayDetail').val();
            var IdTaskHd_FormAddPay = $('#IdTaskHd_FormAddPay').val();

            var IdPpn_FormAddPay = $('#IdPpn_FormAddPay').val();
            var IdPph_FormAddPay = $('#IdPph_FormAddPay').val();


            $("#loaderIcon-DetailTipePayment").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Finance/DetailTipePayment.php',
                data: 'TipePembayaran_FormAddPay=' + TipePembayaran_FormAddPay + '&IdSpkUpahHd_FormAddPayDetail=' + IdSpkUpahHd_FormAddPayDetail + '&IdProjectDefault_FormAddPayDetail=' + IdProjectDefault_FormAddPayDetail + '&IdTaskHd_FormAddPay=' + IdTaskHd_FormAddPay + '&IdPpn_FormAddPay=' + IdPpn_FormAddPay + '&IdPph_FormAddPay=' + IdPph_FormAddPay,
                success: function(data) {

                    $("#DetailTipePayment").html(data);
                    $("#loaderIcon-DetailTipePayment").hide();
                }
            });
        });
    });
</script>