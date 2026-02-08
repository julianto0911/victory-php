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
include('../../../../API/InventoryApi.php');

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
    // Clear any previous output
    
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
    
    // Map DataTables column index to sort field (adjust based on your columns)
    // Column indices: 0=No, 1=ID(hidden), 2=Merek, 3=Keterangan, 4=Status, 5=Action
    // API allowed sort fields: "name", "description" (id is not allowed for sorting)
    $sortFields = ["name", "name", "name", "description", "name", "name"]; // Map to API sort fields
    $sort = isset($sortFields[$orderColumn]) ? $sortFields[$orderColumn] : "name";
    
    // Calculate page number (DataTables uses start/length, API uses page/size)
    $page = ($length > 0) ? floor($start / $length) + 1 : 1;
    $size = $length > 0 ? $length : 25;
    
    // Call API
    $apiResponse = InventoryApi::apiGetMerekList($page, $size, $searchValue, $sort, $orderDir);
    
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
    // API response structure: {code, message, data: [...], meta_data: {pagination: {...}}}
    // Data is an array of MsInventoryMerek with fields: id, name, description, status, last_update_by, last_update_date
    $data = [];
    if (isset($apiResponse['data']) && is_array($apiResponse['data'])) {
        $data = $apiResponse['data'];
    }
    
    $pagination = isset($apiResponse['meta_data']['pagination']) ? $apiResponse['meta_data']['pagination'] : null;
    
    // Format data for DataTables
    $formattedData = [];
    $rowNumber = $start + 1; // Start numbering from current page
    
    foreach ($data as $item) {
        // Format each row - API returns: id, name, description, status
        $formattedData[] = [
            $rowNumber++, // No
            isset($item['id']) ? $item['id'] : '', // ID (hidden)
            isset($item['name']) ? $item['name'] : '', // Merek
            isset($item['description']) ? $item['description'] : '', // Keterangan
            isset($item['status']) ? ($item['status'] == 'y' ? '<span class="badge badge-success text-xs col-12">Active</span>' : '<span class="badge badge-danger text-xs col-12">Passive</span>') : '', // Status
            '', // Action buttons will be added in JavaScript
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
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    
    // Validate required fields
    if (empty($name)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan'
        ]);
        exit;
    }
    
    // Format the name (ucwords like the old code)
    $name = ucwords(strtolower($name));
    $description = ucfirst(strtolower($description));
    
    // Call API to create merek
    $apiResponse = InventoryApi::apiCreateMerek($name, $description, 'y');
    
    // Check API response
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : 'Transaksi gagal, Silahkan ulangi kembali';
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . $errorMsg
        ]);
        exit;
    }
    
    // Success response
    echo json_encode([
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>' . $name . ' berhasil dibuat'
    ]);
}


function edit(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Get POST parameters
    $id = isset($_POST['id']) ? trim($_POST['id']) : '';
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $status = isset($_POST['status']) ? trim($_POST['status']) : '';
    
    // Validate required fields
    if (empty($id) || empty($name) || empty($status)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan'
        ]);
        exit;
    }
    
    // Format the name (ucwords like the old code)
    $name = ucwords(strtolower($name));
    $description = ucfirst(strtolower($description));
    
    // Call API to update merek
    $apiResponse = InventoryApi::apiUpdateMerek($id, $name, $description, $status);
    
    // Check API response
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : 'Transaksi gagal, Silahkan ulangi kembali';
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . $errorMsg
        ]);
        exit;
    }
    
    // Success response
    echo json_encode([
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>' . $name . ' berhasil diedit'
    ]);
    exit;
}

function delete(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Check if user confirmed the deletion
    if (!isset($_POST['CheckDuluDel'])) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Anda belum menyetujui pernyataan'
        ]);
        exit;
    }
    
    // Get POST parameters
    $id = isset($_POST['id']) ? trim($_POST['id']) : '';
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    
    // Validate required fields
    if (empty($id)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia'
        ]);
        exit;
    }
    
    // Call API to delete merek
    $apiResponse = InventoryApi::apiDeleteMerek($id);
    
    // Check API response
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : 'Transaksi gagal, silahkan refresh browser dan ulangi kembali';
        
        // Check if error is about merek being used in master barang
        if (stripos($errorMsg, 'barang') !== false || stripos($errorMsg, 'terpakai') !== false || stripos($errorMsg, 'used') !== false) {
            $errorMsg = 'Merek ini tidak bisa dihapus karena sudah digunakan pada master barang. Silahkan di Passivekan jika tidak terpakai lagi.';
        }
        
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . $errorMsg
        ]);
        exit;
    }
    
    // Success response
    $successName = !empty($name) ? $name : 'Data';
    echo json_encode([
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>' . $successName . ' berhasil dihapus'
    ]);
    exit;
}