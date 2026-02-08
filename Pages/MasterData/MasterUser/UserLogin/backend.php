<?php
session_start();

// Check sessions without including inc.session.php (which outputs HTML)
if(empty($_SESSION['UserId']) || empty($_SESSION['UserName']) || empty($_SESSION['IdUserLevel']) || empty($_SESSION['IdMenu'])) {
    header('Content-Type: application/json');
    echo json_encode([
        "draw" => isset($_GET["draw"]) ? intval($_GET["draw"]) : 1,
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => [],
        "error" => "Session expired. Please reload the page."
    ]);
    exit;
}

$UserId = $_SESSION['UserId'];
$UserName = $_SESSION['UserName'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$IdSysUserLoc = $_SESSION['IdSysUserLoc'];

$IdMenu = $_SESSION['IdMenu'];
$ValidasiAccess = $_SESSION['ValidasiAccess'];
$ValidasiInput = $_SESSION['ValidasiInput'];
$ValidasiPost = $_SESSION['ValidasiPost'];
$ValidasiApprove = $_SESSION['ValidasiApprove'];

// Don't include inc.session.php as it outputs HTML - we handle session check above
include('../../../../API/UserApi.php');
include('../../../../Function/Enkripsi/function.php');

date_default_timezone_set('Asia/Jakarta');

$action = isset($_GET["action"]) ? $_GET["action"] : "";
switch($action){
    case "list":
        getList();
        break;
    case "add":
    case "create":
        create();
        break;
    case "edit":
        edit();
        break;
    default:
        // If no action or invalid action, return error
        header('Content-Type: application/json');
        echo json_encode([
            "draw" => isset($_GET["draw"]) ? intval($_GET["draw"]) : 1,
            "recordsTotal" => 0,
            "recordsFiltered" => 0,
            "data" => [],
            "error" => "Invalid action parameter"
        ]);
        exit;
        break;
}

function getList(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Get DataTables parameters
    $draw = isset($_GET["draw"]) ? intval($_GET["draw"]) : 1;
    $start = isset($_GET["start"]) ? intval($_GET["start"]) : 0;
    $length = isset($_GET["length"]) ? intval($_GET["length"]) : 25;
    $searchValue = isset($_GET["search"]["value"]) ? $_GET["search"]["value"] : null;
    
    // Get sorting parameters
    $orderColumn = isset($_GET["order"][0]["column"]) ? intval($_GET["order"][0]["column"]) : 0;
    $orderDir = isset($_GET["order"][0]["dir"]) ? $_GET["order"][0]["dir"] : "asc";
    
    // Map DataTables column index to sort field
    // Column indices: 0=No, 1=User ID(hidden), 2=User Full Name, 3=Level, 4=Branch, 5=Division, 6=Signature, 7=Status, 8=Action
    // API allowed sort fields: "user_id", "user_name", "user_level", "user_location", "division_name"
    $sortFields = ["user_name", "user_id", "user_name", "user_level", "user_location", "division_name", "user_name", "user_name", "user_name"];
    $sort = isset($sortFields[$orderColumn]) ? $sortFields[$orderColumn] : "user_name";
    
    // Calculate page number (DataTables uses start/length, API uses page/size)
    $page = ($length > 0) ? floor($start / $length) + 1 : 1;
    $size = $length > 0 ? $length : 25;
    
    // Call API
    $apiResponse = UserApi::apiGetUserListPage($page, $size, $searchValue, $sort, $orderDir);
    
    // Check if API call was successful
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        // Return error response for DataTables
        $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : "Failed to fetch data";
        error_log("API Error: " . $errorMsg);
        echo json_encode([
            "draw" => $draw,
            "recordsTotal" => 0,
            "recordsFiltered" => 0,
            "data" => [],
            "error" => $errorMsg
        ]);
        exit;
    }
    
    // Extract data and pagination info from API response
    $data = [];
    if (isset($apiResponse['data']) && is_array($apiResponse['data'])) {
        $data = $apiResponse['data'];
    }
    
    $pagination = isset($apiResponse['meta_data']['pagination']) ? $apiResponse['meta_data']['pagination'] : null;
    
    // Get permission for action buttons
    global $ValidasiApprove;
    $hasApprovePermission = isset($ValidasiApprove) && in_array('1_y', $ValidasiApprove);
    
    // Format data for DataTables
    $formattedData = [];
    $rowNumber = $start + 1; // Start numbering from current page
    
    foreach ($data as $item) {
        // Format each row - API returns: user_id, user_name, user_level, user_location, division_name, status_user, sign_file
        $userId = isset($item['user_id']) ? $item['user_id'] : '';
        $userName = isset($item['user_name']) ? $item['user_name'] : '';
        $idUserLevel = isset($item['id_user_level']) ? $item['id_user_level'] : '';
        $userLevel = isset($item['user_level']) ? $item['user_level'] : '';
        $idSysUserLoc = isset($item['id_sys_user_loc']) ? $item['id_sys_user_loc'] : '';
        $userLocation = isset($item['user_location']) ? $item['user_location'] : '';
        $idDivision = isset($item['id_division']) && $item['id_division'] !== null ? $item['id_division'] : '';
        $divisionName = isset($item['division_name']) && $item['division_name'] !== null ? $item['division_name'] : '-';
        $statusUser = isset($item['status_user']) ? $item['status_user'] : 'n';
        $signFile = isset($item['sign_file']) && $item['sign_file'] !== null ? $item['sign_file'] : '';
        
        // Format status badge
        $statusBadge = ($statusUser == 'y') 
            ? '<span class="badge badge-success col-12">Aktive</span>' 
            : '<span class="badge badge-danger col-12">Pasive</span>';
        
        // Format signature link
        $signatureLink = '';
        if ($hasApprovePermission && !empty($signFile)) {
            $signatureLink = '<a class="example-image-link text-info" href="UploadFile/MasterData/User/TandaTangan/' . htmlspecialchars($signFile) . '" data-lightbox="example-set">Click Here</a>';
        } else if (!$hasApprovePermission) {
            $signatureLink = '<i class="fa-solid fa-circle-minus text-danger"> </i> <quote class="text-danger"> Access Denied !</quote>';
        }
        
        // Format user ID display
        $userIdDisplay = $hasApprovePermission 
            ? $userId 
            : '<i class="fa-solid fa-circle-minus text-danger"> </i> <quote class="text-danger"> Access Denied !</quote>';
        
        $formattedData[] = [
            $rowNumber++, // No
            $userId, // User ID (hidden)
            $userName, // User Full Name
            $userLevel, // Level (display name)
            $userLocation, // Branch (display name)
            $divisionName, // Division (display name)
            $signatureLink, // Signature
            $statusBadge, // Status
            '', // Action buttons will be added in JavaScript
            $idUserLevel, // ID User Level (hidden, for edit form)
            $idSysUserLoc, // ID Sys User Loc (hidden, for edit form)
            $idDivision, // ID Division (hidden, for edit form)
            $signFile, // Sign File (hidden, for edit form)
        ];
    }
    
    // Get total records
    $recordsTotal = 0;
    $recordsFiltered = 0;
    
    if ($pagination) {
        $recordsTotal = isset($pagination['total_records']) ? (int)$pagination['total_records'] : count($data);
        $recordsFiltered = $recordsTotal; // If API handles filtering, use filtered count
    } else {
        $recordsTotal = count($data);
        $recordsFiltered = count($data);
    }
    
    // Return DataTables format
    $response = [
        "draw" => $draw,
        "recordsTotal" => $recordsTotal,
        "recordsFiltered" => $recordsFiltered,
        "data" => $formattedData
    ];
    
    // Clear any output and send JSON
    echo json_encode($response);
    exit; // Prevent any trailing output
}

