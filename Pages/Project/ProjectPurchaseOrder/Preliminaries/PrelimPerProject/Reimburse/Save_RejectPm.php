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



$NilaiValidasi_Form = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi_Form']));
if ($NilaiValidasi_Form == 1) {
    //default
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormResponPm']));
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdInduk_FormResponPm']));
    $KdMsCoaProjectHd = 1;

    //content
    $Tipe_FormResponPm = mysqli_real_escape_string($koneksi, trim($_POST['Tipe_FormResponPm']));
    $IdPrelimReqHd_FormResponPm = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimReqHd_FormResponPm']));
    $IdTaskHdDetail_FormResponPm = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdDetail_FormResponPm']));

    //alasan
    $AlasanTolak_FormResponPm = mysqli_real_escape_string($koneksi, trim($_POST['AlasanTolak_FormResponPm']));

    if ($Tipe_FormResponPm == 1) {
        $IsiTask = 'Setujui/tolak Topup petty cash ini';
    } else if ($Tipe_FormResponPm == 2) {
        $IsiTask = 'Setujui/tolak reimbursement petty cash ini';
    }

    //=== harus dari my task
    if ($IdTaskHd != 0) {
        if ($IdTaskHd == $IdTaskHdDetail_FormResponPm) {
            if ($AlasanTolak_FormResponPm != '') {
                $AlasanTolak_Kata = '[REJECT ] ' . $AlasanTolak_FormResponPm;

                //===== cek status
                $q1 = mysqli_query($koneksi, "SELECT
                                            StatusPrelimReqHd,
                                            TotalReim
                                        FROM
                                            tr_prelim_request_hd
                                        WHERE
                                            IdPrelimReqHd = '" . $IdPrelimReqHd_FormResponPm . "' AND
                                            IdProject  = '" . $IdProject . "' AND
                                            KdMsCoaProjectHd  = '" . $KdMsCoaProjectHd . "' 
                                        ");

                $data_q1 = mysqli_fetch_array($q1);
                $StatusPrelimReqHd = $data_q1['StatusPrelimReqHd'];
                $TotalReim  = $data_q1['TotalReim'];

                //echo 'StatusPrelimReqHd = ' . $StatusPrelimReqHd;

                if ($StatusPrelimReqHd == 'h') {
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
                        //CHANGE STATUS tr_prelim_request_hd h --> a
                        $q1 = mysqli_query($koneksi, "UPDATE
                                                            tr_prelim_request_hd
                                                        SET
                                                            StatusPrelimReqHd = 'a',
                                                            PengajuanBy = '" . $UserId . "',
                                                            PengajuanDate = now()
                                                        WHERE
                                                            StatusPrelimReqHd = 'h' AND
                                                            IdPrelimReqHd = '" . $IdPrelimReqHd_FormResponPm . "' AND
                                                            IdProject = '" . $IdProject . "' AND
                                                            KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "' AND
                                                            IdTaskHd = '" . $IdTaskHd . "'
                                                        ");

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
                                                                ('" . $IdTaskHd . "', '" . $AlasanTolak_Kata . "')
                                                            ");
                                if ($q3) {
                                    ob_start();
                                    include "../View_Prelim.php";
                                    $html = ob_get_contents();
                                    ob_end_clean();

                                    $response = array(
                                        'status' => 'sukses',
                                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                    Transakai no # ' . $IdPrelimReqHd_FormResponPm . ' sebesar total Rp. ' . number_format($TotalReim, 0, ',', '.') . ' berhasil ditolak, Saat ini transaksi sudah kembali ke admin finance lapangan.',
                                        'html' => $html
                                    );
                                } else {
                                    //g q3
                                    $gagal_q1 = mysqli_query($koneksi, "UPDATE
                                                                            tr_prelim_request_hd
                                                                        SET
                                                                            StatusPrelimReqHd = 'h',
                                                                            PengajuanBy = '" . $UserId . "',
                                                                            PengajuanDate = now()
                                                                        WHERE
                                                                            StatusPrelimReqHd = 'a' AND
                                                                            IdPrelimReqHd = '" . $IdPrelimReqHd_FormResponPm . "' AND
                                                                            IdProject = '" . $IdProject . "' AND
                                                                            KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "' AND
                                                                            IdTaskHd = '" . $IdTaskHd . "'
                                                                        ");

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
                                                                            KetTaskDt = '" . $AlasanTolak_Kata . "'
                                                                        ");
                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Reject gagal, Silahkan ulangi kembali',
                                    );
                                }
                            } else {
                                //g q2
                                $gagal_q1 = mysqli_query($koneksi, "UPDATE
                                                                        tr_prelim_request_hd
                                                                    SET
                                                                        StatusPrelimReqHd = 'h',
                                                                        PengajuanBy = '" . $UserId . "',
                                                                        PengajuanDate = now()
                                                                    WHERE
                                                                        StatusPrelimReqHd = 'a' AND
                                                                        IdPrelimReqHd = '" . $IdPrelimReqHd_FormResponPm . "' AND
                                                                        IdProject = '" . $IdProject . "' AND
                                                                        KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "' AND
                                                                        IdTaskHd = '" . $IdTaskHd . "'
                                                                    ");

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
                                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Reject gagal, Silahkan ulangi kembali',
                                );
                            }
                        } else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Reject gagal, Silahkan ulangi kembali',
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
                        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> reject gagal karena status sudah berubah, Silahkan refresh browser anda',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Alasan penolakan harus diisi',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Anda sedang dalam task #' . $IdTaskHd . '. Silahkan hanya mengerjakan task yang sesuai.',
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
        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Silahkan buka detail dulu',
    );
}


echo json_encode($response);
