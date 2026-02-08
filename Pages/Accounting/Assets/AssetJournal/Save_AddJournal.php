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

date_default_timezone_set('Asia/Jakarta');


//default
$TabWindow = 3;

//contetn
$JournalPeriodeForm = mysqli_real_escape_string($koneksi, trim($_POST['a_JournalPeriodeForm']));
$GtBiayaAll = mysqli_real_escape_string($koneksi, trim($_POST['a_GtBiayaAll']));
$JumlahData = mysqli_real_escape_string($koneksi, trim($_POST['a_JumlahData']));
$GtQtyTotal = mysqli_real_escape_string($koneksi, trim($_POST['a_GtQtyTotal']));


if ($GtBiayaAll > 0) {
    //NOMOR 
    $SetNoDoc = 'AGL';
    $tgl = date('y/m');
    $query = mysqli_query($koneksi, "SELECT MAX(IdTrPenyusutanHd) as maxid FROM  tr_asset_penyusutan_hd WHERE IdTrPenyusutanHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
    $result = mysqli_fetch_array($query);
    $maxid = $result['maxid'];
    $no_urut = substr($maxid, -4);
    if ($no_urut == "") {
        $new_urut = 1;
    } else {
        $new_urut = $no_urut + 1;
    }
    $IdTrPenyusutanHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);


    $BerhasilQ1 = 0;
    for ($i = 1; $i <= $JumlahData; $i++) {
        $IdAssetKat = mysqli_real_escape_string($koneksi, trim($_POST['a_IdAssetKat' . $i]));
        $GtNilaiPenyusutan = mysqli_real_escape_string($koneksi, trim($_POST['a_GtNilaiPenyusutan' . $i]));
        $ImpactItems = mysqli_real_escape_string($koneksi, trim($_POST['a_ImpactItems' . $i]));



        //insert tr_asset_penyusutan_dt
        $q1 = mysqli_query($koneksi, "INSERT
                                            tr_asset_penyusutan_dt
                                            (IdTrPenyusutanHd, IdAssetKat, NilaiPenyusutan, ImpactItems)
                                            VALUES
                                            ('$IdTrPenyusutanHd', '$IdAssetKat', '$GtNilaiPenyusutan', '$ImpactItems')
                                    ");
        if ($q1 == true) {
            $BerhasilQ1++;
        }
    }

    if ($JumlahData == $BerhasilQ1) {
        //INSERT tr_asset_penyusutan_hd == A
        $q2 = mysqli_query($koneksi, "INSERT INTO
                                            tr_asset_penyusutan_hd
                                            (IdTrPenyusutanHd, Periode, AllTotal, QtyTotal, LastUpdateBy, LastUpdateDate, StatusTrHd)
                                            VALUES
                                            ('$IdTrPenyusutanHd', '$JournalPeriodeForm', '$GtBiayaAll', '$GtQtyTotal', '$UserId', now(), 'a')
                                    ");

        if ($q2 == true) {
            ob_start();
            include "../view_Assets.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            ' . $IdTrPenyusutanHd . ' berhasil disimpan',
                'html' => $html
            );
        } else {
            $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_asset_penyusutan_dt
                                                WHERE
                                                    IdTrPenyusutanHd = '$IdTrPenyusutanHd'
                                                ");
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
            );
        }
    } else {
        //trabnsaksi gagal, silahkan ulangi kembali
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Total penyusutan tidak boleh sama dengan NOL !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Total penyusutan tidak boleh sama dengan NOL !',
    );
}

echo json_encode($response);
