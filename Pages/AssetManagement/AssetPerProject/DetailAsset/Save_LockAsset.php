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

    include('../../../../Connection/DbaConnection.php');
    include('../../../../Library/inc.session.php');
    include('../../../../Function/DateToIndo.php');
    include('../../../../Function/TglMysql_Vuk.php');
    include('../../../../Function/Enkripsi/function.php');
    include('../../../../Function/DatePendek.php');
    include('../../../../Function/CompressImage.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //SETTING
    $KdCoaDetail_Awal = '10013000'; //under constraction asset

    //defayult
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormLockAsset'])); 
    $IdAssetProject = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetProject_FormLockAsset'])); 
    $TabWindow = 0;

    $TanggalPerolehan_FormLockAsset = mysqli_real_escape_string($koneksi, trim($_POST['TanggalPerolehan_FormLockAsset'])); 
    $HargaPerolehanLock_FormLockAsset = mysqli_real_escape_string($koneksi, trim($_POST['HargaPerolehanLock_FormLockAsset'])); 

    if(isset($_POST['CheckDulu_FormLockAsset'])){
        //cek statuus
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
            //cek apa akun coa sudah ada
            $q2 = mysqli_query($koneksi,"SELECT
                                            KdCoaDetail AS KdCoaDetail_Acc
                                        FROM
                                            tr_asset_project_acc
                                        WHERE
                                            IdAssetProject = '".$IdAssetProject."'
                                        ");
            $ada_q2 = mysqli_num_rows($q2);

            if($ada_q2 == 1){
                $data_q2 = mysqli_fetch_array($q2);
                $KdCoaDetail_Acc = $data_q2['KdCoaDetail_Acc'];

                 //CREATE DOCUMENT
                    $tgl = date('y');
                    $query = mysqli_query($koneksi, "SELECT MAX(IdGlHd) as maxid FROM  tr_gl_hd WHERE IdGlHd LIKE 'VUK/TGL/$tgl/%'");
                    $result = mysqli_fetch_array($query);
                    $maxid = $result['maxid'];
                    $no_urut = substr($maxid, -7);
                    if ($no_urut == "") {
                        $new_urut = 1;
                    } 
                    else {
                        $new_urut = $no_urut + 1;
                    }
                    $IdGlHd = "VUK/TGL/".$tgl."/".sprintf("%07s", $new_urut);

                //HEADER
                    $q3 = mysqli_query($koneksi,"INSERT INTO
                                            tr_gl_hd
                                            (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate)
                                            VALUES
                                            ('".$IdGlHd."', '".$TanggalPerolehan_FormLockAsset."', '".$IdAssetProject."', 'y', 'Lock Asset', 'c', '".$UserId."', now())
                                        ");

                    if($q3){
                        //DEBET SIDE
                        $q4  = mysqli_query($koneksi,"INSERT INTO  
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt)
                                                    VALUES
                                                    ('".$IdGlHd."', '".$KdCoaDetail_Acc."', '".$IdProject."', 'd', '".$HargaPerolehanLock_FormLockAsset."','".$IdAssetProject."','Lock Asset')
                                                ");

                        //CREDIT SIDE
                        $q5  = mysqli_query($koneksi,"INSERT INTO  
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt)
                                                    VALUES
                                                    ('".$IdGlHd."', '".$KdCoaDetail_Awal."', '".$IdProject."', 'c', '".$HargaPerolehanLock_FormLockAsset."','".$IdAssetProject."','Lock Asset')
                                                ");

                        if($q4 and $q5){
                            //mengubah status tr_asset_project_hd a --> b
                            $q6 = mysqli_query($koneksi,"UPDATE
                                                                tr_asset_project_hd
                                                            SET
                                                                StatusAssetHd = 'b' AND
                                                                LockBy = '".$UserId."' AND
                                                                LockDate = now()
                                                            WHERE
                                                                IdAssetProject  = '".$IdAssetProject."' AND
                                                                IdProject = '".$IdProject."' AND
                                                                StatusAssetHd = 'a'
                                                        ");
                            if($q6){
                                ob_start();
                                include "ViewDetailAsset.php";                    
                                $html = ob_get_contents();
                                        ob_end_clean();
                                                    
                                $response = array(
                                                'status' => 'sukses',
                                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                            Code Asset '.$IdAssetProject.' berhasil dilocked',
                                                'html' => $html
                                            );
                            }
                            else {
                                $gagal_q6 = mysqli_query($koneksi,"UPDATE
                                                                        tr_asset_project_hd
                                                                    SET
                                                                        StatusAssetHd = 'a' AND
                                                                        LockBy = null AND
                                                                        LockDate = null
                                                                    WHERE
                                                                        IdAssetProject  = '".$IdAssetProject."' AND
                                                                        IdProject = '".$IdProject."' AND
                                                                        StatusAssetHd = 'b'
                                                                    ");
                            
                                $gagal_q3 = mysqli_query($koneksi,"DELETE FROM
                                                                    tr_gl_hd
                                                                WHERE
                                                                    IdGlHd = '".$IdGlHd."' AND
                                                                    TglGlHd = '".$TanggalPerolehan_FormLockAsset."' AND
                                                                    NoRef= '".$IdAssetProject."' AND
                                                                    KetGlHd= 'Lock Asset' AND
                                                                    AutoJurnal = 'y' AND
                                                                    StatusGlHd = 'c' AND
                                                                    LastUpdateBy = '".$UserId."'
                                                            ");
        
                                $gagal_q4_q5 = mysqli_query($koneksi,"DELETE FROM
                                                                                tr_gl_dt
                                                                            WHERE
                                                                                IdGlHd = '".$IdGlHd."'
                                                                        ");
        
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                                );
                            }
                        }
                        else {
                            $gagal_q3 = mysqli_query($koneksi,"DELETE FROM
                                                            tr_gl_hd
                                                        WHERE
                                                            IdGlHd = '".$IdGlHd."' AND
                                                            TglGlHd = '".$TanggalPerolehan_FormLockAsset."' AND
                                                            NoRef= '".$IdAssetProject."' AND
                                                            KetGlHd= 'Lock Asset' AND
                                                            AutoJurnal = 'y' AND
                                                            StatusGlHd = 'c' AND
                                                            LastUpdateBy = '".$UserId."'
                                                    ");

                            $gagal_q4_q5 = mysqli_query($koneksi,"DELETE FROM
                                                                        tr_gl_dt
                                                                    WHERE
                                                                        IdGlHd = '".$IdGlHd."'
                                                                ");

                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                            );

                        }
                    }
                    else {
                        $q3 = mysqli_query($koneksi,"DELETE FROM
                                                            tr_gl_hd
                                                        WHERE
                                                            IdGlHd = '".$IdGlHd."' AND
                                                            TglGlHd = '".$TanggalPerolehan_FormLockAsset."' AND
                                                            NoRef= '".$IdAssetProject."' AND
                                                            KetGlHd= 'Lock Asset' AND
                                                            AutoJurnal = 'y' AND
                                                            StatusGlHd = 'c' AND
                                                            LastUpdateBy = '".$UserId."'
                                                    ");
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                        );

                    }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Data Accounting belum ada, Asset tidak dapat di lock !',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui pernyataan dulu !',
        );
    }

    echo json_encode($response);

?>