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
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAddHd'])); 
    $IdProjectBqHd = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectBqHd_FormAddHd'])); 

    //kontent
    $NmSetupHd_FormAddHd = mysqli_real_escape_string($koneksi, trim($_POST['NmSetupHd_FormAddHd'])); 

    if($IdProject != '' AND $IdProjectBqHd != '' AND $NmSetupHd_FormAddHd != ''){
        //cek nama sumarry pekerjaan tidak boleh doble
        $q1 = mysqli_query($koneksi,"SELECT
                                        IdSetupHd 
                                    FROM
                                        tr_project_bq_setup_hd
                                    WHERE
                                        NmSetupHd = '".$NmSetupHd_FormAddHd."' AND
                                        IdProjectBqHd = '".$IdProjectBqHd."'
                                    ");
        $ada_q1 = mysqli_num_rows($q1);

        if($ada_q1 == 0){
            //insertr database
            $q2 = mysqli_query($koneksi,"INSERT INTO 
                                            tr_project_bq_setup_hd
                                            (NmSetupHd, IdProjectBqHd, LastUpdateBy, LastUpdateDate)
                                            VALUES
                                            ('".ucfirst(strtolower($NmSetupHd_FormAddHd))."','".$IdProjectBqHd."','".$UserId."',now())
                                        ");
            if($q2){
                ob_start();
                include "View_SetupBq.php";
                $html = ob_get_contents();
                ob_end_clean();
                            
                $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                '.$NmSetupHd_FormAddHd.' berhasil ditambahkan pada '.$IdProjectBqHd,
                                'html' => $html
                            );
            }
            else {
                $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                        tr_project_bq_setup_hd
                                                    WHERE
                                                        NmSetupHd = '".$NmSetupHd_FormAddHd."' AND
                                                        IdProjectBqHd = '".$IdProjectBqHd."' AND
                                                        LastUpdateBy = '".$UserId."' 
                                                ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Summary pekerjaan gagal diinput, Silahkan ulangi kembali !',
                );
            }
        }
        else{
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nama pekerjaan sudah ada pada data BQ ini !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi summary pekerjaan !',
        );
    }

    echo json_encode($response);

?>

