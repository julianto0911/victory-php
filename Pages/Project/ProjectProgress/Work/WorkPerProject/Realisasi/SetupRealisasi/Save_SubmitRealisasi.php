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

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //detault
    $IdProjectBqHd = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectBqHd'])); 
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault'])); 

    $IdTrRealisasiHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrPengajuanHd'])); 

    $BobotCurrent = mysqli_real_escape_string($koneksi, trim($_POST['Gt_Current'])); 
    $PersenCurrent = mysqli_real_escape_string($koneksi, trim($_POST['GtPersen_Current'])); 

    $BobotEnd = mysqli_real_escape_string($koneksi, trim($_POST['Gt_End'])); 
    $PersenEnd = mysqli_real_escape_string($koneksi, trim($_POST['GtPersen_End'])); 

    //megambuik status  tr_project_realisasi_hd == a
    $q1 = mysqli_query($koneksi,"SELECT
                                    StatusRealisasiHd
                                FROM
                                    tr_project_realisasi_hd
                                WHERE
                                    IdTrRealisasiHd = '".$IdTrRealisasiHd."' AND
                                    IdProjectBqHd  = '".$IdProjectBqHd."' AND
                                    IdProject  = '".$IdProjectDefault."'
                                ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusRealisasiHd = $data_q1['StatusRealisasiHd'];


    //BUTTON SUBMNIT REALISASI
        if(isset($_POST['BtnSubmitRealisasi'])){
            //back
            $TabWindow = 4;
            $a = ('detail_1='.$IdProjectDefault.'&detail_2='.$TabWindow);

            if($StatusRealisasiHd == 'a'){
                //update  tr_project_realisasi_hd
                $q2 = mysqli_query($koneksi,"UPDATE
                                                tr_project_realisasi_hd
                                            SET
                                                BobotCurrent = '".$BobotCurrent."',
                                                PersenCurrent= '".$PersenCurrent."',
                                                BobotEnd= '".$BobotEnd."',
                                                PersenEnd= '".$PersenEnd."',
                                                LastUpdateBy= '".$UserId."',
                                                LastUpdateDate= now()
                                            WHERE
                                                IdTrRealisasiHd = '".$IdTrRealisasiHd."' AND
                                                IdProjectBqHd = '".$IdProjectBqHd."' AND
                                                IdProject = '".$IdProjectDefault."'
                                            ");
                if($q2){
                    echo"<script>window.alert ('Realisasi progress berhasil disimpan!'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";
                }
                else {
                    echo"<script>window.alert ('Submit gagal, silahkan ulangi kembali !'); window.history.go(-1)</script>";
                }
            }
            else {
                echo"<script>window.alert ('Status realisasi pengajuan claim sudah berubah, anda akan diarahkan ke halaman Claim list'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";
            }
        }

    //BUTTON SUBMIN POSTING 
        if(isset($_POST['BtnPostingRealisasi'])){
            //back
            $TabWindow = 4;
            $a = ('detail_1='.$IdProjectDefault.'&detail_2='.$TabWindow);

            if($StatusRealisasiHd == 'a'){
                //update  tr_project_realisasi_hd
                $q3 = mysqli_query($koneksi,"UPDATE
                                                tr_project_realisasi_hd
                                            SET
                                                BobotCurrent = '".$BobotCurrent."',
                                                PersenCurrent= '".$PersenCurrent."',
                                                BobotEnd= '".$BobotEnd."',
                                                PersenEnd= '".$PersenEnd."',
                                                StatusRealisasiHd = 'b',
                                                PostBy = '".$UserId."',
                                                PostDate = now()

                                            WHERE
                                                IdTrRealisasiHd = '".$IdTrRealisasiHd."' AND
                                                IdProjectBqHd = '".$IdProjectBqHd."' AND
                                                IdProject = '".$IdProjectDefault."' AND
                                                StatusRealisasiHd = 'a'
                                            ");
                if($q3){
                    echo"<script>window.alert ('Realisasi progress berhasil diposting!'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";
                }
                else {
                    $gagal_q3 = mysqli_query($koneksi,"UPDATE
                                                            tr_project_realisasi_hd
                                                        SET
                                                            StatusRealisasiHd = 'a',
                                                            PostBy = null,
                                                            PostDate = null

                                                        WHERE
                                                            IdTrRealisasiHd = '".$IdTrRealisasiHd."' AND
                                                            IdProjectBqHd = '".$IdProjectBqHd."' AND
                                                            IdProject = '".$IdProjectDefault."' AND
                                                            StatusRealisasiHd = 'b'
                                                        ");
                    echo"<script>window.alert ('Posting gagal, silahkan ulangi kembali !'); window.history.go(-1)</script>";
                }
            }
            else {
                echo"<script>window.alert ('Status realisasi pengajuan claim sudah berubah, anda akan diarahkan ke halaman Claim list'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";
            }    
        }

    //BUTTON SUMIT APPROVAL
        if(isset($_POST['BtnApproveRealisasi'])){
            //back
            $TabWindow = 4;
            $a = ('detail_1='.$IdProjectDefault.'&detail_2='.$TabWindow);

            if($StatusRealisasiHd == 'b'){
                //update  tr_project_realisasi_hd 
                $q4 = mysqli_query($koneksi,"UPDATE
                                                tr_project_realisasi_hd
                                            SET
                                                StatusRealisasiHd = 'c',
                                                ApproveBy = '".$UserId."',
                                                ApproveDate = now()

                                            WHERE
                                                IdTrRealisasiHd = '".$IdTrRealisasiHd."' AND
                                                IdProjectBqHd = '".$IdProjectBqHd."' AND
                                                IdProject = '".$IdProjectDefault."' AND
                                                StatusRealisasiHd = 'b'
                                            ");
                if($q4){
                    echo"<script>window.alert ('Realisasi progress berhasil diapprove!'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";
                }
                else {
                    $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                            tr_project_realisasi_hd
                                                        SET
                                                            StatusRealisasiHd = 'b',
                                                            ApproveBy = null,
                                                            ApproveDate = null

                                                        WHERE
                                                            IdTrRealisasiHd = '".$IdTrRealisasiHd."' AND
                                                            IdProjectBqHd = '".$IdProjectBqHd."' AND
                                                            IdProject = '".$IdProjectDefault."' AND
                                                            StatusRealisasiHd = 'c'
                                                        ");

                    echo"<script>window.alert ('Approval gagal, silahkan ulangi kembali !'); window.history.go(-1)</script>";
                }
            }
            else {
                echo"<script>window.alert ('Status realisasi pengajuan claim sudah berubah, anda akan diarahkan ke halaman Claim list'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";
            }    
        }
    
    //REQUEST INV
        if(isset($_POST['BtnRequestInvoice'])){
            //back
            $TabWindow = 4;
            $a = ('detail_1='.$IdProjectDefault.'&detail_2='.$TabWindow);

            if($StatusRealisasiHd == 'c'){
                //update  tr_project_realisasi_hd 
                $q5 = mysqli_query($koneksi,"UPDATE
                                                tr_project_realisasi_hd
                                            SET
                                                StatusRealisasiHd = 'd',
                                                ReqInvBy = '".$UserId."',
                                                ReqInvDate = now()

                                            WHERE
                                                IdTrRealisasiHd = '".$IdTrRealisasiHd."' AND
                                                IdProjectBqHd = '".$IdProjectBqHd."' AND
                                                IdProject = '".$IdProjectDefault."' AND
                                                StatusRealisasiHd = 'c'
                                            ");
                if($q5){
                    echo"<script>window.alert ('Request Invoice Realisasi progress berhasil dibuat!'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";
                }
                else {
                    $gagal_q5 = mysqli_query($koneksi,"UPDATE
                                                            tr_project_realisasi_hd
                                                        SET
                                                            StatusRealisasiHd = 'c',
                                                            ReqInvBy = null,
                                                            ReqInvDate = null

                                                        WHERE
                                                            IdTrRealisasiHd = '".$IdTrRealisasiHd."' AND
                                                            IdProjectBqHd = '".$IdProjectBqHd."' AND
                                                            IdProject = '".$IdProjectDefault."' AND
                                                            StatusRealisasiHd = 'd'
                                                        ");

                    echo"<script>window.alert ('Request invoice gagal, silahkan ulangi kembali !'); window.history.go(-1)</script>";
                }
            }
            else {
                echo"<script>window.alert ('Status realisasi pengajuan claim sudah berubah, anda akan diarahkan ke halaman Claim list'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";
            }    
        }

    




?>
    

