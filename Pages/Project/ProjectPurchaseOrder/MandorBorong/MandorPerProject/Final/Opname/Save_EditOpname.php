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
    
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_DefaultFormEdit'])); 
    $IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DefaultFormEdit'])); 
    $TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormEdit'])); 

    //header
    $IdOpnameUpahHd_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_FormEdit'])); 
    $CatatanHd_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['CatatanHd_FormEdit'])); 
    $JumlahPekerja_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['JumlahPekerja_FormEdit'])); 

    //detail pekerjaan
    $JumlahData_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['JumlahData_FormEdit'])); 


    if($IdProjectDefault != '' AND $IdSpkUpahHd != '' AND $TabWindow != '' AND $IdOpnameUpahHd_FormEdit != '' AND $JumlahPekerja_FormEdit > 0){
        //cek dulu status opname
        $q1 = mysqli_query($koneksi,"SELECT
                                            StatusOpnameUpahHd
                                        FROM
                                            tr_opname_upah_hd
                                        WHERE
                                            IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                            IdOpnameUpahHd  = '".$IdOpnameUpahHd_FormEdit."'
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusOpnameUpahHd = $data_q1['StatusOpnameUpahHd'];

        if($StatusOpnameUpahHd == 'a'){

            $Jumlah_VolOpname_FormEdit_SdTerakhir_YangKosong = 0;
            $Jumlah_VolOpname_FormEdit_SdTerakhir_YangMelebihiSpk = 0;
            $Jumlah_VolOpname_FormEdit_SdTerakhir_YangLebihKecilDariSpk = 0;

            for($i=1; $i<=$JumlahData_FormEdit; $i++){
                $IdSpkUpahDt_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahDt_FormEdit'.$i])); 
                $IdOpnameUpahDt_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahDt_FormEdit'.$i]));  
                $VolSpk_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['VolSpk_FormEdit'.$i]));
                $LastVol_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['LastVol_FormEdit'.$i]));
                $VolOpname_FormEdit_SdTerakhir = mysqli_real_escape_string($koneksi, trim($_POST['VolOpname_FormEdit'.$i]));
                $VolOpname_FormEdit = $VolOpname_FormEdit_SdTerakhir - $LastVol_FormEdit;
                
        
                //ada col sampai hari ini yang berlum terisi
                if($VolOpname_FormEdit_SdTerakhir == ''){
                    $Jumlah_VolOpname_FormEdit_SdTerakhir_YangKosong++;
                }

                //vol yang diisi melebihi spk
                if($VolOpname_FormEdit_SdTerakhir > $VolSpk_FormEdit){
                    $Jumlah_VolOpname_FormEdit_SdTerakhir_YangMelebihiSpk++;
                }

                //vol yang diisi kurang dari sampai periode lalu
                if($VolOpname_FormEdit_SdTerakhir < $LastVol_FormEdit){
                    $Jumlah_VolOpname_FormEdit_SdTerakhir_YangLebihKecilDariSpk++;
                }

            }

            if($Jumlah_VolOpname_FormEdit_SdTerakhir_YangKosong == 0){
                if($Jumlah_VolOpname_FormEdit_SdTerakhir_YangMelebihiSpk == 0){
                    if($Jumlah_VolOpname_FormEdit_SdTerakhir_YangLebihKecilDariSpk == 0){
                        //UPDATE DATANASE tr_opname_upah_hd
                        $q2 = mysqli_query($koneksi,"UPDATE 
                                                        tr_opname_upah_hd
                                                    SET
                                                        CatatanHd = '".$CatatanHd_FormEdit."',
                                                        InputBy = '".$UserId."',
                                                        InputDate = now(),
                                                        JumlahTukang = '".$JumlahPekerja_FormEdit."'
                                                    WHERE
                                                        IdOpnameUpahHd  = '".$IdOpnameUpahHd_FormEdit."' AND
                                                        IdSpkUpahHd  = '".$IdSpkUpahHd."' and
                                                        StatusOpnameUpahHd = 'a'
                                                ");
                        if($q2){

                            $JumlahBerhasilq5 = 0;
                            for($i=1; $i<=$JumlahData_FormEdit; $i++){
                                $IdSpkUpahDt_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahDt_FormEdit'.$i])); 
                                $IdOpnameUpahDt_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahDt_FormEdit'.$i]));  
                                $VolSpk_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['VolSpk_FormEdit'.$i]));
                                $LastVol_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['LastVol_FormEdit'.$i]));
                                $VolOpname_FormEdit_SdTerakhir = mysqli_real_escape_string($koneksi, trim($_POST['VolOpname_FormEdit'.$i]));
                                $VolOpname_FormEdit = $VolOpname_FormEdit_SdTerakhir - $LastVol_FormEdit;

                                $q5 = mysqli_query($koneksi,"UPDATE
                                                                    tr_opname_upah_dt
                                                                SET
                                                                    OpnameVolume = '".$VolOpname_FormEdit."'
                                                                WHERE
                                                                    IdOpnameUpahDt = '".$IdOpnameUpahDt_FormEdit."' AND
                                                                    IdOpnameUpahHd = '".$IdOpnameUpahHd_FormEdit."' AND
                                                                    IdSpkUpahDt = '".$IdSpkUpahDt_FormEdit."'                         
                                                            ");
                                if($q5){
                                    $JumlahBerhasilq5++;
                                }
                            }

                            if($JumlahBerhasilq5 == $JumlahData_FormEdit){
                                //hutang mandor
                                $JumlahDataCreditNote_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataCreditNote_FormEdit'])); 
                                $JumlahYangDiCheck = 0;
                                $JumlahBerhasilQ6 = 0;
                                
                                for($j=1; $j<=$JumlahDataCreditNote_FormEdit; $j++){
                                    $Checklist = mysqli_real_escape_string($koneksi, trim($_POST['Checklist'.$j])); 
                                    $IdUpahCnDt_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['IdUpahCnDt_FormEdit'.$j])); 

                                    if($Checklist == true){
                                        $JumlahYangDiCheck++;

                                        //jika data dicheck
                                        $q6 = mysqli_query($koneksi,"UPDATE
                                                                        tr_upah_cn_dt
                                                                    SET
                                                                        StatusUpahCnDt = 'c',
                                                                        OpnamePotong = '".$IdOpnameUpahHd_FormEdit."'
                                                                    where
                                                                        IdUpahCnDt  = '".$IdUpahCnDt_FormEdit."' AND
                                                                        IdSpkUpahHd = '".$IdSpkUpahHd."' 
                                                                    ");
                                        if($q6){
                                            $JumlahBerhasilQ6++;
                                        }

                                    }
                                    else {
                                        //jika data tidak dicheck
                                        $q6 = mysqli_query($koneksi,"UPDATE
                                                                        tr_upah_cn_dt
                                                                    SET
                                                                        StatusUpahCnDt = 'b',
                                                                        OpnamePotong = null
                                                                    where
                                                                        IdUpahCnDt  = '".$IdUpahCnDt_FormEdit."' AND
                                                                        IdSpkUpahHd = '".$IdSpkUpahHd."' 
                                                                    ");
                                                                

                                    }
                                }

                                if($JumlahBerhasilQ6 == $JumlahYangDiCheck){
                                    ob_start();
                                    include "View_OpnameUpah.php";
                                    $html = ob_get_contents();
                                    ob_end_clean();
                        
                                    $response = array(
                                        'status' => 'sukses',
                                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                    Opname SPK Upah No '.$IdOpnameUpahHd_FormEdit.' Untuk SPK No '.$IdSpkUpahHd.' berhasil diedit.',
                                        'html' => $html
                                    );
                                }
                                else {
                                
                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Edit data gagal, silahkan refresh browser dan ulangi kembali!',
                                    );
                                }  
                            }
                            else {
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Edit data gagal, silahkan refresh browser dan ulangi kembali!',
                                );
                            }
                        }
                        else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Edit data gagal, silahkan refresh browser dan ulangi kembali !',
                            );
                        }
                    }
                    else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Ada volume sampai hari ini yang diisi lebih kecil dari volume sampai dengan periode lalu !',
                        );
                    }
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Ada volume sampai hari ini yang diisi melebihi spk !',
                    );
                }
            }
            else{
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Ada volume sampai hari ini yang belum diisi !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Opname tidak dapat diedit karena status sudah berubah !',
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