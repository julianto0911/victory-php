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
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$TglDoc  = mysqli_real_escape_string($koneksi, trim($_POST['a_TglDoc']));
$IdPrelimTgl = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelimTgl']));
$IdTaskHdInduk = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHdInduk']));
$IdTaskHdDetailKalender = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHdDetail']));

//task
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProject']));
$TglDocKata = mysqli_real_escape_string($koneksi, trim($_POST['a_TglDocKata']));

//alasan
$AlasanPenolakan = mysqli_real_escape_string($koneksi, trim($_POST['a_AlasanPenolakan']));


if ($IdTaskHdDetailKalender == $IdTaskHdInduk) {
    if (isset($_POST['CheckDulu_FormPostValidateResponse'])) {
        if ($AlasanPenolakan != '') {
            $AlasanPenolakanKata = '[REJECT by Manager] ' . $AlasanPenolakan;

            //cek status 
            $q1 = mysqli_query($koneksi, "SELECT
                                                StatusTrPrelim
                                            FROM
                                                tr_prelim
                                            WHERE
                                                IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                IdProject = '" . $IdProject . "'
                                        ");
            $data_q1 = mysqli_fetch_assoc($q1);
            $StatusTrPrelim = $data_q1['StatusTrPrelim'];

            if ($StatusTrPrelim == 'e') {
                //tr_prelim e --> d
                $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_prelim
                                                SET
                                                    StatusTrPrelim = 'd'
                                                WHERE
                                                    StatusTrPrelim = 'e' AND
                                                    IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                    IdProject = '" . $IdProject . "'
                                            ");
                if ($q2) {
                    //mengubah tr_task_hd b --> a
                    $q3 = mysqli_query($koneksi, "UPDATE
                                                        tr_task_hd
                                                    SET
                                                        StatusTaskHd = 'a'
                                                    WHERE
                                                        StatusTaskHd = 'b' AND
                                                        IdTaskHd = '" . $IdTaskHdDetailKalender . "'
                                                    ");

                    if ($q3) {
                        //membuat tr_task_dt
                        $q4 = mysqli_query($koneksi, "INSERT INTO
                                                            tr_task_dt
                                                                (IdTaskHd, KetTaskDt)
                                                                VALUES
                                                                ('" . $IdTaskHdDetailKalender . "', '" . $AlasanPenolakanKata . "')
                                                            ");
                        if ($q4) {
                            ob_start();
                            include "View_AddHarian.php";
                            $html = ob_get_contents();
                            ob_end_clean();

                            $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                            Posting validasi untuk proyek ' . $NmProject . 'untuk tanggal ' . $TglDocKata . ' telah ditolak. Saat ini transaksi sudah kembali ke staff finance ',
                                'html' => $html
                            );
                        } else {
                            //gagal q4
                            $gagal_q4 = mysqli_query($koneksi, "DELETE FROM tr_task_dt
                                                                    WHERE
                                                                        IdTaskHd = '" . $IdTaskHdDetailKalender . "'
                                                                ");

                            $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                                    tr_task_hd
                                                                SET
                                                                    StatusTaskHd = 'b'
                                                                WHERE
                                                                    StatusTaskHd = 'a' AND
                                                                    IdTaskHd = '" . $IdTaskHdDetailKalender . "'
                                                                ");

                            $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                    tr_prelim
                                                                SET
                                                                    StatusTrPrelim = 'e'
                                                                WHERE
                                                                    StatusTrPrelim = 'd' AND
                                                                    IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                                    IdProject = '" . $IdProject . "'
                                                            ");

                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Reject gagal silahkan ulangi kembali',
                            );
                        }
                    } else {
                        //gagal q3
                        $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                                tr_task_hd
                                                            SET
                                                                StatusTaskHd = 'b'
                                                            WHERE
                                                                StatusTaskHd = 'a' AND
                                                                IdTaskHd = '" . $IdTaskHdDetailKalender . "'
                                                            ");

                        $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                tr_prelim
                                                            SET
                                                                StatusTrPrelim = 'e'
                                                            WHERE
                                                                StatusTrPrelim = 'd' AND
                                                                IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                                IdProject = '" . $IdProject . "'
                                                        ");


                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Reject gagal silahkan ulangi kembali',
                        );
                    }
                } else {
                    $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                tr_prelim
                                                            SET
                                                                StatusTrPrelim = 'e'
                                                            WHERE
                                                                StatusTrPrelim = 'd' AND
                                                                IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                                IdProject = '" . $IdProject . "'
                                                        ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Reject gagal silahkan ulangi kembali',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Reject gagal karena status transaksi sudah berubah',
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
            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Silahkan check dulu syarat dan ketentuan',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> anda sedang ada dalam task no ' . $IdTaskHdInduk . '. Silahkan kerjakan task yang sesuai ',
    );
}

echo json_encode($response);
