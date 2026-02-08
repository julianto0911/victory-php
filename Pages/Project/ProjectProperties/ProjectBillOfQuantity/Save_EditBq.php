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
    

    $IdProjectBqHd_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectBqHd_FormEdit'])); 
    $IdProject_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormEdit'])); 
    $KetProjectBqHd_FormEdit = mysqli_real_escape_string($koneksi, trim($_POST['KetProjectBqHd_FormEdit'])); 

    //cek dulu status 
    $q1 = mysqli_query($koneksi,"SELECT
                                    StatusProjectBqHd
                                FROM
                                    tr_project_bq_hd
                                WHERE
                                    IdProjectBqHd = '".$IdProjectBqHd_FormEdit."' AND
                                    IdProject = '".$IdProject_FormEdit."'
                                ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusProjectBqHd = $data_q1['StatusProjectBqHd'];

    if($StatusProjectBqHd == 'a'){
        //update 
        $q2 = mysqli_query($koneksi,"UPDATE
                                            tr_project_bq_hd
                                        SET
                                            KetProjectBqHd = '".$KetProjectBqHd_FormEdit."',
                                            LastUpdateBy = '".$UserId."',
                                            LastUpdateDate = now()
                                        WHERE
                                            IdProjectBqHd = '".$IdProjectBqHd_FormEdit."' AND
                                            IdProject  = '".$IdProject_FormEdit."' AND
                                            StatusProjectBqHd  = 'a'
                                    ");

        if($q2){
            ob_start();
            include "View_Bq.php";
            $html = ob_get_contents();
            ob_end_clean();
                            
            $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                '.$IdProjectBqHd_FormEdit.' berhasil diedit',
                            'html' => $html
                        );
        }
        else{
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Bill of Quantity gagal diedit, silahkan ulangi kembali !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Bill of Quantity gagal diedit karena status transaksi sudah berubah !',
        );
    }


    echo json_encode($response);


?>