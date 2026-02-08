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
        $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormHitungBobot'])); 
        $IdProjectBqHd = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectBqHd_FormHitungBobot'])); 

    //kontent
        $GtAll_FormHitungBobot = mysqli_real_escape_string($koneksi, trim($_POST['GtAll_FormHitungBobot'])); 
        $NilaiVal = mysqli_real_escape_string($koneksi, trim($_POST['NilaiVal'])); 

    if($NilaiVal == 1){
        if(isset($_POST['CheckDulu_FormHitungBobot'])){
            //cekl status bqhd == a
            $q1 = mysqli_query($koneksi,"SELECT
                                            StatusProjectBqHd
                                        FROM
                                            tr_project_bq_hd
                                        WHERE
                                            IdProjectBqHd = '".$IdProjectBqHd."' AND
                                            IdProject  = '".$IdProject."'
                                        ");
            $data_q1 = mysqli_fetch_array($q1);
            $StatusProjectBqHd = $data_q1['StatusProjectBqHd'];

            if($StatusProjectBqHd == 'a'){
                //mengambil data
                $q2 = mysqli_query($koneksi,"SELECT
                                                tr_project_bq_setup_dt.IdSetupDt,
                                                tr_project_bq_setup_dt.QtySetupDt,
                                                tr_project_bq_setup_dt.HargaSatuanDt
                                            FROM
                                                tr_project_bq_setup_hd,
                                                tr_project_bq_setup_dt
                                            WHERE
                                                tr_project_bq_setup_hd.IdSetupHd = tr_project_bq_setup_dt.IdSetupHd and
                                                tr_project_bq_setup_hd.IdProjectBqHd = '".$IdProjectBqHd."'
                                        ");
                $JumlahData = mysqli_num_rows($q2);

                $JumlahBerhasil_q3 = 0;
                while($data_q2 = mysqli_fetch_array($q2)){
                    $IdSetupDt = $data_q2['IdSetupDt'];
                    $QtySetupDt = $data_q2['QtySetupDt'];
                    $HargaSatuanDt = $data_q2['HargaSatuanDt'];
                    
                    $Subtotal = $QtySetupDt * $HargaSatuanDt;
                    $BobotSetupDt = $Subtotal/$GtAll_FormHitungBobot;

                    //update tr_project_bq_setup_dt
                    $q3 = mysqli_query($koneksi,"UPDATE
                                                    tr_project_bq_setup_dt
                                                SET
                                                    BobotSetupDt = '".$BobotSetupDt."'
                                                WHERE
                                                    IdSetupDt = '".$IdSetupDt."'
                                                ");

                    if($q3){
                        $JumlahBerhasil_q3 ++;
                    }
                }

                if($JumlahBerhasil_q3 == $JumlahData){
                    ob_start();
                    include "View_SetupBq.php";
                    $html = ob_get_contents();
                    ob_end_clean();
                                
                    $response = array(
                                    'status' => 'sukses',
                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                        Perhitungan bobot untuk BQ ini berhasil. Silahkan cek kembali, Jika ada update, Silahkan melakukan Perhitungan kembali',
                                    'html' => $html
                                );
                }
                else {
                    //gagal_q2
                    $q2_1 = mysqli_query($koneksi,"SELECT
                                                        tr_project_bq_setup_dt.IdSetupDt AS IdSetupDt_gagal
                                                    FROM
                                                        tr_project_bq_setup_hd,
                                                        tr_project_bq_setup_dt
                                                    WHERE
                                                        tr_project_bq_setup_hd.IdSetupHd = tr_project_bq_setup_dt.IdSetupHd and
                                                        tr_project_bq_setup_hd.IdProjectBqHd = '".$IdProjectBqHd."'
                                                ");

                    while($data_q2_1 = mysqli_fetch_array($q2_1)){
                        $IdSetupDt_gagal = $data_q2_1['IdSetupDt_gagal'];

                        $gagal_q3 = mysqli_query($koneksi,"UPDATE
                                                                tr_project_bq_setup_dt
                                                            SET
                                                                tr_project_bq_setup_dt.BobotSetupDt = null
                                                            WHERE
                                                                tr_project_bq_setup_dt.IdSetupDt = '".$IdSetupDt_gagal."'
                                                        ");

                    }
                    
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Proses hitung gagal, Silahkan ulangi kembali',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui pernyataan dulu',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Perhitungan bobot gagal karena status Bq sudah berubah',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan check validasi dulu',
        );
    }

    echo json_encode($response);

?>
