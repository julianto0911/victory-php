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
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectKomparasi_FormDelKom']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));
$TabWindow = 2;

//contetn
$IdKomparasiView_FormDelKom = mysqli_real_escape_string($koneksi, trim($_POST['IdKomparasiView_FormDelKom']));
$IdBarang_FormDelKom = mysqli_real_escape_string($koneksi, trim($_POST['IdBarang_FormDelKom']));
$NmsupplierKom_FormDelKom = mysqli_real_escape_string($koneksi, trim($_POST['NmsupplierKom_FormDelKom']));
$IdPoReqDtKomp_FormKomparasi = mysqli_real_escape_string($koneksi, trim($_POST['IdPoReqDtKomp_FormKomparasi']));

//scek status tr_po_request_dt == b
$q4 = mysqli_query($koneksi, "SELECT
                                    StatusPoReq
                                FROM
                                    tr_po_request_dt
                                WHERE
                                    IdPoReqDt = '" . $IdPoReqDtKomp_FormKomparasi . "' AND
                                    IdProject = '" . $IdProject . "'
                            ");

$data_q4 = mysqli_fetch_assoc($q4);
$StatusPoReq = $data_q4['StatusPoReq'];

if ($StatusPoReq == 'b') {
    $q1 = mysqli_query($koneksi, "DELETE FROM
                                        tr_po_komparasi
                                    WHERE
                                        IdKomparasi = '" . $IdKomparasiView_FormDelKom . "'
                                ");
    if ($q1) {
        ob_start();
        include "../View_HoPoDet.php";
        $html = ob_get_contents();
        ob_end_clean();

        $response = array(
            'status' => 'sukses',
            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                        Komparasi harga untuk barang ' . $IdBarang_FormKomparasi . ' berhasil dibuat ',
            'html' => $html
        );
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal. silahkan ulangi kembali',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Komparasi gagal dihapus karena status barang sudah berubah.',
    );
}

echo json_encode($response);
