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
$TabWindow = 1;
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefaultView_FormEdit']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));

//content
$KdMsCoaProjectHd_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectHd_FormEdit']));
$TglPasangPoReq_FormEdit = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglPasangPoReq_FormEdit'])));
$IdBarangView_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['IdBarangView_FormEdit']));
$NmBarangView_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['NmBarangView_FormEdit']));

$KetPoReqView_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['KetPoReqView_FormEdit']));
$IdPoReqDtView_FormEdit  = mysqli_real_escape_string($koneksi, trim($_POST['IdPoReqDtView_FormEdit']));

$QtyPoReqView_FormEditKotor = mysqli_real_escape_string($koneksi, trim($_POST['QtyPoReqView_FormEdit']));
$QtyPoReqView_FormEditKotor1 = trim(preg_replace("/[^0-9,]/", "", $QtyPoReqView_FormEditKotor), ".,");
$QtyPoReqView_FormEdit = trim(preg_replace("/[,]/", ".", $QtyPoReqView_FormEditKotor1), ".,"); 

if ($TglPasangPoReq_FormEdit != '--' and $QtyPoReqView_FormEdit > 0 and $QtyPoReqView_FormEdit != '' and $KetPoReqView_FormEdit != '' and $IdPoReqDtView_FormEdit != '') {
    //cek status
    $q1 = mysqli_query($koneksi, "SELECT 
                                        StatusPoReq
                                    FROM
                                        tr_po_request_dt
                                    WHERE
                                        IdPoReqDt = '" . $IdPoReqDtView_FormEdit . "' AND
                                        IdProject = '" . $IdProject . "'
                                    ");

    $data_q1 = mysqli_fetch_array($q1);
    $StatusPoReq = $data_q1['StatusPoReq'];

    if ($StatusPoReq == 'h') {
        //update database
        $q3 = mysqli_query($koneksi, "UPDATE
                                            tr_po_request_dt
                                        SET
                                            TglPasangPoReq = '" . $TglPasangPoReq_FormEdit . "',
                                            QtyPoReq = '" . $QtyPoReqView_FormEdit . "',
                                            KetPoReq = '" . $KetPoReqView_FormEdit . "',
                                            LastUpdateBy = '" . $UserId . "',
                                            LastUpdateDate = now()
                                        WHERE
                                            IdPoReqDt = '" . $IdPoReqDtView_FormEdit . "' AND
                                            IdProject = '" . $IdProject . "' AND 
                                            StatusPoReq = 'h'
                                    ");

        if ($q3) {
            ob_start();
            include "../View_HoPoDet.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            Order MATERIAL # ' . $IdBarangView_FormEdit . ' - ' . $NmBarangView_FormEdit . ' berhasil diedit',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Barang gagal disimpan, Silahkan refresh browser dan ulangi kembali. (09.02)',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Edit data gagal karena status Do sudah berubah',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan',
    );
}

echo json_encode($response);
