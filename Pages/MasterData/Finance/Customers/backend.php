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
require_once('../../../../API/CustomerApi.php');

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
    // Column indices: 0=Code, 1=Type, 2=Name, 3=Address, 4=Phone, 5=Email, 6=Tax Doc, 7=Tax ID, 8=Status, 9=Action
    // API allowed sort fields: "id", "name", "address", "phone", "email", "npwp"
    $sortFields = ["id", "id", "name", "address", "phone", "email", "npwp", "npwp", "name"];
    $sort = isset($sortFields[$orderColumn]) ? $sortFields[$orderColumn] : "id";
    
    // Calculate page number (DataTables uses start/length, API uses page/size)
    $page = ($length > 0) ? floor($start / $length) + 1 : 1;
    $size = $length > 0 ? $length : 25;
    
    // Call API
    $apiResponse = CustomerApi::apiGetCustomerList($page, $size, $searchValue, $sort, $orderDir);
    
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
        $idCustomer = isset($item['id_customer']) ? $item['id_customer'] : '';
        $nmCustomer = isset($item['nm_customer']) ? ucfirst(strtolower($item['nm_customer'])) : '';
        $gelar = isset($item['gelar']) ? $item['gelar'] : '';
        $almtCust = isset($item['almt_cust']) ? $item['almt_cust'] : '';
        $telpCust = isset($item['telp_cust']) ? $item['telp_cust'] : '';
        $emailCust = isset($item['email_cust']) ? $item['email_cust'] : '';
        $statusCust = isset($item['status_cust']) ? $item['status_cust'] : 'y';
        $npwp = isset($item['npwp']) ? $item['npwp'] : '';
        $typeCust = isset($item['type_cust']) ? $item['type_cust'] : null;
        $typeTaxId = isset($item['type_tax_id']) ? $item['type_tax_id'] : '';
        
        // Format customer name with title
        if ($gelar == 'NONE' || $gelar == '' || $gelar == null) {
            $nmCustomerTampil = $nmCustomer;
        } else {
            $nmCustomerTampil = $nmCustomer . ' ,' . $gelar;
        }
        
        // Format status badge
        $statusBadge = $statusCust == 'y' 
            ? '<quote class="text-success">Active</quote>' 
            : '<quote class="text-warning">Inactive</quote>';
        
        // Format type icon
        $typeIcon = '';
        if ($typeCust == 1) {
            $typeIcon = '<i class="fa-solid fa-house text-info"></i>';
        } else if ($typeCust == 2) {
            $typeIcon = '<i class="fa-solid fa-user text-info"></i>';
        } else {
            $typeIcon = '<i class="fa-solid fa-circle-question text-info"></i>';
        }
        
        $formattedData[] = [
            $idCustomer, // Code
            $typeIcon, // Type
            htmlspecialchars($nmCustomerTampil, ENT_QUOTES, 'UTF-8'), // Name
            htmlspecialchars($almtCust, ENT_QUOTES, 'UTF-8'), // Address
            htmlspecialchars($telpCust, ENT_QUOTES, 'UTF-8'), // Phone
            htmlspecialchars($emailCust, ENT_QUOTES, 'UTF-8'), // Email
            strtoupper($typeTaxId), // Tax Doc
            htmlspecialchars($npwp, ENT_QUOTES, 'UTF-8'), // Tax ID
            $statusBadge, // Status
            '', // Action buttons will be added in JavaScript
            // Hidden columns for form population
            $idCustomer, // id_customer (hidden)
            $nmCustomer, // nm_customer (hidden)
            $gelar, // gelar (hidden)
            $almtCust, // almt_cust (hidden)
            $telpCust, // telp_cust (hidden)
            $emailCust, // email_cust (hidden)
            $typeCust, // type_cust (hidden)
            $typeTaxId, // type_tax_id (hidden)
            $npwp, // npwp (hidden)
            $statusCust, // status_cust (hidden)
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
    $radioCom = isset($_POST['a_RadioCom']) ? trim($_POST['a_RadioCom']) : '';
    $radioInd = isset($_POST['a_RadioInd']) ? trim($_POST['a_RadioInd']) : '';
    
    // Determine type_cust
    $typeCust = null;
    if ($radioCom == 1 && ($radioInd == 'undefined' || $radioInd == '')) {
        $typeCust = 1; // company
    } else if (($radioCom == 'undefined' || $radioCom == '') && $radioInd == 1) {
        $typeCust = 2; // individuals
    }
    
    $nmCustomer = isset($_POST['a_NmCustomer']) ? trim($_POST['a_NmCustomer']) : '';
    $nmGelar = isset($_POST['a_NmGelar']) ? trim($_POST['a_NmGelar']) : '';
    $almtCust = isset($_POST['a_AlmtCust']) ? trim($_POST['a_AlmtCust']) : '';
    $telpCust = isset($_POST['a_TelpCust']) ? trim($_POST['a_TelpCust']) : '';
    $emailCust = isset($_POST['a_EmailCust']) ? trim($_POST['a_EmailCust']) : '';
    $typeTaxId = isset($_POST['a_TypeTaxId']) ? trim($_POST['a_TypeTaxId']) : '';
    $npwp = isset($_POST['a_Npwp']) ? trim($_POST['a_Npwp']) : '';
    
    // Validate required fields
    if (empty($typeCust) || empty($nmCustomer) || $nmGelar == 'null' || empty($almtCust) || empty($telpCust) || empty($npwp) || empty($typeTaxId) || $typeTaxId == 'null') {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !'
        ]);
        exit;
    }
    
    // Format the data (ucfirst like the old code)
    $nmCustomer = ucfirst($nmCustomer);
    $nmGelar = ($nmGelar == 'null' || $nmGelar == '') ? null : $nmGelar;
    $emailCust = !empty($emailCust) ? $emailCust : null;
    
    // Call API to create customer
    $apiResponse = CustomerApi::apiCreateCustomer(
        $nmCustomer,
        $nmGelar,
        $almtCust,
        $telpCust,
        $emailCust,
        $typeCust,
        $typeTaxId,
        $npwp,
        'y'
    );
    
    // Check API response
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : 'Transaksi gagal, Silahkan ulangi kembali';
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . $errorMsg
        ]);
        exit;
    }
    
    // Get created customer ID from response if available
    $idCustomer = isset($apiResponse['data']['id_customer']) ? $apiResponse['data']['id_customer'] : '';
    
    // Success response
    echo json_encode([
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>Customer ID ' . ($idCustomer ? $idCustomer . ' bernama ' : '') . $nmCustomer . ' berhasil disimpan'
    ]);
    exit;
}

