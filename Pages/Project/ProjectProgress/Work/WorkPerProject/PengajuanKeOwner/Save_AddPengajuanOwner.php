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

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../Function/DatePendek.php');
    
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAddPengajuanOwner'])); 
    $TabWindow = 2;

    //content
    $TotalBobotBq_FormAddPengajuanOwner = mysqli_real_escape_string($koneksi, trim($_POST['TotalBobotBq_FormAddPengajuanOwner'])); 
    
    $JumlahData = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataProgressIntern_FormAddPengajuanOwner'])); 

    //cek dulu apa masiuh ada progress realisasi yang belum selesai
    $q7 = mysqli_query($koneksi,"SELECT
                                    StatusRealisasiHd
                                FROM
                                    tr_project_realisasi_hd
                                WHERE
                                    IdProject = '".$IdProjectDefault."'
                                ");
    $data_q7 = mysqli_fetch_array($q7);
    $StatusRealisasiHd = $data_q7['StatusRealisasiHd'];


    if($StatusRealisasiHd == 'e' OR $StatusRealisasiHd == ''){

        $JumlahProgressInternYangDipilih = 0;
        for($i=1; $i<=$JumlahData; $i++){
            $IdTrPengajuanHd_FormAddPengajuanOwner = mysqli_real_escape_string($koneksi, trim($_POST['IdTrPengajuanHd_FormAddPengajuanOwner'.$i])); 

            if($IdTrPengajuanHd_FormAddPengajuanOwner != null){
                $JumlahProgressInternYangDipilih++;
            }
        }

        //JIKA DETAIL PROGRESS INTERN TIDAK ADA YANG DIPILIH
        if($JumlahProgressInternYangDipilih > 0 ){
            //add data hd pengajuyan owner tr_project_pengajuanowner_hd
                //create auto numbner document
                $tgl = date('Y');
                $query = mysqli_query($koneksi, "SELECT MAX(IdTrPengajuanOwnerHd) as maxid FROM  tr_project_pengajuanowner_hd WHERE IdTrPengajuanOwnerHd LIKE 'VUK/WIP/$tgl/%'");
                $result = mysqli_fetch_array($query);
                $maxid = $result['maxid'];
                $no_urut = substr($maxid, -5);
                if ($no_urut == "") {
                    $new_urut = 1;
                } else {
                    $new_urut = $no_urut + 1;
                }
                $IdTrPengajuanOwnerHd = "VUK/WIP/" . $tgl . "/" . sprintf("%05s", $new_urut);

            //Mengambil pengajuan ownbder START
                for($i=1; $i<=$JumlahData; $i++){
                    $IdTrPengajuanHdPo = mysqli_real_escape_string($koneksi, trim($_POST['IdTrPengajuanHd_FormAddPengajuanOwner'.$i])); 
            
                    if($IdTrPengajuanHdPo != null){
                        $IdTrPo_Start = $IdTrPengajuanHdPo;

                        //mengambil bobot dan persen START
                        $q1 = mysqli_query($koneksi,"SELECT
                                                        BobotStart AS BobotPo_Start,
                                                        PersenStart AS PersenPo_Start,
                                                        TglAwalPengajuanHd AS TglAwalPo_Start
                                                    FROM
                                                        tr_project_progress_pengajuan_hd
                                                    WHERE
                                                        IdTrPengajuanHd = '".$IdTrPo_Start."' AND
                                                        IdProject  = '".$IdProjectDefault."' AND
                                                        StatusPengajuanHd = 'c'
                                                    ");
                        $data_q1 = mysqli_fetch_assoc($q1);
                        $BobotPo_Start = $data_q1['BobotPo_Start'];
                        $PersenPo_Start = $data_q1['PersenPo_Start'];
                        $TglAwalPo_Start = $data_q1['TglAwalPo_Start'];
                        
                        break;

                    }
                }

            //Mengambil pengajuan ownbder END
                for($j=3; $j>=0; $j--){
                    $IdTrPengajuanHdPoEnd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrPengajuanHd_FormAddPengajuanOwner'.$j])); 

                    if($IdTrPengajuanHdPoEnd != null){
                        $IdTrPo_End = $IdTrPengajuanHdPoEnd;
                        
                        //mengambil bobot dan persen START
                        $q2 = mysqli_query($koneksi,"SELECT
                                                        BobotEnd AS BobotPo_End,
                                                        PersenEnd AS PersenPo_End,
                                                        TglAkhirPengajuanHd AS TglAkhirPengajuanHd_End
                                                    FROM
                                                        tr_project_progress_pengajuan_hd
                                                    WHERE
                                                        IdTrPengajuanHd = '".$IdTrPo_End."' AND
                                                        IdProject  = '".$IdProjectDefault."' AND
                                                        StatusPengajuanHd = 'c'
                                                    ");
                        $data_q2 = mysqli_fetch_assoc($q2);
                        $BobotPo_End = $data_q2['BobotPo_End'];
                        $PersenPo_End = $data_q2['PersenPo_End'];
                        $TglAkhirPo_End = $data_q2['TglAkhirPengajuanHd_End'];

                        break;

                        
                    }
                }

                $BobotPo_Current = $BobotPo_End - $BobotPo_Start;
                $PersenPo_Currrent = $PersenPo_End - $PersenPo_Start;
                    
            //cek tr_project_progress_pengajuan_hd status harus masih == c
                $JumlahStatusMasihC = 0;
                for($i=1; $i<=$JumlahData; $i++){
                    $IdTrPengajuanHd_FormAddPengajuanOwner = mysqli_real_escape_string($koneksi, trim($_POST['IdTrPengajuanHd_FormAddPengajuanOwner'.$i])); 

                    if($IdTrPengajuanHd_FormAddPengajuanOwner != null){
                        $q3 = mysqli_query($koneksi,"SELECT
                                                            StatusPengajuanHd
                                                        FROM
                                                            tr_project_progress_pengajuan_hd
                                                        WHERE
                                                            IdTrPengajuanHd = '".$IdTrPengajuanHd_FormAddPengajuanOwner."' AND
                                                            IdProject = '".$IdProjectDefault."'
                        
                                                    ");

                        $data_q3 = mysqli_fetch_array($q3);
                        $StatusPengajuanHd  = $data_q3['StatusPengajuanHd'];

                        if($StatusPengajuanHd == 'c'){
                            $JumlahStatusMasihC++;
                        }
                    }
                }

                if($JumlahProgressInternYangDipilih == $JumlahStatusMasihC){
                    //update tr_project_progress_pengajuan_hd c --> d
                    $JumlahBerhasilQ4 =0;
                    for($i=1; $i<=$JumlahData; $i++){
                        $IdTrPengajuanHd_FormAddPengajuanOwner = mysqli_real_escape_string($koneksi, trim($_POST['IdTrPengajuanHd_FormAddPengajuanOwner'.$i])); 

                        if($IdTrPengajuanHd_FormAddPengajuanOwner != null){
                            $q4 = mysqli_query($koneksi,"UPDATE
                                                            tr_project_progress_pengajuan_hd
                                                        SET
                                                            StatusPengajuanHd = 'd',
                                                            IdTrPengajuanOwnerHd = '".$IdTrPengajuanOwnerHd."'
                                                        WHERE
                                                            StatusPengajuanHd = 'c' AND
                                                            IdTrPengajuanHd  = '".$IdTrPengajuanHd_FormAddPengajuanOwner."' AND
                                                            IdProject = '".$IdProjectDefault."' 
                                                        "); 
                            if($q4){
                                $JumlahBerhasilQ4++;
                            }

                        }
                    }

                    if($JumlahBerhasilQ4 == $JumlahProgressInternYangDipilih){
                        //insert tr_project_pengajuanowner_hd
                        $q5 = mysqli_query($koneksi,"INSERT INTO tr_project_pengajuanowner_hd
                                                        (IdTrPengajuanOwnerHd, TglPengajuanOwnerHd, IdProject, TglAwal, TglAkhir, TotalBobotBq, BobotStart, PersenStart, BobotCurrent, PersenCurrent, BobotEnd, PersenEnd, StatusPengajuanHd, LastUpdateBy, LastUpdateDate)
                                                        VALUES
                                                        ('".$IdTrPengajuanOwnerHd."','".date('Y-m-d')."','".$IdProjectDefault."','".$TglAwalPo_Start."','".$TglAkhirPo_End."','".$TotalBobotBq_FormAddPengajuanOwner."','".$BobotPo_Start."','".$PersenPo_Start."','".$BobotPo_Current."','".$PersenPo_Currrent."','".$BobotPo_End."','".$PersenPo_End."','a','".$UserId."',now())
                                                    ");

                        if($q5){
                            ob_start();
                            include "../View_WorkPerProject.php";
                            $html = ob_get_contents();
                            ob_end_clean();
                
                            $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                            Pengajuan Progres ke Owner dangan ID '.$IdTrPengajuanOwnerHd.' berhasil dibuat.',
                                'html' => $html
                            );
                        }
                        else {
                            //ggal q4
                            for($i=1; $i<=$JumlahData; $i++){
                                $IdTrPengajuanHd_FormAddPengajuanOwner = mysqli_real_escape_string($koneksi, trim($_POST['IdTrPengajuanHd_FormAddPengajuanOwner'.$i])); 
            
                                if($IdTrPengajuanHd_FormAddPengajuanOwner != null){
                                    $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                                            tr_project_progress_pengajuan_hd
                                                                        SET
                                                                            StatusPengajuanHd = 'c',
                                                                            IdTrPengajuanOwnerHd = null
                                                                        WHERE
                                                                            StatusPengajuanHd = 'd' AND
                                                                            IdTrPengajuanHd  = '".$IdTrPengajuanHd_FormAddPengajuanOwner."' AND
                                                                            IdProject = '".$IdProjectDefault."' 
                                                                        "); 
                                }
                            }

                            //ggal q5
                            $gagal_q5 = mysqli_query($koneksi,"DELETE FROM
                                                                    tr_project_pengajuanowner_hd
                                                                WHERE
                                                                    IdTrPengajuanOwnerHd = '".$IdTrPengajuanOwnerHd."' AND
                                                                    IdProject = '".$IdProjectDefault."' AND
                                                                    TglAwal = '".$TglAwalPo_Start."' AND
                                                                    TglAkhir = '".$TglAkhirPo_End."' AND
                                                                    StatusPengajuanHd = 'a' AND
                                                                    LastUpdateBy = '".$UserId."'
                                                                ");

                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali 1!',
                            );
                        }
                    }
                    else {
                        //ggal q4
                        for($i=1; $i<=$JumlahData; $i++){
                            $IdTrPengajuanHd_FormAddPengajuanOwner = mysqli_real_escape_string($koneksi, trim($_POST['IdTrPengajuanHd_FormAddPengajuanOwner'.$i])); 
        
                            if($IdTrPengajuanHd_FormAddPengajuanOwner != null){
                                $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                                        tr_project_progress_pengajuan_hd
                                                                    SET
                                                                        StatusPengajuanHd = 'c',
                                                                        IdTrPengajuanOwnerHd = null
                                                                    WHERE
                                                                        StatusPengajuanHd = 'd' AND
                                                                        IdTrPengajuanHd  = '".$IdTrPengajuanHd_FormAddPengajuanOwner."' AND
                                                                        IdProject = '".$IdProjectDefault."' 
                                                                    "); 
                            }
                        }
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali 2!',
                        );
                    }
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Pengajuan tidak dapat dibuat karena ada status progress intern yang sudah berubah. Silahkan refresh browser dan ulangi kembali !',
                    );
                }
        }
        else{
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Minimal 1 document dipilih !',
            );
        }
    }
    else{
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Masih ada transaksi realisasi progress yang belum selesai. Silahkan selesaikan dulu !'.$IdProjectDefault,
        );
    }

    echo json_encode($response);
    
?>