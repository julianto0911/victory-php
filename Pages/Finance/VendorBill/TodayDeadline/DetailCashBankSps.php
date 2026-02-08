<?php session_start(); ?>
<div id="CashBankDetail_Div">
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

    include('../../../../Connection/DbaConnection.php');
    include('../../../../Library/inc.session.php');
    include('../../../../Function/DateToIndo.php');
    include('../../../../Function/TglMysql_Vuk.php');
    include('../../../../Function/Enkripsi/function.php');
    include('../../../../Function/DatePendek.php');
    include('../../../../Function/CompressImage.php');

    date_default_timezone_set('Asia/Jakarta');
    

    $CashBank_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['CashBank_FormSps']));
    $IdProjectDefault_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormSps']));

    //echo 'CashBank_FormSps = '.$CashBank_FormSps.'<br>';
    //echo 'IdProjectDefault_FormSps = '.$IdProjectDefault_FormSps.'<br>';


    ?>
    <div class="card">
        <div class="card-body border border-success">

            <div class="row">
                <div class="col-sm ">
                    <div class="form-group text-center">
                        <select class="form-control form-control-sm select2" id="IdMasukDana_FormSps" required>
                            <option value="" hidden selected disabled>Pilih <?php echo ucwords($CashBank_FormSps); ?></option>

                            <?php

                            if ($CashBank_FormSps == 'kas') {
                                $q1 = mysqli_query($koneksi, "SELECT
                                                                    IdMsKas,
                                                                    NmMsKas,
                                                                    KdCoaDetail AS KdCoaDetailKas
                                                                FROM
                                                                    ms_kas
                                                                WHERE
                                                                    StatusMsKas = 'y' AND
                                                                    IdProject = '" . $IdProjectDefault_FormSps . "'
                                                                ");

                                while ($data_q1 = mysqli_fetch_array($q1)) {
                                    $IdMsKas = $data_q1['IdMsKas'];
                                    $NmMsKas = $data_q1['NmMsKas'];
                                    $KdCoaDetailKas = $data_q1['KdCoaDetailKas'];

                            ?>
                                    <option value='<?php echo $IdMsKas; ?>,<?php echo $KdCoaDetailKas; ?>'><?php echo $NmMsKas; ?></option>
                                <?php
                                }
                            } else if ($CashBank_FormSps == 'bank') {
                                $q1 = mysqli_query($koneksi, "SELECT
                                                                    IdMsBank,
                                                                    NmMsBank,
                                                                    NoRekening,
                                                                    KetMsBank,
                                                                    KdCoaDetail AS KdCoaDetailBank
                                                                FROM
                                                                    ms_bank
                                                                WHERE
                                                                    StatusMsBank = 'y'
                                                                ");
                                while ($data_q1 = mysqli_fetch_array($q1)) {
                                    $IdMsBank = $data_q1['IdMsBank'];
                                    $NmMsBank = $data_q1['NmMsBank'];
                                    $NoRekening = $data_q1['NoRekening'];
                                    $KetMsBank = $data_q1['KetMsBank'];
                                    $KdCoaDetailBank  = $data_q1['KdCoaDetailBank'];

                                ?>
                                    <option value='<?php echo $IdMsBank; ?>,<?php echo $KdCoaDetailBank; ?>'><?php echo $NmMsBank . " #" . $NoRekening . " - " . $KetMsBank; ?></option>
                            <?php

                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-4">
                    Nomor Referensi
                </div>
                <div class="col-sm">
                    <div class="form-group">
                        <input type="text" id="NoRefCashBank_FormSps" class="form-control form-control-sm" placeholder="Referensi Bank/No Voucher" style="text-transform:uppercase">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-4">
                    Biaya Bank
                </div>
                <div class="col-sm">
                    <div class="form-group">
                        <input type="number" id="BiayaBank_FormSps" class="form-control form-control-sm" placeholder="Isi 0 jika tidak ada biaya">
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- select2 -->
<script>
    $(function() {
        $('.select2').select2({})
    })
</script>

<!-- Qty format number -->
<script type="text/javascript">
    var rupiah = document.getElementById('BiayaBank_FormSps');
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

<script>
    onkeypress = "return event.charCode != 32"
    $("input#NoRefCashBank_FormSps").on({
        keydown: function(e) {
            if (e.which === 32)
                return false;
        },
        change: function() {
            this.value = this.value.replace(/\s/g, "");
        }
    })
</script>