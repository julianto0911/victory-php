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

// default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['c_IdEmpProjectLocation']));

//cpntent
$ZonaWaktu = mysqli_real_escape_string($koneksi, trim($_POST['c_ZonaWaktu']));
$UmurBarcodeTbm = mysqli_real_escape_string($koneksi, trim($_POST['c_UmurBarcodeTbm'])); //ini salam satuan detik
$BarcodeAutoRefresh = mysqli_real_escape_string($koneksi, trim($_POST['c_BarcodeAutoRefresh']));

date_default_timezone_set("$ZonaWaktu");

$sekarang = time();


// Ambil data barcode aktif
$q30 = mysqli_query($koneksi, "SELECT
                                tr_tbm_barcode.TbmBarcode,
                                tr_tbm_barcode.IssuedDate
                            FROM
                                tr_tbm_barcode
                            WHERE
                                tr_tbm_barcode.IdProject = '$IdProjectDefault'
                                AND tr_tbm_barcode.StatusTbmBarcode = 'a'
                            ORDER BY
                                tr_tbm_barcode.IssuedDate DESC
                            LIMIT 1
");
$data_q30 = mysqli_fetch_assoc($q30);
$Barcode = $data_q30['TbmBarcode'];
$IssuedDate = $data_q30['IssuedDate'];

// Hitung waktu expired
$timestamp_expired = strtotime($IssuedDate) + $UmurBarcodeTbm;
$WaktuExpired = date("Y-m-d H:i:s", $timestamp_expired);

/*
echo 'IdProjectDefault = ' . $IdProjectDefault . '<br>';
echo 'ZonaWaktu = ' . $ZonaWaktu . '<br>';
echo 'UmurBarcodeTbm = ' . $UmurBarcodeTbm . '<br>';
echo 'BarcodeAutoRefresh = ' . $BarcodeAutoRefresh . '<br>';
*/

?>

<div class="row">
    <div class="col-sm">
        <div class="card p-0">
            <div class="card-body p-1 text-center"> <!-- p-2 = padding kecil -->
                <quote class="mb-2">⏳ Barcode Expired In:</quote>
                <h5 id="countdown" class="text-danger mb-0"></h5>
            </div>
        </div>

    </div>
</div>


<script>
    function startCountdown(expireTimestamp) {
        const expireTime = expireTimestamp * 1000;

        function updateCountdown() {
            const now = new Date().getTime();
            const distance = expireTime - now;

            if (distance <= 0) {
                document.getElementById("countdown").innerHTML = "❌ Expired";
                clearInterval(x);


                // Hapus barcode image jika ada
                const barcodeImg = document.querySelector("img[alt='Barcode']");
                if (barcodeImg) {
                    barcodeImg.remove();
                }

                <?php if ($BarcodeAutoRefresh == 'Y'): ?>
                    // Jika expired dan auto refresh = Y, buat barcode baru
                    $.ajax({
                        cache: false,
                        type: 'post',
                        url: 'Pages/Payroll/PayrollPerProject/Attendance/Save_TbmBarcode.php',
                        data: {
                            d_tglHariIni: $('#TglHariIni_view').val(), // Ambil langsung dari input
                            d_ZonaWaktu: $('#TimeZoneServer').val(),
                            d_IdEmpProjectLocation: $('#IdProjectTransaksiDefault_view').val(),
                            d_UmurBarcodeTbm: $('#UmurBarcodeTbm').val(),
                            d_BarcodeAutoRefresh: $('#BarcodeAutoRefresh').val()
                        },
                        success: function(data) {
                            if (data === 'true') {
                                // reload barcode baru
                                FetchRecordTbm();
                            } else {
                                console.error("Gagal membuat barcode baru: " + data);
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error("Error AJAX:", status, error);
                        }
                    });
                <?php endif; ?>


                // Tampilkan pesan tombol refresh manual
                const container = document.querySelector(".col-sm.text-center");
                const alert = document.createElement("div");

                return;
            }

            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById("countdown").innerHTML = minutes + " Menit " + seconds + " Detik";
        }

        const x = setInterval(updateCountdown, 1000);
        updateCountdown(); // panggil langsung saat awal
    }

    // Jalankan pertama kali saat halaman load
    startCountdown(<?= $timestamp_expired ?>);
</script>


<div class="row mt-0">
    <div class="col-sm text-center">
        <?php if ($sekarang < $timestamp_expired): ?>
            <img src="../../../VictoryUtamaKarya/Library/Barcode/barcode.php?s=qrl&d=<?= $Barcode; ?>" alt="Barcode" width="300px">
        <?php else: ?>
            <!--
            <div class="alert alert-danger mt-3" role="alert">
                ❌ Barcode sudah <strong>expired</strong>. Silakan minta ulang barcode baru.
            </div>
        -->
        <?php endif; ?>
    </div>
</div>

