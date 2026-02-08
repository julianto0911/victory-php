<?php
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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

//default
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['a_TabWindow']));
$IdMvb = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMvb']));

//content
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$IdMsDoc_FormDelDoc = mysqli_real_escape_string($koneksi, trim($_POST['IdMsDoc_FormDelDoc']));
$FileLokasi_FormDelDoc = mysqli_real_escape_string($koneksi, trim($_POST['FileLokasi_FormDelDoc']));
$NmFile_FormDelDoc = mysqli_real_escape_string($koneksi, trim($_POST['NmFile_FormDelDoc']));
$IdTrUpload_FormDelDoc = mysqli_real_escape_string($koneksi, trim($_POST['IdTrUpload_FormDelDoc']));

if ($IdMsDoc_FormDelDoc != '' and $FileLokasi_FormDelDoc != '' and $NmFile_FormDelDoc != '') {
    //cek satus tr_transaksi_upload == a
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusTrUpload
                                    FROM
                                        tr_transaksi_upload
                                    WHERE
                                        IdTrUpload = '" . $IdTrUpload_FormDelDoc . "' AND
                                        IdProject  = '" . $IdProjectDefault . "' AND 
                                        DocNumber = '" . $IdMvb . "'
                                    ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusTrUpload = $data_q1['StatusTrUpload'];

    if ($StatusTrUpload == 'a') {
        //menghapus foto
        $pathTujuan = "../../../../../../$FileLokasi_FormDelDoc/";
        $fileBarang = $pathTujuan . $NmFile_FormDelDoc;
        unlink($fileBarang);

        //delete tr_transaksi_upload
        $q1 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_transaksi_upload
                                                    WHERE
                                                        IdTrUpload = '" . $IdTrUpload_FormDelDoc . "' AND
                                                        NmFile = '" . $NmFile_FormDelDoc . "' AND
                                                        DocNumber = '" . $IdMvb . "' AND
                                                        IdProject = '" . $IdProjectDefault . "' AND
                                                        StatusTrUpload = 'a'
                                                    ");
        if ($q1) {
            ob_start();
            include "../View_DetailTransaksi.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                    Document berhasil dihapus',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete document gagal, Silahkan ulangi kembali 1!',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete document gagal, Silahkan ulangi kembali 2!',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
    );
}

echo json_encode($response);
