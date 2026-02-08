<?php
ini_set('session.cookie_lifetime', 0);
session_start();
?>
<div id="Detail1">
    <?php
    date_default_timezone_set('Asia/Jakarta');
    error_reporting(0);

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

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../Function/DatePendek.php');
    include('../../../../../../Function/NotifTelegramVuk.php');

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi']));
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject']));
    $IdMvb = mysqli_real_escape_string($koneksi, trim($_POST['IdMvb']));


    if ($NilaiValidasi == 1) {
    ?>
        <div id="wasa2">
            <table class="table table-sm table-hover" style="width: 100%;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Desc</th>
                        <th class="text-right">Bills</th>
                        <th class="text-right">Return</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q1 = mysqli_query($koneksi, "SELECT
                                                tr_manualbill_dt.IdMvbDt,
                                                tr_manualbill_dt.NmDetailMvb,
                                                tr_manualbill_dt.NilaiDpp
                                            FROM
                                                tr_manualbill
                                                JOIN tr_manualbill_dt ON tr_manualbill.IdMvb = tr_manualbill_dt.IdMvb
                                            WHERE
                                                tr_manualbill.IdMvb = '$IdMvb' AND
                                                tr_manualbill.StatusMvb = 'd'
                                        ");

                    $NoUrut = 1;

                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                        $IdMvbDt = $data_q1['IdMvbDt'];
                        $NmDetailMvb = $data_q1['NmDetailMvb'];
                        $NilaiDpp = $data_q1['NilaiDpp'];

                        echo "
                    <tr>
                        <td class='col-sm-1'>
                            $IdMvbDt
                            <input type='text' name='IdMvbDtRetur-$NoUrut' id='IdMvbDtRetur-$NoUrut' value='$IdMvbDt' hidden readonly>
                        </td>
                        <td class='col-sm-5'>
                            $NmDetailMvb
                            <input type='text' name='NmDetailMvb-$NoUrut' id='NmDetailMvb-$NoUrut' value='$NmDetailMvb' hidden readonly>
                        </td>
                        <td class='col-sm-3 text-right'>" . number_format($NilaiDpp, 2, ',', '.') . "</td>
                        <td class='col-sm-3 text-right'>
                            <input type='text' name='NilaiDppRetur-$NoUrut' id='NilaiDppRetur-$NoUrut' class='form-control form-control-sm nilai-retur text-right' value='0' max='$NilaiDpp' min='0' step='any'>
                        </td>
                    </tr>
                ";
                        $NoUrut++;
                    }

                    ?>

                    <script type="text/javascript">
                        function formatRupiah(angka) {
                            let number_string = angka.replace(/[^,\d]/g, ''),
                                split = number_string.split(','),
                                sisa = split[0].length % 3,
                                rupiah = split[0].substr(0, sisa),
                                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                            if (ribuan) {
                                let separator = sisa ? '.' : '';
                                rupiah += separator + ribuan.join('.');
                            }

                            rupiah = split[1] !== undefined ? rupiah + ',' + split[1].substr(0, 2) : rupiah;
                            return rupiah;
                        }

                        function unformatRupiah(str) {
                            return parseFloat(str.replace(/\./g, '').replace(',', '.') || 0);
                        }

                        document.querySelectorAll('.nilai-retur').forEach(function(input) {
                            input.addEventListener('input', function() {
                                let raw = this.value.replace(/[^0-9,]/g, '');

                                if (raw === '') {
                                    this.value = '';
                                    return;
                                }

                                let currentVal = unformatRupiah(raw);
                                let maxVal = parseFloat(this.getAttribute('max')) || 0;

                                if (currentVal > maxVal) {
                                    currentVal = maxVal;
                                    this.value = formatRupiah(currentVal.toFixed(2).toString().replace('.', ','));
                                } else {
                                    this.value = formatRupiah(raw);
                                }
                            });

                            input.addEventListener('focus', function() {
                                // Hanya unformat jika dalam format Rupiah (mengandung titik atau koma sebagai desimal)
                                if (/[.,]/.test(this.value)) {
                                    this.value = unformatRupiah(this.value).toString().replace('.', ',');
                                }
                            });

                            input.addEventListener('blur', function() {
                                let max = parseFloat(this.getAttribute('max')) || 0;
                                let angka = this.value === '' ? 0 : unformatRupiah(this.value);

                                if (angka > max) angka = max;
                                if (isNaN(angka)) angka = 0;

                                this.value = angka === 0 ? '0' : formatRupiah(angka.toFixed(2).toString().replace('.', ','));
                            });
                        });
                    </script>

                </tbody>
            </table>
        </div>


        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                        <input type="checkbox" class="custom-control-input" id="Validasi2">
                        <label class="custom-control-label" for="Validasi2">Validation</label>
                    </div>
                </div>
            </div>
        </div>

        <span id="DetailValidasi2"></span>
        <img src="Image/Tools/loader.gif" height='30px' width='60px' id="loaderIcon-DetailValidasi2" style="display:none" />

        <!-- DetailValidasi2 -->
        <script type="text/javascript">
            $(document).ready(function() {
                $("#Validasi2").on('change', function() {
                    if ($(this).is(':checked')) {
                        var formData = new FormData();
                        var NilaiValidasi2 = 1;
                        var IdMvb = $('#IdMvb_FormAddReturn').val(); // pastikan elemen ini ada di HTML
                        formData.append('NilaiValidasi2', NilaiValidasi2);
                        formData.append('IdMvb', IdMvb);

                        // Loop semua input .nilai-retur
                        $('.nilai-retur').each(function(index) {
                            var inputId = $(this).attr('id'); // misalnya: NilaiDppRetur-1
                            var noUrut = inputId.split('-')[1]; // ambil '1'

                            var idMvbDt = $('#IdMvbDtRetur-' + noUrut).val();
                            formData.append('IdMvbDtRetur[]', idMvbDt);

                            var nilaiRetur = $(this).val();
                            formData.append('NilaiDppRetur[]', nilaiRetur);
                        });

                        $("#loaderIcon-DetailValidasi2").show();

                        $.ajax({
                            cache: false,
                            type: 'POST',
                            url: 'Pages/Finance/ManualBills/List/DetailTransaksi/Return/DetailReturn2.php',
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function(data) {
                                $("#DetailValidasi2").html(data);
                                $("#loaderIcon-DetailValidasi2").hide();
                            }
                        });

                        $('#wasa2 input').prop('readonly', true);

                    } else {
                        $('#wasa2 input').prop('readonly', false);
                        // kalau unchecked, kosongkan area detail
                        $("#DetailValidasi2").html('');
                    }
                });
            });
        </script>

    <?php
    }
    ?>
</div>