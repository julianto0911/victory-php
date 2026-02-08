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
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddIsiDraft'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHd_FormAddIsiDraft'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddIsiDraft'])); 
    $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormAddIsiDraft'])); 

    //tele
    $TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormAddIsiDraft'])); 
    $NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormAddIsiDraft'])); 

    //Content
    $IdMsItemSat_FormAddIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['IdMsItemSat_FormAddIsiDraft'])); 
    $VolumeDraftDt_FormAddIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['VolumeDraftDt_FormAddIsiDraft'])); 
    $KdPekerjaanDraftDt_FormAddIsiDraft = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['KdPekerjaanDraftDt_FormAddIsiDraft']))); 
    $NmPekerjaanDraftDt_FormAddIsiDraft = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['NmPekerjaanDraftDt_FormAddIsiDraft'])))); 
    $Pemasangan_FormAddIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['Pemasangan_FormAddIsiDraft'])); 
    $Material_FormAddIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['Material_FormAddIsiDraft'])); 
    $UraianDraftDt_FormAddIsiDraft_asal = mysqli_real_escape_string($koneksi, trim($_POST['UraianDraftDt_FormAddIsiDraft'])); 
    $TypePekerjaan_FormAddIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['TypePekerjaan_FormAddIsiDraft'])); 

    $AvailBudget_Form = mysqli_real_escape_string($koneksi, trim($_POST['AvailBudget_Form'])); 

    //echo 'IdTrRapHd = '.$IdTrRapHd;
    if($IdTrRapHd == 'NoRap'){
        $KdMsCoaProjectDt_FormAddIsiDraft = 1;
    }
    else {
        $KdMsCoaProjectDt_FormAddIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt_FormAddIsiDraft'])); 
    }
    
    
    if($IdProjectDefault != '' AND $IdDraftHd != '' AND $IdMsItemSat_FormAddIsiDraft != 'null' AND $VolumeDraftDt_FormAddIsiDraft != '' AND $KdPekerjaanDraftDt_FormAddIsiDraft != '' AND $NmPekerjaanDraftDt_FormAddIsiDraft != '' AND $KdMsCoaProjectDt_FormAddIsiDraft != 'null' AND $TypePekerjaan_FormAddIsiDraft !='null'){
        if($AvailBudget_Form > 0 or $IdTrRapHd == 'NoRap'){
        
            //mengambil urutan dalam database tr_subkon_draft_dt
            $q7 = mysqli_query($koneksi,"SELECT
                                            MAX(tr_spk_subkon_dt.Urutan) as MaxUrutanDraft
                                        FROM
                                            tr_spk_subkon_dt
                                        WHERE
                                            tr_spk_subkon_dt.IdSpkSubkonHd = '".$IdDraftHd."' AND
                                            tr_spk_subkon_dt.TypePekerjaan = '".$TypePekerjaan_FormAddIsiDraft."'
                                        ");
            $data_q7 = mysqli_fetch_assoc($q7);
            $MaxUrutanDraft = $data_q7['MaxUrutanDraft'];
            
            if ($MaxUrutanDraft == "") {
                $NewUrutanDraft = 1;
            } 
            else {
                $NewUrutanDraft = $MaxUrutanDraft + 1;
            }
            
            //insert database
            $q6 = mysqli_query($koneksi,"INSERT INTO tr_spk_subkon_dt
                                            (IdSpkSubkonHd, KdPekerjaanSubkonDt, NmPekerjaanSubkonDt, TypePekerjaan, UraianSubkonDt, IdMsSatuanSubkonDt, VolSubkonDt, VolLap, KdMsCoaProjectDtSubkonDt, StatusSubkonDt, LastInputBy, LastInputDate, Urutan)
                                            VALUES
                                            ('".$IdDraftHd."', '".$KdPekerjaanDraftDt_FormAddIsiDraft."','".$NmPekerjaanDraftDt_FormAddIsiDraft."', '".$TypePekerjaan_FormAddIsiDraft."','".$UraianDraftDt_FormAddIsiDraft_asal."','".$IdMsItemSat_FormAddIsiDraft."','".$VolumeDraftDt_FormAddIsiDraft."','".$VolumeDraftDt_FormAddIsiDraft."','".$KdMsCoaProjectDt_FormAddIsiDraft."','m','".$UserId."',now(),'".$NewUrutanDraft."')
                                        "); 

            if($q6){
                ob_start();
                include "View_SetupPekerjaan_0.php";
                $html = ob_get_contents();
                ob_end_clean();
                                            
                $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                            Pekerjaan '.$KdPekerjaanDraftDt_FormAddIsiDraft.' ('.$NmPekerjaanDraftDt_FormAddIsiDraft.') berhasil ditambahkan pada draft SPK ini',
                                'html' => $html
                );
            }
            else {
                $gagal_q6 = mysqli_query($koneksi,"DELETE FROM
                                                            tr_spk_subkon_dt
                                                        WHERE
                                                            KdPekerjaanSubkonDt = '".$KdPekerjaanDraftDt_FormAddIsiDraft."' AND
                                                            NmPekerjaanSubkonDt = '".$NmPekerjaanDraftDt_FormAddIsiDraft."' AND
                                                            IdMsSatuanSubkonDt = '".$IdMsItemSat_FormAddIsiDraft."' 
                                                            TypePekerjaan = '".$TypePekerjaan_FormAddIsiDraft."' AND
                                                            KdMsCoaProjectDtSubkonDt = '".$KdMsCoaProjectDt_FormAddIsiDraft."' AND
                                                            StatusSubkonDt = 'm' AND
                                                            LastInputBy = '".$UserId."' 
                                                    ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> transaksi gagal, silahkan ulangi kembali !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Budget tidak tersedia !',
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