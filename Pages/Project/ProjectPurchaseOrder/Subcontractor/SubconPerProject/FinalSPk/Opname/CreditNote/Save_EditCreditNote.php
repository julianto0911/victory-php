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
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_DefaultFormEditCreditNote'])); 
    $IdSpkSubkonHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DefaultFormEditCreditNote'])); 
    $TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormEditCreditNote'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormEditCreditNote'])); 

    //Isi
    $IdUpahCnDt_FormEditCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['IdUpahCnDt_FormEditCreditNote'])); 
    $IdMandorCreditNote_FormEditCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['IdMandorCreditNote_FormEditCreditNote'])); 
    $NmMandorCreditNote_FormEditCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['NmMandorCreditNote_FormEditCreditNote'])); 
    $KetUpahCnDt_FormEditCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['KetUpahCnDt_FormEditCreditNote'])); 

    $TotalUpahCnDt_FormEditCreditNote_kotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalUpahCnDt_FormEditCreditNote'])); 
    $TotalUpahCnDt_FormEditCreditNote = preg_replace('/\D/','',$TotalUpahCnDt_FormEditCreditNote_kotor);

    $TglUpahCnDt_FormEditCreditNote = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglUpahCnDt_FormEditCreditNote']))); 

    //fotp
    $FotoBukti_FormEditCreditNote = basename($_FILES['FotoBukti_FormEditCreditNote']['name']);
    $FotoBuktiLama = mysqli_real_escape_string($koneksi, trim($_POST['FotoBuktiLama'])); 

    if($_POST['CheckDulu_FormEditCreditNote']){
         $q3 = mysqli_query($koneksi,"SELECT 
                                            StatusSubkonHd
                                        FROM
                                            tr_spk_subkon_hd
                                        WHERE
                                            IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                            IdProject = '".$IdProjectDefault."' AND
                                            KdMsCoaProjectHd = '3'
                                        ");
            $data_q3 = mysqli_fetch_assoc($q3);
            $StatusSubkonHd = $data_q3['StatusSubkonHd'];

            if($StatusSubkonHd == 'b' or $StatusSubkonHd == 'c'){
                if($KetUpahCnDt_FormEditCreditNote != '' AND $TotalUpahCnDt_FormEditCreditNote !='' AND $TglUpahCnDt_FormEditCreditNote != '--'){
                    //cek status
                    $q1 = mysqli_query($koneksi,"SELECT
                                                    StatusSubkonCnDt
                                                FROM
                                                    tr_subkon_cn_dt
                                                WHERE
                                                    IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                    IdSubkonCnDt  = '".$IdUpahCnDt_FormEditCreditNote."'
                                                ");
                    $data_q1 = mysqli_fetch_array($q1);
                    $StatusUpahCnDt = $data_q1['StatusSubkonCnDt'];

                    if($StatusUpahCnDt == 'a'){
                        if($FotoBukti_FormEditCreditNote != ''){
                            $pathTujuan_foto = "../../../../../../../../UploadFile/Project/Subcontractor/CreditNote/$IdProjectDefault/";
                            $RandomDate_doc = date('dmYHis');

                            //hapus foto lama
                            $file_del = $pathTujuan_foto.$FotoBuktiLama;
                            unlink($file_del);



                            //upload baru
                            // File info 
                            $target_Foto = $RandomDate_doc.'_'.$FotoBukti_FormEditCreditNote;
                            $imageUploadPath = $pathTujuan_foto . $target_Foto; 
                            $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION); 

                            // Image temp source 
                            $imageTemp = $_FILES["FotoBukti_FormEditCreditNote"]["tmp_name"];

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

                        }
                        else {
                            $target_Foto = $FotoBuktiLama;
                        }

                        //uupdate databsae
                        $q2 = mysqli_query($koneksi,"UPDATE
                                                        tr_subkon_cn_dt
                                                    SET
                                                        TglSubkonCnDt = '".$TglUpahCnDt_FormEditCreditNote."',
                                                        KetSubkonCnDt = '".$KetUpahCnDt_FormEditCreditNote."',
                                                        TotalSubkonCnDt = '".$TotalUpahCnDt_FormEditCreditNote."',
                                                        FotoBuktiSubkonCnDt = '".$target_Foto."',
                                                        InputBy = '".$UserId."',
                                                        InputDate = now()
                                                    where
                                                        IdSubkonCnDt  = '".$IdUpahCnDt_FormEditCreditNote."' AND
                                                        IdSpkSubkonHd  = '".$IdSpkSubkonHd."' AND
                                                        StatusSubkonCnDt  = 'a' 
                                                    ");


                        if($q2){
                            ob_start();
                            include "../View_OpnameSubkon.php";
                            $html = ob_get_contents();
                            ob_end_clean();
            
                            $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                            Credit Note untuk SPK Subkon No '.$IdSpkSubkonHd.' dengan nama Subkon '.$NmMandorCreditNote_FormEditCreditNote.' berhasil diedit.',
                                'html' => $html
                            );

                        }
                        else {
                            $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                    tr_subkon_cn_dt
                                                                SET
                                                                    TglSubkonCnDt = '".$TglUpahCnDt_FormEditCreditNote."',
                                                                    KetSubkonCnDt = '".$KetUpahCnDt_FormEditCreditNote."',
                                                                    TotalSubkonCnDt = '".$TotalUpahCnDt_FormEditCreditNote."',
                                                                    FotoBuktiSubkonCnDt = '".$target_Foto."',
                                                                    InputBy = '".$UserId."',
                                                                    InputDate = now()
                                                                where
                                                                    IdSubkonCnDt  = '".$IdUpahCnDt_FormEditCreditNote."' AND
                                                                    IdSpkSubkonHd  = '".$IdSpkSubkonHd."' AND
                                                                    StatusSubkonCnDt  = 'a' 
                                                                ");

                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> edit gagal, Silahkan refresh browser dan ulangi kembali !',
                            );
                        }
                    }
                    else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Edit gagal karena status transaksi ini sudah berubah !',
                        );
                    }
                }   
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi semua data yang dibutuhkan !',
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
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui pernyataan dulu !',
        );
    } 

    echo json_encode($response);

?>