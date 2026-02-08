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


//defayult
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormEditOver']));
$IdAssetProject = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetProject_FormEditOver']));
$TabWindow = 0;

//kontent
$NmAsset_FormEditOver = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['NmAsset_FormEditOver'])));

if ($IdProject != '' and $IdAssetProject != '' and $NmAsset_FormEditOver != '') {
    //cek dulu apa spec suda ada
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusAssetHd
                                    FROM
                                        tr_asset_project_hd
                                    WHERE
                                        IdAssetProject = '" . $IdAssetProject . "' and
                                        IdProject = '" . $IdProject . "'
                                    ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusAssetHd = $data_q1['StatusAssetHd'];

    if ($StatusAssetHd == 'a') {
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_asset_project_hd
                                        SET
                                            NmAsset = '" . $NmAsset_FormEditOver . "'
                                        WHERE
                                            IdAssetProject = '" . $IdAssetProject . "' AND
                                            IdProject = '" . $IdProject . "'
                                        ");
        if ($q2) {
            ob_start();
            include "../ViewDetailAsset.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                            Overview data untuk ' . $IdAssetProject . ' berhasil diupdate',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Edit data gagal, Silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Overview untuk barang ini sudah tidak dapat dirubah karena asset sudah dilock !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan mengisi data yang tersedia !',
    );
}

echo json_encode($response);
