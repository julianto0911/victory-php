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
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormEdit'])); 
    $IdSpkSubkonHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonHdDefault_FormEdit'])); 
    $TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormEdit'])); 
    $IdTaskHd =  mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdDefault_DefaultFormEdit'])); 

    //detail
    $CatOpnameHd = mysqli_real_escape_string($koneksi, trim($_POST['CatatanHd_FormEdit']));
    $IdOpnameUpahHd_FormEdit  = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_FormEdit']));


    //Detail
    $JumlahData_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['JumlahData_FormAdd'])); 

    //install
    $JumlahDataInstallYangDiisi = 0;
    $JumlahMelewatiMaxVolInstall = 0;
    $JumlahVolOpnameDiisiNolInstall = 0;
    $JumlahVolOpnameKurangDariLastInstall = 0;

    //supply
    $JumlahDataSupplyYangDiisi = 0;
    $JumlahMelewatiMaxVolSupply = 0;
    $JumlahVolOpnameDiisiNolSupply = 0;

    for($i=1; $i<=$JumlahData_FormAdd; $i++){
        $IdSpkSubkonDt_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonDt_FormAdd'.$i])); 
        $VolSpk_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['VolSpk_FormAdd'.$i])); 

        $LastVolInstall_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['LastVolInstall_FormAdd'.$i])); 
        $VolOpnameInstall_FormAdd_SdTerakhir = mysqli_real_escape_string($koneksi, trim($_POST['VolOpnameInstall_FormAdd'.$i])); 
        $VolOpnameInstall_FormAdd = $VolOpnameInstall_FormAdd_SdTerakhir - $LastVolInstall_FormAdd; //current

        $MaxVolInstall_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['MaxVolInstall_FormAdd'.$i])); 
        
        //echo 'VolOpnameInstall_FormAdd_SdTerakhir = '.$VolOpnameInstall_FormAdd_SdTerakhir.'<br>';

        //install
        if($VolOpnameInstall_FormAdd_SdTerakhir !=''){
            $JumlahDataInstallYangDiisi++;
        }

        if($VolOpnameInstall_FormAdd_SdTerakhir > $VolSpk_FormAdd){
            $JumlahMelewatiMaxVolInstall ++;
        }

        if($VolOpnameInstall_FormAdd_SdTerakhir == 0){
            $JumlahVolOpnameDiisiNolInstall++;
        }

        if($VolOpnameInstall_FormAdd_SdTerakhir < $LastVolInstall_FormAdd){
            $JumlahVolOpnameKurangDariLastInstall ++;
        }         
    }

    

    if($JumlahData_FormAdd == $JumlahDataInstallYangDiisi){
        if($JumlahMelewatiMaxVolInstall == 0){
            if($JumlahVolOpnameDiisiNolInstall < $JumlahData_FormAdd){

                //echo 'JumlahVolOpnameDiisiNolInstall = '.$JumlahVolOpnameDiisiNolInstall.'<br>';
                //echo 'JumlahData_FormAdd = '.$JumlahData_FormAdd.'<br>';

                if($JumlahVolOpnameKurangDariLastInstall == 0){
                    //cek statis tr_opname_subkon_hd == a
                    $q100 = mysqli_query($koneksi,"SELECT
                                                        StatusOpnameSubkonHd
                                                    FROM
                                                        tr_opname_subkon_hd
                                                    WHERE
                                                        IdOpnameSubkonHd = '".$IdOpnameUpahHd_FormEdit."' AND
                                                        IdSpkSubkonHd = '".$IdSpkSubkonHd."'
                                                    ");
                    $data_q100 = mysqli_fetch_assoc($q100);
                    $StatusOpnameSubkonHd = $data_q100['StatusOpnameSubkonHd'];

                    if($StatusOpnameSubkonHd == 'a'){
                        //mengubah tr_opname_subkon_dt 
                        $GtTotalOpname = 0;
                        for($i=1; $i<=$JumlahData_FormAdd; $i++){
                            $IdSpkSubkonDt_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonDt_FormAdd'.$i])); 
                            $IdOpnameSubkonDt_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameSubkonDt_FormAdd'.$i])); 

                            $LastVolInstall_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['LastVolInstall_FormAdd'.$i])); 
                            $VolOpnameInstall_FormAdd_SdTerakhir = mysqli_real_escape_string($koneksi, trim($_POST['VolOpnameInstall_FormAdd'.$i])); 
                            $VolOpnameInstall_FormAdd = $VolOpnameInstall_FormAdd_SdTerakhir - $LastVolInstall_FormAdd; //current

                            $MaxVolInstall_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['MaxVolInstall_FormAdd'.$i])); 


                            $RubahOpSuDt = mysqli_query($koneksi,"UPDATE
                                                                        tr_opname_subkon_dt
                                                                    SET
                                                                        OpnameVolumeInstall = '".$VolOpnameInstall_FormAdd."'
                                                                    WHERE
                                                                        IdOpnameSubkonDt = '".$IdOpnameSubkonDt_FormAdd."' AND
                                                                        IdOpnameSubkonHd = '".$IdOpnameUpahHd_FormEdit."' AND
                                                                        IdSpkSubkonDt = '".$IdSpkSubkonDt_FormAdd."' 
                                                                ");

                            $q101 = mysqli_query($koneksi,"SELECT
                                                                DppSatuan
                                                            FROM
                                                                tr_spk_subkon_dt
                                                            WHERE
                                                                IdSpkSubkonDt = '".$IdSpkSubkonDt_FormAdd."' AND
                                                                IdSpkSubkonHd = '".$IdSpkSubkonHd."' 
                                                        ");
                                $data_q101 = mysqli_fetch_assoc($q101);
                                $DppSatuan = $data_q101['DppSatuan'];

                            $TotalOpname = $DppSatuan*$VolOpnameInstall_FormAdd;
                            $GtTotalOpname = $GtTotalOpname + $TotalOpname;

                        }

                        //Credit Note
                        $JumlahDataCreditNote_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataCreditNote_FormEdit'])); 

                        $GtTotalCn = 0;
                        for($j=1; $j<=$JumlahDataCreditNote_FormEdit; $j++){
                            $Checklist = mysqli_real_escape_string($koneksi, trim($_POST['Checklist'.$j])); 
                            $IdUpahCnDt_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['IdUpahCnDt_FormEdit'.$j])); 
                            $TotalUpahCnDt_FormEdit  = mysqli_real_escape_string($koneksi, trim($_POST['TotalUpahCnDt_FormEdit'.$j])); 

                            if($Checklist == true){
                                $JumlahYangDiCheck++;

                                //jika data dicheck
                                $q6 = mysqli_query($koneksi,"UPDATE
                                                                tr_subkon_cn_dt
                                                            SET
                                                                StatusSubkonCnDt = 'c',
                                                                OpnamePotong = '".$IdOpnameUpahHd_FormEdit."'
                                                            where
                                                                IdSubkonCnDt  = '".$IdUpahCnDt_FormEdit."' AND
                                                                IdSpkSubkonHd = '".$IdSpkSubkonHd."' 
                                                            ");
                                if($q6){
                                    $JumlahBerhasilQ6++;
                                }

                                $GtTotalCn = $$GtTotalCn + $TotalUpahCnDt_FormEdit;
                            }
                            else {
                                //jika data tidak dicheck
                                $q6 = mysqli_query($koneksi,"UPDATE
                                                                tr_subkon_cn_dt
                                                            SET
                                                                StatusSubkonCnDt = 'b',
                                                                OpnamePotong = null
                                                            where
                                                                IdSubkonCnDt  = '".$IdUpahCnDt_FormEdit."' AND
                                                                IdSpkSubkonHd = '".$IdSpkSubkonHd."' 
                                                            ");
                            }
                        }



                        //update tr_opname_subkon_hd
                        $RubahOpSuHd = mysqli_query($koneksi,"UPDATE
                                                                    tr_opname_subkon_hd
                                                                SET
                                                                    TotalInstall = '".$GtTotalOpname."',
                                                                    TotalOpname = '".$GtTotalOpname."',
                                                                    TotalPotongCn = '".$GtTotalCn."',
                                                                    InputBy = '".$UserId."',
                                                                    InputDate = now()
                                                                WHERE
                                                                    IdOpnameSubkonHd = '".$IdOpnameUpahHd_FormEdit."' and
                                                                    IdSpkSubkonHd = '".$IdSpkSubkonHd."' and
                                                                    StatusOpnameSubkonHd = 'a'
                                                            ");
                        if($RubahOpSuHd){
                            ob_start();
                            include "View_OpnameSubkon.php";
                            $html = ob_get_contents();
                            ob_end_clean();
                
                            $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                            Opname Subkon No '.$IdOpnameUpahHd_FormEdit.' Untuk SPK No '.$IdSpkSubkonHd.' berhasil diedit.',
                                'html' => $html
                            );
                        }
                        else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Edit gagal karena status sudah berubah ! ',
                            );
                        }
                    }
                    else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Edit gagal karena status sudah berubah ! ',
                        );
                    }
                }
                else{
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Ada volume instal yang diisi kurang dari volume periode lalu ! '.$JumlahVolOpnameKurangDariLastInstall,
                    );
                }


            }
            else{
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Opname tidak dapat dilanjutkan karena volume diisi nol semua !',
                );
            }
                
                
        }
        else{
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Ada opname volume install yang melewati max volume yang tersedia !',
            );
        }
        
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi semua opname volume Install 0!',
        );
    }

    echo json_encode($response);

?>