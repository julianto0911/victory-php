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
    $IdTrRealisasiHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrPengajuanHd_FormRubah'])); 
    $TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['IdSetupHd_FormRubah']));
    $IdProjectBqHd = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectBqHd_FormRubah'])); 

    //konten
    $IdSetupDt_FormRubah = mysqli_real_escape_string($koneksi, trim($_POST['IdSetupDt_FormRubah'])); 
    $NmSetupDt_FormRubah = mysqli_real_escape_string($koneksi, trim($_POST['NmSetupDt_FormRubah']));

    $BobotBq_FormRubah = mysqli_real_escape_string($koneksi, trim($_POST['BobotBq_FormRubah']));
    $PersenStart_FormRubah = mysqli_real_escape_string($koneksi, trim($_POST['PersenStart_FormRubah'])); 

    //END
    $PersenEnd_FormRubah = mysqli_real_escape_string($koneksi, trim($_POST['PersenEnd_FormRubah'])); 
    $BobotEnd_FormRubah = ($BobotBq_FormRubah*$PersenEnd_FormRubah)/100;

    //CURRENT
    $PersenCurrent_FormRubah = $PersenEnd_FormRubah - $PersenStart_FormRubah;
    $BobotCurrent_FormRubah = ($BobotBq_FormRubah*$PersenCurrent_FormRubah)/100;

    if($PersenEnd_FormRubah != ''){
        if($PersenEnd_FormRubah >= $PersenStart_FormRubah){
            if($PersenEnd_FormRubah <100){
                //cek tr_project_realisasi_hd == a
                $q1 = mysqli_query($koneksi,"SELECT
                                                StatusRealisasiHd
                                            FROM
                                                tr_project_realisasi_hd
                                            WHERE
                                                IdTrRealisasiHd = '".$IdTrRealisasiHd."' AND
                                                IdProject = '".$IdProjectDefault."' AND
                                                IdProjectBqHd = '".$IdProjectBqHd."' 
                                            ");
                $data_q1 = mysqli_fetch_array($q1);
                $StatusRealisasiHd = $data_q1['StatusRealisasiHd'];

                if($StatusRealisasiHd == 'a'){
                    //update tr_project_realisasi_dt
                    $q2 = mysqli_query($koneksi,"UPDATE 
                                                    tr_project_realisasi_dt
                                                SET
                                                    BobotCurrent = '".$BobotCurrent_FormRubah."',
                                                    PersenCurrent = '".$PersenCurrent_FormRubah."',
                                                    BobotEnd = '".$BobotEnd_FormRubah."',
                                                    PersenEnd = '".$PersenEnd_FormRubah."',
                                                    LastUpdateBy = '".$UserId."',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    IdTrRealisasiHd = '".$IdTrRealisasiHd."' AND
                                                    IdSetupDt = '".$IdSetupDt_FormRubah."' 
                                                ");
                    if($q2){
                        ob_start();
                        include "View_SetupRealisasi.php";
                        $html = ob_get_contents();
                        ob_end_clean();
                
                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                        Perubahan realisasi transaksi terakhir '.$NmSetupDt_FormRubah.' berhasil',
                            'html' => $html
                        );
                    }
                    else{
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
                        );
                    }
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Rubah prestasi terakhir gagal karena status sudah berubah !',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Prestasi terakhir tidak boleh lebih besar dari 100 !',
                );
            }
        }
        else{
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Prestasi terakhir tidak boleh lebih kecil daripada persen start !',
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