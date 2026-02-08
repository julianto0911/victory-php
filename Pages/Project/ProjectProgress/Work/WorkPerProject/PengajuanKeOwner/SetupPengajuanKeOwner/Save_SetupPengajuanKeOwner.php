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
    $IdTrPengajuanOwnerHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrPengajuanHd'])); 
    

    

    //cek status tr_project_pengajuanowner_hd == a
    $q1 = mysqli_query($koneksi,"SELECT
                                        StatusPengajuanHd
                                    FROM
                                        tr_project_pengajuanowner_hd
                                    WHERE
                                        IdTrPengajuanOwnerHd = '".$IdTrPengajuanOwnerHd."' AND
                                        IdProject = '".$IdProjectDefault."'
                                ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusPengajuanHd = $data_q1['StatusPengajuanHd'];

    //BUTTON POSTING
        if(isset($_POST['BtnPostingPengajuanOwner'])){
            //back
            $a = ('detail_1='.$IdProjectDefault.'&detail_2=2');
            $TabWindow = 2;
            
            if($StatusPengajuanHd == 'a'){
                //update status tr_project_pengajuanowner_hd a-->b
                $q2 = mysqli_query($koneksi,"UPDATE
                                                tr_project_pengajuanowner_hd
                                            SET
                                                StatusPengajuanHd = 'b',
                                                PostBy = '".$UserId."',
                                                PostDate = now()
                                            WHERE
                                                StatusPengajuanHd = 'a' AND
                                                IdTrPengajuanOwnerHd = '".$IdTrPengajuanOwnerHd."' AND
                                                IdProject = '".$IdProjectDefault."'
                                            ");
                if($q2){
                    echo"<script>window.alert ('Pengajuan progress berhasil di posting !'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";
                }
                else{
                    $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                            tr_project_pengajuanowner_hd
                                                        SET
                                                            StatusPengajuanHd = 'a',
                                                            PostBy =  null,
                                                            PostDate = null
                                                        WHERE
                                                            StatusPengajuanHd = 'b' AND
                                                            IdTrPengajuanOwnerHd = '".$IdTrPengajuanOwnerHd."' AND
                                                            IdProject = '".$IdProjectDefault."'
                                                        ");

                    echo"<script>window.alert ('submit gagal, silahkan ulangi kembali 4!'); window.history.go(-1)</script>";
                }
            }
            else {
                echo"<script>window.alert ('Status pengajuan claim sudah berubah, anda akan diarahkan ke halaman Claim list'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";
            }
        }

    //BUTTON APPROVAL
        if(isset($_POST['BtnApprovePengajuanOwner'])){
            //back
            $a = ('detail_1='.$IdProjectDefault.'&detail_2=2');
            $TabWindow = 2;

            if($StatusPengajuanHd == 'b'){
                $q3 = mysqli_query($koneksi,"UPDATE
                                                tr_project_pengajuanowner_hd
                                            SET
                                                StatusPengajuanHd = 'c',
                                                ApproveBy = '".$UserId."',
                                                ApproveDate = now()
                                            WHERE
                                                StatusPengajuanHd = 'b' AND
                                                IdTrPengajuanOwnerHd = '".$IdTrPengajuanOwnerHd."' AND
                                                IdProject = '".$IdProjectDefault."'
                                            ");
                if($q3){
                    echo"<script>window.alert ('Pengajuan progress berhasil di approve !'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";
                }
                else{
                    $gagal_q3 = mysqli_query($koneksi,"UPDATE
                                                            tr_project_pengajuanowner_hd
                                                        SET
                                                            StatusPengajuanHd = 'b',
                                                            ApproveBy = null,
                                                            ApproveDate = null
                                                        WHERE
                                                            StatusPengajuanHd = 'c' AND
                                                            IdTrPengajuanOwnerHd = '".$IdTrPengajuanOwnerHd."' AND
                                                            IdProject = '".$IdProjectDefault."'
                                                        ");
                    echo"<script>window.alert ('submit gagal, silahkan ulangi kembali 5!'); window.history.go(-1)</script>";
                }
            }
            else{
                echo"<script>window.alert ('Status pengajuan claim sudah berubah, anda akan diarahkan ke halaman Claim list'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";
            }
        }

    //BUTTON REQUEST INVOICE
        if(isset($_POST['BtnSubmitRealisasi'])){
            //back
            $a = ('detail_1='.$IdProjectDefault.'&detail_2=4');
            $TabWindow = 4;

            if($StatusPengajuanHd == 'c'){

                //ambil data dari pengajuan ownder
                    $q4 = mysqli_query($koneksi,"SELECT
                                                        TglAwal,
                                                        TglAkhir,
                                                        TotalBobotBq,
                                                        BobotStart,
                                                        PersenStart,
                                                        BobotCurrent,
                                                        PersenCurrent,
                                                        BobotEnd,
                                                        PersenEnd
                                                    FROM
                                                        tr_project_pengajuanowner_hd
                                                    WHERE
                                                        IdTrPengajuanOwnerHd = '".$IdTrPengajuanOwnerHd."' AND
                                                        IdProject = '".$IdProjectDefault."'
                                                ");
                    $data_q4 = mysqli_fetch_array($q4);
                        $TglAwal = $data_q4['TglAwal'];
                        $TglAkhir = $data_q4['TglAkhir'];
                        $TotalBobotBq = $data_q4['TotalBobotBq'];
                        $BobotStart = $data_q4['BobotStart'];
                        $PersenStart = $data_q4['PersenStart'];
                        $BobotCurrent = $data_q4['BobotCurrent'];
                        $PersenCurrent = $data_q4['PersenCurrent'];
                        $BobotEnd = $data_q4['BobotEnd'];
                        $PersenEnd = $data_q4['PersenEnd'];
                        
                        //echo '$PersenEnd atas = '.$PersenEnd.'<br>';

                //cek dulu apa nomor pengajuan oqner sudah sudah ada di table tr_project_realisasi_hd ?
                    $q5 = mysqli_query($koneksi,"SELECT
                                                    IdTrRealisasiHd
                                                FROM
                                                    tr_project_realisasi_hd
                                                WHERE
                                                    IdTrPengajuanOwnerHd = '".$IdTrPengajuanOwnerHd."'
                                                ");
                    $ada_q5 = mysqli_num_rows($q5);

                    if($ada_q5 == 0){
                        //create no doc tr_project_realisasi_hd
                        $tgl = date('Y');
                        $query = mysqli_query($koneksi, "SELECT MAX(IdTrRealisasiHd) as maxid FROM  tr_project_realisasi_hd WHERE IdTrRealisasiHd LIKE 'VUK/WIR/$tgl/%'");
                        $result = mysqli_fetch_array($query);
                        $maxid = $result['maxid'];
                        $no_urut = substr($maxid, -5);
                        if ($no_urut == "") {
                            $new_urut = 1;
                        } else {
                            $new_urut = $no_urut + 1;
                        }
                        $IdTrRealisasiHd = "VUK/WIR/" . $tgl . "/" . sprintf("%05s", $new_urut);

                        //insert tr_project_realisasi_hd
                        $q6 = mysqli_query($koneksi,"INSERT INTO
                                                        tr_project_realisasi_hd
                                                        (IdTrRealisasiHd, TglRealisasiHd, IdTrPengajuanOwnerHd, IdProjectBqHd, IdProject, TglAwal, TglAkhir, TotalBobotBq, BobotStart, PersenStart, BobotCurrent, PersenCurrent, BobotEnd, PersenEnd, StatusRealisasiHd, LastUpdateBy, LastUpdateDate)
                                                        VALUES
                                                        ('".$IdTrRealisasiHd."','".date('Y-m-d')."','".$IdTrPengajuanOwnerHd."','".$IdProjectBqHd."','".$IdProjectDefault."','".$TglAwal."','".$TglAkhir."','".$TotalBobotBq."','".$BobotStart."','".$PersenStart."','".$BobotCurrent."','".$PersenCurrent."','".$BobotEnd."','".$PersenEnd."','a','".$UserId."',now())
                                                    ");
                        if($q6){
                            //echo 'IdTrPengajuanOwnerHd = '.$IdTrPengajuanOwnerHd.'<br><br>';
                            //ambil dulu semua data  tr_project_bq_setup_dt 
                            $q7 = mysqli_query($koneksi,"SELECT
                                                                tr_project_bq_setup_dt.IdSetupDt,
                                                                tr_project_bq_setup_dt.BobotSetupDt AS BobotBq
                                                            FROM
                                                                tr_project_bq_setup_hd,
                                                                tr_project_bq_setup_dt,
                                                                tr_project_bq_hd
                                                            WHERE
                                                                tr_project_bq_setup_hd.IdSetupHd = tr_project_bq_setup_dt.IdSetupHd AND
                                                                tr_project_bq_setup_hd.IdProjectBqHd = '".$IdProjectBqHd."' AND
                                                                tr_project_bq_setup_hd.IdProjectBqHd = tr_project_bq_hd.IdProjectBqHd AND
                                                                tr_project_bq_hd.IdProject = '".$IdProjectDefault."'
                                                        ");
                            $JumlahDataBqDt = mysqli_num_rows($q7);

                            $JumlahBerhasilQ8 = 0;

                            while($data_q7 = mysqli_fetch_array($q7)){
                                $IdSetupDt = $data_q7['IdSetupDt'];
                                $BobotBq = $data_q7['BobotBq'];


                                //START
                                $q101_1 = mysqli_query($koneksi,"SELECT
                                                                    tr_project_progress_pengajuan_hd.IdTrPengajuanHd AS IdTrPengajuanIntern_Start
                                                                FROM
                                                                    tr_project_progress_pengajuan_hd
                                                                WHERE
                                                                    tr_project_progress_pengajuan_hd.IdTrPengajuanOwnerHd < '".$IdTrPengajuanOwnerHd."' 
                                                                ORDER BY 
                                                                    tr_project_progress_pengajuan_hd.TglAwalPengajuanHd desc
                                                                LIMIT 1
                                                            ");
                                
                                $data_q101_1 = mysqli_fetch_array($q101_1);
                                $IdTrPengajuanIntern_Start = $data_q101_1['IdTrPengajuanIntern_Start'];



                                $q101 = mysqli_query($koneksi,"SELECT
                                                                    PersenBobotTerakhir AS PersenBobotTerakhir_Start
                                                                FROM
                                                                    tr_project_progress_pengajuan_dt
                                                                WHERE
                                                                    IdSetupDt = '".$IdSetupDt."' AND
                                                                    IdTrPengajuanHd = '".$IdTrPengajuanIntern_Start."' 
                                                                ");

                                $data_q101 = mysqli_fetch_array($q101);
                                $PersenBobotTerakhir_Start_cek = $data_q101['PersenBobotTerakhir_Start'];
                                

                                if($PersenBobotTerakhir_Start_cek ==''){
                                    $PersenStart = 0;
                                }
                                else {
                                    $PersenStart = $PersenBobotTerakhir_Start_cek;
                                }

                                $BobotStart = ($PersenStart*$BobotBq)/100;

                                /*
                                echo 'IdSetupDt = '.$IdSetupDt.'<br>';
                                echo 'BobotBq = '.$BobotBq.'<br>';
                                echo 'PersenStart = '.$PersenStart.'<br>';
                                echo 'BobotStart = '.$BobotStart.'<br>';
                                */


                                //END
                                $q100_1 = mysqli_query($koneksi,"SELECT
                                                                    tr_project_progress_pengajuan_hd.IdTrPengajuanHd AS IdTrPengajuanIntern_End
                                                                FROM
                                                                    tr_project_progress_pengajuan_hd
                                                                WHERE
                                                                    tr_project_progress_pengajuan_hd.IdTrPengajuanOwnerHd = '".$IdTrPengajuanOwnerHd."' 
                                                                ORDER BY 
                                                                    tr_project_progress_pengajuan_hd.TglAkhirPengajuanHd DESC
                                                                LIMIT 1
                                                            ");
                                
                                $data_q100_1 = mysqli_fetch_array($q100_1);
                                $IdTrPengajuanIntern_End = $data_q100_1['IdTrPengajuanIntern_End'];

                                $q100 = mysqli_query($koneksi,"SELECT
                                                                    PersenBobotTerakhir AS PersenBobotTerakhir_End
                                                                FROM
                                                                    tr_project_progress_pengajuan_dt
                                                                WHERE
                                                                    IdSetupDt = '".$IdSetupDt."' AND
                                                                    IdTrPengajuanHd = '".$IdTrPengajuanIntern_End."' 
                                                            ");
                                $data_q100 = mysqli_fetch_array($q100);
                                $PersenEnd_cek = $data_q100['PersenBobotTerakhir_End'];
                                if($PersenEnd_cek ==''){
                                    $PersenEnd = 0;
                                }
                                else {
                                    $PersenEnd = $PersenEnd_cek;
                                }
                                
                                
                                
                                $BobotEnd = ($PersenEnd*$BobotBq)/100;

                                //echo '$IdTrPengajuanIntern_End bawah= '.$IdTrPengajuanIntern_End.'<br>';
                                //echo 'PersenEnd bawah= '.$PersenEnd.'<br>';

                                //CURENT 
                                $PersenCurent_cek = $PersenEnd - $PersenStart;

                                if($PersenCurent_cek < 0){
                                    $Persen_Curent = 0;
                                }
                                else{
                                    $Persen_Curent = $PersenCurent_cek;
                                }

                                $Bobot_Curent = ($Persen_Curent*$BobotBq)/100;
                                /*
                                echo 'Persen_Curent = '.$Persen_Curent.'<br>';
                                echo 'Bobot_Curent = '.$Bobot_Curent.'<br>';
                                echo '<br>';
                                */


                                //INSERT tr_project_realisasi_dt
                                $q8 = mysqli_query($koneksi,"INSERT INTO
                                                                tr_project_realisasi_dt
                                                                (IdTrRealisasiHd, IdSetupDt, BobotBq, BobotStart, PersenStart, BobotCurrent, PersenCurrent, BobotEnd, PersenEnd, LastUpdateBy, LastUpdateDate)
                                                                VALUES
                                                                ('".$IdTrRealisasiHd."','".$IdSetupDt."','".$BobotBq."','".$BobotStart."','".$PersenStart."','".$Bobot_Curent."','".$Persen_Curent."','".$BobotEnd."','".$PersenEnd."','".$UserId."',now())
                                                            ");
                                if($q8){
                                    $JumlahBerhasilQ8++;
                                }
                                
                                /*
                                echo '$JumlahBerhasilQ8 = '.$JumlahBerhasilQ8.'<br><br>';
                                echo '$IdSetupDt = '.$IdSetupDt.'<br>';
                                echo '$BobotBq = '.$BobotBq.'<br>';
                                echo '$BobotStart = '.$BobotStart.'<br>';
                                echo '$PersenStart = '.$PersenStart.'<br>';
                                echo '$Bobot_Curent = '.$Bobot_Curent.'<br>';
                                echo '$Persen_Curent = '.$Persen_Curent.'<br>';
                                echo '$BobotEnd = '.$BobotEnd.'<br>';
                                echo '$PersenEnd = '.$PersenEnd.'<br>';
                                echo '<br>';
                                */

                            }
                            
                            //echo '$JumlahDataBqDt = '.$JumlahDataBqDt.'<br>';
                            //echo '$JumlahBerhasilQ8 = '.$JumlahBerhasilQ8.'<br>';
                            
                            
                            if($JumlahDataBqDt == $JumlahBerhasilQ8){
                                $q9 = mysqli_query($koneksi,"UPDATE
                                                                tr_project_pengajuanowner_hd
                                                            SET
                                                                StatusPengajuanHd = 'd'
                                                            WHERE
                                                                StatusPengajuanHd = 'c' AND
                                                                IdTrPengajuanOwnerHd = '".$IdTrPengajuanOwnerHd."' AND
                                                                IdProject = '".$IdProjectDefault."'
                                                            ");
                                if($q9){
                                    echo"<script>window.alert ('Realisasi berhasil dibuat !'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";
                                }
                                else {
                                    $gagal_q6 = mysqli_query($koneksi,"DELETE FROM
                                                                    tr_project_realisasi_hd
                                                                WHERE
                                                                    IdTrRealisasiHd = '".$IdTrRealisasiHd."' AND
                                                                    IdTrPengajuanOwnerHd = '".$IdTrPengajuanOwnerHd."' AND
                                                                    IdProjectBqHd = '".$IdProjectBqHd."' AND
                                                                    IdProject = '".$IdProjectDefault."' AND
                                                                    StatusRealisasiHd = 'a' AND
                                                                    LastUpdateBy = '".$UserId."'
                                                            ");
                                    $gagal_q8 = mysqli_query($koneksi,"DELETE FROM
                                                                            tr_project_realisasi_dt
                                                                        WHERE
                                                                            IdTrRealisasiHd = '".$IdTrRealisasiHd."' AND
                                                                            LastUpdateBy = '".$UserId."'
                                                                    ");
                                    $gagal_q9 = mysqli_query($koneksi,"UPDATE
                                                                            tr_project_pengajuanowner_hd
                                                                        SET
                                                                            StatusPengajuanHd = 'c'
                                                                        WHERE
                                                                            StatusPengajuanHd = 'd' AND
                                                                            IdTrPengajuanOwnerHd = '".$IdTrPengajuanOwnerHd."' AND
                                                                            IdProject = '".$IdProjectDefault."'
                                                                        ");

                                    echo"<script>window.alert ('submit gagal, silahkan ulangi kembali 1!'); window.history.go(-1)</script>";
                                }
                            }
                            else{
                                $gagal_q6 = mysqli_query($koneksi,"DELETE FROM
                                                                    tr_project_realisasi_hd
                                                                WHERE
                                                                    IdTrRealisasiHd = '".$IdTrRealisasiHd."' AND
                                                                    IdTrPengajuanOwnerHd = '".$IdTrPengajuanOwnerHd."' AND
                                                                    IdProjectBqHd = '".$IdProjectBqHd."' AND
                                                                    IdProject = '".$IdProjectDefault."' AND
                                                                    StatusRealisasiHd = 'a' AND
                                                                    LastUpdateBy = '".$UserId."'
                                                            ");
                                $gagal_q8 = mysqli_query($koneksi,"DELETE FROM
                                                                        tr_project_realisasi_dt
                                                                    WHERE
                                                                        IdTrRealisasiHd = '".$IdTrRealisasiHd."' AND
                                                                        LastUpdateBy = '".$UserId."'
                                                                ");

                                echo"<script>window.alert ('submit gagal, silahkan ulangi kembali 2!'); window.history.go(-1)</script>";
                            }
                        }
                        else{
                            $gagal_q6 = mysqli_query($koneksi,"DELETE FROM
                                                                    tr_project_realisasi_hd
                                                                WHERE
                                                                    IdTrRealisasiHd = '".$IdTrRealisasiHd."' AND
                                                                    IdTrPengajuanOwnerHd = '".$IdTrPengajuanOwnerHd."' AND
                                                                    IdProjectBqHd = '".$IdProjectBqHd."' AND
                                                                    IdProject = '".$IdProjectDefault."' AND
                                                                    StatusRealisasiHd = 'a' AND
                                                                    LastUpdateBy = '".$UserId."'
                                                            ");
                            
                            echo"<script>window.alert ('submit gagal, silahkan ulangi kembali 3!'); window.history.go(-1)</script>";

                        }
                    }
                    else {
                        echo"<script>window.alert ('Realisasi untuk pengajuan ini sudah pernah dibuat silahkan refresh browser dan ulangi kembali'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";
                    }
            }
            else{
                echo"<script>window.alert ('Status pengajuan claim sudah berubah, anda akan diarahkan ke halaman Claim list'); document.location.href='../../../../../../../media?page=c311&$a'; </script>";
            }
        }

        
        
    

    





?>