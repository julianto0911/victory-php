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

if (isset($_POST['CheckDulu_FormAddReqAlat1'])) {
    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_Default_FormAddReqAlat']));
    $TabWindow = 1;
    $PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));

    //kontent
    $KetAlatReqDt_FormAddReqAlat = mysqli_real_escape_string($koneksi, trim($_POST['KetAlatReqDt_FormAddReqAlat']));
    $TglAlatInstallDt_FormAddReqAlat = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglAlatInstallDt_FormAddReqAlat'])));

    //telegram
    $TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormAddReqAlat']));
    $NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_Default_FormAddReqAlat']));

    if ($IdProjectDefault != '' and $KetAlatReqDt_FormAddReqAlat != '' and $TglAlatInstallDt_FormAddReqAlat != '--') {
        //insert
        $q1 = mysqli_query($koneksi, "INSERT INTO
                                            tr_alat_req_dt
                                            (TglAlatReqDt, TglAlatInstallDt, IdProject, KetAlatReqDt, StatusAlatReqDt, lastUpdateBy, LastUpdateDate)
                                            VALUES
                                            ('" . date('Y-m-d') . "','" . $TglAlatInstallDt_FormAddReqAlat . "','" . $IdProjectDefault . "','" . $KetAlatReqDt_FormAddReqAlat . "','a','" . $UserId . "',now())
                                        ");
        if ($q1) {
            ob_start();
            include "../ViewAlatPerProject.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                Request alat <quote class = "text-warning">' . $KetAlatReqDt_FormAddReqAlat . ' </quote> berhasil disimpan. Saat ini request sedang mengunggu approval dari PM',
                'html' => $html
            );
        } else {
            $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_alat_req_dt
                                                    WHERE
                                                        IdProject = '" . $IdProjectDefault . "' AND
                                                        KetAlatReqDt = '" . $KetAlatReqDt_FormAddReqAlat . "' AND
                                                        StatusAlatReqDt = 'a' AND
                                                        lastUpdateBy = '" . $UserId . "' AND
                                                        TglAlatReqDt = '" . date('Y-m-d') . "' AND
                                                        TglAlatInstallDt = '" . $TglAlatInstallDt_FormAddReqAlat . "'                              
                                                ");

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Request gagal dibuat, Silahkan ulangi lagi !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan baca dan checklist ketentuan dulu !',
    );
}

echo json_encode($response);
