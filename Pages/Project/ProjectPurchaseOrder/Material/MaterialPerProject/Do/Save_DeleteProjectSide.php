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
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefaultView_FormDel']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));
$TabWindow = 1;

//default
$KdMsCoaProjectHd_FormDel = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectHd_FormDel']));
$TglPasangPoReq_FormDel = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglPasangPoReq_FormDel'])));
$IdBarangView_FormDel = mysqli_real_escape_string($koneksi, trim($_POST['IdBarangView_FormDel']));
$NmBarangView_FormDel = mysqli_real_escape_string($koneksi, trim($_POST['NmBarangView_FormDel']));
$QtyPoReqView_FormDel_kotor = mysqli_real_escape_string($koneksi, trim($_POST['QtyPoReqView_FormDel']));
$QtyPoReqView_FormDel = preg_replace('/\D/', '', $QtyPoReqView_FormDel_kotor);
$KetPoReqView_FormDel = mysqli_real_escape_string($koneksi, trim($_POST['KetPoReqView_FormDel']));
$IdPoReqDtView_FormDel  = mysqli_real_escape_string($koneksi, trim($_POST['IdPoReqDtView_FormDel']));

if ($IdProject != '' and $IdPoReqDtView_FormDel != '') {
    //cek status order
    $q1 = mysqli_query($koneksi, "SELECT 
                                        StatusPoReq
                                    FROM
                                        tr_po_request_dt
                                    WHERE
                                        IdPoReqDt = '" . $IdPoReqDtView_FormDel . "' AND
                                        IdProject = '" . $IdProject . "'
                                    ");

    $data_q1 = mysqli_fetch_array($q1);
    $StatusPoReq = $data_q1['StatusPoReq'];

    if ($StatusPoReq == 'h') {
        //menghapus
        $q2 = mysqli_query($koneksi, "DELETE FROM 
                                            tr_po_request_dt
                                        WHERE
                                            IdPoReqDt = '" . $IdPoReqDtView_FormDel . "' AND
                                            StatusPoReq = 'h' AND
                                            IdProject = '" . $IdProject . "'
                                    ");
        if ($q2) {
            ob_start();
            include "../View_HoPoDet.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            Order MATERIAL # ' . $IdBarangView_FormDel . ' - ' . $NmBarangView_FormDel . ' berhasil dihapus.',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan refresh browser dan ulangi kembali ()',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i>Delete gagal. Status Barang ini sudah berubah.',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan',
    );
}

echo json_encode($response);
