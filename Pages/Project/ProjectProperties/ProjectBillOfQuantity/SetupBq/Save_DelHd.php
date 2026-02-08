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
    

    if(isset($_POST['CheckDulu_FormDelHd'])){
        //default
        $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormDelHd'])); 
        $IdProjectBqHd = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectBqHd_FormDelHd'])); 

        //kontent
        $IdSetupHd_FormDelHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSetupHd_FormDelHd'])); 
        $NmSetupHd_FormDelHd = mysqli_real_escape_string($koneksi, trim($_POST['NmSetupHd_FormDelHd'])); 

        //cek dulu bq
        $q1 = mysqli_query($koneksi,"SELECT
                                        StatusProjectBqHd
                                    FROM
                                        tr_project_bq_hd
                                    WHERE
                                        IdProjectBqHd = '".$IdProjectBqHd."' AND
                                        IdProject = '".$IdProject."'
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusProjectBqHd = $data_q1['StatusProjectBqHd'];

        if($StatusProjectBqHd == 'a'){
            //delete tr_project_bq_setup_dt
            $q2 = mysqli_query($koneksi,"DELETE FROM
                                            tr_project_bq_setup_dt
                                        WHERE
                                            IdSetupHd = '".$IdSetupHd_FormDelHd."'
                                        ");
            
            //delete tr_project_bq_setup_hd
            $q3 = mysqli_query($koneksi,"DELETE FROM
                                            tr_project_bq_setup_hd
                                        WHERE
                                            IdSetupHd = '".$IdSetupHd_FormDelHd."' AND
                                            IdProjectBqHd = '".$IdProjectBqHd."'
                                        ");

            if($q2 and $q3){
                ob_start();
                include "View_SetupBq.php";
                $html = ob_get_contents();
                ob_end_clean();
                            
                $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                Summary pekerjaan '.strtoupper($NmSetupHd_FormDelHd).' berhasil dihapus dari '.$IdProjectBqHd,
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete data gagal karena status BQ sudah berubah !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui syarat dan ketentuan dulu !',
        );
    }

    echo json_encode($response);

?>
