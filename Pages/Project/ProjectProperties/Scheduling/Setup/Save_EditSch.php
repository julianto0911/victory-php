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
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormEditSch'])); 
    $IdSchHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSchHd_FormEditSch'])); 

    $NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormEditSch'])); 
    $TglSchDt_FormEditSch = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglSchDt_FormEditSch']))); 
    $RencanaKumulatif_FormEditSch = mysqli_real_escape_string($koneksi, trim($_POST['RencanaKumulatif_FormEditSch'])); 
    $IdSchDt_FormEditSch = mysqli_real_escape_string($koneksi, trim($_POST['IdSchDt_FormEditSch'])); 

    if($IdProject != '' AND $IdSchHd != '' AND $NmProject != '' AND $TglSchDt_FormEditSch != '' AND $RencanaKumulatif_FormEditSch != '' AND $IdSchDt_FormEditSch != ''){
        if($RencanaKumulatif_FormEditSch <= 100 and $RencanaKumulatif_FormEditSch >= 0){
            //cek status 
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
                $q2 = mysqli_query($koneksi,"UPDATE
                                                tr_project_sch_dt
                                            SET
                                                TglSchDt = '".$TglSchDt_FormEditSch."',
                                                RencanaKumulatif = '".$RencanaKumulatif_FormEditSch."',
                                                LastUpdateBy = '".$UserId."',
                                                LastUpdateDate = now()
                                            WHERE
                                                IdSchDt = '".$IdSchDt_FormEditSch."' AND
                                                IdSchHd = '".$IdSchHd."'
                                            ");
                if($q2){
                    ob_start();
                    include "View_SetupSch.php";
                    $html = ob_get_contents();
                    ob_end_clean();
                                
                    $response = array(
                                    'status' => 'sukses',
                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                Schedule dengan ID '.$IdSchDt_FormEditSch.' berhasil diupdate',
                                    'html' => $html
                                );
                }
                else{
                    $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                            tr_project_sch_dt
                                                        SET
                                                            TglSchDt = '".$TglSchDt_FormEditSch."',
                                                            RencanaKumulatif = '".$RencanaKumulatif_FormEditSch."',
                                                            LastUpdateBy = '".$UserId."',
                                                            LastUpdateDate = now()
                                                        WHERE
                                                            IdSchDt = '".$IdSchDt_FormEditSch."' AND
                                                            IdSchHd = '".$IdSchHd."'
                                                        ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> transaksi gagal, silahkan ulangi kembali !',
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
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Rencana Kumulatif tidak boleh lebih dari 100 dan tidak boleh kurang dari 0 !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
        );
    }
    echo json_encode($response);
?>
