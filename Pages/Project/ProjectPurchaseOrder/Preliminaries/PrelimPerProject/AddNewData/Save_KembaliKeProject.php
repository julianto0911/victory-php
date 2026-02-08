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

//task
$IdTaskHdDetailKalender = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHdDetail']));
$IdTaskHdInduk = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHdInduk']));

//content
$NmPenerima = mysqli_real_escape_string($koneksi, trim($_POST['a_NmPenerima']));
$Alasan = mysqli_real_escape_string($koneksi, trim($_POST['a_Alasan']));


if (isset($_POST['CheckDulu_FormKembaliKeProject'])) {
    if ($Alasan != '') {
        $AlasanKata = '[REJECT ] ' . $Alasan;
        //CEK tr_prelim status == d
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

        if ($StatusTrPrelim == 'd') {
            //task
            if ($IdTaskHdInduk != 0) {
                if ($IdTaskHdDetailKalender == $IdTaskHdInduk) {
                    //udate prelim d --> a dan menulis pesan
                    $q2 = mysqli_query($koneksi, "UPDATE
                                                        tr_prelim
                                                    SET
                                                        StatusTrPrelim = 'a',
                                                        TotalRupiahPengajuan = null
                                                    WHERE
                                                        StatusTrPrelim = 'd' AND
                                                        IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                        IdProject = '" . $IdProject . "'
                                                    ");

                    if ($q2) {
                        //menutup task
                        $q3 = mysqli_query($koneksi, "UPDATE
                                                            tr_task_hd
                                                        SET
                                                            StatusTaskHd = 'c',
                                                            DoneBy = '" . $UserId . "',
                                                            DoneDate = now()
                                                        WHERE
                                                            StatusTaskHd = 'a' AND
                                                            IdTaskHd  = '" . $IdTaskHdInduk . "' AND
                                                            NoTransaksi = '" . $IdPrelimTgl . "'
                                                        ");
                        if ($q3) {
                            $q4 = mysqli_query($koneksi, "INSERT INTO
                                                            tr_task_dt
                                                            (IdTaskHd, KetTaskDt)
                                                            VALUES
                                                            ('" . $IdTaskHdInduk . "', '" . $AlasanKata . "')
                                                        ");
                            if ($q4) {
                                ob_start();
                                include "View_AddHarian.php";
                                $html = ob_get_contents();
                                ob_end_clean();

                                $response = array(
                                    'status' => 'sukses',
                                    'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                    Bukti Id No' . $IdPrelim1 . ' dengan penerima ' . $NmPenerima . ' berhasil dikembalikan ke proyek. ',
                                    'html' => $html
                                );
                            } else {
                                $g4 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_task_dt
                                                                WHERE
                                                                    IdTaskHd = '" . $IdTaskHdInduk . "'
                                                            ");

                                $g3 = mysqli_query($koneksi, "UPDATE
                                                                    tr_task_hd
                                                                SET
                                                                    StatusTaskHd = 'a',
                                                                    DoneBy = null,
                                                                    DoneDate = null
                                                                WHERE
                                                                    StatusTaskHd = 'c' AND
                                                                    IdTaskHd  = '" . $IdTaskHdInduk . "' AND
                                                                    NoTransaksi = '" . $IdPrelimTgl . "'
                                                                ");

                                $g2 = mysqli_query($koneksi, "UPDATE
                                                                    tr_prelim
                                                                SET
                                                                    StatusTrPrelim = 'd',
                                                                    AlasanTolak = null
                                                                WHERE
                                                                    StatusTrPrelim = 'a' AND
                                                                    IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                                    IdProject = '" . $IdProject . "'
                                                                ");
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal, Silahkan ulangi kembali1',
                                );
                            }
                        } else {
                            $g3 = mysqli_query($koneksi, "UPDATE
                                                            tr_task_hd
                                                        SET
                                                            StatusTaskHd = 'a',
                                                            DoneBy = null,
                                                            DoneDate = null
                                                        WHERE
                                                            StatusTaskHd = 'c' AND
                                                            IdTaskHd  = '" . $IdTaskHdInduk . "' AND
                                                            NoTransaksi = '" . $IdPrelimTgl . "'
                                                        ");

                            $g2 = mysqli_query($koneksi, "UPDATE
                                                        tr_prelim
                                                    SET
                                                        StatusTrPrelim = 'd',
                                                        AlasanTolak = null
                                                    WHERE
                                                        StatusTrPrelim = 'a' AND
                                                        IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                        IdProject = '" . $IdProject . "'
                                                    ");
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal, Silahkan ulangi kembali2',
                            );
                        }
                    } else {
                        $g2 = mysqli_query($koneksi, "UPDATE
                                                        tr_prelim
                                                    SET
                                                        StatusTrPrelim = 'd',
                                                        AlasanTolak = null
                                                    WHERE
                                                        StatusTrPrelim = 'a' AND
                                                        IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                        IdProject = '" . $IdProject . "'
                                                    ");
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal, Silahkan ulangi kembali3',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Anda sedang membuka task no ' . $IdTaskHdInduk . '. Silakan hanya proses transaksi yang sesuai',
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
                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal karena status tanggal sudah berubah',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Alasan harus diisi',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Silahkan check dulu syarat dan ketentuan',
    );
}


echo json_encode($response);
