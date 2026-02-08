<?php
    ini_set('session.cookie_lifetime', 0);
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
    $IdProjectAccess = $_SESSION['IdProjectAccess'];

    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../Function/DatePendek.php');
    include('../../../../../../Function/CompressImage.php');

    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['IdEmployee_FormDelDoc'])); 
    $NmEmployee = mysqli_real_escape_string($koneksi, trim($_POST['NmEmployee_FormDelDoc'])); 
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormDelDoc'])); 
    $TabWindow = 4;

    //kontent
    $IdTrUpload_FormDelDoc = mysqli_real_escape_string($koneksi, trim($_POST['IdTrUpload_FormDelDoc'])); 
    $FileLokasi_FormDelDoc = mysqli_real_escape_string($koneksi, trim($_POST['FileLokasi_FormDelDoc'])); 
    $NmFile_FormDelDoc = mysqli_real_escape_string($koneksi, trim($_POST['NmFile_FormDelDoc'])); 


    if($IdTrUpload_FormDelDoc != '' AND $FileLokasi_FormDelDoc != '' AND $NmFile_FormDelDoc != ''){
        //cek satus tr_transaksi_upload == a
        $q1 = mysqli_query($koneksi,"SELECT
                                        StatusTrUpload
                                    FROM
                                        tr_transaksi_upload
                                    WHERE
                                        IdTrUpload = '".$IdTrUpload_FormDelDoc."' AND
                                        IdProject  = '".$IdProjectDefault."' AND 
                                        DocNumber = '".$IdEmployee."'
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusTrUpload = $data_q1['StatusTrUpload'];

        if($StatusTrUpload == 'a'){
            //menghapus foto
                $pathTujuan = "../../../../../../$FileLokasi_FormDelDoc/";
                $fileBarang = $pathTujuan.$NmFile_FormDelDoc;
                unlink($fileBarang);

            //delete tr_transaksi_upload
                $q1 = mysqli_query($koneksi,"DELETE FROM
                                                        tr_transaksi_upload
                                                    WHERE
                                                        IdTrUpload = '".$IdTrUpload_FormDelDoc."' AND
                                                        NmFile = '".$NmFile_FormDelDoc."' AND
                                                        DocNumber = '".$IdEmployee."' AND
                                                        IdProject = '".$IdProjectDefault."' AND
                                                        StatusTrUpload = 'a'
                                                    ");
                if($q1){
                    ob_start();
                    include "../View_DetailEmp.php";
                    $html = ob_get_contents();
                    ob_end_clean();
                                
                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                    Document  berhasil dihapus',
                        'html' => $html
                    ); 
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete document gagal, Silahkan ulangi kembali !',
                    );
                }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete document gagal, Silahkan ulangi kembali !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
        );
    }

    echo json_encode($response);

?>