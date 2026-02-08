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
    
    date_default_timezone_set('Asia/Jakarta');
    

    if(isset($_POST['CheckDulu_FormPost'])){
        $IdProject_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormPost'])); 
        $IdKonversi_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['IdKonversi_FormPost'])); 
        $IdTrRapHd_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormPost'])); 
        $NilaiKonversi_FormApprove = mysqli_real_escape_string($koneksi, trim($_POST['NilaiKonversi_FormApprove'])); 

        $KdMsCoaProjectDt_Asal_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt_Asal_FormPost'])); 
        $KdMsCoaProjectDt_Tujuan_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt_Tujuan_FormPost'])); 


        $q1 = mysqli_query($koneksi,"SELECT
                                            StatusKonversi
                                        FROM
                                            tr_project_rap_konversi
                                        WHERE
                                            IdKonversi = '".$IdKonversi_FormPost."' AND
                                            IdTrRapHd = '".$IdTrRapHd_FormPost."' AND
                                            IdProject = '".$IdProject_FormPost."'     
                                        ");

        $data_q1 = mysqli_fetch_array($q1);
        $StatusKonversi = $data_q1['StatusKonversi'];

        if($StatusKonversi == 'b'){
            //update tr_project_rap_konversi
            $q2 = mysqli_query($koneksi,"UPDATE
                                            tr_project_rap_konversi
                                        SET
                                            StatusKonversi = 'c',
                                            ApproveBy = '".$UserId."',
                                            ApproveDate = now()
                                        WHERE
                                            StatusKonversi = 'b' AND
                                            IdKonversi = '".$IdKonversi_FormPost."' AND
                                            IdTrRapHd = '".$IdTrRapHd_FormPost."' AND
                                            IdProject = '".$IdProject_FormPost."'
                                        ");
            if($q2){
                //ASAL
                $q4 = mysqli_query($koneksi,"INSERT INTO
                                                tr_project_rap_dt
                                                (IdTrRapHd, KdMsCoaProjectDt, NmRapDetail, IdMsItemSat, VolRapDetail, HargaSatuanRapDetail, SubtotalRapDetail, KetRapDetail, StatusRapDetail, LastUpdateBy, LastUpdateDate)
                                                VALUES
                                                ('".$IdTrRapHd_FormPost."','".$KdMsCoaProjectDt_Asal_FormPost."','Konversi ".$IdKonversi_FormPost."','3','1','".(0-$NilaiKonversi_FormApprove)."','".(0-$NilaiKonversi_FormApprove)."','".$IdKonversi_FormPost."','y','".$UserId."',now())
                                            ");
                if($q4){
                    //TUJUAN
                    $q5 = mysqli_query($koneksi,"INSERT INTO
                                                    tr_project_rap_dt
                                                    (IdTrRapHd, KdMsCoaProjectDt, NmRapDetail, IdMsItemSat, VolRapDetail, HargaSatuanRapDetail, SubtotalRapDetail, KetRapDetail, StatusRapDetail, LastUpdateBy, LastUpdateDate)
                                                    VALUES
                                                    ('".$IdTrRapHd_FormPost."','".$KdMsCoaProjectDt_Tujuan_FormPost."','Konversi ".$IdKonversi_FormPost."','3','1','".$NilaiKonversi_FormApprove."','".$NilaiKonversi_FormApprove."','".$IdKonversi_FormPost."','y','".$UserId."',now())
                                                ");
                    if($q5){
                        ob_start();
                        include "View_RapKonversi.php";
                        $html = ob_get_contents();
                        ob_end_clean();
                            
                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                            '.$IdKonversi_FormPost.' berhasil diapprove. ',
                            'html' => $html
                        );


                    }
                    else{
                        $gagal_q5 = mysqli_query($koneksi,"DELETE FROM
                                                                tr_project_rap_dt
                                                            WHERE
                                                                IdTrRapHd = '".$IdTrRapHd_FormPost."' AND
                                                                KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Asal_FormPost."' AND
                                                                NmRapDetail = 'Konversi ".$IdKonversi_FormPost."' AND
                                                                IdMsItemSat = 3 AND
                                                                VolRapDetail = 1 AND
                                                                HargaSatuanRapDetail = '".$NilaiKonversi_FormApprove."' AND
                                                                SubtotalRapDetail = '".$NilaiKonversi_FormApprove."' AND
                                                                KetRapDetail = '".$IdKonversi_FormPost."' AND
                                                                StatusRapDetail = 'y' AND
                                                                LastUpdateBy = '".$UserId."'                                                
                                                        ");

                        $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                tr_project_rap_konversi
                                                            SET
                                                                StatusKonversi = 'b',
                                                                ApproveBy = null,
                                                                ApproveDate = null
                                                            WHERE
                                                                StatusKonversi = 'c' AND
                                                                IdKonversi = '".$IdKonversi_FormPost."' AND
                                                                IdTrRapHd = '".$IdTrRapHd_FormPost."' AND
                                                                IdProject = '".$IdProject_FormPost."'
                                                        ");

                        $gagal_q4 = mysqli_query($koneksi,"DELETE FROM
                                                                tr_project_rap_dt
                                                            WHERE
                                                                IdTrRapHd = '".$IdTrRapHd_FormPost."' AND
                                                                KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Asal_FormPost."' AND
                                                                NmRapDetail = 'Konversi ".$IdKonversi_FormPost."' AND
                                                                IdMsItemSat = 3 AND
                                                                VolRapDetail = 1 AND
                                                                HargaSatuanRapDetail = '".(0-$NilaiKonversi_FormApprove)."' AND
                                                                SubtotalRapDetail = '".(0-$NilaiKonversi_FormApprove)."' AND
                                                                KetRapDetail = '".$IdKonversi_FormPost."' AND
                                                                StatusRapDetail = 'y' AND
                                                                LastUpdateBy = '".$UserId."'                                                
                                                        ");
                    }

                }
                else {
                    $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                        tr_project_rap_konversi
                                                    SET
                                                        StatusKonversi = 'b',
                                                        ApproveBy = null,
                                                        ApproveDate = null
                                                    WHERE
                                                        StatusKonversi = 'c' AND
                                                        IdKonversi = '".$IdKonversi_FormPost."' AND
                                                        IdTrRapHd = '".$IdTrRapHd_FormPost."' AND
                                                        IdProject = '".$IdProject_FormPost."'
                                                ");

                    $gagal_q4 = mysqli_query($koneksi,"DELETE FROM
                                                            tr_project_rap_dt
                                                        WHERE
                                                            IdTrRapHd = '".$IdTrRapHd_FormPost."' AND
                                                            KdMsCoaProjectDt = '".$KdMsCoaProjectDt_Asal_FormPost."' AND
                                                            NmRapDetail = 'Konversi ".$IdKonversi_FormPost."' AND
                                                            IdMsItemSat = 3 AND
                                                            VolRapDetail = 1 AND
                                                            HargaSatuanRapDetail = '".(0-$NilaiKonversi_FormApprove)."' AND
                                                            SubtotalRapDetail = '".(0-$NilaiKonversi_FormApprove)."' AND
                                                            KetRapDetail = '".$IdKonversi_FormPost."' AND
                                                            StatusRapDetail = 'y' AND
                                                            LastUpdateBy = '".$UserId."'                                                
                                                    ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal Silahkan ulangi kembali !',
                    ); 
                }
            }
            else{
                $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                        tr_project_rap_konversi
                                                    SET
                                                        StatusKonversi = 'b',
                                                        ApproveBy = null,
                                                        ApproveDate = null
                                                    WHERE
                                                        StatusKonversi = 'c' AND
                                                        IdKonversi = '".$IdKonversi_FormPost."' AND
                                                        IdTrRapHd = '".$IdTrRapHd_FormPost."' AND
                                                        IdProject = '".$IdProject_FormPost."'
                                                ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal Silahkan ulangi kembali !',
                ); 
            }
        }
        else{
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status transaksi sudah berubah !',
            ); 
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan checklist pernyataan dulu ',
        );
    }

    echo json_encode($response);

?>