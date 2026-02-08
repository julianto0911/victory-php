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

    $PilihanFakturPajak = mysqli_real_escape_string($koneksi, trim($_POST['PilihanFakturPajak']));

    if ($PilihanFakturPajak == 'y') {
    ?>
        <div class="row form-group">
            <div class="col-sm-4">
                <label for="NoFp_FormAddPay1" class="col-sm col-form-label text-muted text-xs">Tax Invoice No</label>
            </div>
            <div class="col-sm">
                <input type="number" class="form-control form-control-sm col-sm" id="NoFp_FormAddPay1">
            </div>
        </div>

        <div class="row form-group">
            <div class="col-sm-4">
                <label for="DppLain_FormAddPay" class="col-sm col-form-label text-muted text-xs">Dpp Atas PPN </label>
            </div>
            <div class="col-sm">
                <input type="text" class="form-control form-control-sm col-sm" id="DppLain_FormAddPay">
            </div>
        </div>

        <div class="row form-group">
            <div class="col-sm-4">
                <label for="TglFp_FormAddPay" class="col-sm col-form-label text-muted text-xs">Tax Invoice Date</label>
            </div>
            <div class="col-sm">
                <div class="input-group date" id="TglFp" data-target-input="nearest">
                    <input type="text" class="form-control datepicker-input form-control-sm col-sm" data-target="#TglFp" id="TglFp_FormAddPay" placeholder="Date" />
                    <div class="input-group-append" data-target="#TglFp" data-toggle="datetimepicker">
                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                    </div>
                </div>
            </div>
        </div>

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

        <!-- Datepickjer new -->
        <script>
            $(document).ready(function() {
                const datetimepicker_TglFp = new tempusDominus.TempusDominus(document.getElementById('TglFp'), {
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

        <!-- number only fp
        <script>
            document.getElementById("NoFp_FormAddPay1").addEventListener("keydown", function(event) {
                let input = this.value;

                // Izinkan tombol navigasi & edit
                if (!/[0-9]/.test(event.key) &&
                    event.key !== "Backspace" &&
                    event.key !== "Delete" &&
                    event.key !== "ArrowLeft" &&
                    event.key !== "ArrowRight" &&
                    event.key !== "Tab") {
                    event.preventDefault();
                    return;
                }

                // Batasi hanya 17 digit
                if (input.length >= 17 && /[0-9]/.test(event.key)) {
                    event.preventDefault();
                }
            });

            // Menangani paste agar hanya angka & maksimal 17 digit
            document.getElementById("NoFp_FormAddPay1").addEventListener("input", function() {
                this.value = this.value.replace(/[^0-9]/g, '').slice(0, 17);
            });
        </script>
         -->

    <?php
    } else {
        echo '<i class="fa-solid fa-triangle-exclamation text-warning fa-beat"></i><quote> System tidak mengunci faktur pajak. Silahkan input manual faktur pajak pada jendela tax. <br>Faktur pajak yang tidak diinput tidak dapat ditarik. </quote>';
    }

    ?>