function create(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Get POST parameters
    $userId = isset($_POST['FormAdd_UserId']) ? strtolower(trim($_POST['FormAdd_UserId'])) : '';
    $userName = isset($_POST['FormAdd_UserName']) ? ucwords(strtolower(trim($_POST['FormAdd_UserName']))) : '';
    $userPassword = isset($_POST['FormAdd_UserPassword']) ? trim($_POST['FormAdd_UserPassword']) : '';
    $idUserLevel = isset($_POST['FormAdd_IdUserLevel']) ? trim($_POST['FormAdd_IdUserLevel']) : '';
    $idSysUserLoc = isset($_POST['FormAdd_IdSysUserLoc']) ? trim($_POST['FormAdd_IdSysUserLoc']) : '';
    $idDivision = isset($_POST['FormAdd_IdDivision']) ? trim($_POST['FormAdd_IdDivision']) : '';
    $signFile = isset($_FILES['FormAdd_SignFile']['name']) ? $_FILES['FormAdd_SignFile']['name'] : '';
    
    // Validate required fields
    if (empty($userId) || empty($userName) || empty($idUserLevel) || empty($idSysUserLoc)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan'
        ]);
        exit;
    }
    
    // Handle file upload if present
    $target = null;
    if (!empty($signFile)) {
        $pathTujuan = __DIR__ . '/../../../../UploadFile/MasterData/User/TandaTangan/';
        
        // Create directory if it doesn't exist
        if (!is_dir($pathTujuan)) {
            if (!mkdir($pathTujuan, 0775, true)) {
                error_log('Failed to create directory: ' . $pathTujuan);
            }
        }
        
        // Check if directory is writable
        if (is_writable($pathTujuan)) {
            $RandomDate = date('dmYHis');
            $target = $RandomDate . '_' . $signFile;
            $tmpTujuan = $_FILES['FormAdd_SignFile']['tmp_name'];
            
            // Move uploaded file
            if (!move_uploaded_file($tmpTujuan, $pathTujuan . $target)) {
                $error = error_get_last();
                error_log('Failed to move uploaded file: ' . $pathTujuan . $target . ' - ' . ($error ? $error['message'] : 'Unknown error'));
                $target = null;
            }
        } else {
            error_log('Directory is not writable: ' . $pathTujuan);
        }
    }
    
    // Call API to create user
    $apiResponse = UserApi::apiCreateUser(
        $userId,
        $userPassword,
        $userName,
        $idUserLevel,
        $idSysUserLoc,
        $target,
        'y',
        $idDivision
    );
    
    // Check API response
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : 'Transaksi gagal, Silahkan ulangi kembali';
        if (isset($apiResponse['data']['message'])) {
            $errorMsg = $apiResponse['data']['message'];
        }
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . $errorMsg
        ]);
        exit;
    }
    
    // Success response
    echo json_encode([
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>User Id ' . $userId . ' berhasil disimpan'
    ]);
    exit;
}

