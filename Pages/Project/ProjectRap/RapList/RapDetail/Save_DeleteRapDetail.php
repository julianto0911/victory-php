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
    

    if(isset($_POST['CheckDulu_Delete'])){
        $KdMsCoaProjectDt_gabung_Form = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt_gabung_Form'])); 
        $NmRapDetailForm = mysqli_real_escape_string($koneksi, trim($_POST['NmRapDetailForm'])); 

        $IdTrRapDtForm = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapDtForm'])); 
        $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd'])); 

        $KdMsCoaProjectDtForm = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDtForm'])); 

        if($KdMsCoaProjectDtForm !='' AND $NmRapDetailForm !='' AND $IdTrRapDtForm !='' AND $IdTrRapHd !='' AND $KdMsCoaProjectDtForm !=''){
            //delete
            $q1 = mysqli_query($koneksi,"DELETE FROM tr_project_rap_dt WHERE IdTrRapDt = '".$IdTrRapDtForm."' AND  IdTrRapHd = '".$IdTrRapHd."'");

            if($q1){
                //berhasil delete
                //mengambil type TabWindow
                $q3 = mysqli_query($koneksi,"SELECT KdMsCoaProjectHd FROM ms_coa_project_dt WHERE KdMsCoaProjectDt ='".$KdMsCoaProjectDtForm."'");
                $data_q3 = mysqli_fetch_array($q3);
                $TabWindow = $data_q3['KdMsCoaProjectHd'];

                //berhasil
                ob_start();
                include "View_RapDetail.php";
                $html = ob_get_contents();
                ob_end_clean();
        
                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                '.$NmRapDetailForm.' dengan COA '.$KdMsCoaProjectDt_gabung_Form.' berhasil dihapus dari RAP '.$IdTrRapHd,
                    'html' => $html
                );

            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (06.13)',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Terjadi kesalahan, Silahkan refresh browser dan ulangi kembali (06.12)',
            );
        }
    }
    else{
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui pernyataan dulu',
        );
    }

    echo json_encode($response);
?>