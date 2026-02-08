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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


$NmAsset_AddAsset = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['NmAsset_AddAsset']))));

$IdAssetGroup_AddAsset = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetGroup_AddAsset']));
$IdAssetKat_AddAsset  = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetKat_AddAsset']));

$TanggalPerolehan_AddAsset = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TanggalPerolehan_AddAsset'])));

$HargaPerolehan_AddAsset_kotor = mysqli_real_escape_string($koneksi, trim($_POST['HargaPerolehan_AddAsset']));
$HargaPerolehan_AddAsset_kotor1 = trim(preg_replace("/[^0-9,]/", "", $HargaPerolehan_AddAsset_kotor), ".,");
$HargaPerolehan_AddAsset = trim(preg_replace("/[,]/", ".", $HargaPerolehan_AddAsset_kotor1), ".,"); //harga koma


$Qty_AddAsset_kotor = mysqli_real_escape_string($koneksi, trim($_POST['Qty_AddAsset']));
$Qty_AddAsset_kotor1 = trim(preg_replace("/[^0-9,]/", "", $Qty_AddAsset_kotor), ".,");
$Qty_AddAsset = trim(preg_replace("/[,]/", ".", $Qty_AddAsset_kotor1), ".,"); //harga koma


$IdMsItemSat_AddAsset = mysqli_real_escape_string($koneksi, trim($_POST['IdMsItemSat_AddAsset']));
$IdProject_AddAsset = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_AddAsset']));
$IdProjectLocation = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectLocation']));

if ($NmAsset_AddAsset != '' and $IdAssetGroup_AddAsset != 'null' and $IdAssetKat_AddAsset != 'null' and $TanggalPerolehan_AddAsset != '--' and $HargaPerolehan_AddAsset != '' and $Qty_AddAsset != '' and $IdMsItemSat_AddAsset != 'null' and $IdProject_AddAsset != 'null') {
    //membuat IdAssetProject dari autonumbner table tr_asset_project
    $query = mysqli_query($koneksi, "SELECT MAX(IdAssetProject) as maxid FROM  tr_asset_project WHERE IdAssetProject LIKE '$IdAssetGroup_AddAsset-%'");
    $result = mysqli_fetch_array($query);
    $maxid = $result['maxid'];
    $no_urut = substr($maxid, -8);
    if ($no_urut == "") {
        $new_urut = 1;
    } else {
        $new_urut = $no_urut + 1;
    }
    $IdAssetProject = $IdAssetGroup_AddAsset . "-" . sprintf("%08s", $new_urut);

    //cek dulu apa ada IdAssetProject pada tr_asset_project
    $q1 = mysqli_query($koneksi, "SELECT
                                            IdTrAsset
                                        FROM
                                            tr_asset_project
                                        WHERE
                                            IdAssetProject = '" . $IdAssetProject . "'
                                        ");
    $ada_q1 = mysqli_num_rows($q1);

    if ($ada_q1 == 0) {
        //insert tr_asset_project
        $q2 = mysqli_query($koneksi, "INSERT INTO
                                                tr_asset_project
                                                (IdAssetProject, NmAsset, TanggalPerolehan, IdMsItemSat, Qty, HargaPerolehan, NoReferesiPerolehan, IdProject, Klasifikasi, IdAssetGroup, IdAssetKat, StatusAssetProject, LastUpdateBy, LastUpdateDate, IdProjectLocation)
                                                VALUES
                                                ('" . $IdAssetProject . "','" . $NmAsset_AddAsset . "','" . $TanggalPerolehan_AddAsset . "','" . $IdMsItemSat_AddAsset . "','" . $Qty_AddAsset . "','" . $HargaPerolehan_AddAsset . "','Manual','" . $IdProject_AddAsset . "','only','" . $IdAssetGroup_AddAsset . "','" . $IdAssetKat_AddAsset . "','m','" . $UserId . "',now(), '$IdProjectLocation')
                                            ");
        if ($q2) {
            ob_start();
            include "../View_Asset.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                            Asset Id ' . $IdAssetProject . ' dengan nama ' . $NmAsset_AddAsset . ' berhasil disimpan',
                'html' => $html
            );
        } else {
            $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_asset_project
                                                        WHERE
                                                            IdAssetProject = '" . $IdAssetProject . "' AND
                                                            NmAsset  = '" . $NmAsset_AddAsset . "' AND
                                                            TanggalPerolehan  = '" . $TanggalPerolehan_AddAsset . "' AND
                                                            IdMsItemSat  = '" . $IdMsItemSat_AddAsset . "' AND
                                                            Qty  = '" . $Qty_AddAsset . "' AND
                                                            HargaPerolehan  = '" . $HargaPerolehan_AddAsset . "' AND
                                                            NoReferesiPerolehan  = 'Manual' AND
                                                            IdProject  = '" . $IdProject_AddAsset . "' AND
                                                            Klasifikasi  = 'only' AND
                                                            StatusAssetProject = 'm'
                                                        ");
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}

echo json_encode($response);
