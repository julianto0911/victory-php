<?php
    session_start();
    //mengambil session login
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdSysUserLoc = $_SESSION['IdSysUserLoc'];

    $IdMenu = $_SESSION['IdMenu'];
    $ValidasiAccess = $_SESSION['ValidasiAccess'];
    $ValidasiInput = $_SESSION['ValidasiInput'];
    $ValidasiPost = $_SESSION['ValidasiPost'];
    $ValidasiApprove = $_SESSION['ValidasiApprove'];

    include('../../../../Connection/DbaConnection.php');
    include('../../../../Library/inc.session.php');
    include('../../../../Function/DateToIndo.php');
    include('../../../../Function/TglMysql_Vuk.php');
    include('../../../../Function/Enkripsi/function.php');
    include('../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    if(isset($_POST['CheckDulu_FormDel'])){
        $IdProjectBqHd_FormDel = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectBqHd_FormDel'])); 
        $IdProject_FormDel = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormDel'])); 

        //cek status bq 
        $q1 = mysqli_query($koneksi,"SELECT
                                        StatusProjectBqHd
                                    FROM
                                        tr_project_bq_hd
                                    WHERE
                                        IdProjectBqHd = '".$IdProjectBqHd_FormDel."' AND
                                        IdProject = '".$IdProject_FormDel."'
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusProjectBqHd = $data_q1['StatusProjectBqHd'];

        if($StatusProjectBqHd == 'a'){         
            $q2 = mysqli_query($koneksi,"SELECT
                                                IdSetupHd 
                                            FROM
                                                tr_project_bq_setup_hd
                                            WHERE
                                                IdProjectBqHd = '".$IdProjectBqHd_FormDel."'           
                                        ");
            while($data_q2 = mysqli_fetch_array($q2)){
                $IdSetupHd = $data_q2['IdSetupHd'];

                //delete from tr_project_bq_setup_dt
                $q3 = mysqli_query($koneksi,"DELETE FROM
                                                tr_project_bq_setup_dt
                                            WHERE
                                                IdSetupHd = '".$IdSetupHd."'
                                            ");
            }

            //delete tr_project_bq_setup_hd
            $q4 = mysqli_query($koneksi,"DELETE FROM
                                            tr_project_bq_setup_hd
                                        WHERE
                                            IdProjectBqHd = '".$IdProjectBqHd_FormDel."'
                                        ");

            //delete tr_project_bq_hd
            $q5 = mysqli_query($koneksi,"DELETE FROM
                                            tr_project_bq_hd
                                        WHERE
                                            IdProjectBqHd = '".$IdProjectBqHd_FormDel."' and
                                            IdProject = '".$IdProject_FormDel."' and
                                            StatusProjectBqHd = 'a'
                                        ");

            if($q5){
                ob_start();
                include "View_Bq.php";
                $html = ob_get_contents();
                ob_end_clean();
                            
                $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                            '.$IdProjectBqHd.' berhasil dihapus',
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete BQ gagal karena status BQ sudah berubah !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui term & Cond dulu !',
        );
    }

    echo json_encode($response);

?>