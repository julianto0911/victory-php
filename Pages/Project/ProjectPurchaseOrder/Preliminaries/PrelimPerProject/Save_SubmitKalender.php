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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


if (isset($_POST['CheckDulu_FormSubmitKalender'])) {

    //default
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormSubmitKalender']));
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdInduk_FormSubmitKalender']));

    //content
    $TglDoc_FormSubmitKalender = mysqli_real_escape_string($koneksi, trim($_POST['TglDoc_FormSubmitKalender']));
    $IdPrelimTgl_FormSubmitKalender  = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimTgl_FormSubmitKalender']));

    //PM Task
    $IdDivTujuanPm = 6; //lapangan proyek
    $IdJabatanTujuanPm = 2; //manager //userlevel
    $TypeTransaksi = 'PPO';
    $IsiTask = 'Silahkan setujui/tolak pengeluaran tanggal ' . datetoindo($TglDoc_FormSubmitKalender);

    //==== CEK STATUS tr_prelim == a
    $q1 = mysqli_query($koneksi, "SELECT
                                    StatusTrPrelim
                                FROM
                                    tr_prelim
                                WHERE
                                    IdPrelimTgl = '" . $IdPrelimTgl_FormSubmitKalender . "' AND
                                    IdProject = '" . $IdProject . "'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusTrPrelim = $data_q1['StatusTrPrelim'];


    if ($StatusTrPrelim == 'a') {
        //mengambil total dari rupiah submit
        /*
        $q2 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_prelim_request_dt.JumlahKeluar) AS JumlahKeluar_Kalender
                                    FROM
                                        tr_prelim,
                                        tr_prelim_1,
                                        tr_prelim_request_dt
                                    WHERE
                                        tr_prelim.IdPrelimTgl = tr_prelim_1.IdPrelimTgl AND
                                        tr_prelim_1.IdPrelim1 =  tr_prelim_request_dt.IdPrelim1 AND
                                        tr_prelim.IdProject = '" . $IdProject . "' AND
                                        tr_prelim.IdPrelimTgl = '" . $IdPrelimTgl_FormSubmitKalender . "' AND
                                        tr_prelim.StatusTrPrelim = 'a'
                                ");
        */
        $q2 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_prelim_request_dt.JumlahKeluar) AS JumlahKeluar_Kalender
                                    FROM
                                        tr_prelim,
                                        tr_prelim_1,
                                        tr_prelim_request_dt
                                    WHERE
                                        tr_prelim.IdPrelimTgl = tr_prelim_1.IdPrelimTgl AND
                                        tr_prelim_1.IdPrelim1 =  tr_prelim_request_dt.IdPrelim1 AND
                                        tr_prelim.IdProject = '" . $IdProject . "' AND
                                        tr_prelim.IdPrelimTgl = '" . $IdPrelimTgl_FormSubmitKalender . "' AND
                                        tr_prelim.StatusTrPrelim = 'a' AND
                                        tr_prelim_1.StatusPrelim1 = 'a'
                                ");
                                
        $data_q2 = mysqli_fetch_assoc($q2);
        $JumlahKeluar_Kalender = $data_q2['JumlahKeluar_Kalender'];

        //TASK MAX
        $query = mysqli_query($koneksi, "SELECT MAX(IdTaskHd) as maxid FROM  tr_task_hd");
        $result = mysqli_fetch_array($query);
        $MaxTaskKalender = $result['maxid'] + 1;

        //update tr_prelim a --> b
        $q3 = mysqli_query($koneksi, "UPDATE
                                        tr_prelim
                                    SET
                                        StatusTrPrelim  = 'b',
                                        InputBy = '" . $UserId . "',
                                        InputDate = now(),
                                        TotalRupiahPengajuan  = '" . $JumlahKeluar_Kalender . "',
                                        IdTaskHd = '" . $MaxTaskKalender . "'
                                    WHERE
                                        StatusTrPrelim = 'a' AND
                                        IdPrelimTgl  = '" . $IdPrelimTgl_FormSubmitKalender . "' AND
                                        IdProject = '" . $IdProject . "'
                                    ");
        if ($q3) {
            //=== Mengirim task ke PM
            $SendTask = mysqli_query($koneksi, "INSERT INTO
                                                    tr_task_hd
                                                        (IdTaskHd, IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate, KeyWords)
                                                        VALUES
                                                        ('" . $MaxTaskKalender . "','" . $MyIdDivision . "', '" . $IdDivTujuanPm . "', '" . $IdProject . "', '" . $TypeTransaksi . "', '" . $IdPrelimTgl_FormSubmitKalender . "', '" . $IsiTask . "', 'a', '" . $MyIdJabatan . "', '" . $IdJabatanTujuanPm . "', '" . $UserId . "', now(), 'DAILYKALENDER')
                                                ");
            if ($SendTask) {
                ob_start();
                include "View_Prelim.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                Data tanggal' . datetoindo($TglDoc_FormAdd) . ' berhasil disubmit. Saat ini transaksi sudah ada di PM',
                    'html' => $html
                );
            } else {
                //ggal send task
                $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                        tr_prelim
                                                    SET
                                                        StatusTrPrelim  = 'a',
                                                        InputBy = '" . $UserId . "',
                                                        InputDate = now(),
                                                        TotalRupiahPengajuan = null
                                                    WHERE
                                                        StatusTrPrelim = 'b' AND
                                                        IdPrelimTgl  = '" . $IdPrelimTgl_FormSubmitKalender . "' AND
                                                        IdProject = '" . $IdProject . "'
                                                    ");
                $GagalSendTask = mysqli_query($koneksi, "DELETE FROM tr_task_hd
                                                                WHERE
                                                                    IdDiv_Asal = '" . $MyIdDivision . "' AND
                                                                    IdDiv_Tujuan  = '" . $IdDivTujuanPm . "' AND
                                                                    IdProject  = '" . $IdProject . "' AND
                                                                    TypeTransaksi  = '" . $TypeTransaksi . "' AND
                                                                    NoTransaksi = '" . $IdPrelimTgl_FormSubmitKalender . "' AND
                                                                    KetTaskHd = '" . $IsiTask . "' AND
                                                                    StatusTaskHd = 'a' AND
                                                                    IdJabatan_Asal = '" . $MyIdJabatan . "' AND
                                                                    IdJabatan_Tujuan  = '" . $IdJabatanTujuanPm . "' AND
                                                                    InputBy = '" . $UserId . "'
                                                        ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                );
            }
        } else {
            $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                    tr_prelim
                                                SET
                                                    StatusTrPrelim  = 'a',
                                                    InputBy = '" . $UserId . "',
                                                    InputDate = now(),
                                                    TotalRupiahPengajuan = null
                                                WHERE
                                                    StatusTrPrelim = 'b' AND
                                                    IdPrelimTgl  = '" . $IdPrelimTgl_FormSubmitKalender . "' AND
                                                    IdProject = '" . $IdProject . "'
                                                ");

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status sudah berubah atau belum ada transaksi di tanggal ini !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui pernyataan dulu !',
    );
}

echo json_encode($response);
