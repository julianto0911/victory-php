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
    

    
    if(isset($_POST['IdMacHd_DestApproval'])){
        $IdMacHd_DestApproval = mysqli_real_escape_string($koneksi, trim($_POST['IdMacHd_DestApproval']));  
        $IdProject_Detail = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_Detail']));  
        $IdProjectLawanDetail= mysqli_real_escape_string($koneksi, trim($_POST['IdProjectLawanDetail']));  

        if($IdMacHd_DestApproval != ''){

            $q1 = mysqli_query($koneksi,"SELECT
                                            StatusMacHd
                                        FROM
                                            tr_mac_hd
                                        WHERE
                                            IdMacHd = '".$IdMacHd_DestApproval."'
                                    ");
            $data_q1 = mysqli_fetch_assoc($q1);
            $StatusMacHd = $data_q1['StatusMacHd'];


            if($StatusMacHd == 'd'){
                //tr_mac_hd d --> e
                $q8 = mysqli_query($koneksi,"UPDATE
                                                tr_mac_hd
                                            SET
                                                StatusMacHd = 'c',
                                                Tujuan_ApproveBy = null,
                                                Tujuan_ApproveDate = now()
                                            WHERE
                                                StatusMacHd = 'd' AND
                                                IdMacHd  = '".$IdMacHd_DestApproval."'
                                        "); 
                if($q8){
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
    }
    else {
        echo 'false';
    }
?>