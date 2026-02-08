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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/NotifTelegramVuk.php');
include('../../../../../../../../Function/CompressImage.php');
include('../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../Function/MixFuncAll.php');

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormLockDoc']));
$IdSpkAlatbeliHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormLockDoc']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormLockDoc']));
$IdDiv_Pengirim = mysqli_real_escape_string($koneksi, trim($_POST['IdDivPengirim_FormLockDoc']));

//content
$IdMsDoc_FormLockDoc = mysqli_real_escape_string($koneksi, trim($_POST['IdMsDoc_FormLockDoc']));
$IdTrUpload_FormLockDoc = mysqli_real_escape_string($koneksi, trim($_POST['IdTrUpload_FormLockDoc']));

if ($IdMsDoc_FormLockDoc != '' and $IdTrUpload_FormLockDoc != '' and $IdSpkAlatbeliHd != '') {
    //cek satus tr_transaksi_upload == a
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusTrUpload
                                    FROM
                                        tr_transaksi_upload
                                    WHERE
                                        IdTrUpload = '" . $IdTrUpload_FormLockDoc . "' AND
                                        IdProject  = '" . $IdProjectDefault . "' AND 
                                        DocNumber = '" . $IdSpkAlatbeliHd . "'
                                    ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusTrUpload = $data_q1['StatusTrUpload'];

    if ($StatusTrUpload == 'a') {
        $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_transaksi_upload
                                            SET
                                                StatusTrUpload = 'b',
                                                LockBy = '" . $UserId . "',
                                                LockDate = now()
                                            WHERE
                                                StatusTrUpload = 'a' AND
                                                IdTrUpload  = '" . $IdTrUpload_FormLockDoc . "' AND
                                                IdProject = '" . $IdProjectDefault . "' AND
                                                DocNumber = '" . $IdSpkAlatbeliHd . "'
                                        ");
        if ($q2) {
            ob_start();
            include "../View_MonitoringMaintain.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                    Document berhasil dilock',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> document gagal dilock, silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> document gagal dilock karena status sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
    );
}

echo json_encode($response);
