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

    $IdProjectAccess = $_SESSION['IdProjectAccess'];
    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormHapusIsiDraft'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHd_FormHapusIsiDraft'])); 
    $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormHapusIsiDraft'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormHapusIsiDraft'])); 

    //tele
    $TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormHapusIsiDraft'])); 
    $NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormHapusIsiDraft'])); 

    //Content
    $IdDraftDt_FormHapusIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftDt_FormHapusIsiDraft'])); 
    $KdPekerjaanDraftDt_FormHapusIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['KdPekerjaanDraftDt_FormHapusIsiDraft'])); 
    $NmPekerjaanDraftDt_FormHapusIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['NmPekerjaanDraftDt_FormHapusIsiDraft'])); 


    if($IdProjectDefault != '' AND $IdDraftHd != '' AND $KdPekerjaanDraftDt_FormHapusIsiDraft != '' AND $NmPekerjaanDraftDt_FormHapusIsiDraft != ''){
        //cek status tr_subkon_draft_dt == a
        $q1 = mysqli_query($koneksi,"SELECT
                                        StatusSubkonDt
                                    FROM
                                        tr_spk_subkon_dt
                                    WHERE
                                        IdSpkSubkonDt  = '".$IdDraftDt_FormHapusIsiDraft."' AND
                                        KdPekerjaanSubkonDt = '".$KdPekerjaanDraftDt_FormHapusIsiDraft."' AND
                                        NmPekerjaanSubkonDt = '".$NmPekerjaanDraftDt_FormHapusIsiDraft."'
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusDraftDt = $data_q1['StatusSubkonDt'];

        if($StatusDraftDt == 'm'){
            //delete
            $q2 = mysqli_query($koneksi,"DELETE FROM
                                                tr_spk_subkon_dt
                                            WHERE
                                                IdSpkSubkonDt = '".$IdDraftDt_FormHapusIsiDraft."' AND
                                                KdPekerjaanSubkonDt = '".$KdPekerjaanDraftDt_FormHapusIsiDraft."' AND
                                                NmPekerjaanSubkonDt = '".$NmPekerjaanDraftDt_FormHapusIsiDraft."' AND
                                                StatusSubkonDt = 'm'         
                                        ");
            if($q2){
                ob_start();
                include "View_SetupPekerjaan_0.php";
                $html = ob_get_contents();
                ob_end_clean();
                        
                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                Pekerjaan '.$KdPekerjaanDraftDt_FormHapusIsiDraft.' ('.$NmPekerjaanDraftDt_FormHapusIsiDraft.') berhasil dihapus dari draft SPK ini',
                    'html' => $html
                );
            }
            else {
                $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                        tr_spk_subkon_dt
                                                    WHERE
                                                        IdSpkSubkonDt = '".$IdDraftDt_FormHapusIsiDraft."' AND
                                                        KdPekerjaanSubkonDt = '".$KdPekerjaanDraftDt_FormHapusIsiDraft."' AND
                                                        NmPekerjaanSubkonDt = '".$NmPekerjaanDraftDt_FormHapusIsiDraft."' AND
                                                        StatusSubkonDt = 'm'         
                                                ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete gagal, silahkan ulangi kembali !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete gagal karena status transaksi sudah berubah !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
        );
    }

    echo json_encode($response);
   
?>
