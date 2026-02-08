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
    $IdTrPengajuanHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrPengajuanHd'])); 
    $TabWindow = 1;

    //konten
    $Gt_BobotBq = mysqli_real_escape_string($koneksi, trim($_POST['Gt_BobotBq']));  
    $Gt_Start = mysqli_real_escape_string($koneksi, trim($_POST['Gt_Start'])); 
    $GtPersen_Start = mysqli_real_escape_string($koneksi, trim($_POST['GtPersen_Start'])); 
    $Gt_Current = mysqli_real_escape_string($koneksi, trim($_POST['Gt_Current'])); 
    $GtPersen_Current = mysqli_real_escape_string($koneksi, trim($_POST['GtPersen_Current'])); 
    $Gt_End = mysqli_real_escape_string($koneksi, trim($_POST['Gt_End'])); 
    $GtPersen_End = mysqli_real_escape_string($koneksi, trim($_POST['GtPersen_End'])); 

    //back
    $a = ('detail_1='.$IdProjectDefault.'&detail_2=1');

    //cek status StatusPengajuanHd == a
    $q1 = mysqli_query($koneksi,"SELECT
                                    StatusPengajuanHd
                                FROM
                                    tr_project_progress_pengajuan_hd
                                WHERE
                                    IdTrPengajuanHd = '".$IdTrPengajuanHd."' AND
                                    IdProject = '".$IdProjectDefault."'
                                ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusPengajuanHd = $data_q1['StatusPengajuanHd'];

    //SUBMIT BUTTON
        if(isset($_POST['BtnSubmitPengajuan'])){
            if($StatusPengajuanHd == 'a'){
                $q2 = mysqli_query($koneksi,"UPDATE
                                                tr_project_progress_pengajuan_hd
                                            SET
                                                TotalBobotBq = '".$Gt_BobotBq."',
                                                BobotStart = '".$Gt_Start."',
                                                PersenStart = '".$GtPersen_Start."',
                                                BobotCurrent = '".$Gt_Current."',
                                                PersenCurrent = '".$GtPersen_Current."',
                                                BobotEnd = '".$Gt_End."',
                                                PersenEnd = '".$GtPersen_End."',
                                                LastUpdateBy = '".$UserId."',
                                                LastUpdateDate = now()
                                            WHERE
                                                IdTrPengajuanHd  = '".$IdTrPengajuanHd."' AND
                                                IdProject = '".$IdProjectDefault."' AND
                                                StatusPengajuanHd = 'a'         
                                            ");
                if($q2){
                    echo"<script>window.alert ('Pengajuan claim berhasil di submit !'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";
                }
                else{
                    echo"<script>window.alert ('submit gagal, silahkan ulangi kembali !'); window.history.go(-1)</script>";
                }
            }
            else {
                echo"<script>window.alert ('Status pengajuan claim sudah berubah, anda akan diarahkan ke halaman Claim list'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";
            }
        }

    //POSTING BUTTON
        if(isset($_POST['BtnPostingPengajuan'])){
            if($StatusPengajuanHd == 'a'){
                //meliahat apa sudah di submit
                $q3 = mysqli_query($koneksi,"SELECT
                                                TotalBobotBq
                                            FROM
                                                tr_project_progress_pengajuan_hd
                                            WHERE
                                                IdTrPengajuanHd  = '".$IdTrPengajuanHd."' AND
                                                IdProject = '".$IdProjectDefault."' AND
                                                StatusPengajuanHd = 'a' 
                                            ");
                $data_q3 = mysqli_fetch_array($q3);
                $TotalBobotBq = $data_q3['TotalBobotBq'];

                if($TotalBobotBq != ''){ 
                    $q2 = mysqli_query($koneksi,"UPDATE
                                                    tr_project_progress_pengajuan_hd
                                                SET
                                                    StatusPengajuanHd = 'b',
                                                    PostBy = '".$UserId."',
                                                    PostDate = now()
                                                WHERE
                                                    IdTrPengajuanHd  = '".$IdTrPengajuanHd."' AND
                                                    IdProject = '".$IdProjectDefault."' AND
                                                    StatusPengajuanHd = 'a'         
                                                ");

                    if($q2){
                        echo"<script>window.alert ('Pengajuan claim berhasil diposting !'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";
                    }
                    else{
                        $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                tr_project_progress_pengajuan_hd
                                                            SET
                                                                StatusPengajuanHd = 'a',
                                                                PostBy = null,
                                                                PostDate = null
                                                            WHERE
                                                                IdTrPengajuanHd  = '".$IdTrPengajuanHd."' AND
                                                                IdProject = '".$IdProjectDefault."' AND
                                                                StatusPengajuanHd = 'b'         
                                                            ");

                        echo"<script>window.alert ('Posting gagal, silahkan ulangi kembali !'); window.history.go(-1)</script>";
                    }

                }
                else{
                    echo"<script>window.alert ('Silahkan submit dulu sebelun diposting'); window.history.go(-1)</script>";
                }
            }
            else{
                echo"<script>window.alert ('Status pengajuan claim sudah berubah, anda akan diarahkan ke halaman Claim list'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";

            }
        }

    //APPROVAL BUTTON
        if(isset($_POST['BtnApprovePengajuan'])){
            if($StatusPengajuanHd == 'b'){
                $q2 = mysqli_query($koneksi,"UPDATE
                                                tr_project_progress_pengajuan_hd
                                            SET
                                                StatusPengajuanHd = 'c',
                                                ApproveBy = '".$UserId."',
                                                ApproveDate = now()
                                            WHERE
                                                IdTrPengajuanHd  = '".$IdTrPengajuanHd."' AND
                                                IdProject = '".$IdProjectDefault."' AND
                                                StatusPengajuanHd = 'b'         
                                            ");

                if($q2){
                    echo"<script>window.alert ('Pengajuan claim berhasil diposting !'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";
                }
                else{
                    $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                            tr_project_progress_pengajuan_hd
                                                        SET
                                                            StatusPengajuanHd = 'b',
                                                            ApproveBy = null,
                                                            ApproveDate = null
                                                        WHERE
                                                            IdTrPengajuanHd  = '".$IdTrPengajuanHd."' AND
                                                            IdProject = '".$IdProjectDefault."' AND
                                                            StatusPengajuanHd = 'c'         
                                                        ");

                    echo"<script>window.alert ('Posting gagal, silahkan ulangi kembali !'); window.history.go(-1)</script>";
                }

            }
            else{
                echo"<script>window.alert ('Status pengajuan claim sudah berubah, anda akan diarahkan ke halaman Claim list'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";
            }
        }
?>