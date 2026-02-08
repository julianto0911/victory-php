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
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddAcc'])); 
    $IdAssetProject = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetProject_FormAddAcc'])); 
    $TabWindow = 2;

    //kontent
    $NmAsset_FormAddAcc = mysqli_real_escape_string($koneksi, trim($_POST['NmAsset_FormAddAcc'])); 
    $IdMsAssetGroup_FormAddAcc = mysqli_real_escape_string($koneksi, trim($_POST['IdMsAssetGroup_FormAddAcc'])); 
    $KdCoaDetail_FormAddAcc = mysqli_real_escape_string($koneksi, trim($_POST['KdCoaDetail_FormAddAcc'])); 

    if($IdProject != '' AND $IdAssetProject != '' AND $IdMsAssetGroup_FormAddAcc != 'null' AND $KdCoaDetail_FormAddAcc != 'null'){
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
            $q2 = mysqli_query($koneksi,"INSERT INTO
                                            tr_asset_project_acc
                                            (IdAssetProject, IdMsAssetGroup, KdCoaDetail, LastUpdateBy, LastUpdateDate)
                                            VALUES
                                            ('".$IdAssetProject."','".$IdMsAssetGroup_FormAddAcc."','".$KdCoaDetail_FormAddAcc."','".$UserId."',now())
                                        ");
            if($q2){
                ob_start();
                include "../ViewDetailAsset.php";                    
                $html = ob_get_contents();
                        ob_end_clean();
                                    
                $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                            Data Acc untuk '.$IdAssetProject.' berhasil disimpan',
                                'html' => $html
                            );
            }   
            else {
                $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                        tr_asset_project_acc
                                                    WHERE
                                                        IdAssetProject = '".$IdAssetProject."' AND
                                                        IdMsAssetGroup = '".$IdMsAssetGroup_FormAddAcc."' AND
                                                        KdCoaDetail = '".$KdCoaDetail_FormAddAcc."' AND
                                                        LastUpdateBy = '".$UserId."' AND
                                                        LastUpdateDate = now()
                                                    ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Add Acc data gagal, Silahkan ulangi kembali !',
                );       
            }                         
            
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Data Acc gagal diinput karena status asset sudah dilock !',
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