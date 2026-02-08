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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

//dedfault
$FromCustomer = mysqli_real_escape_string($koneksi, trim($_POST['FromCustomer']));
$FromOther = mysqli_real_escape_string($koneksi, trim($_POST['FromOther']));
$FromVendor = mysqli_real_escape_string($koneksi, trim($_POST['FromVendor']));

if ($FromCustomer == 'true' and $FromOther == '' and $FromVendor == '') {
    $TipeTransHd = 'C';
} else if ($FromCustomer == '' and $FromOther == 'true' and $FromVendor == '') {
    $TipeTransHd = 'O';
} else if ($FromCustomer == '' and $FromOther == '' and $FromVendor == 'true') {
    $TipeTransHd = 'V';
}

if ($TipeTransHd == 'O' or $TipeTransHd == 'C' or $TipeTransHd == 'V') {
    //cek dulu apa masih ada penerimaan yang terbuka
    $q2 = mysqli_query($koneksi, "SELECT
                                        IdNcbHd AS IdNcbHd_Cek
                                    FROM
                                        tr_ncb_hd
                                    WHERE
                                        StatusNcbHd = 'a' AND
                                        InputBy = '" . $UserId . "' AND
                                        KeluarMasuk = 'M'
                                    ");
    $DataOpen = mysqli_num_rows($q2);

    if ($DataOpen > 0) {
        //masih ada data yuang beluim di sibmut
        $data_q2 = mysqli_fetch_assoc($q2);
        $IdNcbHd = $data_q2['IdNcbHd_Cek'];

        $q1 = mysqli_query($koneksi, "UPDATE
                                            tr_ncb_hd
                                        set
                                            InputDate = now(),
                                            TglNcbHd = '" . date('Y-m-d') . "',
                                            TipeTransHd = '$TipeTransHd',
                                            KeluarMasuk = 'M'
                                        WHERE
                                            IdNcbHd = '$IdNcbHd'
                                    ");

        $q2 = mysqli_query($koneksi, "DELETE FROM
                                            tr_ncb_dt
                                        WHERE
                                            IdNcbHd = '$IdNcbHd' and
                                            TipeTrans != '$TipeTransHd' 
                                        ");

        $a = ('detail_1=1&detail_2=M&detail_3=' . $IdNcbHd . '&detail_4=' . $TipeTransHd);
        $response = array(
            'status' => 'sukses',
            'pesan' => $a
        );
    } else {
        //membuat auto number tr_ncb_hd
        $SetNoDoc = 'NCB';
        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdNcbHd) as maxid FROM  tr_ncb_hd WHERE IdNcbHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdNcbHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);


        $q1 = mysqli_query($koneksi, "INSERT INTO 
                                        tr_ncb_hd
                                        (IdNcbHd, TglNcbHd, KeluarMasuk, TotalNcbHd,  StatusNcbHd, InputBy, InputDate, TipeTransHd)
                                        VALUES
                                        ('$IdNcbHd', '" . date('Y-m-d') . "', 'M', '0', 'a', '$UserId', now(), '$TipeTransHd')
                                    ");

        if ($q1) {
            $a = ('detail_1=1&detail_2=M&detail_3=' . $IdNcbHd . '&detail_4=' . $TipeTransHd);
            $response = array(
                'status' => 'sukses',
                'pesan' => $a
            );
        }
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan Pilih 1 option !',
    );
}



echo json_encode($response);
