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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include '../../../../../../Function/NotifTelegramVuk.php';

if (isset($_POST['CheckDulu_FormApproveReqAlat'])) {
    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_Default_FormApproveReqAlat']));
    $TabWindow = 1;
    $PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));

    //kontent
    $IdAlatReqDt_FormApproveReqAlat = mysqli_real_escape_string($koneksi, trim($_POST['IdAlatReqDt_FormApproveReqAlat']));

    //telegram
    $TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormApproveReqAlat']));
    $NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_Default_FormApproveReqAlat']));

    if ($IdProjectDefault != '' and $IdAlatReqDt_FormApproveReqAlat != '') {
        //cek status tr_alat_req_dt == a
        $q1 = mysqli_query($koneksi, "SELECT
                                            StatusAlatReqDt
                                        FROM
                                            tr_alat_req_dt
                                        WHERE
                                            IdAlatReqDt = '" . $IdAlatReqDt_FormApproveReqAlat . "' AND
                                            IdProject = '" . $IdProjectDefault . "'
                                        ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusAlatReqDt = $data_q1['StatusAlatReqDt'];

        if ($StatusAlatReqDt == 'a') {
            //jika approve buuton
            //update tr_alat_req_dt a --> b
            $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_alat_req_dt
                                                SET
                                                    StatusAlatReqDt = 'b',
                                                    ApproveBy = '" . $UserId . "',
                                                    ApproveDate = now()
                                                WHERE
                                                    IdProject = '" . $IdProjectDefault . "' AND
                                                    IdAlatReqDt = '" . $IdAlatReqDt_FormApproveReqAlat . "' AND
                                                    StatusAlatReqDt = 'a'
                                            ");
            if ($q2) {
                ob_start();
                include "../ViewAlatPerProject.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                Request berhasil diapprove. Saat ini transaksi sedang diproses HO',
                    'html' => $html
                );
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> DO alat gagal diapprove, Silahkan ulangi kembali !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal karena status request sudah berubah !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan baca dan checklist ketentuan dulu !',
    );
}

echo json_encode($response);
