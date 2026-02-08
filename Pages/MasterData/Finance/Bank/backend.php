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
require_once('../../../../API/BankApi.php');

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
    // Column indices: 0=ID, 1=Bank Name, 2=Acc No, 3=Acc Name, 4=Swift Code, 5=Branch, 6=Coa No, 7=Coa Name, 8=Reconcile ID, 9=Status, 10=Description, 11=Action
    // API allowed sort fields: "id", "name", "no_rekening", "nm_rekening", "cabang", "coa"
    $sortFields = ["id", "name", "no_rekening", "nm_rekening", "no_rekening", "cabang", "id", "coa", "id", "name", "name"];
    $sort = isset($sortFields[$orderColumn]) ? $sortFields[$orderColumn] : "id";
    
    // Calculate page number (DataTables uses start/length, API uses page/size)
    $page = ($length > 0) ? floor($start / $length) + 1 : 1;
    $size = $length > 0 ? $length : 25;
    
    // Call API
    $apiResponse = BankApi::apiGetBankList($page, $size, $searchValue, $sort, $orderDir);
    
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
        $idMsBank = isset($item['id_ms_bank']) ? $item['id_ms_bank'] : '';
        $nmMsBank = isset($item['nm_ms_bank']) ? $item['nm_ms_bank'] : '';
        $noRekening = isset($item['no_rekening']) ? $item['no_rekening'] : '';
        $nmRekening = isset($item['nm_rekening']) ? $item['nm_rekening'] : '';
        $swift = isset($item['swift']) ? $item['swift'] : '';
        $cabangRekening = isset($item['cabang_rekening']) ? $item['cabang_rekening'] : '';
        $kdCoaDetail = isset($item['kd_coa_detail']) ? $item['kd_coa_detail'] : '';
        $nmCoaDetail = isset($item['nm_coa_detail']) ? $item['nm_coa_detail'] : '';
        $idSysBankRekon = isset($item['id_sys_bank_rekon']) ? $item['id_sys_bank_rekon'] : '';
        $nmSysBankRekon = isset($item['nm_sys_bank_rekon']) ? $item['nm_sys_bank_rekon'] : '';
        $ketMsBank = isset($item['ket_ms_bank']) ? $item['ket_ms_bank'] : '';
        $statusMsBank = isset($item['status_ms_bank']) ? $item['status_ms_bank'] : 'y';
        
        // Format status badge
        $statusBadge = $statusMsBank == 'y' 
            ? '<quote class="text-success">Active</quote>' 
            : '<quote class="text-danger">Passive</quote>';
        
        // Format reconcile ID display
        $reconDisplay = '';
        if ($idSysBankRekon && $nmSysBankRekon) {
            $reconDisplay = $idSysBankRekon . ' - ' . $nmSysBankRekon;
        } else if ($idSysBankRekon) {
            $reconDisplay = $idSysBankRekon;
        }
        
        $formattedData[] = [
            $idMsBank, // ID
            htmlspecialchars($nmMsBank, ENT_QUOTES, 'UTF-8'), // Bank Name
            htmlspecialchars($noRekening, ENT_QUOTES, 'UTF-8'), // Acc No
            htmlspecialchars($nmRekening, ENT_QUOTES, 'UTF-8'), // Acc Name
            htmlspecialchars($swift, ENT_QUOTES, 'UTF-8'), // Swift Code
            htmlspecialchars($cabangRekening, ENT_QUOTES, 'UTF-8'), // Branch Name
            $kdCoaDetail, // Coa No
            htmlspecialchars($nmCoaDetail, ENT_QUOTES, 'UTF-8'), // Coa Name
            htmlspecialchars($reconDisplay, ENT_QUOTES, 'UTF-8'), // Reconcile ID
            $statusBadge, // Status
            htmlspecialchars($ketMsBank, ENT_QUOTES, 'UTF-8'), // Description
            '', // Action buttons will be added in JavaScript
            // Hidden columns for form population
            $idMsBank, // id_ms_bank (hidden)
            $nmMsBank, // nm_ms_bank (hidden)
            $noRekening, // no_rekening (hidden)
            $nmRekening, // nm_rekening (hidden)
            $swift, // swift (hidden)
            $cabangRekening, // cabang_rekening (hidden)
            $kdCoaDetail, // kd_coa_detail (hidden)
            $idSysBankRekon, // id_sys_bank_rekon (hidden)
            $ketMsBank, // ket_ms_bank (hidden)
            $statusMsBank, // status_ms_bank (hidden)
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
    $nmMsBank = isset($_POST['a_NmBank']) ? trim($_POST['a_NmBank']) : '';
    $noRek = isset($_POST['a_NoRek']) ? trim($_POST['a_NoRek']) : '';
    $nmRek = isset($_POST['a_NmRek']) ? trim($_POST['a_NmRek']) : '';
    $cabRek = isset($_POST['a_CabRek']) ? trim($_POST['a_CabRek']) : '';
    $swiftCode = isset($_POST['a_SwiftCode']) ? trim($_POST['a_SwiftCode']) : '';
    $kdCoaAcc = isset($_POST['a_KdCoaAcc']) ? trim($_POST['a_KdCoaAcc']) : '';
    $idRecon = isset($_POST['a_IdRecon']) ? trim($_POST['a_IdRecon']) : '';
    $ket = isset($_POST['a_Ket']) ? trim($_POST['a_Ket']) : '';
    
    // Validate required fields
    if (empty($nmMsBank) || empty($noRek) || empty($nmRek) || empty($kdCoaAcc) || empty($idRecon)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields'
        ]);
        exit;
    }
    
    // Format the data
    $cabRek = !empty($cabRek) ? $cabRek : null;
    $swiftCode = !empty($swiftCode) ? $swiftCode : null;
    $ket = !empty($ket) ? $ket : null;
    
    // Call API to create bank
    $apiResponse = BankApi::apiCreateBank(
        $nmMsBank,
        $noRek,
        $nmRek,
        $cabRek,
        $swiftCode,
        $kdCoaAcc,
        $ket,
        $idRecon,
        'y',
        'ho'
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
    $idBank = isset($_POST['a_IdBank']) ? trim($_POST['a_IdBank']) : '';
    $nmMsBank = isset($_POST['a_NmBank']) ? trim($_POST['a_NmBank']) : '';
    $noRek = isset($_POST['a_NoRek']) ? trim($_POST['a_NoRek']) : '';
    $nmRek = isset($_POST['a_NmRek']) ? trim($_POST['a_NmRek']) : '';
    $cabRek = isset($_POST['a_CabRek']) ? trim($_POST['a_CabRek']) : '';
    $swift = isset($_POST['a_Swift']) ? trim($_POST['a_Swift']) : '';
    $kdCoaAcc = isset($_POST['a_KdCoaAcc']) ? trim($_POST['a_KdCoaAcc']) : '';
    $idRekon = isset($_POST['a_IdRekon']) ? trim($_POST['a_IdRekon']) : '';
    $ket = isset($_POST['a_Ket']) ? trim($_POST['a_Ket']) : '';
    $status = isset($_POST['a_Status']) ? trim($_POST['a_Status']) : '';
    
    // Validate required fields
    if (empty($idBank) || empty($nmMsBank) || empty($noRek) || empty($nmRek) || empty($kdCoaAcc) || empty($idRekon) || empty($status)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields'
        ]);
        exit;
    }
    
    // Format the data
    $cabRek = !empty($cabRek) ? $cabRek : null;
    $swift = !empty($swift) ? $swift : null;
    $ket = !empty($ket) ? $ket : null;
    
    // Call API to update bank
    $apiResponse = BankApi::apiUpdateBank(
        $idBank,
        $nmMsBank,
        $noRek,
        $nmRek,
        $cabRek,
        $swift,
        $kdCoaAcc,
        $ket,
        $idRekon,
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
    $idBank = isset($_POST['a_IdBank']) ? trim($_POST['a_IdBank']) : '';
    
    // Validate required fields
    if (empty($idBank)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please provide bank ID'
        ]);
        exit;
    }
    
    // Call API to delete bank
    $apiResponse = BankApi::apiDeleteBank($idBank);
    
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

