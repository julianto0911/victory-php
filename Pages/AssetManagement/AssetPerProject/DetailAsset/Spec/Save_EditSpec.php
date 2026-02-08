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
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormEditSpec']));
$IdAssetProject = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetProject_FormEditSpec']));
$TabWindow = 1;

//kontent
$IdAssetSpec_FormEditSpec = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['IdAssetSpec_FormEditSpec'])));
$Brand_FormEditSpec = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['Brand_FormEditSpec'])));
$Model_FormEditSpec = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['Model_FormEditSpec']))));
$Color_FormEditSpec = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['Color_FormEditSpec']))));
$BahanBakar_FormEditSpec = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['BahanBakar_FormEditSpec']))));
$Dimensi_FormEditSpec = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['Dimensi_FormEditSpec']))));
$KetAssetSpec_FormEditSpec = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['KetAssetSpec_FormEditSpec']))));

$NoUnit_FormEditSpec = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['NoUnit_FormEditSpec'])));
$NoRangka_FormEditSpec = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['NoRangka_FormEditSpec'])));
$NoMesin_FormEditSpec = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['NoMesin_FormEditSpec'])));

$NoPol_FormEditSpec = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['a_NoPol'])));



if ($IdProject != '' and $IdAssetProject != '' and $Brand_FormEditSpec != '' and $Model_FormEditSpec != '') {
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
        //insert 
        $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_asset_project_spec
                                            SET
                                                BrandName = '" . $Brand_FormEditSpec . "',
                                                Model = '" . $Model_FormEditSpec . "',
                                                Color = '" . $Color_FormEditSpec . "',
                                                Dimensi = '" . $Dimensi_FormEditSpec . "',
                                                BahanBakar = '" . $BahanBakar_FormEditSpec . "',
                                                KetAssetSpec = '" . $KetAssetSpec_FormEditSpec . "',
                                                LastUpdateBy = '" . $UserId . "',
                                                LastUpdateDate = now(),
                                                NoUnit = '" . $NoUnit_FormEditSpec . "',
                                                NoRangka = '" . $NoRangka_FormEditSpec . "',
                                                NoMesin = '" . $NoMesin_FormEditSpec . "',
                                                NoPol = '$NoPol_FormEditSpec'
                                            WHERE
                                                IdAssetSpec = '" . $IdAssetSpec_FormEditSpec . "' AND
                                                IdAssetProject = '" . $IdAssetProject . "'
                                        ");

        if ($q2) {
            ob_start();
            include "../ViewDetailAsset.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => 'Transaction has been saved successfully. <br> 交易已成功保存。',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> edit spec gagal, Silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Spec untuk barang ini sudah tidak dapat dirubah karena asset sudah dilock ! !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Minimal harus mengisi brand dan model !',
    );
}

echo json_encode($response);
