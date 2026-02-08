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
    

    if(isset($_POST['CheckDuluPosting'])){
        $IdTrRapHd_PostingForm = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_PostingForm'])); 
        $NmProjectView_PostingForm = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectView_PostingForm'])); 
        $IdProjectView_PostingForm  = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectView_PostingForm'])); 

        if($IdTrRapHd_PostingForm != '' AND $NmProjectView_PostingForm != '' AND $IdProjectView_PostingForm != ''){
            //cek status
            $q1 = mysqli_query($koneksi,"SELECT StatusTrRapHd FROM tr_project_rap_hd WHERE IdTrRapHd ='".$IdTrRapHd_PostingForm."' AND IdProject = '".$IdProjectView_PostingForm."'");
            $data_q1 = mysqli_fetch_array($q1);
            $StatusTrRapHd = $data_q1['StatusTrRapHd'];

            if($StatusTrRapHd == 'b'){
                //update
                $q2 = mysqli_query($koneksi,"UPDATE tr_project_rap_hd
                                                SET
                                                    StatusTrRapHd = 'c',
                                                    PostingBy = '".$UserId."',
                                                    PostingDate = now()
                                                WHERE
                                                    IdTrRapHd = '".$IdTrRapHd_PostingForm."' AND
                                                    IdProject = '".$IdProjectView_PostingForm."' AND
                                                    StatusTrRapHd = 'b'
                                            ");
                if($q2){
                    ob_start();
                    include "View_RapList.php";
                    $html = ob_get_contents();
                    ob_end_clean();
        
                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="icon fas fa-check"></i> Transaksi terakhir : <br>
                                    RAP # '.$IdTrRapHd_PostingForm.' dengan project name '.$NmProjectView_PostingForm.' berhasil diposting. Status kini berubah menjadi menunggu approval',
                        'html' => $html
                    );
                }
                else {
                    $gagal_q2 = mysqli_query($koneksi,"UPDATE tr_project_rap_hd
                                                            SET
                                                                StatusTrRapHd = 'b',
                                                                PostingBy = null,
                                                                PostingDate = null
                                                            WHERE
                                                                IdTrRapHd = '".$IdTrRapHd_PostingForm."' AND
                                                                IdProject = '".$IdProjectView_PostingForm."' 
                                                        ");
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali (06.03).',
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Terjadi kesalahan, Silahkan refresh browser dan ulangi kembali (06.02)',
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