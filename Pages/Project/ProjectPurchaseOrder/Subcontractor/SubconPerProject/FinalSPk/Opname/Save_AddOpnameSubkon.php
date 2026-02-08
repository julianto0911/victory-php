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

    $IdProjectAccess = $_SESSION['IdProjectAccess'];
    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../Function/DatePendek.php');
    include('../../../../../../../Function/CompressImage.php');
    
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAdd'])); 
    $IdSpkSubkonHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonHdDefault_FormAdd'])); 
    $TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormAdd'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdDefault_FormAdd'])); 

    //header
    $TglMulaiOpname = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglMulaiOpname']))); 
    $TglSelesaiOpname = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglSelesaiOpname']))); 
    $CatOpnameHd = mysqli_real_escape_string($koneksi, trim($_POST['CatOpnameHd'])); 

    //Detail
    $JumlahData_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['JumlahData_FormAdd'])); 

    //hutang subkon
    $GrandTotalCn_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['GrandTotalCn_FormAdd'])); 

    if($IdProjectDefault != '' AND $IdSpkSubkonHd != '' AND $TabWindow != '' AND $TglMulaiOpname != '--' AND $TglSelesaiOpname != '--' AND $JumlahData_FormAdd != 'undefined'){
        if($TglMulaiOpname < $TglSelesaiOpname){
            //cek tanggal periode
            $q100 = mysqli_query($koneksi,"SELECT 
                                            MAX(TglSelesaiOpname) AS TglTerakhirOpname
                                        FROM
                                            tr_opname_subkon_hd
                                        WHERE
                                            IdSpkSubkonHd = '".$IdSpkSubkonHd."'
                                        ");

            $data_q100 = mysqli_fetch_array($q100);
            $TglTerakhirOpname = $data_q100['TglTerakhirOpname'];

            if($TglTerakhirOpname != ''){
                $TglAwalPeriodeBaru = date('Y-m-d', strtotime("1 days", strtotime($TglTerakhirOpname)));
            }
            else{
                $TglAwalPeriodeBaru = $TglMulaiOpname;
            }

            if($TglMulaiOpname == $TglAwalPeriodeBaru){
                      
                //install
                $JumlahDataInstallYangDiisi = 0;
                $JumlahVolOpnameKurangDariLastInstall = 0;
                $JumlahLebihDariSpkInstall = 0;

                for($i=1; $i<=$JumlahData_FormAdd; $i++){
                    $IdSpkSubkonDt_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonDt_FormAdd'.$i])); 

                    $LastVolInstall_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['LastVolInstall_FormAdd'.$i])); 
                    $VolOpnameInstall_FormAdd_SdTerakhir = mysqli_real_escape_string($koneksi, trim($_POST['VolOpnameInstall_FormAdd'.$i])); 
                    $VolOpnameInstall_FormAdd = $VolOpnameInstall_FormAdd_SdTerakhir - $LastVolInstall_FormAdd; //current

                    $VolSpk_FormAdd  = mysqli_real_escape_string($koneksi, trim($_POST['VolSpk_FormAdd'.$i])); 
        
                    //install
                        if($VolOpnameInstall_FormAdd_SdTerakhir !=''){
                            $JumlahDataInstallYangDiisi++;
                        }
            
                        if($VolOpnameInstall_FormAdd_SdTerakhir < $LastVolInstall_FormAdd){
                            $JumlahVolOpnameKurangDariLastInstall ++;
                        }

                        if($VolOpnameInstall_FormAdd_SdTerakhir > $VolSpk_FormAdd){
                            $JumlahLebihDariSpkInstall++;
                        }



                }


                if($JumlahDataInstallYangDiisi == $JumlahData_FormAdd){
                        if($JumlahVolOpnameKurangDariLastInstall == 0){
                            if($JumlahLebihDariSpkInstall == 0){
                                
                                   
                                            //cek tanggal periode
                                            $q1 = mysqli_query($koneksi,"SELECT 
                                                                            MAX(TglSelesaiOpname) AS TglTerakhirOpname
                                                                        FROM
                                                                            tr_opname_subkon_hd
                                                                        WHERE
                                                                            IdSpkSubkonHd = '".$IdSpkSubkonHd."'
                                                                        ");
                                            $data_q1 = mysqli_fetch_array($q1);
                                            $TglTerakhirOpname = $data_q1['TglTerakhirOpname'];
                
                                            if($TglTerakhirOpname != ''){
                                                $TglAwalPeriodeBaru = date('Y-m-d', strtotime("1 days", strtotime($TglTerakhirOpname)));
                                            }
                                            else{
                                                $TglAwalPeriodeBaru = $TglMulaiOpname;
                                            }


                                            if($TglMulaiOpname == $TglAwalPeriodeBaru){
                                                //+1 hari dari perionde opname terakhir
                                                        //MEMBUAT NOMOR OTOMATIS
                                                            $tgl = date('Y');
                                                            $query = mysqli_query($koneksi, "SELECT MAX(IdOpnameSubkonHd) as maxid FROM tr_opname_subkon_hd WHERE IdOpnameSubkonHd LIKE 'VUK/SOS/$tgl/%'");
                                                            $result = mysqli_fetch_array($query);
                                                            $maxid = $result['maxid'];
                                                            $no_urut = substr($maxid, -5);
                                                            if ($no_urut == "") {
                                                                $new_urut = 1;
                                                            } else {
                                                                $new_urut = $no_urut + 1;
                                                            }
                                                            $IdOpnameSubkonHd = "VUK/SOS/".$tgl."/".sprintf("%05s", $new_urut);

                                                        //INSERT DATABASE   
                                                            $q2 = mysqli_query($koneksi,"INSERT INTO
                                                                                            tr_opname_subkon_hd
                                                                                            (IdOpnameSubkonHd, TglDoc, IdSpkSubkonHd, TglMulaiOpname, TglSelesaiOpname, CatatanHd, StatusOpnameSubkonHd, InputBy, InputDate)
                                                                                            VALUES
                                                                                            ('".$IdOpnameSubkonHd."','".date('Y-m-d')."','".$IdSpkSubkonHd."','".$TglMulaiOpname."','".$TglSelesaiOpname."','".$CatOpnameHd."','a','".$UserId."',now())
                                                                                        ");

                                                            if($q2){
                                                                //add tr_opname_upah_dt 
                                                                $SisaValidasiPassInstall = 0;
                                                                for($i=1; $i<=$JumlahData_FormAdd; $i++){
                                                                    $IdSpkSubkonDt_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonDt_FormAdd'.$i])); 

                                                                    $LastVolInstall_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['LastVolInstall_FormAdd'.$i])); 
                                                                    $VolOpnameInstall_FormAdd_SdTerakhir = mysqli_real_escape_string($koneksi, trim($_POST['VolOpnameInstall_FormAdd'.$i])); 
                                                                    $VolOpnameInstall_FormAdd = $VolOpnameInstall_FormAdd_SdTerakhir - $LastVolInstall_FormAdd; //current

                                                                    //mengambil volume spk
                                                                        $q3 = mysqli_query($koneksi,"SELECT
                                                                                                        VolSubkonDt AS VolSpk_Dba
                                                                                                    FROM
                                                                                                        tr_spk_subkon_dt
                                                                                                    WHERE
                                                                                                        IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                                                                        IdSpkSubkonDt = '".$IdSpkSubkonDt_FormAdd."' AND
                                                                                                        StatusSubkonDt = 'b'
                                                                                                    ");
                                                                        $data_q3 = mysqli_fetch_array($q3);
                                                                        $VolSpk_Dba = $data_q3['VolSpk_Dba'];

                                                                    
                                                                    //mengambil last opname
                                                                        $q4 = mysqli_query($koneksi,"SELECT
                                                                                                            SUM(tr_opname_subkon_dt.OpnameVolumeInstall) AS TotalLastVolInstall_cek
                                                                                                        FROM
                                                                                                            tr_opname_subkon_dt,
                                                                                                            tr_spk_subkon_dt
                                                                                                        WHERE
                                                                                                            tr_opname_subkon_dt.IdSpkSubkonDt = '".$IdSpkSubkonDt_FormAdd."' AND
                                                                                                            tr_opname_subkon_dt.IdSpkSubkonDt =  tr_spk_subkon_dt.IdSpkSubkonDt AND
                                                                                                            tr_spk_subkon_dt.IdSpkSubkonHd = '".$IdSpkSubkonHd."'                                                 
                                                                                                    ");
                                                                        $data_q4 = mysqli_fetch_array($q4);
                                                                        $TotalLastVolInstall_cek = $data_q4['TotalLastVolInstall_cek'];

                                                                        //install
                                                                            if($TotalLastVolInstall_cek){
                                                                                $TotalLastVolInstall_dba = $TotalLastVolInstall_cek;
                                                                            }
                                                                            else {
                                                                                $TotalLastVolInstall_dba = 0;
                                                                            }
                                                                            $SisaVolInstall_Dba = number_format(($VolSpk_Dba-$TotalLastVolInstall_cek), 2, '.', '');

                                                                            /*
                                                                            if($SisaVolInstall_Dba == ($MaxVolInstall_FormAdd)){
                                                                                if(($SisaVolInstall_Dba) >= ($VolOpnameInstall_FormAdd)){
                                                                                    $SisaValidasiPassInstall++;
                                                                                    //echo 'Install      ';
                                                                                }
                                                                            }
                                                                            */



                                                                        

                                                                }

                                                                    //validasi pass
                                                                    //insert database
                                                                    $JumlahBerhasilq5 = 0;
                                                                    for($i=1; $i<=$JumlahData_FormAdd; $i++){
                                                                        $IdSpkSubkonDt_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonDt_FormAdd'.$i])); 
                                                                        
                                                                        $LastVolInstall_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['LastVolInstall_FormAdd'.$i])); 
                                                                        $VolOpnameInstall_FormAdd_SdTerakhir = mysqli_real_escape_string($koneksi, trim($_POST['VolOpnameInstall_FormAdd'.$i])); 
                                                                        $VolOpnameInstall_FormAdd = $VolOpnameInstall_FormAdd_SdTerakhir - $LastVolInstall_FormAdd; //current

                                                                                                                    
                                                                        $q5 = mysqli_query($koneksi,"INSERT INTO
                                                                                                        tr_opname_subkon_dt
                                                                                                        (IdOpnameSubkonHd, IdSpkSubkonDt, OpnameVolumeInstall)
                                                                                                        VALUES
                                                                                                        ('".$IdOpnameSubkonHd."','".$IdSpkSubkonDt_FormAdd."','".$VolOpnameInstall_FormAdd."')
                                                                                                    ");
                                                                        if($q5){
                                                                            $JumlahBerhasilq5++;
                                                                        }

                                                                    }

                                                                    if($JumlahBerhasilq5 == $JumlahData_FormAdd){
                                                                        //menambahkan hutang mandor
                                                                        $JumlahDataCreditNote_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataCreditNote_FormAdd'])); 

                                                                        $JumlaData_YgDicheck = 0;
                                                                        $JumlaData_BerhasilQ6 = 0;

                                                                        for($j=1; $j<=$JumlahDataCreditNote_FormAdd; $j++){
                                                                            $IdUpahCnDt_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdUpahCnDt_FormAdd'.$j])); 
                
                                                                            if($IdUpahCnDt_FormAdd !=''){
                                                                                $JumlaData_YgDicheck++;
                
                                                                                //update status b --> c
                                                                                $q6 = mysqli_query($koneksi,"UPDATE
                                                                                                                tr_subkon_cn_dt
                                                                                                            SET
                                                                                                                StatusSubkonCnDt = 'c',
                                                                                                                OpnamePotong = '".$IdOpnameSubkonHd."'
                                                                                                            where
                                                                                                                IdSubkonCnDt  = '".$IdUpahCnDt_FormAdd."' AND
                                                                                                                IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                                                                                StatusSubkonCnDt = 'b' 
                                                                                                            ");
                
                                                                                if($q6){
                                                                                    $JumlaData_BerhasilQ6++;
                                                                                }
                                                                            }
                
                                                                        }

                                                                        if($JumlaData_YgDicheck == $JumlaData_BerhasilQ6){
                                                                            ob_start();
                                                                            include "View_OpnameSubkon.php";
                                                                            $html = ob_get_contents();
                                                                            ob_end_clean();
                                                                
                                                                            $response = array(
                                                                                'status' => 'sukses',
                                                                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                                                            Opname Subkon No '.$IdOpnameSubkonHd.' Untuk SPK No '.$IdSpkSubkonHd.' berhasil dibuat.',
                                                                                'html' => $html
                                                                            );
                                                                        }
                                                                        else {
                                                                            //gagal q6
                                                                            for($j=1; $j<=$JumlahDataCreditNote_FormAdd; $j++){
                                                                                $IdUpahCnDt_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdUpahCnDt_FormAdd'.$j])); 
                    
                                                                                    $gagal_q6 = mysqli_query($koneksi,"UPDATE
                                                                                                                            tr_subkon_cn_dt
                                                                                                                        SET
                                                                                                                            StatusSubkonCnDt = 'b',
                                                                                                                            OpnamePotong = null
                                                                                                                        where
                                                                                                                            IdSubkonCnDt  = '".$IdUpahCnDt_FormAdd."' AND
                                                                                                                            IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                                                                                            StatusSubkonCnDt = 'c' 
                                                                                                                        ");    
                                                                                
                                                                            }

                                                                            for($i=1; $i<=$JumlahData_FormAdd; $i++){
                                                                                $IdSpkSubkonDt_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonDt_FormAdd'.$i])); 
                                                                            
                                                                            
                                                                                $gagal_q5 = mysqli_query($koneksi,"DELETE FROM tr_opname_subkon_dt
                                                                                                                    WHERE
                                                                                                                        IdOpnameSubkonHd = '".$IdOpnameSubkonHd."' AND
                                                                                                                        IdSpkSubkonDt = '".$IdSpkSubkonDt_FormAdd."'
                                                                                                                    ");
                                                                            }
            
                                                                            $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                                                                            tr_opname_subkon_hd
                                                                                                        WHERE
                                                                                                            IdOpnameSubkonHd = '".$IdOpnameSubkonHd."' AND
                                                                                                            TglDoc = '".date('Y-m-d')."' AND
                                                                                                            IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                                                                            TglMulaiOpname = '".$TglMulaiOpname."' AND
                                                                                                            TglSelesaiOpname = '".$TglSelesaiOpname."' AND
                                                                                                            CatatanHd = '".$CatOpnameHd."' AND
                                                                                                            StatusOpnameSubkonHd = 'a' AND
                                                                                                            InputBy = '".$UserId."'
                                                                                                    ");
                                                                        

                                                                                $response = array(
                                                                                    'status' => 'gagal',
                                                                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal Silahkan ulangi kembali!',
                                                                                );

                                                                        }
                                                                    }
                                                                    else{
                                                                        for($i=1; $i<=$JumlahData_FormAdd; $i++){
                                                                            $IdSpkSubkonDt_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonDt_FormAdd'.$i])); 
                                                                        
                                                                        
                                                                            $gagal_q5 = mysqli_query($koneksi,"DELETE FROM tr_opname_subkon_dt
                                                                                                                WHERE
                                                                                                                    IdOpnameSubkonHd = '".$IdOpnameSubkonHd."' AND
                                                                                                                    IdSpkSubkonDt = '".$IdSpkSubkonDt_FormAdd."'
                                                                                                                ");
                                                                        }

                                                                        $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                                                                        tr_opname_subkon_hd
                                                                                                    WHERE
                                                                                                        IdOpnameSubkonHd = '".$IdOpnameSubkonHd."' AND
                                                                                                        TglDoc = '".date('Y-m-d')."' AND
                                                                                                        IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                                                                        TglMulaiOpname = '".$TglMulaiOpname."' AND
                                                                                                        TglSelesaiOpname = '".$TglSelesaiOpname."' AND
                                                                                                        CatatanHd = '".$CatOpnameHd."' AND
                                                                                                        StatusOpnameSubkonHd = 'a' AND
                                                                                                        InputBy = '".$UserId."'
                                                                                                ");
                                                                        

                                                                        $response = array(
                                                                            'status' => 'gagal',
                                                                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena ada volume opname yang melebihi max volume sisa SPK, silahkan ulangi validasi lagi 2!',
                                                                        );
                                                                    }
                                                                
                                                            }
                                                            else{
                                                                $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                                                                        tr_opname_subkon_hd
                                                                                                    WHERE
                                                                                                        IdOpnameSubkonHd = '".$IdOpnameSubkonHd."' AND
                                                                                                        TglDoc = '".date('Y-m-d')."' AND
                                                                                                        IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                                                                        TglMulaiOpname = '".$TglMulaiOpname."' AND
                                                                                                        TglSelesaiOpname = '".$TglSelesaiOpname."' AND
                                                                                                        CatatanHd = '".$CatOpnameHd."' AND
                                                                                                        StatusOpnameSubkonHd = 'a' AND
                                                                                                        InputBy = '".$UserId."'
                                                                                                ");

                                                                $response = array(
                                                                    'status' => 'gagal',
                                                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
                                                                );
                                                            }
                                            }
                                            else{
                                                //periode tidak sesuai
                                                $response = array(
                                                    'status' => 'gagal',
                                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Periode akhir opname tercatat tanggal '.datetoindo($TglTerakhirOpname).'. Silahkan pilih periode mulai untuk opname ini tgl '.datetoindo($TglAwalPeriodeBaru).' !',
                                                );
                                            }
                                        
                                                                        
                                
                                
                            }
                            else{
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Ada Progress install yang diisi melebihi volume spk !',
                                );
                            }
                        }
                        else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Ada progress install yang diisi kurang dari progress install periode lalu !',
                            );
                        }
                    
                    
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Ada progress install yang belum diisi !',
                    );
                }
            }
            else {
                //periode tidak sesuai
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Periode akhir opname tercatat tanggal '.datetoindo($TglTerakhirOpname).'. Silahkan pilih periode mulai untuk opname ini tgl '.datetoindo($TglAwalPeriodeBaru).' !',
                );

            }

        }
        else{
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Tanggal selesai opname harus lebih besar dari tanggal mulainya !',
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







    