function edit(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Get POST parameters
    $radioCom = isset($_POST['a_RadioCom']) ? trim($_POST['a_RadioCom']) : '';
    $radioInd = isset($_POST['a_RadioInd']) ? trim($_POST['a_RadioInd']) : '';
    
    // Determine type_cust
    $typeCust = null;
    if ($radioCom == 1 && ($radioInd == 'undefined' || $radioInd == '')) {
        $typeCust = 1; // company
    } else if (($radioCom == 'undefined' || $radioCom == '') && $radioInd == 1) {
        $typeCust = 2; // individuals
    }
    
    $idCustomer = isset($_POST['a_IdCustomer']) ? trim($_POST['a_IdCustomer']) : '';
    $nmCustomer = isset($_POST['a_NmCustomer']) ? trim($_POST['a_NmCustomer']) : '';
    $nmGelar = isset($_POST['a_NmGelar']) ? trim($_POST['a_NmGelar']) : '';
    $almtCust = isset($_POST['a_AlmtCust']) ? trim($_POST['a_AlmtCust']) : '';
    $telpCust = isset($_POST['a_TelpCust']) ? trim($_POST['a_TelpCust']) : '';
    $emailCust = isset($_POST['a_EmailCust']) ? trim($_POST['a_EmailCust']) : '';
    $typeTaxId = isset($_POST['a_TypeTaxId']) ? trim($_POST['a_TypeTaxId']) : '';
    $npwp = isset($_POST['a_Npwp']) ? trim($_POST['a_Npwp']) : '';
    $statusCust = isset($_POST['a_StatusCust']) ? trim($_POST['a_StatusCust']) : '';
    
    // Validate required fields
    if (empty($idCustomer) || empty($typeCust) || empty($nmCustomer) || $nmGelar == 'null' || empty($almtCust) || empty($telpCust) || empty($npwp) || empty($typeTaxId) || $typeTaxId == 'null' || empty($statusCust)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !'
        ]);
        exit;
    }
    
    // Format the data
    $nmCustomer = ucfirst($nmCustomer);
    $nmGelar = ($nmGelar == 'null' || $nmGelar == '') ? null : $nmGelar;
    $emailCust = !empty($emailCust) ? $emailCust : null;
    
    // Call API to update customer
    $apiResponse = CustomerApi::apiUpdateCustomer(
        $idCustomer,
        $nmCustomer,
        $nmGelar,
        $almtCust,
        $telpCust,
        $emailCust,
        $typeCust,
        $typeTaxId,
        $npwp,
        $statusCust
    );
    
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
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>Customer ID ' . $idCustomer . ' bernama ' . $nmCustomer . ' berhasil diedit'
    ]);
    exit;
}

function delete(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Get POST parameters
    $idCustomer = isset($_POST['a_IdCustomer']) ? trim($_POST['a_IdCustomer']) : '';
    $nmCustomer = isset($_POST['a_NmCustomer']) ? trim($_POST['a_NmCustomer']) : '';
    
    // Validate required fields
    if (empty($idCustomer)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia'
        ]);
        exit;
    }
    
    // Call API to delete customer
    $apiResponse = CustomerApi::apiDeleteCustomer($idCustomer);
    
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
    $successName = !empty($nmCustomer) ? $nmCustomer : 'Data';
    echo json_encode([
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>Customer ID ' . $idCustomer . ' - ' . $successName . ' berhasil dihapus'
    ]);
    exit;
}

