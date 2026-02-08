<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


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

include('../../../Connection/DbaConnection.php');
include('../../../Library/inc.session.php');
include('../../../Function/DateToIndo.php');
include('../../../Function/TglMysql_Vuk.php');
include('../../../Function/Enkripsi/function.php');
include('../../../Function/DatePendek.php');

$MixBankFilter = mysqli_real_escape_string($koneksi, trim($_POST['a_MixBankFilter']));
$Periode = mysqli_real_escape_string($koneksi, trim($_POST['a_Periode']));

//echo 'MixBankFilter = ' . $MixBankFilter . '<br>';
//echo 'Periode = ' . $Periode . '<br>';


if ($MixBankFilter != 'null' and $Periode != '') {
    //====> PECAH VARIABLE
    $PecahBank = explode(",", $MixBankFilter);
    $IdMsBank = $PecahBank[0];
    $KetBank = $PecahBank[1];
    $NoRekening = $PecahBank[2];
    $KdCoaDetail = $PecahBank[3];


    $PecahPeriode = explode("-", $Periode);
    $TglAkhirFilter = $PecahPeriode[1] . '-' . $PecahPeriode[0];

    $TglAkhir = date('Y-m-t', strtotime("$TglAkhirFilter-01"));

    $q1 = mysqli_query($koneksi, "SELECT
                                        IdTrRekonHd
                                    FROM
                                        tr_rekon_hd
                                    WHERE
                                        IdMsBank = '$IdMsBank' AND
                                        Periode = '$Periode'
                                ");

    $ada_q1 = mysqli_num_rows($q1);

    if ($ada_q1 == 0) {
        //====> CREATE NUMBER
        $SetNoDoc = 'RCN';
        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdTrRekonHd) as maxid FROM  tr_rekon_hd WHERE IdTrRekonHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdTrRekonHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

        //echo 'IdTrRekonHd = ' . $IdTrRekonHd . '<br>';

        //====> tr_rekon_hd status a
        $q2 = mysqli_query($koneksi, "INSERT INTO
                                            tr_rekon_hd
                                            (IdTrRekonHd, Periode, IdMsBank, StatusRekonHd, InputBy, InputDate)
                                            VALUES
                                            ('$IdTrRekonHd', '$Periode', '$IdMsBank', 'a', '$UserId', now())
                                    ");

        if ($q2 == true) {
            $a = ('detail_1=' . $IdTrRekonHd);
            $response = array(
                'status' => 'sukses',
                'pesan' => $a
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Bank dan periode yang dipilih sudah ada didaftar proses transaksi !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}


echo json_encode($response);