function edit(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Get POST parameters
    $userId = isset($_POST['UserIdTable_FormEdit']) ? strtolower(trim($_POST['UserIdTable_FormEdit'])) : '';
    $userName = isset($_POST['UserNameTable_FormEdit']) ? ucwords(strtolower(trim($_POST['UserNameTable_FormEdit']))) : '';
    $userPassword = isset($_POST['FormAdd_UserPassword']) ? trim($_POST['FormAdd_UserPassword']) : '';
    $idUserLevel = isset($_POST['IdUserLevel_FormEdit']) ? trim($_POST['IdUserLevel_FormEdit']) : '';
    $idSysUserLoc = isset($_POST['IdSysUserLoc_FormEdit']) ? trim($_POST['IdSysUserLoc_FormEdit']) : '';
    $idDivision = isset($_POST['IdDivision_FormEdit']) ? trim($_POST['IdDivision_FormEdit']) : '';
    $statusUser = isset($_POST['StatusUser_FormEdit']) ? trim($_POST['StatusUser_FormEdit']) : '';
    $signFileOld = isset($_POST['SignFileDba_FormEdit']) ? trim($_POST['SignFileDba_FormEdit']) : '';
    $signFileNew = isset($_FILES['FormEdit_SignFile']['name']) ? $_FILES['FormEdit_SignFile']['name'] : '';
    
    // Validate required fields
    if (empty($userId) || empty($userName) || empty($idUserLevel) || empty($idSysUserLoc) || empty($statusUser)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan'
        ]);
        exit;
    }
    
    // Handle file upload if present
    $target = null;
    if (!empty($signFileNew)) {
        $pathTujuan = __DIR__ . '/../../../../UploadFile/MasterData/User/TandaTangan/';
        
        // Create directory if it doesn't exist
        if (!is_dir($pathTujuan)) {
            if (!mkdir($pathTujuan, 0775, true)) {
                error_log('Failed to create directory: ' . $pathTujuan);
            }
        }
        
        // Check if directory is writable
        if (is_writable($pathTujuan)) {
            $RandomDate = date('dmYHis');
            $target = $RandomDate . '_' . $signFileNew;
            $tmpTujuan = $_FILES['FormEdit_SignFile']['tmp_name'];
            
            // Move uploaded file
            if (move_uploaded_file($tmpTujuan, $pathTujuan . $target)) {
                // Delete old file if it exists
                if (!empty($signFileOld)) {
                    $fileHapus = $pathTujuan . $signFileOld;
                    if (file_exists($fileHapus)) {
                        unlink($fileHapus);
                    }
                }
            } else {
                $error = error_get_last();
                error_log('Failed to move uploaded file: ' . $pathTujuan . $target . ' - ' . ($error ? $error['message'] : 'Unknown error'));
                $target = null;
            }
        } else {
            error_log('Directory is not writable: ' . $pathTujuan);
        }
    }
    
    // Call API to update user
    $apiResponse = UserApi::apiUpdateUser(
        $userId,
        $userPassword,
        $userName,
        $idUserLevel,
        $idSysUserLoc,
        $statusUser,
        $target,
        $idDivision
    );
    
    // Check API response
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : 'Transaksi gagal, Silahkan ulangi kembali';
        if (isset($apiResponse['data']['message'])) {
            $errorMsg = $apiResponse['data']['message'];
        }
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . $errorMsg
        ]);
        exit;
    }
    
    // Success response
    echo json_encode([
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>User ' . $userName . ' berhasil dirubah'
    ]);
    exit;
}

