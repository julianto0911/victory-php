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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

//default
$TabWindow = 1;

$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSupplier']));
$InvNo = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['a_InvNo'])));
$InvDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_InvDate'])));
$InvDueDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_InvDueDate'])));
$PaySchDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_PaySchDate'])));
$IdKategoriBills = mysqli_real_escape_string($koneksi, trim($_POST['a_IdKategoriBills']));

$KetFinInvTag = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['a_KetFinInvTag']))));
$KdCoaDetail = mysqli_real_escape_string($koneksi, trim($_POST['a_KdCoaDetail']));

$IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTrRapHd']));

if ($IdProject != 'null' and $IdSupplier != 'null' and $InvNo != '' and $InvDate != '--' and $InvDueDate != '--' and $PaySchDate != '--'  and $KetFinInvTag != ''   and $IdKategoriBills != 'null' and $IdTrRapHd != 'null') {
    //cek apakah nomor invoice ada yg sama
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_manualbill.IdMvb 
                                    FROM
                                        tr_manualbill 
                                    WHERE
                                        tr_manualbill.InvNo = '$InvNo' AND
                                        tr_manualbill.StatusMvb != 'y'
                                ");
    $AdaInvDouble = mysqli_num_rows($q1);

    if ($AdaInvDouble == 0) {
        //create nomor otomartis
        $SetNoDoc = 'MVB';
        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdMvb) as maxid FROM  tr_manualbill WHERE IdMvb LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdTransaksi = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

        //insert 
        $q2 = mysqli_query($koneksi, "INSERT INTO
                                                tr_manualbill
                                                (IdMvb, InvNo, InvDate, InvDueDate, PaySchDate, StatusMvb, KetMvb, InputBy, InputDate, IdSupplier, IdProject, DivCreate, IdKategoriBills, IdTrRapHd)
                                                VALUES
                                                ('$IdTransaksi', '$InvNo', '$InvDate', '$InvDueDate', '$PaySchDate', 'a', '$KetFinInvTag', '$UserId', now(), '$IdSupplier', '$IdProject', '$MyIdDivision', '$IdKategoriBills', '$IdTrRapHd')
                                        ");

        if ($q2 == true) {
            $a = ('detail_1=1&detail_2=' . $IdTransaksi);
            $response = array(
                'status' => 'sukses',
                'pesan' => $a
            );
        } else {
            $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_manualbill
                                                    WHERE
                                                        IdMvb = '$IdTransaksi' AND
                                                        InvNo = '$InvNo' AND
                                                        StatusMvb = 'a' AND
                                                        IdProject = '$IdProject' 
                                                ");

            $FileHapus = $uploadPath . $fileName;
            unlink($FileHapus);

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali. !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nomor invoice sudah ada di database. !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi semua data yang dibutuhkan !',
    );
}

echo json_encode($response);
