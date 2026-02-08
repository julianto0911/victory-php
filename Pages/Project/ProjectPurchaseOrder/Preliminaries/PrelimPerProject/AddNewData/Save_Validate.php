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


if (isset($_POST['CheckDulu_FormValidate'])) {
    if ($IdTaskHdInduk == $IdTaskHdDetailKalender) {
        //mengecek status tr_prelim == d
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

        //echo 'IdPrelimTgl = ' . $IdPrelimTgl . '<br>';

        //cek ada jurnal yang kosong
        $q4 = mysqli_query($koneksi, "SELECT
                                            tr_prelim_request_dt.IdPrelimReqDt,
                                            ms_project_prelim.KdCoaDetail
                                        FROM
                                            tr_prelim_1,
                                            tr_prelim_request_dt,
                                            ms_project_prelim
                                        WHERE
                                            tr_prelim_1.IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                            tr_prelim_1.IdPrelim1 = tr_prelim_request_dt.IdPrelim1 AND
                                            tr_prelim_1.IdProject = '" . $IdProject . "' AND
                                            tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim AND
                                            tr_prelim_request_dt.StatusPrelimReq !='z';
                                    ");
        $JumlahKosong = 0;
        while ($data_q4 = mysqli_fetch_assoc($q4)) {
            $IdPrelimReqDt = $data_q4['IdPrelimReqDt'];
            $KdCoaDetail  = $data_q4['KdCoaDetail'];

            if ($KdCoaDetail == '') {
                //ada data coa kosong
                $JumlahKosong++;
            }
        }

        if ($JumlahKosong == 0) {
            if ($StatusTrPrelim == 'd') {
                //update tr_prelim d --> e
                $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_prelim
                                                SET
                                                    StatusTrPrelim = 'e',
                                                    ValidateBy = '" . $UserId . "',
                                                    ValidateDate = now()
                                                WHERE
                                                    StatusTrPrelim = 'd'  AND 
                                                    IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                    IdProject = '" . $IdProject . "'
                                            ");

                if ($q2) {
                    //mengbuah status tr_task_hd a --> b
                    $q3 = mysqli_query($koneksi, "UPDATE
                                                        tr_task_hd
                                                    SET
                                                        StatusTaskHd = 'b',
                                                        ProsesBy = '" . $UserId . "',
                                                        ProsesDate = now()
                                                    WHERE
                                                        IdProject  = '" . $IdProject . "' AND
                                                        IdTaskHd  = '" . $IdTaskHdDetailKalender . "' AND
                                                        StatusTaskHd = 'a'
                                                ");

                    if ($q3) {
                        ob_start();
                        include "View_AddHarian.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                        Bukti project ' . $NmProject . 'untuk tanggal ' . $TglDocKata . ' berhasil divalidasi. Saat ini transaksi sedang menunggu approval dari finance maanager ',
                            'html' => $html
                        );
                    } else {
                        //gagal q3
                        $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                                    tr_task_hd
                                                                SET
                                                                    StatusTaskHd = 'a',
                                                                    ProsesBy = null,
                                                                    ProsesDate = null
                                                                WHERE
                                                                    IdProject  = '" . $IdProject . "' AND
                                                                    IdTaskHd  = '" . $IdTaskHdDetailKalender . "' AND
                                                                    StatusTaskHd = 'b'
                                                            ");

                        $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                            tr_prelim
                                                        SET
                                                            StatusTrPrelim = 'd',
                                                            ValidateBy = null,
                                                            ValidateDate = null
                                                        WHERE
                                                            StatusTrPrelim = 'e'  AND 
                                                            IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                            IdProject = '" . $IdProject . "'
                                                    ");
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Validasi gagal, silahkan ulangi kembali 1 ',
                        );
                    }
                } else {
                    $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                            tr_prelim
                                                        SET
                                                            StatusTrPrelim = 'd',
                                                            ValidateBy = null,
                                                            ValidateDate = null
                                                        WHERE
                                                            StatusTrPrelim = 'e'  AND 
                                                            IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                            IdProject = '" . $IdProject . "'
                                                    ");
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Validasi gagal, silahkan ulangi kembali',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Validasi gagal karena status pada tanggal ini sudah berubah',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Masih ada coa accounting yang kosong. Silahkan cek kembali- ' . $JumlahKosong,
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> anda sedang ada dalam task no ' . $IdTaskHdInduk . '. Silahkan kerjakan task yang sesuai ',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Silahkan check dulu syarat dan ketentuan',
    );
}

echo json_encode($response);
