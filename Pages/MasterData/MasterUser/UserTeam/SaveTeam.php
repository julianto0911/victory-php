<?php
ini_set('session.cookie_lifetime', 0);
session_start();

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

include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/NotifTelegramVuk.php');

$NilaiValidasi = trim($_POST['NilaiValidasi_Access']);
$IdProjectPilih = trim($_POST['IdProjectPilih']);
$UserIdPilih = trim($_POST['UserIdPilih']);

include('../../../../API/ProjectApi.php');
$response = ProjectApi::apiSaveMember($IdProjectPilih, $UserIdPilih, $NilaiValidasi);
if($response['code'] == 200){
    echo '<script>
            Swal.fire({
                    position: "top-end",
                    icon: "success",
                    title: "Success",
                    timer: 3000,  // Menutup otomatis dalam 3 detik
                    timerProgressBar: true,
                    showConfirmButton: false,
                    toast: true,
                    color: "#ffffff",
                    html: "Sukses </b>",
                    customClass: {
                        popup: "swal2-custom-popup"  // Tambah CSS kustom jika perlu
                    }
                });
        </script>
    ';

    return;
}

echo '
    <script>
        Swal.fire({
                position: "top-end",
                icon: "error",
                title: "Gagal",
                timer: 3000,  // Menutup otomatis dalam 3 detik
                timerProgressBar: true,
                showConfirmButton: false,
                toast: true,
                color: "#ffffff",
                html: "'.$response['message'].' </b>",
                customClass: {
                    popup: "swal2-custom-popup"  // Tambah CSS kustom jika perlu
                }
            });
    </script>
'; 