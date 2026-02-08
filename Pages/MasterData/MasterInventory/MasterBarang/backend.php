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
    // Column indices: 0=No, 1=Kode Barang, 2=Nama Barang, 3=Merek, 4=Satuan, 5=Account, 6=Keterangan, 7=Status, 8=Action
    // API allowed sort fields: "id", "name"
    $sortFields = ["id", "id", "name", "name", "name", "name", "name", "name", "name"];
    $sort = isset($sortFields[$orderColumn]) ? $sortFields[$orderColumn] : "id";
    
    // Calculate page number (DataTables uses start/length, API uses page/size)
    $page = ($length > 0) ? floor($start / $length) + 1 : 1;
    $size = $length > 0 ? $length : 25;
    
    // Call API
    $apiResponse = InventoryApi::apiGetBarangList($page, $size, $searchValue, $sort, $orderDir);
    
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
        // Format each row - API returns: id_barang, nama_barang, id_satuan, nama_satuan, id_coa, merek, id_merek, status, description, last_update_by, last_update_date, nama_coa
        $formattedData[] = [
            $rowNumber++, // No
            isset($item['id_barang']) ? $item['id_barang'] : '', // Kode Barang
            isset($item['nama_barang']) ? ucwords(strtolower($item['nama_barang'])) : '', // Nama Barang
            isset($item['merek']) ? ucwords(strtolower($item['merek'])) : '', // Merek
            isset($item['nama_satuan']) ? ucwords(strtolower($item['nama_satuan'])) : '', // Satuan
            isset($item['nama_coa']) ? ucwords(strtolower($item['nama_coa'])) : '', // Account
            isset($item['description']) ? ucfirst(strtolower($item['description'] ?? '')) : '', // Keterangan
            isset($item['status']) ? ($item['status'] == 'y' ? '<span class="badge badge-success text-xs col-12">Active</span>' : '<span class="badge badge-danger text-xs col-12">Passive</span>') : '', // Status
            '', // Action buttons will be added in JavaScript
            // Hidden columns for form population
            isset($item['id_merek']) ? $item['id_merek'] : '', // id_merek (hidden)
            isset($item['id_satuan']) ? $item['id_satuan'] : '', // id_satuan (hidden)
            isset($item['id_coa']) ? $item['id_coa'] : '', // id_coa (hidden)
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
    $nmBarang = isset($_POST['NmBarang']) ? trim($_POST['NmBarang']) : '';
    $idMsMerek = isset($_POST['IdMsMerek']) ? trim($_POST['IdMsMerek']) : '';
    $idMsItemSat = isset($_POST['IdMsItemSat']) ? trim($_POST['IdMsItemSat']) : '';
    $kdMsCoaProjectDt = isset($_POST['KdMsCoaProjectDt']) ? trim($_POST['KdMsCoaProjectDt']) : '';
    $ketBarang = isset($_POST['KetMsBarang']) ? trim($_POST['KetMsBarang']) : '';
    
    // Validate required fields
    if (empty($nmBarang) || empty($idMsMerek) || $idMsMerek == 'null' || empty($idMsItemSat) || $idMsItemSat == 'null' || empty($kdMsCoaProjectDt) || $kdMsCoaProjectDt == 'null') {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan'
        ]);
        exit;
    }
    
    // Format the name (ucwords like the old code)
    $nmBarang = ucwords(strtolower($nmBarang));
    $ketBarang = !empty($ketBarang) ? ucfirst(strtolower($ketBarang)) : null;
    
    // Call API to create barang
    $apiResponse = InventoryApi::apiCreateBarang($nmBarang, $idMsMerek, $idMsItemSat, $kdMsCoaProjectDt, $ketBarang, 'y');
    
    // Check API response
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : 'Transaksi gagal, Silahkan ulangi kembali';
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . $errorMsg
        ]);
        exit;
    }
    
    // Get created barang ID from response if available
    $idBarang = isset($apiResponse['data']['id_barang']) ? $apiResponse['data']['id_barang'] : '';
    
    // Success response
    echo json_encode([
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>' . ($idBarang ? $idBarang . ' - ' : '') . $nmBarang . ' berhasil dibuat'
    ]);
    exit;
}

function edit(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Get POST parameters
    $idBarang = isset($_POST['IdBarangForm']) ? trim($_POST['IdBarangForm']) : '';
    $nmBarang = isset($_POST['NmBarangForm']) ? trim($_POST['NmBarangForm']) : '';
    $idMsItemSat = isset($_POST['IdMsItemSatForm']) ? trim($_POST['IdMsItemSatForm']) : '';
    $kdMsCoaProjectDt = isset($_POST['KdMsCoaProjectDtForm']) ? trim($_POST['KdMsCoaProjectDtForm']) : '';
    $ketBarang = isset($_POST['KetBarangForm']) ? trim($_POST['KetBarangForm']) : '';
    $statusBarang = isset($_POST['StatusBarangForm']) ? trim($_POST['StatusBarangForm']) : '';
    
    // Validate required fields
    if (empty($idBarang) || empty($nmBarang) || empty($idMsItemSat) || $idMsItemSat == 'null' || empty($kdMsCoaProjectDt) || $kdMsCoaProjectDt == 'null' || empty($statusBarang)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan'
        ]);
        exit;
    }
    
    // Format the name (ucwords like the old code)
    $nmBarang = ucwords(strtolower($nmBarang));
    $ketBarang = !empty($ketBarang) ? ucfirst(strtolower($ketBarang)) : null;
    
    // Call API to update barang
    $apiResponse = InventoryApi::apiUpdateBarang($idBarang, $nmBarang, $idMsItemSat, $kdMsCoaProjectDt, $ketBarang, $statusBarang);
    
    // Check API response
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : 'Transaksi gagal, Silahkan ulangi kembali';
        
        // Check if error indicates item is used in transactions (partial update allowed)
        if (stripos($errorMsg, 'terpakai') !== false || stripos($errorMsg, 'dipakai') !== false || stripos($errorMsg, 'used') !== false) {
            // This is expected - item is used, but status and description can still be updated
            // The API should handle this, but if it returns an error, we need to handle it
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
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>' . $idBarang . ' - ' . $nmBarang . ' berhasil diedit'
    ]);
    exit;
}

function delete(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Check if user confirmed the deletion
    if (!isset($_POST['BtnSave_DelBarang']) || $_POST['BtnSave_DelBarang'] != '1') {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Anda belum menyetujui pernyataan'
        ]);
        exit;
    }
    
    // Get POST parameters
    $idBarang = isset($_POST['IdBarangFormDel']) ? trim($_POST['IdBarangFormDel']) : '';
    $nmBarang = isset($_POST['NmBarangFormDel']) ? trim($_POST['NmBarangFormDel']) : '';
    
    // Validate required fields
    if (empty($idBarang)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia'
        ]);
        exit;
    }
    
    // Call API to delete barang
    $apiResponse = InventoryApi::apiDeleteBarang($idBarang);
    
    // Check API response
    if ($apiResponse === false) {
        // Network or parsing error
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan refresh browser dan ulangi kembali'
        ]);
        exit;
    }
    
    // Check if API returned an error (non-200 code)
    if (!isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        // Show message from API directly
        $errorMsg = isset($apiResponse['message']) ? trim($apiResponse['message']) : 'Transaksi gagal, silahkan refresh browser dan ulangi kembali';
        
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8')
        ]);
        exit;
    }
    
    // Success response
    $successName = !empty($nmBarang) ? $nmBarang : 'Data';
    echo json_encode([
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>' . $idBarang . ' - ' . $successName . ' berhasil dihapus'
    ]);
    exit;
}