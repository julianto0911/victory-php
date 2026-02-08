<?php session_start(); ?>
<div id="DetailMatch_Div">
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

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi']));

    if ($NilaiValidasi == 1) {
        $IdSpkUpahHd_FormAddPay = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormMatchPay']));
        $IdProjectDefault_FormAddPay  = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormMatchPay']));
        $IdTaskHd_FormAddPay  = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormMatchPay']));

        //mengambil data dari tr_spk_finalsewaalat_hd
        $q1 = mysqli_query($koneksi, "SELECT
                                        TotalDpp,
                                        TotalPpn,
                                        TotalPph,
                                        TotalCost,
                                        TotalSpkAlat
                                    FROM
                                        tr_spk_alatbeli_hd
                                    WHERE
                                        IdSpkAlatbeliHd    = '" . $IdSpkUpahHd_FormAddPay . "' and
                                        IdProject = '" . $IdProjectDefault_FormAddPay . "'  
                                    ");

        $data_q1 = mysqli_fetch_array($q1);
        $TotalDpp = $data_q1['TotalDpp'];
        $TotalPpn = $data_q1['TotalPpn'];
        $TotalPph = $data_q1['TotalPph'];
        $TotalCost = $data_q1['TotalCost'];
        $TotalSpkAlat = $data_q1['TotalSpkAlat'];

        //cek pembayaran sebelumbnya dari spk ini
        $q2 = mysqli_query($koneksi, "SELECT
                                            IdSewaPayment
                                        FROM
                                            tr_sewaalat_payment
                                        WHERE
                                            IdSpkSewaHd = '" . $IdSpkUpahHd_FormAddPay . "' 
                                        ");
        $Ada_q2 = mysqli_num_rows($q2);

        //mengambil total pph dari other cost
        $q3 = mysqli_query($koneksi, "SELECT
                                            SUM(NilaiPph) AS NilaiPphCostCek
                                        FROM
                                            tr_alat_cost_dt
                                        WHERE
                                            IdSpkAlatbeliHd = '$IdSpkUpahHd_FormAddPay'
                                    ");
        $data_q3 = mysqli_fetch_assoc($q3);
        $NilaiPphCostCek = $data_q3['NilaiPphCostCek'];

        //echo 'NilaiPphCostCek = ' . $NilaiPphCostCek . '<br>';

        $NilaiPphSpkPakai = round($TotalPph);
        $NilaiPphCostPakai = round($NilaiPphCostCek);
        $TotalNilaiPph = 0 - ($NilaiPphSpkPakai + $NilaiPphCostPakai);

        //mengambil  biaya materai
        $q4 = mysqli_query($koneksi, "SELECT
                                            SUM(JumlahBersih) AS TotalBiayaMaterai
                                        FROM
                                            tr_alat_cost_dt
                                        WHERE
                                            IdSpkAlatbeliHd = '$IdSpkUpahHd_FormAddPay' AND
                                            IdGeneralCost = '100'
                                    ");

        $data_q4 = mysqli_fetch_assoc($q4);
        $TotalBiayaMaterai = $data_q4['TotalBiayaMaterai'];

        //echo 'TotalBiayaMaterai = ' . $TotalBiayaMaterai . '<br>';
        //mengambil GR sudah ada atau bvelum
        $q5 = mysqli_query($koneksi, "SELECT
                                            IdGrAlatHd
                                        FROM
                                            tr_gr_alat_hd
                                        WHERE
                                            IdPoHd = '$IdSpkUpahHd_FormAddPay'
                                        ");
        $ada_q5 = mysqli_num_rows($q5);


    ?>
        <!-- NILAI SPK -->
        <div class="card card-danger">
            <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
                <h3 class="card-title text-sm mb-0">Nilai SPK</h3>
            </div>
            <div class="card-body border border-danger">
                <div class="row">
                    <div class="col-sm">
                        DPP FULL <br>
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

        <?php
        if ($ada_q5 == 0) {
            echo '<i class="fa-solid fa-circle-info text-warning"></i> Belum ada penerimaan proyek untuk transaksi ini.';
        } else {
        ?>
            <!-- DETAIL MATCHING -->
            <div class="card card-success">
                <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
                    <h3 class="card-title text-sm mb-0">Final Data</h3>
                </div>


                <div class="card-body border border-success">
                    <div id="wasa">
                        <!-- Payment Amount -->
                        <div class="form-group row">
                            <div class="col-sm-3">
                                <label for="Dpp_FormAddPay" class="col-sm col-form-label text-muted">Payment Amount</label>
                            </div>
                            <div class="col-sm">
                                <div class="row form-group">
                                    <div class="col-sm-3">
                                        <label for="Dpp_FormAddPay" class="col-sm col-form-label text-xs text-muted">DPP Full</label>
                                    </div>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm text-right col-sm-6" id="Dpp_FormAddPay" placeholder="Dpp" onkeyup="kalkulator()">
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col-sm-3">
                                        <label for="Ppn_FormAddPay" class="col-sm col-form-label text-muted text-xs">PPN</label>
                                    </div>
                                    <div class="col-sm">
                                        <?php
                                        if ($TotalPpn > 0) {
                                            echo '<input type="text" class="form-control form-control-sm text-right col-sm-6" id="Ppn_FormAddPay" placeholder="PPN" onkeyup="kalkulator()">';
                                        } else {
                                            echo '<input type="text" class="form-control form-control-sm text-right col-sm-6" id="Ppn_FormAddPay" placeholder="PPN" onkeyup="kalkulator()" value="0" readonly>';
                                        }
                                        ?>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col-sm-3">
                                        <label for="Pph_FormAddPay" class="col-sm col-form-label text-muted text-xs">PPH</label>
                                    </div>
                                    <div class="col-sm">
                                        <?php
                                        if ($TotalPph < 0) {
                                            echo '<input type="text" class="form-control form-control-sm text-right col-sm-6" id="Pph_FormAddPay" placeholder="PPH" onkeyup="kalkulator()">';
                                        } else {
                                            echo '<input type="text" class="form-control form-control-sm text-right col-sm-6" id="Pph_FormAddPay" placeholder="PPH" onkeyup="kalkulator()" value="0" >';
                                        }
                                        ?>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col-sm-3">
                                        <label for="Fix_FormAddPay" class="col-sm col-form-label text-muted text-xs">Fix Cost</label>
                                    </div>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm text-right col-sm-6" id="Fix_FormAddPay" placeholder="eg : Materai" onkeyup="kalkulator()" value="<?php echo number_format($TotalBiayaMaterai, 0, ',', '.'); ?>" readonly>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col-sm-3">
                                        <label for="Misc_FormAddPay" class="col-sm col-form-label text-muted text-xs">Misc</label>
                                    </div>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm text-right col-sm-6" id="Misc_FormAddPay" placeholder="Pembulatan" onkeyup="kalkulator()" value="0">
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col-sm-3">
                                        <label for="TotalTagihan_FormAddPay" class="col-sm col-form-label text-warning text-xs">TOTAL</label>
                                    </div>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm border border-warning text-right col-sm-6" id="TotalTagihan_FormAddPay" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- References -->
                        <div class="form-group row">
                            <div class="col-sm-3">
                                <label for="Dpp_FormAddPay" class="col-sm col-form-label text-muted">References</label>
                            </div>
                            <div class="col-sm">
                                <div class="row form-group">
                                    <div class="col-sm-3">
                                        <label for="InvNo_FormPay" class="col-sm col-form-label text-muted text-xs">Commercial Inv No</label>
                                    </div>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm col-sm-6" id="InvNo_FormPay" placeholder="Invoice No" onkeypress="return event.charCode != 32" style="text-transform:uppercase">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-sm-3">
                                        <label for="InvDate_FormPay" class="col-sm col-form-label text-muted text-xs">Invoice Date</label>
                                    </div>
                                    <div class="col-sm">
                                        <div class="input-group date" id="InvDate" data-target-input="nearest">
                                            <input type="text" class="form-control datepicker-input form-control-sm col-sm-6" data-target="#InvDate" id="InvDate_FormPay" placeholder="Tanggal Invoice" />
                                            <div class="input-group-append" data-target="#InvDate" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col-sm-3">
                                        <label for="DatePaySchedule_FormPay" class="col-sm col-form-label text-muted text-xs">Payment Done</label>
                                    </div>
                                    <div class="col-sm">
                                        <div class="input-group date" id="DatePaySchedule" data-target-input="nearest">
                                            <input type="text" class="form-control datepicker-input form-control-sm col-sm-6" data-target="#DatePaySchedule" id="DatePaySchedule_FormPay" placeholder="Tanggal Dp dibayar ( Akan muncul sebagai tanggal bupot pph jika ada)" />
                                            <div class="input-group-append" data-target="#DatePaySchedule" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Faktur pajak -->
                        <?php
                        if ($TotalPpn > 0) {
                        ?>
                            <div class="form-group row">
                                <div class="col-sm-3">
                                    <label class="text-muted" id="PilihanFakturPajak">Taxes Information</label>
                                </div>
                                <div class="col-sm">
                                    <div class="row form-group">
                                        <div class="col-sm-3">
                                            <label for="InvNo_FormPay" class="col-sm col-form-label text-muted text-xs">Tax Invoice No</label>
                                        </div>
                                        <div class="col-sm">
                                            <input type="text" class="form-control form-control-sm col-sm-6" id="NoFp_FormAddPay">
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col-sm-3">
                                            <label for="DppLain_FormAddPay" class="col-sm col-form-label text-muted text-xs">Dpp Atas PPN </label>
                                        </div>
                                        <div class="col-sm">
                                            <input type="text" class="form-control form-control-sm col-sm-6" id="DppLain_FormAddPay">
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col-sm-3">
                                            <label for="InvNo_FormPay" class="col-sm col-form-label text-muted text-xs">Tax Invoice Date</label>
                                        </div>
                                        <div class="col-sm">
                                            <div class="input-group date" id="TglFp" data-target-input="nearest">
                                                <input type="text" class="form-control datepicker-input form-control-sm col-sm-6" data-target="#TglFp" id="TglFp_FormAddPay" placeholder="Date" />
                                                <div class="input-group-append" data-target="#TglFp" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php
                        }
                        ?>
                    </div>

                    <!-- switch next -->
                    <div class="row">
                        <div class="col-sm">
                            <div class="form-group">
                                <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                    <input type="checkbox" class="custom-control-input" id="Next1">
                                    <label class="custom-control-label" for="Next1">Next 1</label>
                                </div>
                            </div>
                        </div>
                    </div>


                    <span id="DetailNext1"></span>
                    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailNext1" style="display:none" />


                    <!-- Next 1 -->
                    <script type="text/javascript">
                        $(document).ready(function() {
                            $("#Next1").on('change', function() {
                                if ($(this).is(':checked')) {
                                    var NilaiValidasi = 1;
                                    var IdSpkUpahHd = $('#IdSpkUpahHd_FormMatchPay').val();
                                    var TipePembayaran = $('#TipePembayaran_FormAddPay').val();

                                    //payment method
                                    var DppFull = $('#Dpp_FormAddPay').val();
                                    var Ppn = $('#Ppn_FormAddPay').val();
                                    var Pph = $('#Pph_FormAddPay').val();
                                    var FixCosts = $('#Fix_FormAddPay').val();
                                    var Misc = $('#Misc_FormAddPay').val();
                                    var TotalTagihan = $('#TotalTagihan_FormAddPay').val();

                                    //Referemnces
                                    var InvNo = $('#InvNo_FormPay').val();
                                    var InvDate = $('#InvDate_FormPay').val();
                                    var InvDueDate = $('#InvDueDate_FormPay').val();
                                    var DatePaySchedule = $('#DatePaySchedule_FormPay').val();

                                    //tax
                                    var PilihanFakturPajak1 = $('#PilihanFakturPajak1').val();

                                    var NoFp = $('#NoFp_FormAddPay').val();
                                    var DppLain = $('#DppLain_FormPay').val();
                                    var TglFp = $('#TglFp_FormAddPay').val();



                                    //disable
                                    $('#wasa input').prop("readonly", "readonly");
                                    $('#wasa select').prop("disabled", true);

                                } else {
                                    var NilaiValidasi = 0;

                                    $('#wasa input').prop("readonly", "");
                                    $('#wasa select').prop("disabled", false);
                                }

                                $("#loaderIcon-DetailNext1").show();

                                $.ajax({
                                    type: 'POST',
                                    url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoBeliAlat/Monitoring/Finance/Matching/DetailNext1.php',
                                    data: 'NilaiValidasi=' + NilaiValidasi +
                                        '&IdSpkUpahHd=' + IdSpkUpahHd +
                                        '&TipePembayaran=' + TipePembayaran +
                                        '&DppFull=' + DppFull +
                                        '&Ppn=' + Ppn +
                                        '&Pph=' + Pph +
                                        '&FixCosts=' + FixCosts +
                                        '&Misc=' + Misc +
                                        '&TotalTagihan=' + TotalTagihan +
                                        '&InvNo=' + InvNo +
                                        '&InvDate=' + InvDate +
                                        '&InvDueDate=' + InvDueDate +
                                        '&DatePaySchedule=' + DatePaySchedule +
                                        '&PilihanFakturPajak1=' + PilihanFakturPajak1 +
                                        '&NoFp=' + NoFp +
                                        '&DppLain=' + DppLain +
                                        '&TglFp=' + TglFp



                                        ,
                                    success: function(data) {

                                        $("#DetailNext1").html(data);
                                        $("#loaderIcon-DetailNext1").hide();
                                    }
                                });
                            });
                        });
                    </script>

                </div>

            </div>

            <!-- DppTagihan_FormAddPay -->
            <script type="text/javascript">
                var rupiah = document.getElementById('Dpp_FormAddPay');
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

            <!-- Ppn_FormAddPay -->
            <script type="text/javascript">
                var rupiah5 = document.getElementById('Ppn_FormAddPay');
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

            <!-- Ppn_FormAddPay -->
            <script type="text/javascript">
                var rupiahPph = document.getElementById('Pph_FormAddPay');
                rupiahPph.addEventListener('keyup', function(e) {
                    // tambahkan 'Rp.' pada saat form di ketik
                    // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
                    rupiahPph.value = formatRupiah(this.value, '');
                });

                /* Fungsi formatRupiah */
                function formatRupiah(angka, prefix) {
                    var number_string = angka.replace(/[^,\d]/g, '').toString(),
                        split = number_string.split(','),
                        sisa = split[0].length % 3,
                        rupiahPph = split[0].substr(0, sisa),
                        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                    // tambahkan titik jika yang di input sudah menjadi angka ribuan
                    if (ribuan) {
                        separator = sisa ? '.' : '';
                        rupiahPph += separator + ribuan.join('.');
                    }

                    rupiahPph = split[1] != undefined ? rupiahPph + ',' + split[1] : rupiahPph;
                    return prefix == undefined ? rupiahPph : (rupiahPph ? '' + rupiahPph : '');
                }
            </script>

            <!-- fungsi calculator grandtotal -->
            <script>
                function kalkulator() {
                    var Dpp_FormAddPayKotor = document.getElementById('Dpp_FormAddPay').value;
                    var Dpp_FormAddPayKotor1 = Dpp_FormAddPayKotor.replace(/[^\d,]+/g, '');
                    var Dpp_FormAddPay = Dpp_FormAddPayKotor1.replace(/,/g, '.');

                    var Ppn_FormAddPayKotor = document.getElementById('Ppn_FormAddPay').value;
                    var Ppn_FormAddPayKotor1 = Ppn_FormAddPayKotor.replace(/[^\d,]+/g, '');
                    var Ppn_FormAddPay = Ppn_FormAddPayKotor1.replace(/,/g, '.');

                    var Pph_FormAddPayKotor = document.getElementById('Pph_FormAddPay').value;
                    var Pph_FormAddPayKotor1 = Pph_FormAddPayKotor.replace(/[^\d,]+/g, '');
                    var Pph_FormAddPay = Pph_FormAddPayKotor1.replace(/,/g, '.');

                    var Fix_FormAddPayKotor = document.getElementById('Fix_FormAddPay').value;
                    var Fix_FormAddPayKotor1 = Fix_FormAddPayKotor.replace(/[^\d,]+/g, '');
                    var Fix_FormAddPay = Fix_FormAddPayKotor1.replace(/,/g, '.');

                    var Misc_FormAddPay = document.getElementById('Misc_FormAddPay').value;


                    //grand total
                    GrandTotalTagihan = parseFloat(Dpp_FormAddPay) + parseFloat(Ppn_FormAddPay) - parseFloat(Pph_FormAddPay) + parseFloat(Fix_FormAddPay) + parseFloat(Misc_FormAddPay);
                    var number_string = GrandTotalTagihan.toString(),
                        split = number_string.split('.'),
                        belakangKoma = split[1],

                        sisa = number_string.length % 3,
                        rupiahGt = number_string.substr(0, sisa),
                        ribuan = number_string.substr(sisa).match(/\d{3}/g);


                    if (ribuan) {
                        separator = sisa ? '.' : '';
                        if (belakangKoma) {
                            rupiahGt += separator + ribuan.join('.') + ',' + belakangKoma;
                        } else {
                            rupiahGt += separator + ribuan.join('.');
                        }
                    }


                    document.getElementById('TotalTagihan_FormAddPay').value = '' + rupiahGt;


                }
            </script>

            <!---->
            <script src="../../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
            <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">


            <script>
                $(document).ready(function() {
                    const InvDate = new tempusDominus.TempusDominus(document.getElementById('InvDate'), {
                        localization: {
                            dateFormats: {
                                L: 'dd-MM-yyyy'
                            },
                            ordinal: (n) => n,
                            format: 'L'
                        },
                        display: {
                            viewMode: 'calendar', // Tampilkan hanya kalender
                            buttons: {
                                today: true,
                            },
                            components: {
                                decades: false, // Nonaktifkan tampilan dekade (opsional)
                                year: true,
                                month: true,
                                date: true,
                                clock: false // Nonaktifkan jam
                            }
                        }
                    });

                    const DatePaySchedule = new tempusDominus.TempusDominus(document.getElementById('DatePaySchedule'), {
                        localization: {
                            dateFormats: {
                                L: 'dd-MM-yyyy'
                            },
                            ordinal: (n) => n,
                            format: 'L'
                        },
                        display: {
                            viewMode: 'calendar', // Tampilkan hanya kalender
                            buttons: {
                                today: true,
                            },
                            components: {
                                decades: false, // Nonaktifkan tampilan dekade (opsional)
                                year: true,
                                month: true,
                                date: true,
                                clock: false // Nonaktifkan jam
                            }
                        }
                    });

                    const TglFp = new tempusDominus.TempusDominus(document.getElementById('TglFp'), {
                        localization: {
                            dateFormats: {
                                L: 'dd-MM-yyyy'
                            },
                            ordinal: (n) => n,
                            format: 'L'
                        },
                        display: {
                            viewMode: 'calendar', // Tampilkan hanya kalender
                            buttons: {
                                today: true,
                            },
                            components: {
                                decades: false, // Nonaktifkan tampilan dekade (opsional)
                                year: true,
                                month: true,
                                date: true,
                                clock: false // Nonaktifkan jam
                            }
                        }
                    });
                });
            </script>


            <!-- mask -->
            <script>
                $('[data-mask]').inputmask()
            </script>

            <!-- DPP Lain -->
            <script type="text/javascript">
                var rupiahLain = document.getElementById('DppLain_FormAddPay');
                rupiahLain.addEventListener('keyup', function(e) {
                    // tambahkan 'Rp.' pada saat form di ketik
                    // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
                    rupiahLain.value = formatRupiah(this.value, '');
                });

                /* Fungsi formatRupiah */
                function formatRupiah(angka, prefix) {
                    var number_string = angka.replace(/[^,\d]/g, '').toString(),
                        split = number_string.split(','),
                        sisa = split[0].length % 3,
                        rupiahLain = split[0].substr(0, sisa),
                        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                    // tambahkan titik jika yang di input sudah menjadi angka ribuan
                    if (ribuan) {
                        separator = sisa ? '.' : '';
                        rupiahLain += separator + ribuan.join('.');
                    }

                    rupiahLain = split[1] != undefined ? rupiahLain + ',' + split[1] : rupiahLain;
                    return prefix == undefined ? rupiahLain : (rupiahLain ? '' + rupiahLain : '');
                }
            </script>

    <?php
        }
    }
    ?>
</div>