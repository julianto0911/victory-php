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

    include('../../../../Connection/DbaConnection.php');
    include('../../../../Library/inc.session.php');
    include('../../../../Function/DateToIndo.php');
    include('../../../../Function/TglMysql_Vuk.php');
    include('../../../../Function/Enkripsi/function.php');
    include('../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormDelSchHd'])); 
    $IdSchHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSchHd_FormDelSchHd'])); 

    $NmProject_FormDelSchHd = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormDelSchHd'])); 

    if(isset($_POST['CheckDulu_DelSchHd'])){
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


        if($StatusProjectSchHd == 'a'){
            //delete deteail tr_project_sch_dt
            $q2 = mysqli_query($koneksi,"DELETE FROM
                                            tr_project_sch_dt
                                        WHERE
                                            IdSchHd = '".$IdSchHd."'
                                        ");
            if($q2){
                $q3 = mysqli_query($koneksi,"DELETE FROM
                                                tr_project_sch_hd
                                            WHERE
                                                IdSchHd = '".$IdSchHd."' AND
                                                IdProject = '".$IdProject."' AND
                                                StatusProjectSchHd = 'a'
                                            ");
                if($q3){
                    ob_start();
                    include "View_Sch.php";
                    $html = ob_get_contents();
                    ob_end_clean();
                                
                    $response = array(
                                    'status' => 'sukses',
                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                ID Schedule No '.$IdSchHd.' untuk project '.$NmProject_FormDelSchHd.' berhasil dihapus',
                                    'html' => $html
                                );
                }
                else{
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                    );
                }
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Data gagal di update karena status sudah berubah !',
            );
        }
    }
    else{
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui syarat dan ketentuan dulu !',
        );
    }
    echo json_encode($response);
?>