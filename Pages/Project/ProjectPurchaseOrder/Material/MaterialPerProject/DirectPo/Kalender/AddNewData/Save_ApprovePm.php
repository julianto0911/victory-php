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
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProject']));


//cek status tr_prelim == b
$q1 = mysqli_query($koneksi, "SELECT
                                            StatusDpo1
                                        FROM
                                            tr_dpo_1
                                        WHERE
                                            IdDpo1  = '" . $IdPrelimTgl . "' AND
                                            IdProject = '" . $IdProject . "'
                                    ");

$data_q1 = mysqli_fetch_assoc($q1);
$StatusTrPrelim = $data_q1['StatusDpo1'];

if ($StatusTrPrelim == 'b') {
    //tr_prelim b --> c
    $q4 = mysqli_query($koneksi, "UPDATE
                                                    tr_dpo_1
                                                SET
                                                    StatusDpo1 = 'c',
                                                    PostBy = '" . $UserId . "',
                                                    PostDate = now()
                                                    WHERE
                                                    StatusDpo1 = 'b' AND
                                                    IdDpo1  = '" . $IdPrelimTgl . "' AND
                                                    IdProject = '" . $IdProject . "'
                                                ");

    if ($q4) {
        ob_start();
        include "View_AddHarian.php";
        $html = ob_get_contents();
        ob_end_clean();

        $response = array(
            'status' => 'sukses',
            'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                        Pembelian langsung tanggal ' . DateToIndo($TglDoc) . ' berhasil diapprove.',
            'html' => $html
        );
    } else {
        //gagal_q4
        $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                            tr_dpo_1
                                                        SET
                                                            StatusDpo1 = 'b',
                                                            PostBy = null,
                                                            PostDate = null
                                                            WHERE
                                                            StatusDpo1 = 'c' AND
                                                            IdDpo1  = '" . $IdPrelimTgl . "' AND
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
        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> reject gagal karena status sudah berubah, Silahkan refresh browser anda',
    );
}


echo json_encode($response);
