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
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddSpec']));
$IdAssetProject = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetProject_FormAddSpec']));
$TabWindow = 1;

//kontent
$Brand_FormAddSpec = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['Brand_FormAddSpec'])));
$Model_FormAddSpec = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['Model_FormAddSpec']))));
$Color_FormAddSpec = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['Color_FormAddSpec']))));
$BahanBakar_FormAddSpec = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['BahanBakar_FormAddSpec']))));
$Dimensi_FormAddSpec = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['Dimensi_FormAddSpec']))));
$KetAssetSpec_FormAddSpec = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['KetAssetSpec_FormAddSpec']))));

$NoUnit_FormAddSpec = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['NoUnit_FormAddSpec'])));
$NoRangka_FormAddSpec = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['NoRangka_FormAddSpec'])));
$NoMesin_FormAddSpec = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['NoMesin_FormAddSpec'])));
$NoPol_FormAddSpec = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['a_NoPol'])));



if ($IdProject != '' and $IdAssetProject != '' and $Brand_FormAddSpec != '' and $Model_FormAddSpec != '') {
    //cek dulu apa spec suda ada
    $q0 = mysqli_query($koneksi, "SELECT
                                        StatusAssetHd
                                    FROM
                                        tr_asset_project_hd
                                    WHERE
                                        IdAssetProject = '" . $IdAssetProject . "' and
                                        IdProject = '" . $IdProject . "'
                                    ");
    $data_q0 = mysqli_fetch_array($q0);
    $StatusAssetHd = $data_q0['StatusAssetHd'];

    if ($StatusAssetHd == 'a') {
        //cek dulu apa spec suda ada
        $q1 = mysqli_query($koneksi, "SELECT
                                            IdAssetSpec
                                        FROM
                                            tr_asset_project_spec
                                        WHERE
                                            IdAssetProject = '" . $IdAssetProject . "'
                                        ");
        $ada_q1 = mysqli_num_rows($q1);

        if ($ada_q1 == 0) {
            //insert 
            $q2 = mysqli_query($koneksi, "INSERT INTO tr_asset_project_spec
                                                (IdAssetProject, BrandName, Model, Color, Dimensi, BahanBakar, NoUnit, NoRangka, NoMesin, KetAssetSpec, LastUpdateBy, LastUpdateDate, NoPol)
                                                VALUES
                                                ('" . $IdAssetProject . "','" . $Brand_FormAddSpec . "','" . $Model_FormAddSpec . "','" . $Color_FormAddSpec . "','" . $Dimensi_FormAddSpec . "','" . $BahanBakar_FormAddSpec . "','" . $NoUnit_FormAddSpec . "','" . $NoRangka_FormAddSpec . "','" . $NoMesin_FormAddSpec . "','" . $KetAssetSpec_FormAddSpec . "','" . $UserId . "',now(), '$NoPol_FormAddSpec')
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
                $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_asset_project_spec
                                                        WHERE
                                                            IdAssetProject = '" . $IdAssetProject . "' AND
                                                            BrandName = '" . $Brand_FormAddSpec . "' AND
                                                            Model = '" . $Model_FormAddSpec . "' AND
                                                            Color = '" . $Color_FormAddSpec . "' AND
                                                            Dimensi = '" . $Dimensi_FormAddSpec . "' AND
                                                            BahanBakar = '" . $BahanBakar_FormAddSpec . "' AND
                                                            LastUpdateBy = '" . $UserId . "' 
                                                    ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Add spec gagal, Silahkan ulangi kembali !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Add spec gagal, Silahkan refresh browser dan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Spec untuk barang ini sudah tidak dapat ditambahkan karena asset sudah dilock !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Minimal harus mengisi brand dan model !',
    );
}

echo json_encode($response);
