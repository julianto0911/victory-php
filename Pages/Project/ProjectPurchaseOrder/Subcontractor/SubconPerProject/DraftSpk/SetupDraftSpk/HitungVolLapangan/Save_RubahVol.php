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

    include('../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormRubahVol'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHd_FormRubahVol'])); 

    //detail
    $IdDraftDt_FormRubahVol = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftDt_FormRubahVol'])); 
    $KdPekerjaan_FormRubahVol = mysqli_real_escape_string($koneksi, trim($_POST['KdPekerjaan_FormRubahVol'])); 
    $NmPekerjaan_FormRubahVol = mysqli_real_escape_string($koneksi, trim($_POST['NmPekerjaan_FormRubahVol'])); 
    $Vol_FormRubahVol = mysqli_real_escape_string($koneksi, trim($_POST['Vol_FormRubahVol'])); 
    $IdMsSatuanRubah_FormRubahVol = mysqli_real_escape_string($koneksi, trim($_POST['IdMsSatuanRubah_FormRubahVol'])); 
    $IdTaskHd_FormRubahVol = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormRubahVol'])); 

    //echo 'IdTaskHd_FormRubahVol = '.$IdTaskHd_FormRubahVol.'<br>';
    $StatusSubkonHd = 'p';

    
    if($IdTaskHd_FormRubahVol != 0){
        if($IdProjectDefault != '' AND $IdDraftHd != '' AND $IdDraftDt_FormRubahVol != '' AND $KdPekerjaan_FormRubahVol != '' AND $NmPekerjaan_FormRubahVol != '' AND $Vol_FormRubahVol != '' AND $IdMsSatuanRubah_FormRubahVol != 'null'){
            //cek status dulu
            $q1 = mysqli_query($koneksi,"SELECT
                                            StatusSubkonHd
                                        FROM    
                                            tr_spk_subkon_hd
                                        WHERE
                                            IdSpkSubkonHd  = '".$IdDraftHd."' AND
                                            IdProject = '".$IdProjectDefault."' AND
                                            KdMsCoaProjectHd = 3
                                        ");

            $data_q1 = mysqli_fetch_assoc($q1);
            $StatusDraftDt =  $data_q1['StatusSubkonHd'];

            if($StatusDraftDt == 'p'){
                //rubah
                $q2 = mysqli_query($koneksi,"UPDATE
                                                tr_spk_subkon_dt
                                            SET
                                                VolLap = '".$Vol_FormRubahVol."',
                                                IdMsSatuanSubkonDt = '".$IdMsSatuanRubah_FormRubahVol."',
                                                LastInputBy = '".$UserId."',
                                                LastInputDate = now()
                                            WHERE
                                                IdSpkSubkonDt  = '".$IdDraftDt_FormRubahVol."' AND
                                                IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                StatusSubkonDt = 'm'
                                            ");
                if($q2){
                    ob_start();
                    include "../View_SetupPekerjaan.php";
                    $html = ob_get_contents();
                    ob_end_clean();
            
                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                    Volume pekerjaan '.$KdPekerjaan_FormRubahVol.' - '.$NmPekerjaan_FormRubahVol.' berhasil dirubah',
                        'html' => $html
                    );
                }
                else{
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Rubah volume gagal, silahkan ualngi kembali !',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Rubah volume gagal karena status transaksi ini sudah berubah !',
                );
            }
    
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Volume tidak boleh kosong !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan lakukan perubahan melalui task !',
        );
    }

    echo json_encode($response);
?>