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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$IdPrelim1 = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelim1']));
$TglDoc  = mysqli_real_escape_string($koneksi, trim($_POST['a_TglDoc']));
$IdPrelimTgl = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelimTgl']));

//content
$NmPenerima = mysqli_real_escape_string($koneksi, trim($_POST['a_NmPenerima']));
$Alasan = mysqli_real_escape_string($koneksi, trim($_POST['a_Alasan']));



if (isset($_POST['CheckDulu_FormKembalikan'])) {
    if ($Alasan != '') {
        //CEK tr_prelim status == d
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

        if ($StatusTrPrelim == 'c') {
            //cek status tr_prelim_1 == a
            $q00 = mysqli_query($koneksi, "SELECT
                                                StatusDpo2
                                            FROM
                                                tr_dpo_2
                                            WHERE
                                                IdProject = '" . $IdProject . "' AND
                                                IdDpo2  = '" . $IdPrelim1 . "'
                                        ");
            $data_q00 = mysqli_fetch_assoc($q00);
            $StatusPrelim1 = $data_q00['StatusDpo2'];

            if ($StatusPrelim1 == 'a') {
                //task
                //menutup tr_dpo_2 a -->x
                $q4 = mysqli_query($koneksi, "UPDATE
                                                        tr_dpo_2
                                                    SET
                                                        StatusDpo2 = 'x',
                                                        AlasanDikembalikan = '" . $Alasan . "',
                                                        ResponBy = '" . $UserId . "',
                                                        ResponDate = now()
                                                    WHERE
                                                        StatusDpo2 = 'a' AND
                                                        IdDpo2 = '" . $IdPrelim1 . "' AND
                                                        IdProject  = '" . $IdProject . "' 
                                                    ");
                if ($q4) {
                    ob_start();
                    include "View_AddHarian.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $IdPrelim1_z = $IdPrelim1;
                    $NmPenerima_z = $NmPenerima;

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                    Bukti Id No : ' . $IdPrelim1_z . ' dengan penerima ' . $NmPenerima_z . ' berhasil dikembalikan ke proyek. ',
                        'html' => $html
                    );
                } else {
                    $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                                    tr_dpo_2
                                                                SET
                                                                    StatusDpo2 = 'a',
                                                                    AlasanDikembalikan = null,
                                                                    ResponBy = null,
                                                                    ResponDate = null
                                                                WHERE
                                                                    StatusDpo2 = 'x' AND
                                                                    IdDpo2 = '" . $IdPrelim1 . "' AND
                                                                    IdProject  = '" . $IdProject . "' 
                                                                ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal, Silahkan ulangi kembali',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal karena status bukti sudah berubah',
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
