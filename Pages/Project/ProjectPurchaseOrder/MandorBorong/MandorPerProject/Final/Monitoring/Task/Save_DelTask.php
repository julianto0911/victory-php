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

    include('../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormDelTask'])); 
    $IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormDelTask'])); 
    $AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormDelTask'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormDelTask'])); 
    $IdDiv_Pengirim = mysqli_real_escape_string($koneksi, trim($_POST['IdDivPengirim_FormDelTask'])); 
    

    //content
    $KetTaskHd_FormDelTask = mysqli_real_escape_string($koneksi, trim($_POST['KetTaskHd_FormDelTask'])); 


    //CEK STATUS
        $q1 = mysqli_query($koneksi,"SELECT 
                                        StatusTaskHd
                                    FROM
                                        tr_task_hd
                                    WHERE
                                        IdTaskHd = '".$IdTaskHd."' AND
                                        IdProject = '".$IdProjectDefault."'
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusTaskHd = $data_q1['StatusTaskHd'];

        if($StatusTaskHd == 'a'){
            $q2 = mysqli_query($koneksi,"DELETE FROM
                                            tr_task_hd
                                        WHERE
                                            IdTaskHd = '".$IdTaskHd."' AND
                                            IdProject = '".$IdProjectDefault."' AND
                                            StatusTaskHd = 'a' 
                                    ");
            if($q2){
                ob_start();
                include "../View_MonitoringUpah.php";
                $html = ob_get_contents();
                        ob_end_clean();
                                
                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                Task ID # '.$IdTaskHd.' berhasil dihapus',
                    'html' => $html
                );
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali  !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Task gagal dihapus karena status sudah berubah  !',
            );
        }
    
        echo json_encode($response);
    ?>