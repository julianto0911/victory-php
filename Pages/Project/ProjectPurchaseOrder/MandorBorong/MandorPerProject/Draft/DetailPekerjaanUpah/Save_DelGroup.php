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
    

    //default
        $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormDelGroup'])); 
        $IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormDelGroup'])); 
        $StatusSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['StatusSpkUpahHd_FormDelGroup'])); 

    //kontent
        $KdPekerjaan_FormDelGroup = mysqli_real_escape_string($koneksi, trim($_POST['KdPekerjaan_FormDelGroup'])); 
        $ForInfo_FormDelGroup = mysqli_real_escape_string($koneksi, trim($_POST['KdPekerjaan2_FormDelGroup'])); 


    if(isset($_POST['CheckDulu'])){
        if($IdProjectDefault != '' AND $IdSpkUpahHd != '' AND $StatusSpkUpahHd != '' AND $KdPekerjaan_FormDelGroup != '' AND $ForInfo_FormDelGroup != ''){

            //cel status tr_spk_upah_hd == a
            $q1 = mysqli_query($koneksi,"SELECT
                                                StatusSpkUpahHd
                                            FROM
                                                tr_spk_upah_hd
                                            where
                                                IdSpkUpahHd  = '".$IdSpkUpahHd."' AND
                                                IdProject  = '".$IdProjectDefault."'           
                                        ");
            $data_q1 = mysqli_fetch_assoc($q1);
            $StatusSpkUpahHd = $data_q1['StatusSpkUpahHd'];

            if($StatusSpkUpahHd == 'a'){
                //delete tr_spk_upah_dt
                $q2 = mysqli_query($koneksi,"DELETE FROM
                                                    tr_spk_upah_dt
                                                WHERE
                                                    IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                    KdPekerjaan = '".$KdPekerjaan_FormDelGroup."' AND
                                                    StatusSpkUpahDt = 'a' 
                                            ");
                if($q2){
                    //delete tr_spk_upah_group_dt
                    $q3 = mysqli_query($koneksi,"DELETE FROM
                                                        tr_spk_upah_group_dt
                                                    WHERE
                                                        IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                        KdPekerjaan = '".$KdPekerjaan_FormDelGroup."'                    
                                                ");
                    if($q3){
                        ob_start();
                        include "View_DetailPekerjaanUpah_0.php";
                        $html = ob_get_contents();
                        ob_end_clean();
            
                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                        Group <quote class="text-warning">'.$ForInfo_FormDelGroup.' </quote> dan detail didalamnya berhasil dihapus dari spk ini',
                            'html' => $html
                        );
                    }
                    else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Group gagal dihapus, silahkan ulangi kembali',
                        );
                    }
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Group gagal dihapus, silahkan ulangi kembali',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Group gagal diupadate karena status Draft sudah berubah',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Isi semua data yang diperlukan',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Silahkan check pernyataan dulu',
        );
    }

    echo json_encode($response);
?>