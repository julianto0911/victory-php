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
    

    $IdTrAsset_DelManual = mysqli_real_escape_string($koneksi, trim($_POST['IdTrAsset_DelManual'])); 
    $IdAssetProject_DelManual = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetProject_DelManual'])); 
    $NmAsset_DelManual = mysqli_real_escape_string($koneksi, trim($_POST['NmAsset_DelManual'])); 
    $IdProject_DelManual = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_DelManual'])); 

    if($IdTrAsset_DelManual != '' AND $IdAssetProject_DelManual != '' AND $NmAsset_DelManual != '' AND $IdProject_DelManual != ''){

        //cek dulu status tr_asset_project == m
        $q1 = mysqli_query($koneksi,"SELECT
                                            StatusAssetProject
                                        FROM
                                            tr_asset_project
                                        WHERE
                                            IdAssetProject = '".$IdAssetProject_DelManual."' and
                                            IdTrAsset = '".$IdTrAsset_DelManual."' and
                                            IdProject = '".$IdProject_DelManual."'
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusAssetProject = $data_q1['StatusAssetProject'];

        if($StatusAssetProject == 'm'){
            $q2 = mysqli_query($koneksi,"DELETE FROM
                                                tr_asset_project
                                            WHERE
                                                IdAssetProject = '".$IdAssetProject_DelManual."' and
                                                IdTrAsset = '".$IdTrAsset_DelManual."' and
                                                IdProject = '".$IdProject_DelManual."' and
                                                StatusAssetProject = 'm'
                                        ");   
            if($q2){
                ob_start();
                include "../View_Asset.php";
                $html = ob_get_contents();
                ob_end_clean();
                                
                $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success fa-beat-fade"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                            '.$IdAssetProject_DelManual.' berhasil dihapus',
                                'html' => $html
                            );

            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete asset gagal, silahkan ualangi kembali!',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete gagal karena status asset sudah berubah !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
        );
    }

    echo json_encode($response);

?>