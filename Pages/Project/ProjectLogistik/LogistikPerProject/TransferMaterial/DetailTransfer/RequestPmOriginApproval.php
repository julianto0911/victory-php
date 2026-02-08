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
    

    
    if(isset($_POST['IdMacHd_PmOriApproval'])){
        $IdMacHd_PmOriApproval = mysqli_real_escape_string($koneksi, trim($_POST['IdMacHd_PmOriApproval']));  

        if($IdMacHd_PmOriApproval != ''){
            // mengubah status tr_mac_hd a --> b
            $q1 = mysqli_query($koneksi,"UPDATE
                                            tr_mac_hd
                                        SET
                                            StatusMacHd = 'c',
                                            Asal_PostBy = '".$UserId."',
                                            Asal_PostDate = now()
                                        WHERE
                                            StatusMacHd = 'b' AND
                                            IdMacHd = '".$IdMacHd_PmOriApproval."'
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