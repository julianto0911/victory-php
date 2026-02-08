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

    include('../../../../../Connection/DbaConnection.php');
    include('../../../../../Library/inc.session.php');
    include('../../../../../Function/DateToIndo.php');
    include('../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../Function/Enkripsi/function.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectBqHd_PA = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectBqHd_PA'])); 
    $IdProject_PA = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_PA'])); 

    //POSTING
        if(isset($_POST['BttnPostingBq'])){
            //cek status tr_project_bq_hd == a
            $q1 = mysqli_query($koneksi,"SELECT
                                            StatusProjectBqHd
                                        FROM
                                            tr_project_bq_hd
                                        WHERE
                                            IdProjectBqHd = '".$IdProjectBqHd_PA."' AND
                                            IdProject = '".$IdProject_PA."'
                                        ");
            $data_q1 = mysqli_fetch_array($q1);
            $StatusProjectBqHd = $data_q1['StatusProjectBqHd'];

            if($StatusProjectBqHd == 'a'){
                //cek dulu apa apa data bobt masih ada yang kosong
                    $q3 = mysqli_query($koneksi,"SELECT
                                                    tr_project_bq_setup_dt.IdSetupDt
                                                FROM
                                                    tr_project_bq_setup_hd,
                                                    tr_project_bq_setup_dt
                                                WHERE
                                                    tr_project_bq_setup_hd.IdProjectBqHd = '".$IdProjectBqHd_PA."' AND
                                                    tr_project_bq_setup_hd.IdSetupHd = tr_project_bq_setup_dt.IdSetupHd AND
                                                    tr_project_bq_setup_dt.BobotSetupDt is null
                                                ");
                    $AdaBobotKosong = mysqli_num_rows($q3);

                    //echo 'AdaBobotKosong = '.$AdaBobotKosong;

                    if($AdaBobotKosong == 0){
                        //update status tr_project_bq_hd
                        $q2 = mysqli_query($koneksi,"UPDATE
                                                        tr_project_bq_hd
                                                    SET
                                                        StatusProjectBqHd = 'b',
                                                        PostBy = '".$UserId."',
                                                        PostDate = now()
                                                    WHERE
                                                        IdProjectBqHd = '".$IdProjectBqHd_PA."' AND
                                                        IdProject = '".$IdProject_PA."' AND
                                                        StatusProjectBqHd = 'a'
                                                    ");
                        if($q2){
                            
                            
                            










                            echo"<script>window.alert ('BQ berhasil diposting !'); document.location.href='../../../../../media?page=c101';</script>";
                        }
                        else{
                            $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                    tr_project_bq_hd
                                                                SET
                                                                    StatusProjectBqHd = 'a',
                                                                    PostBy = null,
                                                                    PostDate = null
                                                                WHERE
                                                                    IdProjectBqHd = '".$IdProjectBqHd_PA."' AND
                                                                    IdProject = '".$IdProject_PA."' AND
                                                                    StatusProjectBqHd = 'b'
                                                                ");

                            echo"<script>window.alert ('Transaksi gagal, Silahkan ualangi kembali !'); window.history.go(-1)</script>";
                        }
                    }
                    else {
                        echo"<script>window.alert ('Masih ada bobot yang kosong, silahkan lakukan perhitungan bobot lagi baru dapat melakukan posing !'); window.history.go(-1)</script>";
                    }

            }
            else{
                echo"<script>window.alert ('Status BQ sudah berubah, anda akan diarahkan ke BQ list !'); document.location.href='../../../../../media?page=c101';</script>";
            }
        }




    //APPROVE
        if(isset($_POST['BtnApproveBq'])){
            //cek status tr_project_bq_hd == a
            $q1 = mysqli_query($koneksi,"SELECT
                                            StatusProjectBqHd
                                        FROM
                                            tr_project_bq_hd
                                        WHERE
                                            IdProjectBqHd = '".$IdProjectBqHd_PA."' AND
                                            IdProject = '".$IdProject_PA."'
                                        ");
            $data_q1 = mysqli_fetch_array($q1);
            $StatusProjectBqHd = $data_q1['StatusProjectBqHd'];

            if($StatusProjectBqHd == 'b'){
                //update status tr_project_bq_hd
                $q2 = mysqli_query($koneksi,"UPDATE
                                                tr_project_bq_hd
                                            SET
                                                StatusProjectBqHd = 'c',
                                                ApproveBy = '".$UserId."',
                                                ApproveDate = now()
                                            WHERE
                                                IdProjectBqHd = '".$IdProjectBqHd_PA."' AND
                                                IdProject = '".$IdProject_PA."' AND
                                                StatusProjectBqHd = 'b'
                                            ");
                if($q2){
                    echo"<script>window.alert ('BQ berhasil diapprove !'); document.location.href='../../../../../media?page=c101';</script>";
                }
                else{
                    $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                            tr_project_bq_hd
                                                        SET
                                                            StatusProjectBqHd = 'b',
                                                            ApproveBy = null,
                                                            ApproveDate = null
                                                        WHERE
                                                            IdProjectBqHd = '".$IdProjectBqHd_PA."' AND
                                                            IdProject = '".$IdProject_PA."' AND
                                                            StatusProjectBqHd = 'c'
                                                        ");

                    echo"<script>window.alert ('Transaksi gagal, Silahkan ualangi kembali !'); window.history.go(-1)</script>";
                }
            }
            else{
                echo"<script>window.alert ('Status BQ sudah berubah, anda akan diarahkan ke BQ list !'); document.location.href='../../../../../media?page=c101';</script>";
            }

        }







   

?>