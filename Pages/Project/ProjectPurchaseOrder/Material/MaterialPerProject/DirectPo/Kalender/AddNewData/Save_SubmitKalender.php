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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


if (isset($_POST['CheckDulu_FormSubmitKalender'])) {

    //default
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormSubmitKalender']));
    $TglDoc = mysqli_real_escape_string($koneksi, trim($_POST['TglDoc_FormSubmitKalender']));
    $IdPrelimTgl = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimTgl_FormSubmitKalender'])); //IdDpo1
    $NmProject = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProject']));

    //cek dulu apa sudah ada isi 
    $q4 = mysqli_query($koneksi, "SELECT
                                        tr_dpo_3.IdDpo3
                                    FROM
                                        tr_dpo_1,
                                        tr_dpo_2,
                                        tr_dpo_3
                                    WHERE
                                        tr_dpo_1.IdDpo1 = tr_dpo_2.IdDpo1 AND
                                        tr_dpo_2.IdDpo2 = tr_dpo_3.IdDpo2 AND
                                        tr_dpo_3.StatusDpo3 = 'a' AND
                                        tr_dpo_2.StatusDpo2 = 'a'
                                ");
    $ada_q4 = mysqli_num_rows($q4);

    if ($ada_q4 > 0) {
        //==== CEK STATUS tr_dpo_1 == a
        $q1 = mysqli_query($koneksi, "SELECT
                                    StatusDpo1
                                FROM
                                    tr_dpo_1
                                WHERE
                                    IdDpo1 = '" . $IdPrelimTgl . "' AND
                                    IdProject = '" . $IdProject . "'
                                ");
        $data_q1 = mysqli_fetch_assoc($q1);
        $StatusTrPrelim = $data_q1['StatusDpo1'];

        if ($StatusTrPrelim == 'a') {
            //mengambil total dari rupiah submit
            $q2 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_dpo_3.Totalkeluar) AS JumlahKeluar_Kalender
                                    FROM
                                        tr_dpo_1,
                                        tr_dpo_2,
                                        tr_dpo_3
                                    WHERE
                                        tr_dpo_1.IdDpo1 = tr_dpo_2.IdDpo1 AND
                                        tr_dpo_2.IdDpo2  =  tr_dpo_3.IdDpo2 AND
                                        tr_dpo_1.IdProject = '" . $IdProject . "' AND
                                        tr_dpo_1.IdDpo1 = '" . $IdPrelimTgl . "' AND
                                        tr_dpo_1.StatusDpo1 = 'a' AND
                                        tr_dpo_2.StatusDpo2 = 'a'
                                ");

            $data_q2 = mysqli_fetch_assoc($q2);
            $JumlahKeluar_Kalender = $data_q2['JumlahKeluar_Kalender'];

            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                //update tr_dpo_1 a --> b
                $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_dpo_1
                                            SET
                                                StatusDpo1  = 'b',
                                                LastUpdateBy = '" . $UserId . "',
                                                LastUpdateDate = now(),
                                                Total  = '" . $JumlahKeluar_Kalender . "',
                                                SystemNote = null
                                            WHERE
                                                StatusDpo1 = 'a' AND
                                                IdDpo1   = '" . $IdPrelimTgl . "' AND
                                                IdProject = '" . $IdProject . "'
                                            ");
                if ($q3) {
                    mysqli_commit($koneksi);

                    ob_start();
                    include "View_AddHarian.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                    Data tanggal' . datetoindo($TglDoc_FormAdd) . ' berhasil disubmit. Saat ini transaksi sudah ada di PM',
                        'html' => $html
                    );
                } else {
                    mysqli_rollback($koneksi);

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                    );
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi belum dapat disubmit karena masih kosong !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui pernyataan dulu !',
    );
}

echo json_encode($response);
