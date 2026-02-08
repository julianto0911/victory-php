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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/CompressImage.php');


date_default_timezone_set('Asia/Jakarta');


//default
$IdGlHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdGlHd']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['a_TabWindow']));

//content
$AlasanVoid = mysqli_real_escape_string($koneksi, trim($_POST['a_AlasanVoid']));
$KpiScore = mysqli_real_escape_string($koneksi, trim($_POST['a_KpiScore']));

//cek no gl
$q1 = mysqli_query($koneksi, "SELECT
                                    StatusGlHd
                                FROM
                                    tr_gl_hd
                                WHERE
                                    tr_gl_hd.IdGlHd = '$IdGlHd'
                            ");

$data_q1 = mysqli_fetch_assoc($q1);
$StatusGlHd = $data_q1['StatusGlHd'];

if (isset($_POST['CheckDulu'])) {
    if ($AlasanVoid != '') {
        if ($StatusGlHd == 'c') {

            $q1 = mysqli_query($koneksi, "INSERT INTO
                                                tr_void
                                                    (VoidBy, VoidDate, KetVoid, TypeTransaksi, NoTransaksi, EffectOfDatabase)
                                                    VALUES
                                                    ('$UserId', now(), '$AlasanVoid', 'TGL', '$IdGlHd', '$KpiScore')
                                        ");

            if ($q1 == true) {
                //tr_gl_hd   c --> b
                $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_gl_hd
                                                SET
                                                    StatusGlHd = 'b',
                                                    LastUpdateBy = '$UserId',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    StatusGlHd = 'c' AND
                                                    IdGlHd  = '$IdGlHd' AND
                                                    AutoJurnal = 'n'
                                                ");

                if ($q2 == true) {
                    ob_start();
                    include "../AddNewJournal_view.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                    Void manual journal success. ',
                        'html' => $html
                    );
                } else {
                    $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_void
                                                        WHERE
                                                            VoidBy = '$UserId' AND
                                                            TypeTransaksi = 'TGL' AND
                                                            NoTransaksi = '$IdGlHd' AND
                                                            EffectOfDatabase = '$KpiScore'
                                                        ");
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Void gagal silahkan ulangi kembali (q2)',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Void gagal silahkan ulangi kembali (Qq1)',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Void gagal karena status journal sudah berubah',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi alasan void dulu !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui pernyataan dulu',
    );
}

echo json_encode($response);
