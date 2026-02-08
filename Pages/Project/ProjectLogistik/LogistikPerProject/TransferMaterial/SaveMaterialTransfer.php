<?php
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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectAsal_FormAddTransfer']));  //project asal barang
$NmProject  = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectAsal_FormAddTransfer']));
$IdTaskHd = 0;
$TabWindow = 4;

//kontent
$IdProjectTujuan_FormAddTransfer = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectTujuan_FormAddTransfer']));
$KetMac_FormAddTransfer = mysqli_real_escape_string($koneksi, trim($_POST['KetMac_FormAddTransfer']));
$TglMacHd_FormAddTransfer = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglMacHd_FormAddTransfer'])));

if ($IdProject != '' and $IdProjectTujuan_FormAddTransfer != 'null'  and $KetMac_FormAddTransfer != '' and  $KetMac_FormAddTransfer != '--') {
    if ($IdProject != $IdProjectTujuan_FormAddTransfer) {
        //new auto number
        $SetNoDoc = 'MAC';

        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdMacHd) as maxid FROM  tr_mac_hd WHERE IdMacHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdMacHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

        //Insert data
        $q1 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_mac_hd
                                                    (IdMacHd, TglMacHd, IdProjectAsal, IdProjectTujuan, StatusMacHd, Asal_LastUpdateBy, Asal_LastUpdateDate, KetMac)
                                                    VALUES
                                                    ('" . $IdMacHd . "', '" . $TglMacHd_FormAddTransfer . "', '" . $IdProject . "', '" . $IdProjectTujuan_FormAddTransfer . "', 'a', '" . $UserId . "', now(), '" . $KetMac_FormAddTransfer . "')
                                            ");
        if ($q1) {
            ob_start();
            include "../View_Logistik.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            Document permintaan barang no ' . $IdMacHd . ' berhasil diajukan.',
                'html' => $html
            );
        } else {
            $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_mac_hd
                                                        WHERE
                                                            IdMacHd = '" . $IdMacHd . "', 
                                                            TglMacHd = '" . $IdMacHd . "',
                                                            IdProjectAsal = '" . $IdMacHd . "',
                                                            IdProjectTujuan = '" . $IdMacHd . "',
                                                            StatusMacHd = '" . $IdMacHd . "',
                                                            Asal_LastUpdateBy = '" . $IdMacHd . "'
                                                    ");

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Anda tidak dapat transfer material ke sesama project !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}

echo json_encode($response);
