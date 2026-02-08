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
    

    
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormDel'])); //default
    $IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormDel'])); //default
    $StatusSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['StatusSpkUpahHd_FormDel'])); 

    $NmGroupDetail_FormDel = mysqli_real_escape_string($koneksi, trim($_POST['NmGroupDetail_FormDel']));
    $NmPekerjaanDetail_FormDel = mysqli_real_escape_string($koneksi, trim($_POST['NmPekerjaanDetail_FormDel']));
    $IdSpkUpahDt_FormDel = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahDt_FormDel']));

    if($IdProjectDefault != '' AND $IdSpkUpahHd != '' AND $IdSpkUpahDt_FormDel != '' AND $NmPekerjaanDetail_FormDel != ''){
        //cek status harus masih a
        $q1 = mysqli_query($koneksi,"SELECT 
                                        StatusSpkUpahDt
                                    FROM
                                        tr_spk_upah_dt
                                    WHERE
                                        IdSpkUpahDt = '".$IdSpkUpahDt_FormDel."' AND 
                                        IdSpkUpahHd = '".$IdSpkUpahHd."' 
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusSpkUpahDt = $data_q1['StatusSpkUpahDt'];

        if($StatusSpkUpahDt == 'a'){
            //delete
            $q2 = mysqli_query($koneksi,"DELETE FROM tr_spk_upah_dt
                                            WHERE
                                                IdSpkUpahDt = '".$IdSpkUpahDt_FormDel."' AND
                                                IdSpkUpahHd = '".$IdSpkUpahHd."' and
                                                StatusSpkUpahDt = 'a'
                                        ");
            if($q2){
                ob_start();
                include "View_DetailPekerjaanUpah_0.php";
                $html = ob_get_contents();
                ob_end_clean();
                
                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                    <quote class="text-warning"> '.$NmPekerjaanDetail_FormDel.' </quote> dalam group <quote class="text-warning"> '.$NmGroupDetail_FormDel.' </quote> berhasil dihapus dari spk ini',
                    'html' => $html
                );
            }
            else {
                $gagal_q2 = mysqli_query($koneksi,"DELETE FROM tr_spk_upah_dt
                                            WHERE
                                                IdSpkUpahDt = '".$IdSpkUpahDt_FormDel."' AND
                                                IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                StatusSpkUpahDt = 'a'
                                        ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal, silahkan refresh browser dan ulangi kembali',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Status pekerjaan ini sudah berubah, silahkan refresh browser dan ulangi kembali '.$ada_q1,
            );
        }
    }

    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Isi semua data yang diperlukan',
        );
    }

    echo json_encode($response);
?>