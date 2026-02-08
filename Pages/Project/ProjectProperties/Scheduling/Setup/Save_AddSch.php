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
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAddSch'])); 
    $IdSchHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSchHd_FormAddSch'])); 

    $NmProject_FormAddSch = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormAddSch'])); 
    $TglSchDt_FormAddSch = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglSchDt_FormAddSch']))); 
    $RencanaKumulatif_FormAddSch = mysqli_real_escape_string($koneksi, trim($_POST['RencanaKumulatif_FormAddSch'])); 

    if($IdProject != '' AND $IdSchHd != '' AND $NmProject_FormAddSch != '' AND $TglSchDt_FormAddSch != '--' AND $RencanaKumulatif_FormAddSch != 'RencanaKumulatif_FormAddSch'){
        if($RencanaKumulatif_FormAddSch <= 100 and $RencanaKumulatif_FormAddSch >0){
            //cek tgl tidak boleh double
            $q3 = mysqli_query($koneksi,"SELECT
                                                IdSchDt
                                            FROM
                                                tr_project_sch_dt
                                            WHERE
                                                TglSchDt = '".$TglSchDt_FormAddSch."' AND
                                                IdSchHd = '".$IdSchHd."'
                                    ");
            $ada_q3 = mysqli_num_rows($q3);

            if($ada_q3 == 0){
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
                    $q2 = mysqli_query($koneksi,"INSERT INTO
                                                    tr_project_sch_dt
                                                    (IdSchHd, TglSchDt, RencanaKumulatif, LastUpdateBy, LastUpdateDate)
                                                    VALUES
                                                    ('".$IdSchHd."','".$TglSchDt_FormAddSch."','".$RencanaKumulatif_FormAddSch."','".$UserId."',now())
                                                ");

                    if($q2){
                        ob_start();
                        include "View_SetupSch.php";
                        $html = ob_get_contents();
                        ob_end_clean();
                                    
                        $response = array(
                                        'status' => 'sukses',
                                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                    Schedule tanggal '.datetoindo($TglSchDt_FormAddSch).' dengan rencana kumulatif sebesar '.$RencanaKumulatif_FormAddSch.' % berhasil ditambahkan',
                                        'html' => $html
                                    );
                    }
                    else{
                        $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                                tr_project_sch_dt
                                                            WHERE
                                                                IdSchHd = '".$IdSchHd."' AND
                                                                TglSchDt  = '".$TglSchDt_FormAddSch."' AND
                                                                RencanaKumulatif  = '".$RencanaKumulatif_FormAddSch."' AND
                                                                LastUpdateBy  = '".$UserId."'
                                                        ");
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> transaksi gagal, silahkan ulangi kembali !',
                        );                                
                    }
                }
                else{
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Data gagal di update karena status sudah berubah !',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> tanggal yang dipilih sudah ada pada schedule',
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

