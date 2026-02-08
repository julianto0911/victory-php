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


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormRejectHoAlat']));
$TabWindow = 2;
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));

//tele
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormRejectHoAlat']));
$TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotifDefault_FormRejectHoAlat']));

//content
$IdAlatReqDt_FormRejectHoAlat = mysqli_real_escape_string($koneksi, trim($_POST['IdAlatReqDt_FormRejectHoAlat']));
$KetAlatReqDt_FormRejectHoAlat = mysqli_real_escape_string($koneksi, trim($_POST['KetAlatReqDt_FormRejectHoAlat']));
$AlasanPenolakan_FormRejectHoAlat = mysqli_real_escape_string($koneksi, trim($_POST['AlasanPenolakan_FormRejectHoAlat']));

if (isset($_POST['CheckDulu_FormRejectHoAlat'])) {
    //cek pada tr_spk_finalsewaalat_hd tidak ada IdAlatReqDt yang sama (sewa)
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusAlatReqDt
                                    FROM
                                        tr_alat_req_dt
                                    WHERE
                                        IdAlatReqDt = '" . $IdAlatReqDt_FormRejectHoAlat . "'
                                    ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusAlatReqDt = $data_q1['StatusAlatReqDt'];

    if ($StatusAlatReqDt == 'b') {
        //cek apa sudah ada komparasi harga untuk request ini
        $q2 = mysqli_query($koneksi, "SELECT
                                            IdAlatKomp
                                        FROM
                                            tr_alat_req_komp
                                        WHERE
                                            IdAlatReqDt = '" . $IdAlatReqDt_FormRejectHoAlat . "'
                                    ");
        $ada_q2 = mysqli_num_rows($q2);

        if ($ada_q2 == 0) {
            //mengambil nama  yang reject
            $q100 = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangReject
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $UserId . "' 
                                    ");
            $data_q100 = mysqli_fetch_array($q100);
            $NamaYangReject = $data_q100['NamaYangReject'];

            $KetNew = $KetAlatReqDt_FormRejectHoAlat . ' ( Request ini ditolak oleh ' . $NamaYangReject . ' Pada ' . date("d-m-Y h:i:s") . ' dengan alasan ' . $AlasanPenolakan_FormRejectHoAlat . '.)';

            $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_alat_req_dt
                                            SET
                                                StatusAlatReqDt = 'a',
                                                KetAlatReqDt = '" . $KetNew . "'
                                            WHERE
                                                StatusAlatReqDt = 'b' AND
                                                IdAlatReqDt = '" . $IdAlatReqDt_FormRejectHoAlat . "' AND
                                                IdProject = '" . $IdProjectDefault . "'
                                            ");


            if ($q3) {
                ob_start();
                include "../../ViewAlatPerProject.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                Request alat dengan ID ' . $IdAlatReqDt_FormRejectHoAlat . ' berhasil direject. Saat ini request sudah kembali ke project',
                    'html' => $html
                );
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Reject request alat gagal, Silahkan ulangi kembali !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Reject request alat gagal karena request ini sudah memiliki data komparasi harga !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Reject request alat gagal karena status request sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan check isi pernyataan !',
    );
}

echo json_encode($response);
