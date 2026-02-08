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
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormEditDraft'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHd_FormEditDraft'])); 
    $IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormEditDraft'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormEditDraft'])); 

    //tele
    $TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormEditDraft'])); 
    $NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormEditDraft'])); 

    //Content
    $IdMsItemSat_FormAddIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['IdMsSatuan_FormEditDraft'])); 
    $VolumeDraftDt_FormAddIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['VolumeDraftDt_FormEditDraft'])); 
    $KdPekerjaanDraftDt_FormAddIsiDraft = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['KdPekerjaanDraftDt_FormEditDraft']))); 
    $NmPekerjaanDraftDt_FormAddIsiDraft = ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['NmPekerjaanDraftDt_FormEditDraft'])))); 
    $UraianDraftDt_FormAddIsiDraft_asal = mysqli_real_escape_string($koneksi, trim($_POST['UraianDraftDt_FormEdit'])); 
    $TypePekerjaan_FormAddIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['TypePekerjaan_FormEditDraft'])); 

    $UrutanDraft_FormEditDraft = mysqli_real_escape_string($koneksi, trim($_POST['UrutanDraft_FormEditDraft'])); 
    $AvailBudget_Form = mysqli_real_escape_string($koneksi, trim($_POST['AvailBudget_Form'])); 

    $IdDraftDt_FormEditDraft = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftDt_FormEditDraft'])); 

    //echo 'IdTrRapHd = '.$IdTrRapHd;
    if($IdTrRapHd == 'NoRap'){
        $KdMsCoaProjectDt_FormAddIsiDraft = 1;
    }
    else {
        $KdMsCoaProjectDt_FormAddIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt_FormEditDraft'])); 
    }

    if($IdProjectDefault != '' AND $IdDraftHd != '' AND $IdMsItemSat_FormAddIsiDraft != 'null' AND $VolumeDraftDt_FormAddIsiDraft != '' AND $KdPekerjaanDraftDt_FormAddIsiDraft != '' AND $NmPekerjaanDraftDt_FormAddIsiDraft != '' AND $KdMsCoaProjectDt_FormAddIsiDraft != 'null' AND $TypePekerjaan_FormAddIsiDraft !='null' AND $UrutanDraft_FormEditDraft !=''){
        if($AvailBudget_Form > 0 or $IdTrRapHd == 'NoRap'){
            //mengmabil urautan pada database 
            $q1 = mysqli_query($koneksi,"SELECT
                                            tr_spk_subkon_dt.Urutan AS UrutanDba
                                        FROM
                                            tr_spk_subkon_dt
                                        WHERE
                                            IdSpkSubkonDt  = '".$IdDraftDt_FormEditDraft."' AND
                                            IdSpkSubkonHd = '".$IdDraftHd."' AND
                                            TypePekerjaan = '".$TypePekerjaan_FormAddIsiDraft."'
                                        ");
            $data_q1 = mysqli_fetch_assoc($q1);
            $UrutanDba = $data_q1['UrutanDba'];

            if($UrutanDba == $UrutanDraft_FormEditDraft){
                //urutan tidak diganti
                $Lanjut1 = 'Oke';
            }
            else {
                //urutan diganti
                //mengambil urutan dalam database tr_subkon_draft_dt
                $q2 = mysqli_query($koneksi,"SELECT
                                                IdSpkSubkonDt
                                            FROM
                                                tr_spk_subkon_dt
                                            WHERE
                                                IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                TypePekerjaan = '".$TypePekerjaan_FormAddIsiDraft."' AND
                                                Urutan = '".$UrutanDraft_FormEditDraft."' 
                                            ");

                $Ada_q2 = mysqli_fetch_row($q2);

                if($Ada_q2 == 0){
                    $Lanjut1 = 'Oke';
                }
                else {
                    $Lanjut1 = 'NoOke';
                }
            }

            if($Lanjut1 == 'Oke'){
                //updatge databanse
                $q3 = mysqli_query($koneksi,"UPDATE
                                                tr_spk_subkon_dt
                                            SET
                                                KdPekerjaanSubkonDt = '".$KdPekerjaanDraftDt_FormAddIsiDraft."',
                                                NmPekerjaanSubkonDt = '".$NmPekerjaanDraftDt_FormAddIsiDraft."',
                                                TypePekerjaan = '".$TypePekerjaan_FormAddIsiDraft."',
                                                UraianSubkonDt = '".$UraianDraftDt_FormAddIsiDraft_asal."',
                                                IdMsSatuanSubkonDt = '".$IdMsItemSat_FormAddIsiDraft."',
                                                VolSubkonDt = '".$VolumeDraftDt_FormAddIsiDraft."',
                                                KdMsCoaProjectDtSubkonDt = '".$KdMsCoaProjectDt_FormAddIsiDraft."',
                                                Urutan = '".$UrutanDraft_FormEditDraft."',
                                                VolLap = '".$VolumeDraftDt_FormAddIsiDraft."'
                                            WHERE
                                                IdSpkSubkonDt  = '".$IdDraftDt_FormEditDraft."' AND
                                                IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                StatusSubkonDt = 'm' 
                                            ");
                if($q3){
                    ob_start();
                    include "View_SetupPekerjaan_0.php";
                    $html = ob_get_contents();
                    ob_end_clean();
                                                
                    $response = array(
                                    'status' => 'sukses',
                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                Pekerjaan '.$KdPekerjaanDraftDt_FormAddIsiDraft.' ('.$NmPekerjaanDraftDt_FormAddIsiDraft.') berhasil diedit',
                                    'html' => $html
                    );
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Gagal, Silahkan ulangi kembali !',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Urutan sudah pernah dipakai !',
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