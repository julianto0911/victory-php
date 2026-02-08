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
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefaultForm_1']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));
$TabWindow = 1;

//conternt
$KdMsCoaProjectHd = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectHd']));
$TglPasang = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglPasang'])));
$IdMsMerek = mysqli_real_escape_string($koneksi, trim($_POST['IdMsMerek']));
$IdBarang = mysqli_real_escape_string($koneksi, trim($_POST['IdBarang']));
$IdMsItemSat = mysqli_real_escape_string($koneksi, trim($_POST['IdMsItemSat']));

$KetReq = mysqli_real_escape_string($koneksi, trim($_POST['KetReq']));

$QtyReqKotor = mysqli_real_escape_string($koneksi, trim($_POST['QtyReq']));
$QtyReqKotor1 = trim(preg_replace("/[^0-9,]/", "", $QtyReqKotor), ".,");
$QtyReq = trim(preg_replace("/[,]/", ".", $QtyReqKotor1), ".,"); //harga koma



if ($KdMsCoaProjectHd != 'null' and $TglPasang != '' and $TglPasang != '0000-00-00'  and $TglPasang != '--' and $IdMsMerek != 'null' and $IdBarang != 'null' and $IdMsItemSat != '' and $QtyReq != ''  and $KetReq != '') {
    //cek apakah order yang sama 

    $q1 = mysqli_query($koneksi, "SELECT   
                                        tr_po_request_dt.IdPoReqDt
                                    FROM
                                        tr_po_request_dt
                                    WHERE
                                        tr_po_request_dt.IdBarang = '" . $IdBarang . "' AND
                                        tr_po_request_dt.IdProject = '" . $IdProject . "' AND
                                        tr_po_request_dt.StatusPoReq in ('h','a') 
                                    ");
    //hanya yang sudah di batalkan dan dimatching invoice yang boleh order lagi dan barng yang sudah dipiih di po bisa diorder lg



    $ada_q1 = mysqli_num_rows($q1);

    if ($ada_q1 <= 0) {
        //insert database
        $q3 = mysqli_query($koneksi, "INSERT INTO
                                                   tr_po_request_dt
                                                   (TglPoReq, KdMsCoaProjectHd, TglPasangPoReq, IdBarang, QtyPoReq, IdProject, KetPoReq, StatusPoReq, LastUpdateBy, LastUpdateDate) 
                                                   VALUES
                                                   ('" . date('Y-m-d') . "','" . $KdMsCoaProjectHd . "','" . $TglPasang . "','" . $IdBarang . "','" . $QtyReq . "','" . $IdProject . "','" . $KetReq . "','h','" . $UserId . "', now()) 
                                            ");

        if ($q3) {
            ob_start();
            include "../View_HoPoDet.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                    Order MATERIAL # ' . $IdBarang . ' sebanyak ' . number_format($QtyReq) . ' berhasil. Saat ini pesanan anda sedang menunggu approval',
                'html' => $html
            );
        } else {
            $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                           tr_po_request_dt
                                                        WHERE
                                                             TglPoReq = '" . date('Y-m-d') . "' AND
                                                             KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "' AND
                                                             TglPasangPoReq = '" . $TglPasang . "' AND
                                                             IdBarang = '" . $IdBarang . "' AND
                                                             QtyPoReq = '" . $QtyReq . "' AND
                                                             KetPoReq = '" . $KetReq . "' AND
                                                             StatusPoReq = 'h' AND
                                                             LastUpdateBy = '" . $UserId . "'
                                                    ");

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Barang gagal disimpan, Silahkan ulangi kembali. ()',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Masih ada DO aktif untuk barang ini.',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan',
    );
}

echo json_encode($response);
