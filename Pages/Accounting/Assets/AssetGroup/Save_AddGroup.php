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
$NmAssetKat = ucwords(mysqli_real_escape_string($koneksi, trim($_POST['a_NmAssetKat'])));
$IdMsAssetGroup = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMsAssetGroup']));
$KdCoaAktiva = mysqli_real_escape_string($koneksi, trim($_POST['a_KdCoaAktiva']));
$KdCoaBiaya = mysqli_real_escape_string($koneksi, trim($_POST['a_KdCoaBiaya']));
$KdCoaAkum = mysqli_real_escape_string($koneksi, trim($_POST['a_KdCoaAkum']));
$KetAssetKat = mysqli_real_escape_string($koneksi, trim($_POST['a_KetAssetKat']));


if ($NmAssetKat != '' and $IdMsAssetGroup != 'null' and $KdCoaAktiva != 'null' and $KdCoaBiaya != 'null' and $KdCoaAkum  != 'null') {
    //cek aapa sudah ada nama yang sama
    $q1 = mysqli_query($koneksi, "SELECT
                                        IdAssetKat
                                    FROM
                                        ms_asset_kategori
                                    WHERE
                                        NmAssetKat = '$NmAssetKat'
                                ");
    $ada_q1 = mysqli_num_rows($q1);

    if ($ada_q1 == 0) {
        $q2 = mysqli_query($koneksi, "INSERT INTO
                                            ms_asset_kategori
                                            (NmAssetKat, KetAssetKat, StatusAssetKat, KdCoaAktiva, KdCoaBiaya, KdCoaAkum, IdMsAssetGroup)
                                            VALUES
                                            ('$NmAssetKat','$KetAssetKat','y','$KdCoaAktiva','$KdCoaBiaya','$KdCoaAkum','$IdMsAssetGroup')
                                    ");

        if ($q2 == true) {
            ob_start();
            include "../view_Assets.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            ' . $NmAssetKat . ' berhasil disimpan',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Data gagal disimpan, Silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nama group yung anda masukan sudah pernah terdaftar !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}

echo json_encode($response);
