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

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //detault
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormRubah'])); 
    $IdTrPengajuanHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrPengajuanHd_FormRubah'])); 
    $TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['IdSetupHd_FormRubah'])); 
    $IdProjectBqHd = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectBqHd_FormRubah'])); 

    //konten
    $IdSetupDt_FormRubah = mysqli_real_escape_string($koneksi, trim($_POST['IdSetupDt_FormRubah'])); 
    $PersenBobotTerakhir_FormRubah = mysqli_real_escape_string($koneksi, trim($_POST['PersenBobotTerakhir_FormRubah'])); 
    $NmSetupDt_FormRubah = mysqli_real_escape_string($koneksi, trim($_POST['NmSetupDt_FormRubah']));
    $PersenBobotTerakhir_Start_FormRubah = mysqli_real_escape_string($koneksi, trim($_POST['PersenBobotTerakhir_Start_FormRubah'])); 

    $BobotSetupDt_FormRubah = mysqli_real_escape_string($koneksi, trim($_POST['BobotSetupDt_FormRubah']));
    $BobotEnd = ($BobotSetupDt_FormRubah*$PersenBobotTerakhir_FormRubah)/100;

    if($PersenBobotTerakhir_FormRubah != ''){
        if($PersenBobotTerakhir_FormRubah >= $PersenBobotTerakhir_Start_FormRubah){
            if($PersenBobotTerakhir_FormRubah <=100){
                //cek status tr_project_progress_pengajuan_hd == a
                $q1 = mysqli_query($koneksi,"SELECT
                                                StatusPengajuanHd
                                            FROM
                                                tr_project_progress_pengajuan_hd
                                            WHERE
                                                IdTrPengajuanHd = '".$IdTrPengajuanHd."' AND
                                                IdProject = '".$IdProjectDefault."'
                                            ");
                $data_q1 = mysqli_fetch_array($q1);
                $StatusPengajuanHd = $data_q1['StatusPengajuanHd'];

                if($StatusPengajuanHd == 'a' or $StatusPengajuanHd == 'c'  or $StatusPengajuanHd == 'd'){
                    //cek di table tr_project_progress_pengajuan_dt sudah ada transasksi belum
                    $q2 = mysqli_query($koneksi,"SELECT
                                                    IdTrPengajuanDt
                                                FROM
                                                    tr_project_progress_pengajuan_dt
                                                WHERE
                                                    IdTrPengajuanHd = '".$IdTrPengajuanHd."' AND
                                                    IdSetupDt = '".$IdSetupDt_FormRubah."'
                                                ");
                    $ada_q2 = mysqli_num_rows($q2);

                    if($ada_q2 == 0){
                        //insert
                        $q3 = mysqli_query($koneksi,"INSERT INTO tr_project_progress_pengajuan_dt
                                                        (IdTrPengajuanHd, IdSetupDt, BobotTerakhir, PersenBobotTerakhir, LastUpdateBy, LastUpdateDate)
                                                        VALUES
                                                        ('".$IdTrPengajuanHd."','".$IdSetupDt_FormRubah."','".$BobotEnd."','".$PersenBobotTerakhir_FormRubah."','".$UserId."',now())
                                                    ");
                    }
                    else{
                        //update
                        $q3 = mysqli_query($koneksi,"UPDATE
                                                        tr_project_progress_pengajuan_dt
                                                        SET
                                                            PersenBobotTerakhir = '".$PersenBobotTerakhir_FormRubah."',
                                                            BobotTerakhir = '".$BobotEnd."',
                                                            LastUpdateBy = '".$UserId."',
                                                            LastUpdateDate = now()
                                                        where
                                                            IdTrPengajuanHd  = '".$IdTrPengajuanHd."' AND
                                                            IdSetupDt  = '".$IdSetupDt_FormRubah."'
                                                    ");


                    }

                    if($q3){
                        ob_start();
                        include "View_SetupPengajuan.php";
                        $html = ob_get_contents();
                        ob_end_clean();
                
                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                        Persentasi last periode '.$NmSetupDt_FormRubah.' berhasil disimpan',
                            'html' => $html
                        );
                    }
                    else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                        );
                    }

                }
                else{
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi ini tidak dapat dilanjutkan karena status progress sudah berubah, silahkan refresh broswer anda !',
                    );
                }
            }
            else{
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Prestasi terakhir tidak boleh lebih besar dari 100 % !',
                );
            }
        }
        else{
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Prestasi terakhir tidak boleh lebih kecil dari prestasi start !',
            );
        }
    }
    else{
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi prestasi terakhir !',
        );
    }

    echo json_encode($response);

?>