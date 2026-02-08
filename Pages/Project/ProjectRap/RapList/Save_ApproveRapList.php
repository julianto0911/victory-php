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

    include('../../../../Connection/DbaConnection.php');
    include('../../../../Library/inc.session.php');
    include('../../../../Function/DateToIndo.php');
    include('../../../../Function/TglMysql_Vuk.php');
    include('../../../../Function/Enkripsi/function.php');
    include('../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    if(isset($_POST['CheckDuluAppForm'])){
        $IdTrRapHd_AppForm = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_AppForm'])); 
        $NmProjectView_AppForm = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectView_AppForm'])); 
        $IdProjectView_AppForm  = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectView_AppForm'])); 

        if($IdTrRapHd_AppForm != '' AND $NmProjectView_AppForm != '' AND $IdProjectView_AppForm != ''){
            //cek status
            $q1 = mysqli_query($koneksi,"SELECT StatusTrRapHd FROM tr_project_rap_hd WHERE IdTrRapHd ='".$IdTrRapHd_AppForm."' AND IdProject = '".$IdProjectView_AppForm."'");
            $data_q1 = mysqli_fetch_array($q1);
            $StatusTrRapHd = $data_q1['StatusTrRapHd'];

            if($StatusTrRapHd == 'c'){
                //update
                $q2 = mysqli_query($koneksi,"UPDATE tr_project_rap_hd
                                                SET
                                                    StatusTrRapHd = 'd',
                                                    ApproveBy = '".$UserId."',
                                                    ApproveDate = now()
                                                WHERE
                                                    IdTrRapHd = '".$IdTrRapHd_AppForm."' AND
                                                    IdProject = '".$IdProjectView_AppForm."' AND
                                                    StatusTrRapHd = 'c'
                                            ");
                if($q2){
                    ob_start();
                    include "View_RapList.php";
                    $html = ob_get_contents();
                    ob_end_clean();
        
                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="icon fas fa-check"></i> Transaksi terakhir : <br>
                                    RAP # '.$IdTrRapHd_AppForm.' dengan project name '.$NmProjectView_AppForm.' berhasil diapprpve. Status kini berubah menjadi Locked',
                        'html' => $html
                    );
                }
                else {
                    $gagal_q2 = mysqli_query($koneksi,"UPDATE tr_project_rap_hd
                                                            SET
                                                                StatusTrRapHd = 'c',
                                                                ApproveBy = null,
                                                                ApproveDate = null
                                                            WHERE
                                                                IdTrRapHd = '".$IdTrRapHd_AppForm."' AND
                                                                IdProject = '".$IdProjectView_AppForm."' 
                                                        ");
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali (06.05).',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status RAP ini sudah berubah. Silahkan refresh browser dan ulangi kembali.',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Terjadi kesalahan, Silahkan refresh browser dan ulangi kembali (06.04)',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Anda belum menyetujui pernyataan pada form ini.',
        );
    }

    echo json_encode($response);
?>