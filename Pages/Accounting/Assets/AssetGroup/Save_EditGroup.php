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
$TabWindow = 1;

//contetn
$IdAssetKat = mysqli_real_escape_string($koneksi, trim($_POST['a_IdAssetKat']));
$NmAssetKat = ucwords(mysqli_real_escape_string($koneksi, trim($_POST['a_NmAssetKat'])));
$IdMsAssetGroup = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMsAssetGroup']));
$KdCoaAktiva = mysqli_real_escape_string($koneksi, trim($_POST['a_KdCoaAktiva']));
$KdCoaBiaya = mysqli_real_escape_string($koneksi, trim($_POST['a_KdCoaBiaya']));
$KdCoaAkum = mysqli_real_escape_string($koneksi, trim($_POST['a_KdCoaAkum']));
$KetAssetKat = mysqli_real_escape_string($koneksi, trim($_POST['a_KetAssetKat']));
$StatusAssetKat = mysqli_real_escape_string($koneksi, trim($_POST['a_StatusAssetKat']));

//cek apa kode asset sudah pernah dipakkai di tr_asset_penyusutan_dt
$q1 = mysqli_query($koneksi, "SELECT
                                    IdTrPenyusutanDt
                                FROM
                                    tr_asset_penyusutan_dt
                                WHERE
                                    IdAssetKat = '$IdAssetKat'
                            ");
$ada_q1 = mysqli_num_rows($q1);

if ($ada_q1 == 0) {
    //update ms_asset_kategori
    $q2 = mysqli_query($koneksi, "UPDATE
                                        ms_asset_kategori
                                    SET
                                        NmAssetKat = '$NmAssetKat',
                                        KetAssetKat = '$KetAssetKat',
                                        StatusAssetKat = '$StatusAssetKat',
                                        KdCoaAktiva = '$KdCoaAktiva',
                                        KdCoaBiaya = '$KdCoaBiaya',
                                        KdCoaAkum = '$KdCoaAkum',
                                        IdMsAssetGroup = '$IdMsAssetGroup'
                                    WHERE
                                        IdAssetKat = '$IdAssetKat'
                                ");
    if ($q2 == true) {
        ob_start();
        include "../view_Assets.php";
        $html = ob_get_contents();
        ob_end_clean();

        $response = array(
            'status' => 'sukses',
            'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                        ' . $NmAssetKat . ' berhasil diedit',
            'html' => $html
        );
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> update data gagal karena kode asset ini sudah pernah ditransaksikan !',
    );
}

echo json_encode($response);
