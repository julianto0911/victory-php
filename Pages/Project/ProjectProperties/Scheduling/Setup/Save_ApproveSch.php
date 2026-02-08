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
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormApprove'])); 
    $IdSchHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSchHd_FormApprove'])); 

    $NmProject_FormApprove = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormApprove'])); 

    if(isset($_POST['CheckDulu_ApproveSch'])){
        $q1 = mysqli_query($koneksi,"SELECT
                                        StatusProjectSchHd
                                    FROM
                                        tr_project_sch_hd
                                    WHERE
                                        IdSchHd = '".$IdSchHd."' AND
                                        IdProject = '".$IdProject."'       
                                ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusProjectSchHd = $data_q1['StatusProjectSchHd'];

        if($StatusProjectSchHd == 'b'){
            $q2 = mysqli_query($koneksi,"UPDATE
                                            tr_project_sch_hd
                                        SET
                                            StatusProjectSchHd = 'c',
                                            ApproveBy = '".$UserId."',
                                            ApproveDate = now()
                                        WHERE
                                            StatusProjectSchHd = 'b' AND
                                            IdSchHd = '".$IdSchHd."' AND
                                            IdProject = '".$IdProject."' 
                                        ");
            if($q2){
                ob_start();
                include "View_SetupSch.php";
                $html = ob_get_contents();
                ob_end_clean();
                                
                $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                            Schedule dengan ID '.$IdSchHd.' berhasil Diapprove',
                                'html' => $html
                            );
            }
            else{
                $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                        tr_project_sch_hd
                                                    SET
                                                        StatusProjectSchHd = 'b'
                                                    WHERE
                                                        StatusProjectSchHd = 'c' AND
                                                        IdSchHd = '".$IdSchHd."' AND
                                                        IdProject = '".$IdProject."' 
                                                    ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                );
            }
        }
        else{
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status schedule sudah berubah !',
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
