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
    include('../../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormEditHd'])); 
    $IdProjectBqHd = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectBqHd_FormEditHd'])); 

    //Tab
    $IdSetupHd_FormEditHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSetupHd_FormEditHd'])); 

    //kontent
    $NmSetupHd_FormEditHd = mysqli_real_escape_string($koneksi, trim($_POST['NmSetupHd_FormEditHd'])); 

    if($NmSetupHd_FormEditHd != ''){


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
                                            tr_project_bq_setup_hd
                                        SET
                                            NmSetupHd = '".$NmSetupHd_FormEditHd."'
                                        WHERE
                                            IdSetupHd = '".$IdSetupHd_FormEditHd."' AND
                                            IdProjectBqHd = '".$IdProjectBqHd."'
                                        ");
            if($q3){
                $TabWindow = $NmSetupHd_FormEditHd;
                ob_start();
                include "View_SetupBq.php";
                
                $html = ob_get_contents();
                        ob_end_clean();
                                    
                $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                            '.$NmSetupHd_FormEditHd.' berhasil dirubah pada '.$IdProjectBqHd,
                                'html' => $html
                            );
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> transaksi gagal karena status BQ sudah berubah. Silahkan refresh browser !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Summary Pekerjaan tidak boleh kosong !',
        );
    }


    echo json_encode($response);

?>