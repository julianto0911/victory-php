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

    $FormAdd_UserId = strtolower(trim($_POST['FormAdd_UserId'])); 
    $FormAdd_UserName = ucwords(strtolower(trim($_POST['FormAdd_UserName']))); 
    $FormAdd_UserPassword = trim($_POST['FormAdd_UserPassword']); 
    $FormAdd_IdUserLevel = trim($_POST['FormAdd_IdUserLevel']); 
    $FormAdd_GenPass  = trim($_POST['FormAdd_GenPass']); 
    $FormAdd_IdSysUserLoc  = trim($_POST['FormAdd_IdSysUserLoc']); 
    $FormAdd_IdDivision = trim($_POST['FormAdd_IdDivision']); 
    $FormAdd_SignFile = $_FILES['FormAdd_SignFile']['name'];

    //include api wrapper
    require_once __DIR__ . '/../../../../API/UserApi.php';
    if($FormAdd_SignFile != ''){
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
            $target = $RandomDate.'_'.$FormAdd_SignFile;
            $tmpTujuan = $_FILES['FormAdd_SignFile']['tmp_name'];
            
            // Move uploaded file
            if (!move_uploaded_file($tmpTujuan, $pathTujuan.$target)) {
                $error = error_get_last();
                error_log('Failed to move uploaded file: ' . $pathTujuan.$target . ' - ' . ($error ? $error['message'] : 'Unknown error'));
                $target = null;
            }
        }
    }
    else{
        $target = null;
    }

    $result = UserApi::apiCreateUser(
        $FormAdd_UserId,
        $FormAdd_UserPassword,
        $FormAdd_UserName,
        $FormAdd_IdUserLevel,
        $FormAdd_IdSysUserLoc,
        $target,
        'y',
        $FormAdd_IdDivision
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
                        User Id '.$FormAdd_UserId.' berhasil disimpan',
            'html' => $html
        );
    } else{
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> '.$result['data']['message'],
        );
    }

    echo json_encode($response);  