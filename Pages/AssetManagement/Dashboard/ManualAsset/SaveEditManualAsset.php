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


$IdAssetProject_EditManual = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetProject_EditManual']));
$NmAsset_EditManual = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['NmAsset_EditManual']))));
$IdAssetGroup_EditManual = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetGroup_EditManual']));
$TanggalPerolehan_EditManual = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TanggalPerolehan_EditManual'])));

$HargaPerolehan_EditManual_kotor = mysqli_real_escape_string($koneksi, trim($_POST['HargaPerolehan_EditManual']));
$HargaPerolehan_EditManual = preg_replace('/\D/', '', $HargaPerolehan_EditManual_kotor);

$Qty_EditManual_kotor = mysqli_real_escape_string($koneksi, trim($_POST['Qty_EditManual']));
$Qty_EditManual = preg_replace('/\D/', '', $Qty_EditManual_kotor);

$IdMsItemSat_EditManual = mysqli_real_escape_string($koneksi, trim($_POST['IdMsItemSat_EditManual']));
$IdProject_EditManual = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_EditManual']));
$IdTrAsset_EditManual = mysqli_real_escape_string($koneksi, trim($_POST['IdTrAsset_EditManual']));
$IdAssetKat_EditManual  = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetKat_EditManual']));

$IdProjectLocation_EditManual  = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectLocation']));

if ($NmAsset_EditManual != '' and $IdAssetGroup_EditManual != 'null' and $IdAssetKat_EditManual != 'null' and $TanggalPerolehan_EditManual != '--' and $HargaPerolehan_EditManual != '' and $Qty_EditManual != '' and $IdMsItemSat_EditManual != 'null' and $IdProject_EditManual != 'null') {
    //cek dulu status tr_asset_project == m
    $q1 = mysqli_query($koneksi, "SELECT
                                            StatusAssetProject
                                        FROM
                                            tr_asset_project
                                        WHERE
                                            IdAssetProject = '" . $IdAssetProject_EditManual . "' and
                                            IdTrAsset = '" . $IdTrAsset_EditManual . "' 
                                    ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusAssetProject = $data_q1['StatusAssetProject'];


    if ($StatusAssetProject == 'm') {
        //update
        $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_asset_project
                                            SET
                                                NmAsset = '" . $NmAsset_EditManual . "',
                                                IdAssetKat = '" . $IdAssetKat_EditManual . "',
                                                TanggalPerolehan = '" . $TanggalPerolehan_EditManual . "',
                                                HargaPerolehan = '" . $HargaPerolehan_EditManual . "',
                                                Qty = '" . $Qty_EditManual . "',
                                                IdMsItemSat = '" . $IdMsItemSat_EditManual . "',
                                                IdProject = '" . $IdProject_EditManual . "',
                                                IdProjectLocation = '$IdProjectLocation_EditManual'
                                            WHERE
                                                IdAssetProject = '" . $IdAssetProject_EditManual . "' and
                                                IdTrAsset = '" . $IdTrAsset_EditManual . "' and
                                                StatusAssetProject = 'm'
                                        ");
        if ($q2) {
            ob_start();
            include "../View_Asset.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                            Asset Id ' . $IdAssetProject_EditManual . ' dengan nama ' . $NmAsset_EditManual . ' berhasil diedit',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Edit gagal, silahkan ualangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Edit gagal karena status sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}

echo json_encode($response);
