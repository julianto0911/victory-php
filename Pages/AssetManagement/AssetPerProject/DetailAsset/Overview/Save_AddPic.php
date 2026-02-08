<?php
    session_start();
    //mengambil session login
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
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
    include('../../../../../Function/Enkripsi/function.php');
    include('../../../../../Function/DatePendek.php');
    include('../../../../../Function/CompressImage.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //defayult
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddPic'])); 
    $IdAssetProject = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetProject_FormAddPic'])); 
    $TabWindow = 0;

    //kontent
    $NmAsset_FormAddPic = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['NmAsset_FormAddPic']))); 
    $Foto_FormUploadInv = $_FILES['Foto_FormAddPic']['name'];

    if($Foto_FormUploadInv != ''){
        //cek dulu apa spec suda ada
        $q1 = mysqli_query($koneksi,"SELECT
                                        StatusAssetHd
                                    FROM
                                        tr_asset_project_hd
                                    WHERE
                                        IdAssetProject = '".$IdAssetProject."' and
                                        IdProject = '".$IdProject."'
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusAssetHd = $data_q1['StatusAssetHd'];

        if($StatusAssetHd == 'a'){
            //MEMBUAT FOLDER
                if((file_exists("../../../../../UploadFile/ManagementAsset/$IdProject"))&&(is_dir("../../../../../UploadFile/ManagementAsset/$IdProject"))){
                    //folder sudah ada
                    $BuatFolder = true;
                }
                else {
                    $BuatFolder=mkdir("../../../../../UploadFile/ManagementAsset/$IdProject",0777,true);
                }

                $uploadPath = "../../../../../UploadFile/ManagementAsset/$IdProject/";
                $RandomDate_doc = date('dmYHis');

            //File info 
                $fileName_1 = basename($_FILES["Foto_FormAddPic"]["name"]); 
                $fileName = $RandomDate_doc.'-'.$fileName_1;
                $imageUploadPath = $uploadPath . $fileName; 
                $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION); 

                // Image temp source 
                $imageTemp = $_FILES["Foto_FormAddPic"]["tmp_name"]; 

                // Tipe format yang diperbolehkan 
                    $allowTypes = array('jpg','png','jpeg','gif','JPG','PNG','JEPG','GIF'); 
                    
                    if(in_array($fileType, $allowTypes)){ 
                        // Ukuran Kompresi 75 (bisa diganti dengan yang lain)
                        $compressedImage = compressImage($imageTemp, $imageUploadPath, 25); 
                        
                        if($compressedImage){                         
                            $lanjut = 'Lanjut';
                        }
                        else{ 
                            $FileHapus = $uploadPath.$fileName;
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
               


            


            //UPLOAD BERHASIL
                if($lanjut == 'Lanjut'){
                    //insert database
                    $q2 = mysqli_query($koneksi,"INSERT INTO
                                                    tr_asset_project_foto
                                                        (IdAssetProject, Foto)
                                                    VALUES
                                                        ('".$IdAssetProject."','".$fileName."')
                                                ");

                    if($q2){
                        ob_start();
                        include "../ViewDetailAsset.php";                    
                        $html = ob_get_contents();
                                ob_end_clean();
                                    
                        $response = array(
                                        'status' => 'sukses',
                                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                    Photo untuk '.$IdAssetProject.' berhasil ditambah',
                                        'html' => $html
                                    );

                    }
                    else {
                        $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                                tr_asset_project_foto
                                                            WHERE
                                                                IdAssetProject = '".$IdAssetProject."' AND
                                                                Foto = '".$fileName."'
                                                        ");

                        $FileHapus = $uploadPath.$fileName;
                        unlink($FileHapus);

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transakai gagal, Silahkan ulangi kembali !',
                        );
                    }
                }
        }
        else{
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Foto sudah tidak bisa ditambahkan karena kode asset ini sudah di lock !',
            );
        }

    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> file yang diupload tidak boleh kosong !',
        );
    }

    echo json_encode($response);

?>