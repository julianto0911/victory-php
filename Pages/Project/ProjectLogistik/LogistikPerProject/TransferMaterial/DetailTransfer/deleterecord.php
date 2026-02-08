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
    $IdProjectAccess = $_SESSION['IdProjectAccess'];

    //DETAIL BARANG

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/Enkripsi/function.php');

     
    date_default_timezone_set('Asia/Jakarta');
    

 
    if(isset($_POST['c_id'])){
        $c_id = mysqli_real_escape_string($koneksi, trim($_POST['c_id'])); 
        $IdMacHd_Delete = mysqli_real_escape_string($koneksi, trim($_POST['IdMacHd_Delete'])); 

        if($c_id != ''){
            //cek status tr_mac_hd = a
            $q1 = mysqli_query($koneksi,"SELECT
                                            StatusMacHd
                                        FROM
                                            tr_mac_hd
                                        WHERE
                                            IdMacHd = '".$IdMacHd_Delete."'
                                    ");
            $data_q1 = mysqli_fetch_assoc($q1);
            $StatusMacHd = $data_q1['StatusMacHd'];

            if($StatusMacHd == 'a'){
                //delete
                $q2 = mysqli_query($koneksi,"DELETE FROM
                                                    tr_mac_dt
                                                WHERE
                                                    IdMacDt = '".$c_id."' and
                                                    IdMacHd = '".$IdMacHd_Delete."' and
                                                    StatusMacDt = 'a'
                                            ");
                if($q2){
                    echo 'true';
                }
                else{
                    echo 'false';
                }
            }
            else {
                echo 'false';
            }
        }
        else {
            echo 'false';
        }
    }
    else{
        echo 'false';
    }
?>