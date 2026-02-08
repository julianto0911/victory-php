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
require_once('../../../../API/CashApi.php');

date_default_timezone_set('Asia/Jakarta');

$action = isset($_GET["action"]) ? $_GET["action"] : "";
switch($action){
    case "list":
        getList();
        break;
    case "add":
        create();
        break;
    case "edit":
        edit();
        break;
    case "delete":
        delete();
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
    // Column indices: 0=ID, 1=Cash Name, 2=Project ID, 3=Project Name, 4=Account, 5=Account Name, 6=Description, 7=Status, 8=Action
    // API allowed sort fields: "id", "name", "project", "coa", "coa_code"
    $sortFields = ["id", "name", "id", "project", "coa_code", "coa", "name", "name"];
    $sort = isset($sortFields[$orderColumn]) ? $sortFields[$orderColumn] : "id";
    
    // Calculate page number (DataTables uses start/length, API uses page/size)
    $page = ($length > 0) ? floor($start / $length) + 1 : 1;
    $size = $length > 0 ? $length : 25;
    
    // Call API
    $apiResponse = CashApi::apiGetCashList($page, $size, $searchValue, $sort, $orderDir);
    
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
    
    // Format data for DataTables
    $formattedData = [];
    $rowNumber = $start + 1;
    
    foreach ($data as $item) {
        // Format each row
        $idMsKas = isset($item['id_ms_kas']) ? $item['id_ms_kas'] : '';
        $nmMsKas = isset($item['nm_ms_kas']) ? $item['nm_ms_kas'] : '';
        $idProject = isset($item['id_project']) ? $item['id_project'] : '';
        $nmProject = isset($item['nm_project']) ? $item['nm_project'] : '';
        $kdCoaDetail = isset($item['kd_coa_detail']) ? $item['kd_coa_detail'] : '';
        $nmCoaDetail = isset($item['nm_coa_detail']) ? $item['nm_coa_detail'] : '';
        $ketMsKas = isset($item['ket_ms_kas']) ? $item['ket_ms_kas'] : '';
        $statusMsKas = isset($item['status_ms_kas']) ? $item['status_ms_kas'] : 'y';
        
        // Format status badge
        $statusBadge = $statusMsKas == 'y' 
            ? '<quote class="text-success">Active</quote>' 
            : '<quote class="text-danger">Passive</quote>';
        
        $formattedData[] = [
            $idMsKas, // ID
            htmlspecialchars($nmMsKas, ENT_QUOTES, 'UTF-8'), // Cash Name
            $idProject, // Project ID
            htmlspecialchars($nmProject, ENT_QUOTES, 'UTF-8'), // Project Name
            $kdCoaDetail, // Account
            htmlspecialchars($nmCoaDetail, ENT_QUOTES, 'UTF-8'), // Account Name
            htmlspecialchars($ketMsKas, ENT_QUOTES, 'UTF-8'), // Description
            $statusBadge, // Status
            '', // Action buttons will be added in JavaScript
            // Hidden columns for form population
            $idMsKas, // id_ms_kas (hidden)
            $nmMsKas, // nm_ms_kas (hidden)
            $idProject, // id_project (hidden)
            $kdCoaDetail, // kd_coa_detail (hidden)
            $ketMsKas, // ket_ms_kas (hidden)
            $statusMsKas, // status_ms_kas (hidden)
        ];
    }
    
    // Get total records
    $recordsTotal = 0;
    $recordsFiltered = 0;
    
    if ($pagination) {
        $recordsTotal = isset($pagination['total_records']) ? (int)$pagination['total_records'] : count($data);
        $recordsFiltered = $recordsTotal;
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
    
    echo json_encode($response);
    exit;
}

function create(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Get POST parameters
    $nmKas = isset($_POST['a_NmKas']) ? trim($_POST['a_NmKas']) : '';
    $idProject = isset($_POST['a_IdProject']) ? trim($_POST['a_IdProject']) : '';
    $kdCoaAcc = isset($_POST['a_KdCoaAcc']) ? trim($_POST['a_KdCoaAcc']) : '';
    $ket = isset($_POST['a_Ket']) ? trim($_POST['a_Ket']) : '';
    
    // Validate required fields
    if (empty($nmKas) || empty($idProject) || empty($kdCoaAcc)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields'
        ]);
        exit;
    }
    
    // Format the data
    $ket = !empty($ket) ? $ket : null;
    
    // Call API to create cash
    $apiResponse = CashApi::apiCreateCash(
        $nmKas,
        $idProject,
        $kdCoaAcc,
        $ket,
        'y',
        'branch'
    );
    
    // Check API response
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : 'Transaction failed. Please try again.';
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . $errorMsg
        ]);
        exit;
    }
    
    // Success response
    echo json_encode([
        'status' => 'sukses',
        'pesan' => 'Data has been saved successfully'
    ]);
    exit;
}

function edit(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Get POST parameters
    $idCash = isset($_POST['a_IdCash']) ? trim($_POST['a_IdCash']) : '';
    $nmKas = isset($_POST['a_NmKas']) ? trim($_POST['a_NmKas']) : '';
    $idProject = isset($_POST['a_IdProject']) ? trim($_POST['a_IdProject']) : '';
    $kdCoaAcc = isset($_POST['a_KdCoaAcc']) ? trim($_POST['a_KdCoaAcc']) : '';
    $ket = isset($_POST['a_Ket']) ? trim($_POST['a_Ket']) : '';
    $status = isset($_POST['a_Status']) ? trim($_POST['a_Status']) : '';
    
    // Validate required fields
    if (empty($idCash) || empty($nmKas) || empty($idProject) || empty($kdCoaAcc) || empty($status)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields'
        ]);
        exit;
    }
    
    // Format the data
    $ket = !empty($ket) ? $ket : null;
    
    // Call API to update cash
    $apiResponse = CashApi::apiUpdateCash(
        $idCash,
        $nmKas,
        $idProject,
        $kdCoaAcc,
        $ket,
        $status
    );
    
    // Check API response
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : 'Transaction failed. Please try again.';
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . $errorMsg
        ]);
        exit;
    }
    
    // Success response
    echo json_encode([
        'status' => 'sukses',
        'pesan' => 'Data has been updated successfully'
    ]);
    exit;
}

function delete(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Get POST parameters
    $idCash = isset($_POST['a_IdCash']) ? trim($_POST['a_IdCash']) : '';
    
    // Validate required fields
    if (empty($idCash)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please provide cash ID'
        ]);
        exit;
    }
    
    // Call API to delete cash
    $apiResponse = CashApi::apiDeleteCash($idCash);
    
    // Check API response
    if ($apiResponse === false) {
        // Network or parsing error
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed, please refresh browser and try again'
        ]);
        exit;
    }
    
    // Check if API returned an error (non-200 code)
    if (!isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        // Show message from API directly
        $errorMsg = isset($apiResponse['message']) ? trim($apiResponse['message']) : 'Transaction failed, please refresh browser and try again';
        
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8')
        ]);
        exit;
    }
    
    // Success response
    echo json_encode([
        'status' => 'sukses',
        'pesan' => 'Data has been deleted successfully'
    ]);
    exit;
}

