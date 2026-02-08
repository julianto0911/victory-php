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
 
    include('../../../../Library/inc.session.php');
    include('../../../../Function/Enkripsi/function.php');

    
    date_default_timezone_set('Asia/Jakarta'); 

    $StatusUser_FormEdit =  trim($_POST['StatusUser_FormEdit']); 
    $UserIdTable_FormEdit = strtolower(trim($_POST['UserIdTable_FormEdit'])); 
    $UserNameTable_FormEdit = strtolower(trim($_POST['UserNameTable_FormEdit'])); 
    $FormAdd_UserPassword = trim($_POST['FormAdd_UserPassword']); 
    $IdUserLevel_FormEdit = trim($_POST['IdUserLevel_FormEdit']); 
    $FormEdit_GenPass = trim($_POST['FormEdit_GenPass']); 
    $IdSysUserLoc_FormEdit = trim($_POST['IdSysUserLoc_FormEdit']); 
    $IdDivision_FormEdit = trim($_POST['IdDivision_FormEdit']); 
    $SignFileDba_FormEdit = trim($_POST['SignFileDba_FormEdit']); 

    $FormEdit_SignFile = $_FILES['FormEdit_SignFile']['name'];

    //include api wrapper
    require_once __DIR__ . '/../../../../API/UserApi.php';

    //early exit 
    if(!($UserNameTable_FormEdit != '')){
        exit;
    }

    if($FormEdit_SignFile != ''){
        //sign dirubah
        // Use absolute path to avoid relative path issues
        $pathTujuan = __DIR__ . '/../../../../UploadFile/MasterData/User/TandaTangan/';
        $target = null;
        
        // Create directory if it doesn't exist
        if (!is_dir($pathTujuan)) {
            if (!mkdir($pathTujuan, 0775, true)) {
                error_log('Failed to create directory: ' . $pathTujuan);
            }
        }
        
        // Check if directory is writable before attempting to move file
        if (!is_writable($pathTujuan)) {
            error_log('Directory is not writable: ' . $pathTujuan . ' (Permission: ' . substr(sprintf('%o', fileperms($pathTujuan)), -4) . ')');
            $target = null;
        } else {
            $RandomDate = date('dmYHis');
            $target = $RandomDate.'_'.$FormEdit_SignFile;
            $tmpTujuan = $_FILES['FormEdit_SignFile']['tmp_name'];
            
            // Move uploaded file
            if (move_uploaded_file($tmpTujuan, $pathTujuan.$target)) {
                // Delete old file if it exists
                if (!empty($SignFileDba_FormEdit)) {
                    $fileHapus = $pathTujuan.$SignFileDba_FormEdit;
                    if (file_exists($fileHapus)) {
                        unlink($fileHapus);
                    }
                }
            } else {
                $error = error_get_last();
                error_log('Failed to move uploaded file: ' . $pathTujuan.$target . ' - ' . ($error ? $error['message'] : 'Unknown error'));
                $target = null;
            }
        }
    } else {
        $target = null;
    }

    $result = UserApi::apiUpdateUser(
        $UserIdTable_FormEdit,
        $FormAdd_UserPassword,
        $UserNameTable_FormEdit,
        $IdUserLevel_FormEdit,
        $IdSysUserLoc_FormEdit,
        $StatusUser_FormEdit,
        $target,
        $IdDivision_FormEdit
    );

    if($result['code'] == 200){
        //get user levels and locations from api 
        $data = UserApi::apiGetUserLevels(); 
        $user_levels = $data['data']['levels'];
        $user_locations = $data['data']['locations'];
        $user_list = $data['data']['list'];
        
        ob_start();
        include "View_UserLogin.php";
        $html = ob_get_contents();
        ob_end_clean();

        $response = array(
            'status' => 'sukses',
            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i>  Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                        User '.$UserNameTable_FormEdit.' berhasil dirubah',
            'html' => $html
        );
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> '.$result['data']['message'],
        );
    }

    echo json_encode($response); 
?>


