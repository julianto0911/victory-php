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

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAddDt'])); 
    $IdProjectBqHd = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectBqHd_FormAddDt'])); 

    //Tab
    $IdSetupHd_FormAddDt = mysqli_real_escape_string($koneksi, trim($_POST['IdSetupHd_FormAddDt'])); 

    //kontent
    $NmSetupHd_FormAddDt = mysqli_real_escape_string($koneksi, trim($_POST['NmSetupHd_FormAddDt'])); 
    $NmSetupDt_FormAddDt = mysqli_real_escape_string($koneksi, trim($_POST['NmSetupDt_FormAddDt'])); 
    $IdMsItemSat_FormAddDt = mysqli_real_escape_string($koneksi, trim($_POST['IdMsItemSat_FormAddDt'])); 
    $QtySetupDt_FormAddDt = mysqli_real_escape_string($koneksi, trim($_POST['QtySetupDt_FormAddDt'])); 
    
    $KetSetupDt_FormAddDt = mysqli_real_escape_string($koneksi, trim($_POST['KetSetupDt_FormAddDt'])); 

    //$HargaSatuanDt_FormAddDt_kotor = mysqli_real_escape_string($koneksi, trim($_POST['HargaSatuanDt_FormAddDt'])); 
    //$HargaSatuanDt_FormAddDt = preg_replace('/\D/','',$HargaSatuanDt_FormAddDt_kotor);
    $HargaSatuanDt_FormAddDt = mysqli_real_escape_string($koneksi, trim($_POST['HargaSatuanDt_FormAddDt'])); 
    

    //cek status bq apa syudah berrubah
    $q2 = mysqli_query($koneksi,"SELECT
                                        StatusProjectBqHd
                                    FROM
                                        tr_project_bq_hd
                                    WHERE
                                        IdProject = '".$IdProject."' AND
                                        IdProjectBqHd  = '".$IdProjectBqHd."'
                                ");
    $data_q2 = mysqli_fetch_array($q2);
    $StatusProjectBqHd = $data_q2['StatusProjectBqHd'];
    

    if($StatusProjectBqHd == 'a'){
        if($IdProject != '' AND $IdProjectBqHd != '' AND $IdSetupHd_FormAddDt != '' AND $NmSetupDt_FormAddDt != '' AND $IdMsItemSat_FormAddDt != '' AND $QtySetupDt_FormAddDt != '' AND $HargaSatuanDt_FormAddDt != ''){
            
            //cek data double
            /*
            $q1 = mysqli_query($koneksi,"SELECT
                                            tr_project_bq_setup_dt.IdSetupDt
                                        FROM
                                            tr_project_bq_setup_dt,
                                            tr_project_bq_setup_hd
                                        WHERE
                                            tr_project_bq_setup_dt.IdSetupHd = '".$IdSetupHd_FormAddDt."' AND
                                            tr_project_bq_setup_dt.NmSetupDt = '".$NmSetupDt_FormAddDt."' AND
                                            tr_project_bq_setup_dt.IdSetupHd = tr_project_bq_setup_hd.IdSetupHd AND
                                            tr_project_bq_setup_hd.IdProjectBqHd = '".$IdProjectBqHd."'
                                        ");
            $ada_q1 = mysqli_num_rows($q1);
            */
            $ada_q1 = 0;
    
            if($ada_q1 == 0){
                //insert
                $q3 = mysqli_query($koneksi,"INSERT INTO tr_project_bq_setup_dt
                                                (IdSetupHd, NmSetupDt, KetSetupDt, IdMsItemSat, QtySetupDt, HargaSatuanDt, LastUpdateBy, LastUpdateDate)
                                                VALUES
                                                ('".$IdSetupHd_FormAddDt."','".$NmSetupDt_FormAddDt."','".$KetSetupDt_FormAddDt."','".$IdMsItemSat_FormAddDt."','".$QtySetupDt_FormAddDt."','".$HargaSatuanDt_FormAddDt."','".$UserId."',now())
                                            ");
                if($q3){
                    $TabWindow = $IdSetupHd_FormAddDt;
                    ob_start();
                    include "../View_SetupBq.php";
                    $html = ob_get_contents();
                    ob_end_clean();
                                
                    $response = array(
                                    'status' => 'sukses',
                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                    '.$NmSetupDt_FormAddDt.' berhasil ditambahkan pada '.$NmSetupHd_FormAddDt,
                                    'html' => $html
                                );
                }
                else {
                    $gagal_q3 = mysqli_query($koneksi,"DELETE FROM tr_project_bq_setup_dt
                                                            WHERE
                                                                IdSetupHd = '".$IdSetupHd_FormAddDt."' AND
                                                                NmSetupDt = '".$NmSetupDt_FormAddDt."' AND
                                                                IdMsItemSat = '".$IdMsItemSat_FormAddDt."' AND
                                                                QtySetupDt = '".$QtySetupDt_FormAddDt."' AND
                                                                HargaSatuanDt = '".$HargaSatuanDt_FormAddDt."' AND
                                                                LastUpdateBy = '".$KetSetupDt_FormAddDt."'
                                                    ");

                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Pekerjaan detail sudah ada di kelompok header yang sama !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi semua data yang tersedia !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> transaksi gagal karena status BQ sudah berubah. Silahkan refresh browser !',
        );
    }
   

    echo json_encode($response);

?>