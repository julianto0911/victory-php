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


$IdTrAsset_PostManual = mysqli_real_escape_string($koneksi, trim($_POST['IdTrAsset_PostManual']));
$IdAssetProject_PostManual = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetProject_PostManual']));
$NmAsset_PostManual = mysqli_real_escape_string($koneksi, trim($_POST['NmAsset_PostManual']));
$IdProject_PostManual = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_PostManual']));

$Qty_PostManual_kotor  = mysqli_real_escape_string($koneksi, trim($_POST['Qty_PostManual']));
$Qty_PostManual = preg_replace('/\D/', '', $Qty_PostManual_kotor);

$TanggalPerolehan_PostManual = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TanggalPerolehan_PostManual'])));
$IdMsItemSat_PostManual  = mysqli_real_escape_string($koneksi, trim($_POST['IdMsItemSat_PostManual']));

$HargaPerolehan_PostManual_kotor  = mysqli_real_escape_string($koneksi, trim($_POST['HargaPerolehan_PostManual']));
$HargaPerolehan_PostManual = preg_replace('/\D/', '', $HargaPerolehan_PostManual_kotor);
//$HargaPerolehan_PostManual_Satuan = $HargaPerolehan_PostManual/$Qty_PostManual;
$HargaPerolehan_PostManual_Satuan = $HargaPerolehan_PostManual;

$IdAssetGroup_PostManual  = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetGroup_PostManual']));
$IdAssetKat_PostManual  = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetKat_PostManual']));

$NmProject_PostManual = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_PostManual']));
$IdProjectLocation_PostManual = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectLocation']));

if ($IdTrAsset_PostManual != '' and $IdAssetProject_PostManual != '' and $NmAsset_PostManual != '' and $Qty_PostManual != '') {
    //cek dulu status tr_asset_project == m
    $q1 = mysqli_query($koneksi, "SELECT
                                            StatusAssetProject
                                        FROM
                                            tr_asset_project
                                        WHERE
                                            IdAssetProject = '" . $IdAssetProject_PostManual . "' and
                                            IdTrAsset = '" . $IdTrAsset_PostManual . "' and
                                            IdProject = '" . $IdProject_PostManual . "'
                                    ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusAssetProject = $data_q1['StatusAssetProject'];

    if ($StatusAssetProject == 'm') {
        $JumlahBerhasil_q2 = 0;
        for ($i = 1; $i <= $Qty_PostManual; $i++) {
            $IdAssetProject_PostManual_new = $IdAssetProject_PostManual . '.' . sprintf("%02s", $i);

            //add  tr_asset_project_hd
            $q2 = mysqli_query($koneksi, "INSERT INTO
                                                tr_asset_project_hd
                                                (IdAssetProject, NmAsset, TanggalPerolehan, IdMsItemSat, Qty, HargaPerolehan, IdProject, Klasifikasi, IdAssetGroup, IdAssetKat, StatusAssetHd, LastUpdateBy, LastUpdateDate, ParentCode, IdProjectLokasiAlat)
                                                VALUES
                                                ('" . $IdAssetProject_PostManual_new . "','" . $NmAsset_PostManual . "','" . $TanggalPerolehan_PostManual . "','" . $IdMsItemSat_PostManual . "',1,'" . $HargaPerolehan_PostManual_Satuan . "','" . $IdProject_PostManual . "','only','" . $IdAssetGroup_PostManual . "','" . $IdAssetKat_PostManual . "','a','" . $UserId . "',now(),'" . $IdAssetProject_PostManual . "','$IdProjectLocation_PostManual')
                                            ");

            if ($q2) {
                $JumlahBerhasil_q2++;
            }
        }

        if ($JumlahBerhasil_q2 == $Qty_PostManual) {
            //mengaubah status tr_asset_project m --> n
            $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_asset_project
                                            SET
                                                StatusAssetProject = 'n'
                                            WHERE
                                                StatusAssetProject = 'm' AND
                                                IdAssetProject = '" . $IdAssetProject_PostManual . "' AND
                                                IdTrAsset = '" . $IdTrAsset_PostManual . "' AND
                                                IdProject = '" . $IdProject_PostManual . "' 
                                            ");
            if ($q3) {
                $a = ('detail_1=' . $IdProject_PostManual . '&detail_2=' . $IdAssetProject_PostManual_new . '&detail_3=0');
                $Klik = "<a href='media?page=h002&$a' class='text-info'>Click disini</a>";

                ob_start();
                include "../View_Asset.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success fa-beat-fade"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                ' . $IdAssetProject_PostManual . ' berhasil disimpan pada ' . $NmProject_PostManual . ' Silahkan ' . $Klik . ' untuk mengisi detail asset ini',
                    'html' => $html
                );
            } else {
                $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                            tr_asset_project
                                                        SET
                                                            StatusAssetProject = 'm'
                                                        WHERE
                                                            StatusAssetProject = 'n' AND
                                                            IdAssetProject = '" . $IdAssetProject_PostManual . "' AND
                                                            IdTrAsset = '" . $IdTrAsset_PostManual . "' AND
                                                            IdProject = '" . $IdProject_PostManual . "' 
                                                        ");
                $gagal_q2 = mysqli_query($koneksi, "DELETE FROM tr_asset_project_hd
                                                        WHERE
                                                            NmAsset = '" . $NmAsset_PostManual . "' AND
                                                            TanggalPerolehan = '" . $TanggalPerolehan_PostManual . "' AND
                                                            IdMsItemSat = '" . $IdMsItemSat_PostManual . "' AND
                                                            HargaPerolehan = '" . $HargaPerolehan_PostManual_Satuan . "' AND
                                                            IdProject = '" . $IdProject_PostManual . "' AND
                                                            IdAssetGroup = '" . $IdAssetGroup_PostManual . "' AND
                                                            IdAssetKat = '" . $IdAssetKat_PostManual . "' AND
                                                            StatusAssetHd = 'a' AND
                                                            ParentCode = '" . $IdAssetProject_PostManual . "' 
                                                    ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                );
            }
        } else {
            $gagal_q2 = mysqli_query($koneksi, "DELETE FROM tr_asset_project_hd
                                                        WHERE
                                                            NmAsset = '" . $NmAsset_PostManual . "' AND
                                                            TanggalPerolehan = '" . $TanggalPerolehan_PostManual . "' AND
                                                            IdMsItemSat = '" . $IdMsItemSat_PostManual . "' AND
                                                            HargaPerolehan = '" . $HargaPerolehan_PostManual_Satuan . "' AND
                                                            IdProject = '" . $IdProject_PostManual . "' AND
                                                            IdAssetGroup = '" . $IdAssetGroup_PostManual . "' AND
                                                            IdAssetKat = '" . $IdAssetKat_PostManual . "' AND
                                                            StatusAssetHd = 'a' AND
                                                            ParentCode = '" . $IdAssetProject_PostManual . "' 
                                                    ");
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal kerena status sudah berubah !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal kerena status sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}

echo json_encode($response);
