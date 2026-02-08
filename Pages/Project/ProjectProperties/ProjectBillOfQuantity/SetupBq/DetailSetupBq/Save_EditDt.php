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
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormEditSetupDt'])); 
    $IdProjectBqHd = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectBqHd_FormEditSetupDt'])); 

    //Tab
    $IdSetupHd_FormEditSetupDt = mysqli_real_escape_string($koneksi, trim($_POST['IdSetupHd_FormEditSetupDt'])); 

    //kontent
    $NmSetupHd_FormEditSetupDt = mysqli_real_escape_string($koneksi, trim($_POST['NmSetupHd_FormEditSetupDt'])); 
    $IdSetupDt_FormEditSetupDt = mysqli_real_escape_string($koneksi, trim($_POST['IdSetupDt_FormEditSetupDt'])); 
    $NmSetupDt_FormEditSetupDt = mysqli_real_escape_string($koneksi, trim($_POST['NmSetupDt_FormEditSetupDt'])); 
    $IdMsItemSat_FormEditSetupDt = mysqli_real_escape_string($koneksi, trim($_POST['IdMsItemSat_FormEditSetupDt'])); 
    $QtySetupDt_FormEditSetupDt = mysqli_real_escape_string($koneksi, trim($_POST['QtySetupDt_FormEditSetupDt'])); 
    $KetSetupDt_FormEditSetupDt = mysqli_real_escape_string($koneksi, trim($_POST['KetSetupDt_FormEditSetupDt'])); 

    //$HargaSatuanDt_FormEditSetupDt_kotor = mysqli_real_escape_string($koneksi, trim($_POST['HargaSatuanDt_FormEditSetupDt'])); 
    //$HargaSatuanDt_FormEditSetupDt = preg_replace('/\D/','',$HargaSatuanDt_FormEditSetupDt_kotor);
    $HargaSatuanDt_FormEditSetupDt = mysqli_real_escape_string($koneksi, trim($_POST['HargaSatuanDt_FormEditSetupDt'])); 

    if($IdProject != '' AND $IdProjectBqHd != '' AND $NmSetupDt_FormEditSetupDt != '' AND $QtySetupDt_FormEditSetupDt >=0 AND $HargaSatuanDt_FormEditSetupDt >= 0){
        //cek status bq apa syudah berrubah
        $q2 = mysqli_query($koneksi,"SELECT
                                            StatusProjectBqHd
                                        FROM
                                            tr_project_bq_hd
                                        WHERE
                                            IdProject = '".$IdProject."' AND
                                            IdProjectBqHd  = '".$IdProjectBqHd."'
                                        ");
        $data_q2 = mysqli_fetch_array($q2);
        $StatusProjectBqHd = $data_q2['StatusProjectBqHd'];

        if($StatusProjectBqHd == 'a'){
            $q3 = mysqli_query($koneksi,"UPDATE
                                            tr_project_bq_setup_dt
                                        SET
                                            NmSetupDt = '".$NmSetupDt_FormEditSetupDt."',
                                            KetSetupDt = '".$KetSetupDt_FormEditSetupDt."',
                                            IdMsItemSat = '".$IdMsItemSat_FormEditSetupDt."',
                                            QtySetupDt = '".$QtySetupDt_FormEditSetupDt."',
                                            HargaSatuanDt = '".$HargaSatuanDt_FormEditSetupDt."',
                                            LastUpdateBy = '".$UserId."',
                                            LastUpdateDate = now()
                                        WHERE
                                            IdSetupDt  = '".$IdSetupDt_FormEditSetupDt."' AND
                                            IdSetupHd = '".$IdSetupHd_FormEditSetupDt."'
                                        ");
            if($q3){
                $TabWindow = $IdSetupHd_FormEditSetupDt;
                ob_start();
                include "../View_SetupBq.php";
                $html = ob_get_contents();
                ob_end_clean();
                            
                $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                '.$NmSetupDt_FormEditSetupDt.' berhasil dieidt pada '.$NmSetupHd_FormEditSetupDt,
                                'html' => $html
                            );
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> transaksi gagal karena status BQ sudah berubah. Silahkan refresh browser !',
            );
        }

    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
        );
    }

    echo json_encode($response);

?>








