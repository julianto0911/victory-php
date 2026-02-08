<?php
    session_start();
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdMenu = $_SESSION['IdMenu'];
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
    include('../../../../../Function/DatePendek.php');
    
    
    date_default_timezone_set('Asia/Jakarta');
    

    if(isset($_POST['CheckDulu_Selesai'])){
        $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd'])); 
        $IdProject_Posting_Form = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_Posting_Form'])); 
        $NmProject_selesai_form = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_selesai_form'])); 

        if($IdTrRapHd != '' AND $IdProject_Posting_Form != '' AND $NmProject_selesai_form != '' ){
            //mengecek dulu status apa masuih a
            $q1 = mysqli_query($koneksi,"SELECT 
                                            StatusTrRapHd
                                        FROM
                                            tr_project_rap_hd
                                        WHERE
                                            IdTrRapHd = '".$IdTrRapHd."' AND
                                            IdProject = '".$IdProject_Posting_Form."'
                                        ");
            $data_q1 = mysqli_fetch_array($q1);
            $StatusTrRapHd = $data_q1['StatusTrRapHd'];

            if($StatusTrRapHd == 'a'){
                //mengubah status
                $q2 = mysqli_query($koneksi,"UPDATE tr_project_rap_hd
                                                SET
                                                    StatusTrRapHd ='b',
                                                    SelesaikanBy = '".$UserId."',
                                                    SelesaikanDate = now()
                                                WHERE
                                                    IdTrRapHd = '".$IdTrRapHd."' AND
                                                    IdProject = '".$IdProject_Posting_Form."' AND
                                                    StatusTrRapHd = 'a'
                                            ");
                if($q2){
                    $TabWindow = 0;

                    //berhasil
                    ob_start();
                    include "View_RapDetail.php";
                    $html = ob_get_contents();
                    ob_end_clean();
            
                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                    '.$IdTrRapHd.' untuk project '.$NmProject_selesai_form.' berhasil diselesaikan.  Saat ini transaksi anda sedang menunggu posting dari bagian terkait.',
                        'html' => $html
                    );

                }
                else {
                    $gagal_q2 = mysqli_query($koneksi,"UPDATE tr_project_rap_hd
                                                        SET
                                                            StatusTrRapHd ='a',
                                                            SelesaikanBy = null,
                                                            SelesaikanDate = null
                                                        WHERE
                                                            IdTrRapHd = '".$IdTrRapHd."' AND
                                                            IdProject = '".$IdProject_Posting_Form."'
                                                    ");
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal. Silahkan ulangi kembali. (06.15)',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status untuk RAP ini sudah berubah. Silahkan refresh browser dan ulangi kembali',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Terjadi kesalahan. Silahkan refresh browser dan ulangi kembali. (06.14)',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Anda belum menyetujui pernyataan pada form ini',
        );
    }

    echo json_encode($response);
?>