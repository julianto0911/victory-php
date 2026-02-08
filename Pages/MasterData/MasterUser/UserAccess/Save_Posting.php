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

    include('../../../../Library/inc.session.php');
    include('../../../../Function/DateToIndo.php');
    include('../../../../Function/Enkripsi/function.php');
            
    date_default_timezone_set('Asia/Jakarta');

    
    $NilaiValidasi_Access = trim($_POST['NilaiValidasi_Access']);
    $IdMenu_Access  = trim($_POST['IdMenu_Access']);
    $UserId_Header_Access = trim($_POST['UserId_Header_Access']); 

    //save access through API
    require_once('../../../../API/UserApi.php');
    $response = UserApi::apiSaveAccess($UserId_Header_Access, $IdMenu_Access, 'posting', $NilaiValidasi_Access*1);