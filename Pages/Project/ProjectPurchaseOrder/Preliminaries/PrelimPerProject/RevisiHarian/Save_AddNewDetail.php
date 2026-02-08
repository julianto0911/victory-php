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
$IdProjectAccess = $_SESSION['IdProjectAccess'];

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
include('../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


//defaulat
$IdPrelim1_Rev = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelim1Lama'])); //lama
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$IdTaskHdInduk = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHdInduk']));

//content
$IdMsPrelim = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMsPrelim']));
$IdPrelim1Pgt = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelim1Pgt']));

$NilaiDpp_Kotor = mysqli_real_escape_string($koneksi, trim($_POST['a_NilaiDpp']));
$NilaiDpp = preg_replace('/\D/', '', $NilaiDpp_Kotor);

//PPN
$IdPpn_cek = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPpn']));
$PecahPpn = explode(",", $IdPpn_cek);
$IdPpn = $PecahPpn[0];
$PersenPpn = $PecahPpn[1];

//pph
$IdPph_cek = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPph']));
$PecahPph = explode(",", $IdPph_cek);
$IdPph = $PecahPph[0];
$PersenPph = $PecahPph[1];


$JumlahPpn =  ($NilaiDpp * $PersenPpn) / 100;
$JumlahPph = 0 - (($NilaiDpp * $PersenPph) / 100);
$JumlahBayar = $NilaiDpp + $JumlahPpn + $JumlahPph;


//mengabil kode kas kecil proyek ini
$q3 = mysqli_query($koneksi, "SELECT
                                    IdMsKas,
                                    NmMsKas
                                FROM
                                    ms_kas
                                WHERE
                                    IdProject = '" . $IdProject . "' AND
                                    StatusMsKas = 'y'
                                ");
$data_q3 = mysqli_fetch_assoc($q3);
$IdMsKas = $data_q3['IdMsKas'];
$NmMsKas = $data_q3['NmMsKas'];

$KetPrelimReq = mysqli_real_escape_string($koneksi, trim($_POST['a_KetPrelimReq']));


if ($IdProject != '' and $IdPrelim1_Rev != '' and $NilaiDpp > 0 and $IdPph != '' and $IdPpn != '' and $IdMsPrelim != 'null'  and $IdPrelim1Pgt != '') {
    //===CEK STATUS tr_prelim_1 
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusPrelim1
                                    FROM
                                        tr_prelim_1
                                    WHERE
                                        IdPrelim1 = '" . $IdPrelim1Pgt . "' AND
                                        IdPrelim1_Induk = '" . $IdPrelim1_Rev . "' AND
                                        IdProject = '" . $IdProject . "' 
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusPrelim1 = $data_q1['StatusPrelim1'];

    if ($StatusPrelim1 == 'n') {
        //insert tr_prelim_request_dt == n
        $q2 = mysqli_query($koneksi, "INSERT INTO
                                            tr_prelim_request_dt
                                            (IdPrelim1, IdProject, IdMsPrelim, KdMsCoaProjectHd, JumlahKeluar, SumberDana, IdSumberDanaDetail, KetPrelimReq, StatusPrelimReq, LastUpdateBy, LastUpdateDate, NilaiDpp, IdPpn, IdPph, NilaiPpn, NilaiPph)
                                            VALUES
                                            ('" . $IdPrelim1Pgt . "', '" . $IdProject . "', '" . $IdMsPrelim . "', 1, '" . $JumlahBayar . "', 'kas', '" . $IdMsKas . "', '" . $KetPrelimReq . "', 'n', '" . $UserId . "', now(), '" . $NilaiDpp . "', '" . $IdPpn . "', '" . $IdPph . "', '" . $JumlahPpn . "', '" . $JumlahPph . "')
                                    ");
        if ($q2) {
            ob_start();
            include "View_Revision.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            ' . $IdMsPrelim . ' berhasil disimpan',
                'html' => $html
            );
        } else {
            //gagal q2
            $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_prelim_request_dt
                                                WHERE
                                                    IdPrelim1 = '" . $IdPrelim1Pgt . "' AND
                                                    IdProject = '" . $IdProject . "' AND
                                                    IdMsPrelim = '" . $IdMsPrelim . "' AND
                                                    KdMsCoaProjectHd = 1 AND
                                                    JumlahKeluar = '" . $JumlahBayar . "' AND
                                                    SumberDana = 'kas' AND
                                                    IdSumberDanaDetail = '" . $IdMsKas . "' AND
                                                    KetPrelimReq = '" . $KetPrelimReq . "' AND
                                                    StatusPrelimReq = 'n' AND
                                                    LastUpdateBy = '" . $UserId . "' AND
                                                    NilaiDpp = '" . $NilaiDpp . "' AND
                                                    IdPpn = '" . $IdPpn . "' AND
                                                    IdPph = '" . $IdPph . "' AND
                                                    NilaiPpn = '" . $JumlahPpn . "' AND
                                                    NilaiPph = '" . $JumlahPph . "' 
                                                ");
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal disimpan, Silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status bukti sudah berubah, Silahkan refresh browser anda !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}

echo json_encode($response);
