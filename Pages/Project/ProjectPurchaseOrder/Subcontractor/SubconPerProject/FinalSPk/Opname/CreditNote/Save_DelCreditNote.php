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

    include('../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../Function/DatePendek.php');
    include('../../../../../../../../Function/CompressImage.php');
    
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormDelCreditNote'])); 
    $IdSpkSubkonHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DefaultFormDelCreditNote'])); 
    $TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormDelCreditNote'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormDelCreditNote'])); 

    //Isi
    $IdUpahCnDt_FormDelCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['IdUpahCnDt_FormDelCreditNote'])); 
    $IdMandorCreditNote_FormDelCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['IdMandorCreditNote_FormDelCreditNote'])); 
    $NmMandorCreditNote_FormDelCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['NmMandorCreditNote_FormDelCreditNote'])); 
    $TotalUpahCnDt_FormDelCreditNote_kotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalUpahCnDt_FormDelCreditNote'])); 
    $TotalUpahCnDt_FormDelCreditNote = preg_replace('/\D/','',$TotalUpahCnDt_FormDelCreditNote_kotor);
    $FotoBuktiUpahCnDt_FormDelCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['FotoBuktiUpahCnDt_FormDelCreditNote'])); 

    //tele
    $Tele = mysqli_query($koneksi, "SELECT
                                        TelegramNotif,
                                        ApiToken,
                                        ChatId
                                    FROM
                                        tr_project_setting
                                    WHERE
                                        IdProject = '".$IdProjectDefault."'
                                    ");
    $DataTele = mysqli_fetch_assoc($Tele);
    $TelegramNotif = $DataTele['TelegramNotif'];
    $ApiToken = $DataTele['ApiToken'];
    $ChatId = $DataTele['ChatId'];

    //TASK TO PM
    $DivTujuanPm = 6; //lapangan proyek
    $IdJabatanPm = 2; //manager //userlevel
    $TypeTransaksi = 'SOS'; //opname subkon


    
    if($IdProjectDefault != '' AND $IdSpkSubkonHd != '' AND $IdUpahCnDt_FormDelCreditNote != '' AND $IdMandorCreditNote_FormDelCreditNote != '' AND $NmMandorCreditNote_FormDelCreditNote != ''  AND $TotalUpahCnDt_FormDelCreditNote != ''){
        //cek status
        $q1 = mysqli_query($koneksi,"SELECT
                                            StatusSubkonCnDt
                                        FROM
                                            tr_subkon_cn_dt
                                        WHERE
                                            IdSubkonCnDt  = '".$IdUpahCnDt_FormDelCreditNote."' AND
                                            IdSpkSubkonHd = '".$IdSpkSubkonHd."'       
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusUpahCnDt = $data_q1['StatusSubkonCnDt'];

        if($StatusUpahCnDt == 'a'){
            $pathTujuan_foto = "../../../../../../../../UploadFile/Project/Subcontractor/CreditNote/$IdProjectDefault/";
            $FileHapus = $pathTujuan_foto.$FotoBuktiUpahCnDt_FormDelCreditNote;
            unlink($FileHapus);

            //delete
            $q2 = mysqli_query($koneksi,"DELETE FROM
                                            tr_subkon_cn_dt
                                        WHERE
                                            IdSubkonCnDt = '".$IdUpahCnDt_FormDelCreditNote."' AND
                                            IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                            StatusSubkonCnDt = 'a' 
                                        ");
            if($q2){
                //menghapus task
                $q21 = mysqli_query($koneksi,"DELETE FROM
                                                            tr_task_hd
                                                        WHERE
                                                            IdDiv_Asal = '".$MyIdDivision."' AND
                                                            IdDiv_Tujuan = '".$DivTujuanPm."' AND
                                                            IdProject = '".$IdProjectDefault."' AND
                                                            TypeTransaksi = '".$TypeTransaksi."' AND
                                                            NoTransaksi = '".$IdSpkSubkonHd."' AND
                                                            KetTaskHd = 'Setujui atau tolak Kasbon Subkon ini (rp. ".number_format($TotalUpahCnDt_FormDelCreditNote).")' AND
                                                            StatusTaskHd = 'a' AND
                                                            IdJabatan_Asal = '".$MyIdJabatan."' AND
                                                            IdJabatan_Tujuan = '".$IdJabatanPm."' 
                                                    ");
                if($q21){
                    if($TelegramNotif == 'y'){
                        $Pesan = '🤖 Pengajuan kasbon atas SPK Subkon No ['.$IdSpkSubkonHd.'] dibatalkan oleh ['.$UserName.']. Task PM sudah diupdate.';

                        $data = [
                        'chat_id' => $ChatId,
                        'text' => $Pesan,
                        ];
                        $responseTele = file_get_contents("https://api.telegram.org/bot$ApiToken/sendMessage?" . http_build_query($data));
                    }


                    ob_start();
                    include "../View_OpnameSubkon.php";
                    $html = ob_get_contents();
                    ob_end_clean();
    
                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                        Pengajuan kasbon atas SPK Subkon No '.$IdSpkSubkonHd.' dengan nama subkon '.$NmMandorCreditNote_FormDelCreditNote.' berhasil dihapus.',
                        'html' => $html
                    );
                }
                else {
                    $gagal_q21 = mysqli_query($koneksi,"DELETE FROM
                                                            tr_task_hd
                                                        WHERE
                                                            IdDiv_Asal = '".$MyIdDivision."' AND
                                                            IdDiv_Tujuan = '".$DivTujuanPm."' AND
                                                            IdProject = '".$IdProjectDefault."' AND
                                                            TypeTransaksi = '".$TypeTransaksi."' AND
                                                            NoTransaksi = '".$IdSpkSubkonHd."' AND
                                                            KetTaskHd = 'Setujui atau tolak Kasbon Subkon ini (rp. ".number_format($TotalUpahCnDt_FormDelCreditNote).")' AND
                                                            StatusTaskHd = 'a' AND
                                                            IdJabatan_Asal = '".$MyIdJabatan."' AND
                                                            IdJabatan_Tujuan = '".$IdJabatanPm."' 
                                                    ");

                    $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                            tr_subkon_cn_dt
                                                        WHERE
                                                            IdSubkonCnDt = '".$IdUpahCnDt_FormDelCreditNote."' AND
                                                            IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                            StatusSubkonCnDt = 'a' 
                                                        ");
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete gagal, Silahkan ulangi kembali !',
                    ); 
                }
                
            }
            else {
                $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                            tr_subkon_cn_dt
                                                        WHERE
                                                            IdSubkonCnDt = '".$IdUpahCnDt_FormDelCreditNote."' AND
                                                            IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                            StatusSubkonCnDt = 'a' 
                                                        ");
                 $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete gagal, Silahkan ulangi kembali !',
                );                                                   
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete gagal karena status sudah berubah !',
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