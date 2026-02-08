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

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefaultView']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRapDefault']));
$TabWindow = 4;

//mcontent
$IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSupplier']));
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPoHd']));

if ($IdSupplier != 'null' and $IdPoHd != 'null') {
    //cek apa po sudah pernah dreturt
    $q2 = mysqli_query($koneksi, "SELECT
                                    IdPoReturHd 
                                FROM
                                    tr_po_retur_hd
                                WHERE
                                    IdPoHd = '" . $IdPoHd . "'
                                ");
    $CekQ2 = mysqli_num_rows($q2);

    if ($CekQ2 <= 0) {
        //create retur doc
        $SetNoDoc = 'MPR';
        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdPoReturHd) as maxid FROM  tr_po_retur_hd WHERE IdPoReturHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdPoReturHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

        $q1 = mysqli_query($koneksi, "INSERT INTO
                                        tr_po_retur_hd
                                        (IdPoReturHd, TglPoReturHd, IdPoHd, LastUpdateBy, LastUpdateDate, StatusPoReturHd)
                                        VALUES
                                        ('" . $IdPoReturHd . "','" . date('Y-m-d') . "', '" . $IdPoHd . "', '" . $UserId . "', now(), 'a')
                                ");

        if ($q1) {
            $LanjutQ1 = 'Oke';
        } else {
            $LanjutQ1 = 'NotOke';
        }

        if ($LanjutQ1 == 'Oke') {
            $Linkenk = ('detail_1=' . $IdProject . '&detail_2=2' . '&detail_3=' . $IdPoHd);
            ob_start();
            include "../View_HoPoDet.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                        PO Retur No ' . $IdPoHd . ' berhasil dibuat. <a href="media?page=J202&' . $Linkenk . '" class="text-warning">Klik disini</a> untuk menambahkan detail barang retur atau klik icon pada PO Return list dengan status New',
                'html' => $html
            );
        } else {
            $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                tr_po_retur_hd
                                            WHERE
                                                IdPoReturHd = '" . $IdPoReturHd . "' AND
                                                IdPoHd  = '" . $IdPoHd . "' AND
                                                LastUpdateBy  = '" . $UserId . "' AND
                                                StatusPoReturHd = 'a' AND
                                                TglPoReturHd = '" . date('Y-m-d') . "'
                                            ");
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nomor PO ini sudah pernah diretur sebelumnya',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan',
    );
}

echo json_encode($response);
