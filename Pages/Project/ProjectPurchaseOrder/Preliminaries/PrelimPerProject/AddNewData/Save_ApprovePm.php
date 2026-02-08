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
$IdPrelim1 = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelim1']));
$TglDoc  = mysqli_real_escape_string($koneksi, trim($_POST['a_TglDoc']));
$IdPrelimTgl = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelimTgl']));

$IdTaskHdDetailKalender = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHdDetail']));
$IdTaskHdInduk = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHdInduk']));

//TO OD
$IdDivTujuanOd = 7; //lapangan HO
$IdJabatanTujuanOd = 5; //Director //userlevel
$TypeTransaksi = 'PPO';
$IsiTask = 'Silahkan setujui/tolak pengeluaran tanggal ' . datetoindo($TglDoc);

if ($IdTaskHdInduk != 0) {
    if ($IdTaskHdInduk == $IdTaskHdDetailKalender) {
        //cek status tr_prelim == b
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

        if ($StatusTrPrelim == 'b') {
            //=====  MENGECEK APA TASK MASIH ADA
            $q00 = mysqli_query($koneksi, "SELECT
                                                StatusTaskHd
                                                FROM
                                                tr_task_hd
                                                WHERE
                                                IdTaskHd = '" . $IdTaskHdInduk . "'
                                                ");
            $data_q00 = mysqli_fetch_assoc($q00);
            $StatusTaskHd = $data_q00['StatusTaskHd'];

            if ($StatusTaskHd == 'a') {
                //tr_prelim b --> c
                $q4 = mysqli_query($koneksi, "UPDATE
                                                    tr_prelim
                                                SET
                                                    StatusTrPrelim = 'c',
                                                    PmApproveBy = '" . $UserId . "',
                                                    PmApproveDate = now()
                                                    WHERE
                                                    StatusTrPrelim = 'b' AND
                                                    IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                    IdProject = '" . $IdProject . "'
                                                ");

                if ($q4) {
                    //==== MENUTUP TASK LAMA
                    $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_task_hd
                                                    SET
                                                    StatusTaskHd = 'c',
                                                    DoneBy = '" . $UserId . "',
                                                    DoneDate = now()
                                                    WHERE
                                                    StatusTaskHd = 'a' AND
                                                    IdTaskHd = '" . $IdTaskHdInduk . "'
                                                    ");

                    if ($q2) {
                        //TASK MAX
                        $query = mysqli_query($koneksi, "SELECT MAX(IdTaskHd) as maxid FROM  tr_task_hd");
                        $result = mysqli_fetch_array($query);
                        $MaxTask = $result['maxid'] + 1;

                        //MENGIRIM TASK BARU PM --> OD
                        $SendTask = mysqli_query($koneksi, "INSERT INTO
                                                                tr_task_hd
                                                                    (IdTaskHd, IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate, ManualTask, KeyWords)
                                                                    VALUES
                                                                    ('" . $MaxTask . "','" . $MyIdDivision . "', '" . $IdDivTujuanOd . "', '" . $IdProject . "', '" . $TypeTransaksi . "', '" . $IdPrelimTgl . "', '" . $IsiTask . "', 'a', '" . $MyIdJabatan . "', '" . $IdJabatanTujuanOd . "', '" . $UserId . "', now(), 'n', 'DAILYKALENDER')
                                                            ");
                        if ($SendTask) {
                            ob_start();
                            include "View_AddHarian.php";
                            $html = ob_get_contents();
                            ob_end_clean();

                            $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                            Pengeluaran harian tanggal ' . DateToIndo($TglDoc) . ' berhasil diapprove, Saat ini transaksi sudah ada pada operational director',
                                'html' => $html
                            );
                        } else {
                            //gagal send task
                            $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                                    tr_prelim
                                                                SET
                                                                    StatusTrPrelim = 'b',
                                                                    PmApproveBy = null,
                                                                    PmApproveDate = null
                                                                WHERE
                                                                    StatusTrPrelim = 'c' AND
                                                                    IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                                    IdProject = '" . $IdProject . "'
                                                                ");

                            $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                    tr_task_hd
                                                                SET
                                                                    StatusTaskHd = 'a',
                                                                    DoneBy = null,
                                                                    DoneDate = null
                                                                WHERE
                                                                    StatusTaskHd = 'c' AND
                                                                    IdTaskHd = '" . $IdTaskHdInduk . "'
                                                            ");

                            $GagalSendTask = mysqli_query($koneksi, "DELETE FROM tr_task_hd
                                                                        WHERE
                                                                            IdDiv_Asal = '" . $MyIdDivision . "' AND
                                                                            IdDiv_Tujuan  = '" . $IdDivTujuanOd . "' AND
                                                                            IdProject  = '" . $IdProject . "' AND
                                                                            TypeTransaksi  = '" . $TypeTransaksi . "' AND
                                                                            NoTransaksi = '" . $IdPrelim1 . "' AND
                                                                            KetTaskHd = '" . $IsiTask . "' AND
                                                                            StatusTaskHd = 'a' AND
                                                                            IdJabatan_Asal = '" . $MyIdJabatan . "' AND
                                                                            IdJabatan_Tujuan  = '" . $IdJabatanTujuanOd . "' AND
                                                                            InputBy = '" . $UserId . "'
                                                                ");

                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal, silahkan ulangi kembali',
                            );
                        }
                    } else {
                        //ggak q2
                        $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                            tr_prelim
                                                        SET
                                                            StatusTrPrelim = 'b',
                                                            PmApproveBy = null,
                                                            PmApproveDate = null
                                                        WHERE
                                                            StatusTrPrelim = 'c' AND
                                                            IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                            IdProject = '" . $IdProject . "'
                                                        ");

                        $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                tr_task_hd
                                                            SET
                                                                StatusTaskHd = 'a',
                                                                DoneBy = null,
                                                                DoneDate = null
                                                            WHERE
                                                                StatusTaskHd = 'c' AND
                                                                IdTaskHd = '" . $IdTaskHdInduk . "'
                                                        ");

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal, silahkan ulangi kembali',
                        );
                    }
                } else {
                    //gagal_q4
                    $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                            tr_prelim
                                                        SET
                                                            StatusTrPrelim = 'b',
                                                            PmApproveBy = null,
                                                            PmApproveDate = null
                                                        WHERE
                                                            StatusTrPrelim = 'c' AND
                                                            IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                            IdProject = '" . $IdProject . "'
                                                        ");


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
                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> reject gagal karena status sudah berubah, Silahkan refresh browser anda',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Anda sedang dalam task #' . $IdTaskHdInduk . '. Silahkan hanya mengerjakan task yang sesuai.',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Silahkan respon hanya dari my task',
    );
}

echo json_encode($response);
