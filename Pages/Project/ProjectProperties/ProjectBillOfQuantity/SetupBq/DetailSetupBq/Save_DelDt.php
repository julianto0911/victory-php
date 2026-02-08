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
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormDelSetupDt'])); 
    $IdProjectBqHd = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectBqHd_FormDelSetupDt'])); 

    //Tab
    $IdSetupHd_del_FormAddDt = mysqli_real_escape_string($koneksi, trim($_POST['IdSetupHd_del_FormAddDt'])); 

    //konten
    $NmSetupDt_FormDelSetupDt = mysqli_real_escape_string($koneksi, trim($_POST['NmSetupDt_FormDelSetupDt'])); 
    $IdSetupDt_FormDelSetupDt = mysqli_real_escape_string($koneksi, trim($_POST['IdSetupDt_FormDelSetupDt'])); 

    //cek dulu stqatua bq == a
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
        //delete
        $q2 = mysqli_query($koneksi,"DELETE FROM
                                        tr_project_bq_setup_dt
                                    WHERE
                                        IdSetupDt = '".$IdSetupDt_FormDelSetupDt."' AND
                                        IdSetupHd = '".$IdSetupHd_del_FormAddDt."'
                                    ");
        if($q2){
            $TabWindow = $IdSetupHd_del_FormAddDt;
            ob_start();
            include "../View_SetupBq.php";
            $html = ob_get_contents();
                    ob_end_clean();
                                
            $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                            '.$NmSetupDt_FormDelSetupDt.' berhasil dihapus dari Bq No '.$IdProjectBqHd,
                            'html' => $html
                         );
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> transaksi gagal, silahkan ulangi kembali !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> transaksi gagal karena status BQ sudah berubah. Silahkan refresh browser !',
        );
    }

    echo json_encode($response);

?>