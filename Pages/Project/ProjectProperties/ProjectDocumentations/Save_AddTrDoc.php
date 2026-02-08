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
    

    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject'])); 
    $IdMsDoc = mysqli_real_escape_string($koneksi, trim($_POST['IdMsDoc'])); 
    $KetTrProjectDoc = ucwords(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['KetTrProjectDoc'])))); 
    $FileTrProjectDoc = $_FILES['FileTrProjectDoc']['name'];

    if($IdMsDoc != 'null' AND $FileTrProjectDoc != '' AND $IdProject != 'null'){
        //cek nama file apa sama
        $q1 = mysqli_query($koneksi,"SELECT 
                                        IdTrProjectDoc
                                    FROM
                                        tr_project_doc
                                    WHERE
                                        FileTrProjectDoc = '".$FileTrProjectDoc."' AND
                                        IdProject = '".$IdProject."'
                                    ");
        $ada_q1 = mysqli_num_rows($q1);

        if($ada_q1 <=0){
            //cek apa jenis doc sudah pernah dinput
            $q2 = mysqli_query($koneksi,"SELECT 
                                            IdTrProjectDoc
                                        FROM
                                            tr_project_doc
                                        WHERE
                                            IdMsDoc = '".$IdMsDoc."' AND
                                            IdProject = '".$IdProject."'
                                        ");
            
            $ada_q2 = mysqli_num_rows($q2);

            if($ada_q2 <=0){
                //upload 
                    //membuat folder
                        if((file_exists("../../../../UploadFile/ProjectDocument/$IdProject"))&&(is_dir("../../../../UploadFile/ProjectDocument/$IdProject"))) {
                            $BuatFolder = true;
                        }
                        else {
                            $BuatFolder=mkdir("../../../../UploadFile/ProjectDocument/$IdProject",0777,true);
                        }

                    //upload files
                        if($BuatFolder){
                            $pathTujuan = "../../../../UploadFile/ProjectDocument/$IdProject/";
                            $target = $_FILES['FileTrProjectDoc']['name'] ;
                            $tmpTujuan = $_FILES['FileTrProjectDoc']['tmp_name'];
                            move_uploaded_file($tmpTujuan, $pathTujuan.$target);

                            //Insert data
                            $q3 = mysqli_query($koneksi,"INSERT INTO
                                                            tr_project_doc
                                                            (IdProject, IdMsDoc, FileTrProjectDoc, KetTrProjectDoc, StatusTrProjectDoc, LastUpdateBy)
                                                            VALUES
                                                            ('".$IdProject."','".$IdMsDoc."','".$FileTrProjectDoc."','".$KetTrProjectDoc."','y','".$UserId."')
                                                        ");

                            if($q3){
                                ob_start();
                                include "View_TrDoc.php";
                                $html = ob_get_contents();
                                ob_end_clean();
                    
                                $response = array(
                                    'status' => 'sukses',
                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                '.$FileTrProjectDoc.' berhasil disimpan',
                                    'html' => $html
                                );
                            }
                            else {
                                $gagal_q3 = mysqli_query($koneksi,"DELETE FROM
                                                                        tr_project_doc
                                                                    WHERE
                                                                        IdProject = '".$IdProject."' AND
                                                                        IdMsDoc = '".$IdMsDoc."' AND
                                                                        FileTrProjectDoc = '".$FileTrProjectDoc."' AND
                                                                        KetTrProjectDoc = '".$KetTrProjectDoc."' AND
                                                                        StatusTrProjectDoc = 'y' AND
                                                                        LastUpdateBy = '".$UserId."'
                                                                ");

                                //hapus file
                                $file = $pathTujuan.$target;
                                unlink($file);

                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal. Silahkan ulangi kembali (05.01) .. ',
                                );
                            }
                        }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Type Document yang sama sudah ada didatabase project ini ..  ',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nama file yang sama sudah ada didatabase project ini ..  ',
            );
        }
        
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang tersedia ..  ',
        );
    }

    echo json_encode($response);
?>