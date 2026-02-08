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
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddCreditNote'])); 
    $IdSpkSubkonHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonHdDefault_FormAddCreditNote'])); 
    $TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormAddCreditNote'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddCreditNote'])); 

    //isi
    $IdSupplierDefault_FormAddCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplierDefault_FormAddCreditNote'])); 
    $NmSupplier_FormAddCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['NmSupplier_FormAddCreditNote'])); 
    $Ket_FormAddCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['Ket_FormAddCreditNote'])); 
    $TotalPengambilan_FormAddCreditNote_kotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalPengambilan_FormAddCreditNote'])); 
    $TotalPengambilan_FormAddCreditNote = preg_replace('/\D/','',$TotalPengambilan_FormAddCreditNote_kotor);
    $TglUpahCnDt_FormAddCreditNote = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglUpahCnDt_FormAddCreditNote']))); 
    
    //foto
    $FotoBukti_FormAddCreditNote = basename($_FILES['FotoBukti_FormAddCreditNote']['name']);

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

    if(isset($_POST['CheckDulu_FormAddCreditNote'])){
        //cek status tr_spk_subkon_hd status == b dan c
            $q2 = mysqli_query($koneksi,"SELECT 
                                            StatusSubkonHd
                                        FROM
                                            tr_spk_subkon_hd
                                        WHERE
                                            IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                            IdProject = '".$IdProjectDefault."' AND
                                            IdSupplier = '".$IdSupplierDefault_FormAddCreditNote."' AND
                                            KdMsCoaProjectHd = '3'
                                        ");
            $data_q2 = mysqli_fetch_assoc($q2);
            $StatusSubkonHd = $data_q2['StatusSubkonHd'];

            if($StatusSubkonHd == 'b' or $StatusSubkonHd == 'c'){
                if($IdProjectDefault != '' AND $IdSpkSubkonHd != '' AND $TabWindow != '' AND $IdSupplierDefault_FormAddCreditNote != '' AND $NmSupplier_FormAddCreditNote != '' AND $Ket_FormAddCreditNote != '' AND $TotalPengambilan_FormAddCreditNote != '' AND $FotoBukti_FormAddCreditNote != '' AND $TglUpahCnDt_FormAddCreditNote != '--'){
                    //membuat folder untuk file upload foto bukti
                    if((file_exists("../../../../../../../../UploadFile/Project/Subcontractor/CreditNote/$IdProjectDefault"))&&(is_dir("../../../../../../../../UploadFile/Project/Subcontractor/CreditNote/$IdProjectDefault"))) {
                        //folder sudah ada
                        $BuatFolder = true;
                    }
                    else {
                        $BuatFolder=mkdir("../../../../../../../../UploadFile/Project/Subcontractor/CreditNote/$IdProjectDefault",0777,true);
                    }

                    $pathTujuan_foto = "../../../../../../../../UploadFile/Project/Subcontractor/CreditNote/$IdProjectDefault/";
                    $RandomDate_doc = date('dmYHis');

                    // File info 
                    $target_Foto = $RandomDate_doc.'_'.$FotoBukti_FormAddCreditNote;
                    $imageUploadPath = $pathTujuan_foto . $target_Foto; 
                    $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION); 

                    // Image temp source 
                    $imageTemp = $_FILES["FotoBukti_FormAddCreditNote"]["tmp_name"]; 

                    //jika file pdf
                    if($fileType == 'pdf'){
                        $UploadPdf = move_uploaded_file($imageTemp, $imageUploadPath);

                        if($UploadPdf){                         
                            $lanjut = 'Lanjut';
                        }
                        else{ 
                            $FileHapus = $pathTujuan_foto.$target_Foto;
                            unlink($FileHapus);
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transakai gagal, Silahkan ulangi kembali !',
                            );
                        }
                    }
                    else {
                        // Tipe format yang diperbolehkan 
                        $allowTypes = array('jpg','png','jpeg','gif'); 
                        if(in_array($fileType, $allowTypes)){ 
                            
                            
                            // Ukuran Kompresi 75 (bisa diganti dengan yang lain)
                            $compressedImage = compressImage($imageTemp, $imageUploadPath, 25); 
                            
                            if($compressedImage){                         
                                $lanjut = 'Lanjut';
                            }
                            else{ 
                                $FileHapus = $pathTujuan_foto.$target_Foto;
                                unlink($FileHapus);
                                
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transakai gagal, Silahkan ulangi kembali !',
                                );
                            } 
                        }
                        else{ 
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Maaf, hanya JPG, JPEG, PNG, & GIF yang diperbolehkan. !',
                            );
                        } 
                    }



                    if($lanjut == 'Lanjut'){
                        //insert database
                        $q1 = mysqli_query($koneksi,"INSERT INTO
                                                        tr_subkon_cn_dt
                                                        (TglSubkonCnDt, IdSpkSubkonHd, KetSubkonCnDt, TotalSubkonCnDt, FotoBuktiSubkonCnDt, StatusSubkonCnDt, InputBy, InputDate)
                                                        VALUES
                                                        ('".$TglUpahCnDt_FormAddCreditNote."','".$IdSpkSubkonHd."','".$Ket_FormAddCreditNote."','".$TotalPengambilan_FormAddCreditNote."','".$target_Foto."','a','".$UserId."',now())
                                                    ");

                        if($q1){
                            //MENGIRIM TASK QS --> PM
                            $q21 = mysqli_query($koneksi,"INSERT INTO
                                                                    tr_task_hd
                                                                    (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                                                    VALUES
                                                                    ('".$MyIdDivision."', '".$DivTujuanPm."', '".$IdProjectDefault."', '".$TypeTransaksi."', '".$IdSpkSubkonHd."', 'Setujui atau tolak Kasbon Subkon ini (rp. ".number_format($TotalPengambilan_FormAddCreditNote).")', 'a', '".$MyIdJabatan."', '".$IdJabatanPm."', '".$UserId."', now())
                                                            ");
                            if($q21){
                                if($TelegramNotif == 'y'){
                                    $Pesan = '🤖 Ada pengajuan kasbon atas SPK Subkon No ['.$IdSpkSubkonHd.'] yang dikirimkan oleh ['.$UserName.']. Saat ini sedang menunggu persetujuan PM.';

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
                                                Pengajuan Credit Note untuk SPK Subkon No '.$IdSpkSubkonHd.' Sebesar Rp. '.number_format($TotalPengambilan_FormAddCreditNote).' berhasil dibuat. Saat ini task sudah diarahkan ke PM. Notifikasi sudah dikirimkan ke telegram',
                                    'html' => $html
                                );
                            }
                            else {
                                //gagal q21
                                $gagal_q1 = mysqli_query($koneksi,"DELETE FROM
                                                                    tr_subkon_cn_dt
                                                                WHERE
                                                                    IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                                    KetSubkonCnDt = '".$Ket_FormAddCreditNote."' AND
                                                                    TotalSubkonCnDt = '".$TotalPengambilan_FormAddCreditNote."' AND
                                                                    FotoBuktiSubkonCnDt = '".$target_Foto."' AND
                                                                    StatusSubkonCnDt = 'a' AND
                                                                    InputBy = '".$UserId."' AND
                                                                    TglSubkonCnDt = '".$TglUpahCnDt_FormAddCreditNote."'
                                                            ");
                                $file_del = $pathTujuan_foto.$target_Foto;
                                unlink($file_del);

                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> transaksi gagal. Silahkan ulangi kembali (Q21) !',
                                );
                            }
                        }
                        else{
                            $gagal_q1 = mysqli_query($koneksi,"DELETE FROM
                                                                    tr_subkon_cn_dt
                                                                WHERE
                                                                    IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                                    KetSubkonCnDt = '".$Ket_FormAddCreditNote."' AND
                                                                    TotalSubkonCnDt = '".$TotalPengambilan_FormAddCreditNote."' AND
                                                                    FotoBuktiSubkonCnDt = '".$target_Foto."' AND
                                                                    StatusSubkonCnDt = 'a' AND
                                                                    InputBy = '".$UserId."' AND
                                                                    TglSubkonCnDt = '".$TglUpahCnDt_FormAddCreditNote."'
                                                            ");
                            $file_del = $pathTujuan_foto.$target_Foto;
                            unlink($file_del);


                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
                            );
                        }
                    }
                }
                else{
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Credit note tidak dapat dibuat karena status SPK sudah berubah !',
                );
            }
    }
    else{
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui pernyataan pertanggung-jawaban dulu !',
        );
    }

    echo json_encode($response);
?>