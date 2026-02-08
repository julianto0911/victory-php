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
    include('../../../../../Function/CompressImage.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //defayult
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormDelPic'])); 
    $IdAssetProject = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetProject_FormDelPic'])); 
    $TabWindow = 0;

    //kontent
    $IdAssetFoto_FormDelPic = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['IdAssetFoto_FormDelPic']))); 
    $Foto_FormDelPic = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['Foto_FormDelPic'])));

    if($IdProject != '' AND $IdAssetProject != '' AND $IdAssetFoto_FormDelPic != '' AND $Foto_FormDelPic != '' ){
        $q1 = mysqli_query($koneksi,"SELECT
                                        StatusAssetHd
                                    FROM
                                        tr_asset_project_hd
                                    WHERE
                                        IdAssetProject = '".$IdAssetProject."' and
                                        IdProject = '".$IdProject."'
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusAssetHd = $data_q1['StatusAssetHd'];

        if($StatusAssetHd == 'a'){
            //celete tr_asset_project_hd
            $q2 = mysqli_query($koneksi,"DELETE FROM
                                            tr_asset_project_foto
                                        WHERE
                                            IdAssetFoto = '".$IdAssetFoto_FormDelPic."' AND
                                            IdAssetProject = '".$IdAssetProject."'
                                        ");
            if($q2){
                //hapus foto
                $uploadPath = "../../../../../UploadFile/ManagementAsset/$IdProject/";
                $FileHapus = $uploadPath.$Foto_FormDelPic;
                unlink($FileHapus);

                ob_start();
                include "../ViewDetailAsset.php";                    
                $html = ob_get_contents();
                        ob_end_clean();
                                    
                $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                            Photo untuk '.$IdAssetProject.' berhasil dihapus',
                                'html' => $html
                            );
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Foto gagal dihapus karena data asset ini sudah dilock !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan cek data yang tersedia !',
        );
    }
    echo json_encode($response);
?>