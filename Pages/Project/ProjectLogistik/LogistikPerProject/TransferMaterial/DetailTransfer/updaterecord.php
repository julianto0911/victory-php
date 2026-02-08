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
    

 
    if(isset($_POST['Qty_Edit'])){
        $IdMacHd_Edit = mysqli_real_escape_string($koneksi, trim($_POST['IdMacHd_Edit'])); 
        $IdMacDt_Edit = mysqli_real_escape_string($koneksi, trim($_POST['IdMacDt_Edit'])); 
        $Qty_Edit = mysqli_real_escape_string($koneksi, trim($_POST['Qty_Edit'])); 
        $IdBarang_Edit = mysqli_real_escape_string($koneksi, trim($_POST['IdBarang_Edit'])); 
        $IdProjectAsalBarang = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectAsalBarang'])); 
        $IdProjectTujuanBarang = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectTujuanBarang'])); 

        if($Qty_Edit >0){
            //cek status tr_mac_hd = a
            $q1 = mysqli_query($koneksi,"SELECT
                                            StatusMacHd
                                        FROM
                                            tr_mac_hd
                                        WHERE
                                            IdMacHd = '".$IdMacHd_Edit."'
                                    ");
            $data_q1 = mysqli_fetch_assoc($q1);
            $StatusMacHd = $data_q1['StatusMacHd'];

            if($StatusMacHd == 'a'){
                //stock on hand
                $q2 = mysqli_query($koneksi,"SELECT
                                        SUM(SisaQty) As Qoh
                                    FROM
                                        rpt_stockcard
                                    WHERE
                                        IdBarang = '".$IdBarang_Edit."' AND 
                                        IdProject  = '".$IdProjectTujuanBarang."' AND 
                                        SisaQty > 0
                                ");

                $data_q2 = mysqli_fetch_assoc($q2);
                $Qoh_cek = $data_q2['Qoh'];

                if($Qoh_cek == ''){
                    $Qoh = 0;
                }
                else {
                    $Qoh = $Qoh_cek;
                }

                if($Qty_Edit <= $Qoh){
                    //update tr_mac_dt
                    $q3 = mysqli_query($koneksi,"UPDATE
                                                        tr_mac_dt
                                                    SET
                                                        Qty = '".$Qty_Edit."'
                                                    WHERE
                                                        IdMacHd = '".$IdMacHd_Edit."' AND
                                                        IdMacDt = '".$IdMacDt_Edit."'
                                                ");
                    if($q3){
                        echo 'true';
                    }
                    else {
                        echo 'false';
                    }
                }
                else {
                    echo 'false2';
                }
            }
            else {
                echo 'false1';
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