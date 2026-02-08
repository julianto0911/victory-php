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
    

    
    if(isset($_POST['IdMacHd_HoApproval'])){
        $IdMacHd_HoApproval = mysqli_real_escape_string($koneksi, trim($_POST['IdMacHd_HoApproval']));  

        if($IdMacHd_HoApproval != ''){
            // mengubah status tr_mac_hd a --> b
            $q1 = mysqli_query($koneksi,"UPDATE
                                            tr_mac_hd
                                        SET
                                            StatusMacHd = 'd',
                                            Ho_ApproveBy = '".$UserId."',
                                            Ho_ApproveDate = now()
                                        WHERE
                                            StatusMacHd = 'c' AND
                                            IdMacHd = '".$IdMacHd_HoApproval."'
                                        ");
            if($q1){
                echo 'true';
            }
            else {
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




    



?>