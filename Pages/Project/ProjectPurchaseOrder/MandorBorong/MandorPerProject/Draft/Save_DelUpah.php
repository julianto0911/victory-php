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
    
    
    if(isset($_POST['CheckDulu'])){
        //defauly
        $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefaultDelForm'])); 
        $TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindow_DelForm']));

        $IdSpkUpahHd_DelForm = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DelForm']));
        $NmMandor_DelForm = mysqli_real_escape_string($koneksi, trim($_POST['NmMandor_DelForm']));
        $NmPekerjaan_DelForm = mysqli_real_escape_string($koneksi, trim($_POST['NmPekerjaan_DelForm']));

        //echo 'IdProjectDefault ='.$IdProjectDefault.'<br>';

        if($IdProjectDefault != '' AND $IdSpkUpahHd_DelForm != '' AND $NmMandor_DelForm != '' AND $NmPekerjaan_DelForm != ''){
            //delete tr_spk_upah_dt
                $q2 = mysqli_query($koneksi,"DELETE FROM
                                                    tr_spk_upah_dt
                                                WHERE
                                                    IdSpkUpahHd = '".$IdSpkUpahHd_DelForm."' AND
                                                    StatusSpkUpahDt = 'a'
                                            ");
                $q3 = mysqli_query($koneksi,"DELETE FROM
                                                    tr_spk_upah_hd
                                                WHERE
                                                    IdSpkUpahHd = '".$IdSpkUpahHd_DelForm."' AND
                                                    IdProject = '".$IdProjectDefault."' AND
                                                    KdMsCoaProjectHd = 4 AND
                                                    StatusSpkUpahHd not in('c','d')
                                                ");

                $q4 = mysqli_query($koneksi,"DELETE FROM
                                                    tr_spk_upah_tc
                                                WHERE
                                                    IdSpkUpahHd = '".$IdSpkUpahHd_DelForm."' AND
                                                    StatusSpkUpahTc = 'a'
                                            ");



                if($q2 and $q3 and $q4){
                    ob_start();
                    include "../View_MandorBorong.php";
                    $html = ob_get_contents();
                    ob_end_clean();
        
                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                    Draft SPK No '.$IdSpkUpahHd_DelForm.' dengan mandor '.$NmMandor_DelForm.' berhasil dihapus.',
                        'html' => $html
                    );
                }
                else {
                    $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                    tr_spk_upah_dt
                                                WHERE
                                                    IdSpkUpahHd = '".$IdSpkUpahHd_DelForm."' AND
                                                    StatusSpkUpahDt = 'a'
                                            ");
                    $gagal_q3 = mysqli_query($koneksi,"DELETE FROM
                                                tr_spk_upah_hd
                                            WHERE
                                                IdSpkUpahHd = '".$IdSpkUpahHd_DelForm."' AND
                                                IdProject = '".$IdProjectDefault."' AND
                                                KdMsCoaProjectHd = '4' AND
                                                StatusSpkUpahHd = 'a'
                                            ");
                    $gagal_q4 = mysqli_query($koneksi,"DELETE FROM
                                                            tr_spk_upah_tc
                                                        WHERE
                                                            IdSpkUpahHd = '".$IdSpkUpahHd_DelForm."' AND
                                                            StatusSpkUpahTc = 'a'
                                                    ");
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Transaksi gagal, silahkan ulangi kembali',
                    );
                }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Terjadi kesalahan, silahkan refresh browser dan ulangi kembali',
            );
        }
    }

    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="fa-solid fa-triangle-exclamation"></i> Silahkan setujui pernyataan dulu',
        );
    }

    echo json_encode($response);                  


?>