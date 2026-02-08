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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/DateTigaDigit.php');


//default
$IdTrRekonHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTrRekonHd']));
$TabWindow = 1;

//content
$JumlahNyangkut_GL = mysqli_real_escape_string($koneksi, trim($_POST['a_JumlahNyangkut_GL']));
$JumlahNyangkut_Stat = mysqli_real_escape_string($koneksi, trim($_POST['a_JumlahNyangkut_Stat']));

$SaldoAwal_Final_Kotor = mysqli_real_escape_string($koneksi, trim($_POST['a_SaldoAwal_Final']));
$SaldoAwal_Final_Kotor1 = trim(preg_replace("/[^0-9,]/", "", $SaldoAwal_Final_Kotor), ".,");
$SaldoAwal_Final = trim(preg_replace("/[,]/", ".", $SaldoAwal_Final_Kotor1), ".,");

$SaldoAkhir_Final_Kotor = mysqli_real_escape_string($koneksi, trim($_POST['a_SaldoAkhir_Final']));
$SaldoAkhir_Final_Kotor1 = trim(preg_replace("/[^0-9,]/", "", $SaldoAkhir_Final_Kotor), ".,");
$SaldoAkhir_Final = trim(preg_replace("/[,]/", ".", $SaldoAkhir_Final_Kotor1), ".,");

if ($IdTrRekonHd != '' and $JumlahNyangkut_GL == 0 and $JumlahNyangkut_Stat == 0 and $JumlahNyangkut_GL != '' and $JumlahNyangkut_Stat != '') {
    //cek status tr_rekon_hd b --> c
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusRekonHd
                                    FROM
                                        tr_rekon_hd
                                    WHERE
                                        IdTrRekonHd  = '$IdTrRekonHd'   
                                ");
    $Data_q1 = mysqli_fetch_assoc($q1);
    $StatusRekonHd = $Data_q1['StatusRekonHd'];

    if ($StatusRekonHd == 'b') {

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_rekon_hd
                                        SET
                                            StatusRekonHd = 'c',
                                            NilaiSaldoAwal = '$SaldoAwal_Final',
                                            NilaiSaldoAkhir = '$SaldoAkhir_Final'
                                        WHERE
                                            StatusRekonHd = 'b' AND
                                            IdTrRekonHd  = '$IdTrRekonHd'
                                    ");

            $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_rekon_sa
                                            SET
                                                StatusRekonSa = 'b'
                                            WHERE
                                                StatusRekonSa = 'a' AND
                                                IdTrRekonHd = '$IdTrRekonHd'
                                        ");




            if ($q2 && $q3) {
                mysqli_commit($koneksi);
                ob_start();
                include "AddNewRecon_View.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            Transaksi berhasil di selesaikan.',
                    'html' => $html
                );
            } else {
                mysqli_rollback($koneksi);
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status sudah berubah, Silahkan refresh browser anda',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status sudah berubah, Silahkan refresh browser anda',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Masih ada transasi yang belum match. silahkan cek kebali',
    );
}

echo json_encode($response);
