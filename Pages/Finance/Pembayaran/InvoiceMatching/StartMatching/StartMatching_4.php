<?php
    //session_start();
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdMenu = $_SESSION['IdMenu'];
    $IdSysUserLoc = $_SESSION['IdSysUserLoc'];

    //include('Connection/DbaConnection.php');
    //include('Library/inc.session.php');
    //include('Function/DateToIndo.php');
    include('Function/TglMysql_Vuk.php');
    //include('Function/Enkripsi/function.php');
    
    date_default_timezone_set('Asia/Jakarta');
    //

    if(isset($_POST['bttn_StartMatcing3'])){
        $IdInvMatchHd = mysqli_real_escape_string($koneksi, trim($_POST['IdInvMatchHd'])); 
        $FinalResult_code = mysqli_real_escape_string($koneksi, trim($_POST['FinalResult_code'])); 
        $IdPoHd_inv = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_inv'])); 
        $JumlahDataBarang = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataBarang'])); 
        $JumlahFullMatch = mysqli_real_escape_string($koneksi, trim($_POST['JumlahFullMatch'])); 
        $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject'])); 


        //check status tr_inv_match_hd harus == a
        $q1 = mysqli_query($koneksi,"SELECT
                                            IdInvMatchHd
                                        FROM
                                            tr_inv_match_hd
                                        WHERE
                                            StatusInvMatchHd = 'a' AND
                                            IdInvMatchHd = '".$IdInvMatchHd."' AND
                                            IdPoHd = '".$IdPoHd_inv."'
                                    ");
        $adaData_q1 = mysqli_num_rows($q1);

        if($adaData_q1 == 1){
            //ubah status tr_inv_match_dt a-->b
            $JumlahBerhasil_q2 = 0;
            $q2 = mysqli_query($koneksi,"UPDATE
                                            tr_inv_match_dt
                                        SET
                                            StatusInvMatchDt = 'b'
                                        WHERE
                                            IdInvMatchHd = '".$IdInvMatchHd."' AND
                                            StatusInvMatchDt = 'a'
                                        ");
            if($q2){
                //ubah status tr_inv_match_hd a-->b
                $q3 = mysqli_query($koneksi,"UPDATE
                                                tr_inv_match_hd
                                            SET
                                                StatusInvMatchHd = 'b' 
                                            WHERE
                                                IdInvMatchHd = '".$IdInvMatchHd."' AND
                                                IdPoHd = '".$IdPoHd_inv."' AND
                                                StatusInvMatchHd = 'a'              
                                            ");
                if($q3){
                    //mengubah status tr_po_request_dt d -->e
                    $q4 = mysqli_query($koneksi,"UPDATE
                                                    tr_po_request_dt
                                                SET
                                                    StatusPoReq = 'e'
                                                WHERE
                                                    StatusPoReq = 'd' AND
                                                    IdProject = '".$IdProject."' AND
                                                    IdPoHd = '".$IdPoHd_inv."'
                                                ");
                    if($q4){
                        //mengubah status tr_po_hd   d --> f
                        $q5 = mysqli_query($koneksi,"UPDATE
                                                        tr_po_hd
                                                    SET
                                                        StatusPoHd = 'f'
                                                    WHERE
                                                        StatusPoHd = 'd' AND
                                                        IdPoHd = '".$IdPoHd_inv."' AND
                                                        IdProject = '".$IdProject."'
                                                    ");
                        if($q5){
                            //mengubah statrus tr_gr_hd b -->c
                            $q6 = mysqli_query($koneksi,"UPDATE
                                                            tr_gr_hd
                                                        SET
                                                            StatusGrHd = 'c'
                                                        WHERE
                                                            StatusGrHd = 'b' AND
                                                            IdPoHd = '".$IdPoHd_inv."' AND
                                                            IdProject = '".$IdProject."'");

                            if($q6){
                                echo"<script>window.alert ('Invoice Matching Success'); document.location.href='media?page=d100';</script>";
                            }
                            else {
                                //gagal q6
                                $gagal_q6 = mysqli_query($koneksi,"UPDATE
                                                                        tr_gr_hd
                                                                    SET
                                                                        StatusGrHd = 'b'
                                                                    WHERE
                                                                        StatusGrHd = 'c' AND
                                                                        IdPoHd = '".$IdPoHd_inv."' AND
                                                                        IProject = '".$IdProject."'
                                                                    ");
                                
                                //gagal q5
                                $gagal_q5 = mysqli_query($koneksi,"UPDATE
                                                                        tr_po_hd
                                                                    SET
                                                                        StatusPoHd = 'd'
                                                                    WHERE
                                                                        StatusPoHd = 'f' AND
                                                                        IdPoHd = '".$IdPoHd_inv."' AND
                                                                        IdProject = '".$IdProject."'
                                                                    ");

                                //gagal q4
                                $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                                        tr_po_request_dt
                                                                    SET
                                                                        StatusPoReq = 'd'
                                                                    WHERE
                                                                        StatusPoReq = 'e' AND
                                                                        IdProject = '".$IdProject."' AND
                                                                        IdPoHd = '".$IdPoHd_inv."'
                                                                    ");
                                //gagal q3
                                $gagal_q3 = mysqli_query($koneksi,"UPDATE
                                                                        tr_inv_match_hd
                                                                    SET
                                                                        StatusInvMatchHd = 'a' 
                                                                    WHERE
                                                                        IdInvMatchHd = '".$IdInvMatchHd."' AND
                                                                        IdPoHd = '".$IdPoHd_inv."' AND
                                                                        StatusInvMatchHd = 'b'       
                                                                    ");

                                //gagal q2
                                $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                        tr_inv_match_dt
                                                                    SET
                                                                        StatusInvMatchDt = 'a'
                                                                    WHERE
                                                                        IdInvMatchHd = '".$IdInvMatchHd."'  AND
                                                                        StatusInvMatchDt = 'b'
                                                                    ");

                                echo"<script>window.alert ('Transaksi gagal. silahkan ulangi kembali 6'); history.back();</script>";

                            }
                        }
                        else{
                            //gagal q5
                            $gagal_q5 = mysqli_query($koneksi,"UPDATE
                                                                    tr_po_hd
                                                                SET
                                                                    StatusPoHd = 'd'
                                                                WHERE
                                                                    StatusPoHd = 'f' AND
                                                                    IdPoHd = '".$IdPoHd_inv."' AND
                                                                    IdProject = '".$IdProject."'
                                                                ");

                            //gagal q4
                            $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                                    tr_po_request_dt
                                                                SET
                                                                    StatusPoReq = 'd'
                                                                WHERE
                                                                    StatusPoReq = 'e' AND
                                                                    IdProject = '".$IdProject."' AND
                                                                    IdPoHd = '".$IdPoHd_inv."'
                                                                ");
                            //gagal q3
                            $gagal_q3 = mysqli_query($koneksi,"UPDATE
                                                                    tr_inv_match_hd
                                                                SET
                                                                    StatusInvMatchHd = 'a' 
                                                                WHERE
                                                                    IdInvMatchHd = '".$IdInvMatchHd."' AND
                                                                    IdPoHd = '".$IdPoHd_inv."' AND
                                                                    StatusInvMatchHd = 'b'       
                                                                ");

                            //gagal q2
                            $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                    tr_inv_match_dt
                                                                SET
                                                                    StatusInvMatchDt = 'a'
                                                                WHERE
                                                                    IdInvMatchHd = '".$IdInvMatchHd."'  AND
                                                                    StatusInvMatchDt = 'b'
                                                                ");

                            echo"<script>window.alert ('Transaksi gagal. silahkan ulangi kembali'); history.back();</script>";


                        }
                    }
                    else {
                        //gagal q4
                        $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                                tr_po_request_dt
                                                            SET
                                                                StatusPoReq = 'd'
                                                            WHERE
                                                                StatusPoReq = 'e' AND
                                                                IdProject = '".$IdProject."' AND
                                                                IdPoHd = '".$IdPoHd_inv."'
                                                            ");
                        //gagal q3
                        $gagal_q3 = mysqli_query($koneksi,"UPDATE
                                                                tr_inv_match_hd
                                                            SET
                                                                StatusInvMatchHd = 'a' 
                                                            WHERE
                                                                IdInvMatchHd = '".$IdInvMatchHd."' AND
                                                                IdPoHd = '".$IdPoHd_inv."' AND
                                                                StatusInvMatchHd = 'b'
                                                            ");

                        //gagal q2
                        $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                tr_inv_match_dt
                                                            SET
                                                                StatusInvMatchDt = 'a'
                                                            WHERE
                                                                IdInvMatchHd = '".$IdInvMatchHd."'  AND
                                                                StatusInvMatchDt = 'b'
                                                            ");

                        echo"<script>window.alert ('Transaksi gagal. silahkan ulangi kembali'); history.back();</script>";
                    }
                }
                else {
                    //gagal q3
                    $gagal_q3 = mysqli_query($koneksi,"UPDATE
                                                            tr_inv_match_hd
                                                        SET
                                                            StatusInvMatchHd = 'a' 
                                                        WHERE
                                                            IdInvMatchHd = '".$IdInvMatchHd."' AND
                                                            IdPoHd = '".$IdPoHd_inv."' AND
                                                            StatusInvMatchHd = 'b'
                                                        ");

                    //gagal q2
                    $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                            tr_inv_match_dt
                                                        SET
                                                            StatusInvMatchDt = 'a'
                                                        WHERE
                                                            IdInvMatchHd = '".$IdInvMatchHd."'  AND
                                                            StatusInvMatchDt = 'b'
                                                        ");

                    echo"<script>window.alert ('Transaksi gagal. silahkan ulangi kembali'); history.back();</script>";
                }
            }
            else{
                //gagal q2
                $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                        tr_inv_match_dt
                                                    SET
                                                        StatusInvMatchDt = 'a'
                                                    WHERE
                                                        IdInvMatchHd = '".$IdInvMatchHd."'  AND
                                                        StatusInvMatchDt = 'b'
                                                    ");

                echo"<script>window.alert ('Transaksi gagal. silahkan ulangi kembali'); history.back();</script>";                
            }                 
        }
        else {
            echo"<script>window.alert ('Transaksi gagal karena Status matching sudah berubah'); document.location.href='media?page=d100';</script>";
        }
    }
?>