<?php
session_start();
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

date_default_timezone_set('Asia/Jakarta');


//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormRejectTask']));
$IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonHd_FormRejectTask']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormRejectTask']));

//content
$IdTaskHapus_FormRejectTask = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHapus_FormRejectTask'])); //detail task
$AlasanPenolakan_FormRejectTask = mysqli_real_escape_string($koneksi, trim($_POST['AlasanPenolakan_FormRejectTask']));

$keywordsTaskDetail_FormRejectTask = mysqli_real_escape_string($koneksi, trim($_POST['keywordsTaskDetail_FormRejectTask']));
$ManualTask_FormRejectTask = mysqli_real_escape_string($koneksi, trim($_POST['ManualTask_FormRejectTask']));


if ($AlasanPenolakan_FormRejectTask != '') {
    $AlasanPenolakan_Kata = '[REJECT] ' . $AlasanPenolakan_FormRejectTask;

    if ($IdTaskHd != 0) {
        if ($IdTaskHd == $IdTaskHapus_FormRejectTask) {
            //=====  MENGECEK APA TASK MASIH ADA
            $q00 = mysqli_query($koneksi, "SELECT
                                                StatusTaskHd
                                            FROM
                                                tr_task_hd
                                            WHERE
                                                IdTaskHd = '" . $IdTaskHd . "'
                                            ");
            $data_q00 = mysqli_fetch_assoc($q00);
            $StatusTaskHd = $data_q00['StatusTaskHd'];

            if ($StatusTaskHd == 'a') {
                //==== MENOLAK TOPUP tr_prelim_request_hd b --> a
                if ($ManualTask_FormRejectTask == 'y') {
                    $q1 = mysqli_query($koneksi, "UPDATE
                                                        tr_prelim_request_hd
                                                    SET
                                                        StatusPrelimReqHd = 'a',
                                                        PengajuanBy = '" . $UserId . "',
                                                        PengajuanDate = now()
                                                    WHERE
                                                        StatusPrelimReqHd = 'b' AND
                                                        IdPrelimReqHd = '" . $IdDraftHd . "' AND
                                                        IdProject = '" . $IdProject . "' AND
                                                        KdMsCoaProjectHd = 1 
                                                    ");
                } else {
                    $q1 = true;
                }

                if ($q1) {
                    //==== MENUTUP TASK LAMA
                    $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_task_hd
                                                    SET
                                                    StatusTaskHd = 'c',
                                                    DoneBy = '" . $UserId . "',
                                                    DoneDate = now()
                                                    WHERE
                                                    StatusTaskHd = 'a' AND
                                                    IdTaskHd = '" . $IdTaskHd . "'
                                                    ");
                    if ($q2) {
                        //==== KASIH KETERTANGAN TASK REJECT
                        $q3 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_task_dt
                                                        (IdTaskHd, KetTaskDt)
                                                        VALUES
                                                        ('" . $IdTaskHd . "', '" . $AlasanPenolakan_Kata . "')
                                                        ");
                        if ($q3) {
                            ob_start();
                            include "../View_Prelim.php";
                            $html = ob_get_contents();
                            ob_end_clean();

                            $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                            Anda telah berhasil menolak task ini.  Saat ini transaksi sudah kembali ke admin finance proyek.',
                                'html' => $html
                            );
                        } else {
                            //gagal q3
                            if ($ManualTask_FormRejectTask == 'y') {
                                $q1 = mysqli_query($koneksi, "UPDATE
                                                                tr_prelim_request_hd
                                                            SET
                                                                StatusPrelimReqHd = 'b',
                                                                PengajuanBy = '" . $UserId . "',
                                                                PengajuanDate = now()
                                                            WHERE
                                                                StatusPrelimReqHd = 'a' AND
                                                                IdPrelimReqHd = '" . $IdDraftHd . "' AND
                                                                IdProject = '" . $IdProject . "' AND
                                                                KdMsCoaProjectHd = 1 
                                                            ");
                            }

                            $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                    tr_task_hd
                                                                SET
                                                                    StatusTaskHd = 'a',
                                                                    DoneBy = '" . $UserId . "',
                                                                    DoneDate = now()
                                                                WHERE
                                                                    StatusTaskHd = 'c' AND
                                                                    IdTaskHd = '" . $IdTaskHd . "'
                                                            ");

                            $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_task_dt
                                                                    WHERE
                                                                        IdTaskHd = '" . $IdTaskHd . "' AND
                                                                        KetTaskDt = '" . $AlasanPenolakan_Kata . "'
                                                                    ");

                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal, silahkan ulangi kembali',
                            );
                        }
                    } else {
                        //gagal q2
                        if ($ManualTask_FormRejectTask == 'y') {
                            $q1 = mysqli_query($koneksi, "UPDATE
                                                                tr_prelim_request_hd
                                                            SET
                                                                StatusPrelimReqHd = 'b',
                                                                PengajuanBy = '" . $UserId . "',
                                                                PengajuanDate = now()
                                                            WHERE
                                                                StatusPrelimReqHd = 'a' AND
                                                                IdPrelimReqHd = '" . $IdDraftHd . "' AND
                                                                IdProject = '" . $IdProject . "' AND
                                                                KdMsCoaProjectHd = 1 
                                                            ");
                        }

                        $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                    tr_task_hd
                                                                SET
                                                                    StatusTaskHd = 'a',
                                                                    DoneBy = '" . $UserId . "',
                                                                    DoneDate = now()
                                                                WHERE
                                                                    StatusTaskHd = 'c' AND
                                                                    IdTaskHd = '" . $IdTaskHd . "'
                                                            ");



                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal, silahkan ulangi kembali',
                        );
                    }
                } else {
                    //ggal q1
                    if ($ManualTask_FormRejectTask == 'y') {
                        $q1 = mysqli_query($koneksi, "UPDATE
                                                            tr_prelim_request_hd
                                                        SET
                                                            StatusPrelimReqHd = 'b',
                                                            PengajuanBy = '" . $UserId . "',
                                                            PengajuanDate = now()
                                                        WHERE
                                                            StatusPrelimReqHd = 'a' AND
                                                            IdPrelimReqHd = '" . $IdDraftHd . "' AND
                                                            IdProject = '" . $IdProject . "' AND
                                                            KdMsCoaProjectHd = 1 
                                                        ");
                    }

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal, silahkan ulangi kembali',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Task sudah tidak tersedia, Silahkan refresh browser anda',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Anda sedang ada di task no ' . $IdTaskHd . '. Silahkan kerjakan task yang sesuai.',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Silahkan respon hanya dari my task',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Alasan penolakan harus diisi !',
    );
}

echo json_encode($response);
