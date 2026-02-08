<?php
ini_set('session.cookie_lifetime', 0);
session_start();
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

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$TabWindow = 3;

//content
$IdTrPenyusutanHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTrPenyusutanHd']));
$NilaiValidasi  = mysqli_real_escape_string($koneksi, trim($_POST['a_NilaiValidasi']));

if ($NilaiValidasi == 1) {
    //cek startus  tr_asset_penyusutan_hd == a
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusTrHd
                                    FROM
                                        tr_asset_penyusutan_hd
                                    WHERE
                                        IdTrPenyusutanHd = '$IdTrPenyusutanHd'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusTrHd = $data_q1['StatusTrHd'];

    if ($StatusTrHd == 'a') {
        $q2 = mysqli_query($koneksi, "DELETE FROM
                                            tr_asset_penyusutan_dt
                                        WHERE
                                            IdTrPenyusutanHd = '$IdTrPenyusutanHd'
                                    ");

        $q3 = mysqli_query($koneksi, "DELETE FROM
                                            tr_asset_penyusutan_hd
                                        WHERE
                                            IdTrPenyusutanHd = '$IdTrPenyusutanHd' AND 
                                            StatusTrHd = 'a'
                                    ");

        if ($q2 == true and $q3 == true) {
            ob_start();
            include "../view_Assets.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            ' . $IdTrPenyusutanHd . ' berhasil dihapus',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Journal gagal, silahkan ualangi kemablai !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Journal gagal dihapus karena status sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan check data dulu sebelum dihapus !',
    );
}

echo json_encode($response);
