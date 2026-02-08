<?php
session_start(); 
/**
 * Input sanitization function
 */
function antiinjection($data) {
    $filter_sql = stripslashes(strip_tags(htmlspecialchars($data, ENT_QUOTES)));
    return $filter_sql;
}

// Sanitize input
$UserIdVal = antiinjection($_REQUEST["UserId"]);
$PasswordVal = antiinjection($_REQUEST["PassWord"]);
$CorpIdVal = antiinjection($_REQUEST["CorpId"]);

// Include API wrapper
require_once __DIR__ . '/API/AuthApi.php';

try {
    // Attempt login via API
    $result = AuthApi::apiLogin($UserIdVal, $PasswordVal, $CorpIdVal);
    
    if ($result === false) {
        // Login failed - redirect to login page with error
        session_write_close();
        echo("<script>window.location = 'home?page=auth&0001';</script>");
        exit;
    }
    
    // Login successful - extract user data
    $user = $result['user'];
    $token = $result['token'];
    
    // Map API response to session variables (legacy format)
    $_SESSION['UserId'] = $user['user_id'];
    $_SESSION['UserName'] = $user['user_name'];
    $_SESSION['IdUserLevel'] = $user['id_user_level'];
    $_SESSION['IdSysUserLoc'] = $user['id_sys_user_loc'];

    $_SESSION['IdMenu'] = $user['id_menu'];
    $_SESSION['ValidasiAccess'] = $user['access'];
    $_SESSION['ValidasiInput'] = $user['input'];
    $_SESSION['ValidasiPost'] = $user['post'];
    $_SESSION['ValidasiApprove'] = $user['approve'];

    $_SESSION['IdProjectAccess'] = $user['project_teams'];
    $_SESSION['MyIdDivision'] = $user['id_division'];
    
    // Store API token for future API calls
    $_SESSION['api_token'] = $token;
    
     
    // Redirect to dashboard
    echo "<script>window.location='media?page=dashboard'</script>";
    
} catch (Exception $e) {
    // Log error for debugging
    error_log('Login Error: ' . $e->getMessage());
    
    // Redirect to login page with error
    session_write_close();
    echo("<script>window.location = 'home?page=auth&0001';</script>");
    exit;
}
