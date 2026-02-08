<?php
ini_set('session.cookie_lifetime', 0);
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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormReqTopUp']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdInduk_FormReqTopUp']));

//content
$JumlahRequest_FormReqTopUpKotor = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['JumlahRequest_FormReqTopUp'])));
$JumlahRequest_FormReqTopUp = preg_replace('/\D/', '', $JumlahRequest_FormReqTopUpKotor);

$KetPermintaan_FormReqTopUp  = mysqli_real_escape_string($koneksi, trim($_POST['KetPermintaan_FormReqTopUp']));

if ($JumlahRequest_FormReqTopUp > 0 and $KetPermintaan_FormReqTopUp != '') {
    //==== cek apa masih ada topupu yang status != e
    $q2 = mysqli_query($koneksi, "SELECT
                                        IdPrelimReqHd         
                                    FROM
                                        tr_prelim_request_hd
                                    WHERE
                                        StatusPrelimReqHd not in ('e','w','b') AND
                                        IdProject = '" . $IdProject . "' AND
                                        Tipe = 1
                                ");
    $ada_q2 = mysqli_num_rows($q2);

    if ($ada_q2 == 0) {
        //===== AutoNo Document
        $SetNoDoc = 'PPO';
        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdPrelimReqHd) as maxid FROM  tr_prelim_request_hd WHERE IdPrelimReqHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdPrelimReqHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

        //===== insert tr_prelim_request_hd
        $q1 = mysqli_query($koneksi, "INSERT INTO
                                        tr_prelim_request_hd
                                        (IdPrelimReqHd, TglReim, TotalReim, IdProject, KdMsCoaProjectHd, StatusPrelimReqHd, PengajuanBy, PengajuanDate,  Keterangan, Tipe)
                                        VALUES
                                        ('" . $IdPrelimReqHd . "', '" . date('Y-m-d') . "', '" . $JumlahRequest_FormReqTopUp . "', '" . $IdProject . "', 1, 'a', '" . $UserId . "', now(), '" . $KetPermintaan_FormReqTopUp . "', 1)
                                ");
        if ($q1) {
            ob_start();
            include "../View_Prelim.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                        Request topup berhasil dibuat. Silahkan submit data untuk mengirimkan task kepada PM',
                'html' => $html
            );
        } else {
            $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                tr_prelim_request_hd
                                            WHERE
                                                IdPrelimReqHd = '" . $IdPrelimReqHd . "' AND
                                                TglReim = '" . date('Y-m-d') . "' AND
                                                TotalReim = '" . $JumlahRequest_FormReqTopUp . "' AND
                                                IdProject = '" . $IdProject . "' AND
                                                KdMsCoaProjectHd = 1 AND
                                                StatusPrelimReqHd = 'a' AND
                                                PengajuanBy = '" . $UserId . "' AND
                                                Keterangan = '" . $KetPermintaan_FormReqTopUp . "' AND
                                                Tipe = '1'
                                            ");

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Anda tidak dapat membuat request topup baru karena Masih ada transaksi topup yang belum selesai !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}

echo json_encode($response);
