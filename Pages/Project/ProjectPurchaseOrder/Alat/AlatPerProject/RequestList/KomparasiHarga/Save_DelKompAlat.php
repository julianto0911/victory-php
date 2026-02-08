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

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include('../../../../../../../Function/NotifTelegramVuk.php');

//defaul
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormDelKompAlat']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));
$TabWindow = 2;

//kontent
$IdAlatKomp_FormDelKompAlat = mysqli_real_escape_string($koneksi, trim($_POST['IdAlatKomp_FormDelKompAlat']));
$IdAlatReqDtDetail_FormDelKompAlat = mysqli_real_escape_string($koneksi, trim($_POST['IdAlatReqDtDetail_FormDelKompAlat']));

//tele
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormDelKompAlat']));
$TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotifDefault_FormDelKompAlat']));

if ($IdProjectDefault != '' and $IdAlatKomp_FormDelKompAlat != '') {
    //cek status tr_alat_req_dt == b
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusAlatReqDt
                                    FROM
                                        tr_alat_req_dt
                                    WHERE
                                        IdAlatReqDt = '" . $IdAlatReqDtDetail_FormDelKompAlat . "' AND
                                        IdProject = '" . $IdProjectDefault . "'
                                    ");

    $data_q1 = mysqli_fetch_array($q1);
    $StatusAlatReqDt = $data_q1['StatusAlatReqDt'];

    if ($StatusAlatReqDt == 'b') {
        $q2 = mysqli_query($koneksi, "DELETE FROM
                                                tr_alat_req_komp
                                            WHERE
                                                IdAlatKomp = '" . $IdAlatKomp_FormDelKompAlat . "' AND
                                                IdAlatReqDt = '" . $IdAlatReqDtDetail_FormDelKompAlat . "'
                                        ");
        if ($q2) {
            ob_start();
            include "../../ViewAlatPerProject.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            Komparasi harga untuk request ID #(' . $IdAlatReqDtDetail_FormDelKompAlat . ') berhasil dihapus',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete komparasi harga gagal. Silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete komparasi harga gagal karena status request sudah berubah. Silahkan refresh browser anda !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
    );
}

echo json_encode($response);
