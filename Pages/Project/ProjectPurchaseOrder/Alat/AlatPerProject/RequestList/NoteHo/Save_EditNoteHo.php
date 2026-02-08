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
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormEditNoteHo']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));
$TabWindow = 2;

//kontent
$IdAlatReqDt_FormEditNoteHo = mysqli_real_escape_string($koneksi, trim($_POST['IdAlatReqDt_FormEditNoteHo']));
$NoteHo_FormEditNoteHo = mysqli_real_escape_string($koneksi, trim($_POST['NoteHo_FormEditNoteHo']));

//tele
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormEditNoteHo']));
$TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotifDefault_FormEditNoteHo']));

if ($NoteHo_FormEditNoteHo != '' and $IdAlatReqDt_FormEditNoteHo != '' and $IdProjectDefault != '') {
    //cek status tr_alat_req_dt == b
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusAlatReqDt
                                    FROM
                                        tr_alat_req_dt
                                    WHERE
                                        IdAlatReqDt = '" . $IdAlatReqDt_FormEditNoteHo . "' AND
                                        IdProject = '" . $IdProjectDefault . "'
                                    ");

    $data_q1 = mysqli_fetch_array($q1);
    $StatusAlatReqDt = $data_q1['StatusAlatReqDt'];

    if ($StatusAlatReqDt == 'b') {
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_alat_req_dt
                                        SET
                                            NoteHo = '" . $NoteHo_FormEditNoteHo . "',
                                            NoteHoInputBy = '" . $UserId . "',
                                            NoteHoInputDate = now()
                                        WHERE
                                            IdAlatReqDt = '" . $IdAlatReqDt_FormEditNoteHo . "' AND
                                            IdProject = '" . $IdProjectDefault . "'
                                        ");
        if ($q2) {
            ob_start();
            include "../../ViewAlatPerProject.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            Note Ho Untuk request ID No ' . $IdAlatReqDt_FormEditNoteHo . ' berhasil diedit',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Add Note Ho gagal, Silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Add Note Ho gagal karena status request sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
    );
}

echo json_encode($response);
