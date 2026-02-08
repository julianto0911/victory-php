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
include('../../../API/FinanceApi.php');
include('../../../Function/DatePendek.php');
include('../../../Function/DateTigaDigit.php');
include('../../../Function/TglMysql_Vuk.php');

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
    case "submit":
        submit();
        break;
    case "unsubmit":
        unsubmit();
        break;
    case "post":
        post();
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
    ob_clean();
    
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
    // Column indices: 0=Draft ID, 1=Transaction ID, 2=Type, 3=Date, 4=Counterparty, 5=Project, 6=Account, 7=Amount, 8=Desc, 9=Status, 10=Action
    $sortFields = ["id", "no_transaksi", "tipe_deposit", "date", "supplier", "project", "coa", "total_depo", "ket_depo", "status"];
    $sort = isset($sortFields[$orderColumn]) ? $sortFields[$orderColumn] : "id";
    
    // Calculate page number (DataTables uses start/length, API uses page/size)
    $page = ($length > 0) ? floor($start / $length) + 1 : 1;
    $size = $length > 0 ? $length : 25;
    
    // Call API
    $apiResponse = FinanceApi::apiGetDepositList($page, $size, $searchValue, $sort, $orderDir);
    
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
    
    foreach ($data as $item) {
        // Format status
        $statusHtml = '';
        if (isset($item['status_depo'])) {
            if ($item['status_depo'] == 'a') {
                $statusHtml = '<i class="fa-solid fa-lock-open text-info"></i> New';
            } else if ($item['status_depo'] == 'b') {
                $statusHtml = '<i class="fa-solid fa-lock text-warning"></i>  Submitted';
            } else if ($item['status_depo'] == 'c') {
                $statusHtml = '<i class="fa-solid fa-lock text-purple"></i>   Wait for Payment';
            } else if ($item['status_depo'] == 'd') {
                $statusHtml = '<i class="fa-solid fa-lock text-danger"></i>     Completed';
            }
        }
        
        // Format date
        $dateFormatted = '';
        if (isset($item['date_depo'])) {
            $dateFormatted = datetigadigit($item['date_depo']);
        }
        
        // Format amount
        $amountFormatted = isset($item['total_depo']) ? number_format($item['total_depo']) : '0';
        
        // Format transaction ID
        $noTransaksi = isset($item['no_transaksi']) && $item['no_transaksi'] ? $item['no_transaksi'] : 'Pending ..';
        
        // Format type
        $tipeDepositKata = isset($item['tipe_deposit_kata']) ? $item['tipe_deposit_kata'] : 'Depo to Vendor';
        
        // Format counterparty
        $counterparty = '';
        if (isset($item['id_supplier']) && isset($item['nm_supplier'])) {
            $counterparty = $item['id_supplier'] . ' - ' . $item['nm_supplier'];
        }
        
        // Format project
        $project = '';
        if (isset($item['id_project']) && isset($item['nm_project'])) {
            $project = $item['id_project'] . ' - ' . $item['nm_project'];
        }
        
        // Format account
        $account = '';
        if (isset($item['kd_coa_acc']) && isset($item['nm_coa_acc'])) {
            $account = $item['kd_coa_acc'] . ' - ' . $item['nm_coa_acc'];
        }
        
        // Format each row
        $formattedData[] = [
            isset($item['id_tr_depo_hd']) ? $item['id_tr_depo_hd'] : '', // Draft ID
            $noTransaksi, // Transaction ID
            $tipeDepositKata, // Type
            $dateFormatted, // Accounting Date
            $counterparty, // Counterparty
            $project, // Project
            $account, // Account
            $amountFormatted, // Amount
            isset($item['ket_depo']) ? $item['ket_depo'] : '', // Desc
            $statusHtml, // Status
            '', // Action buttons will be added in JavaScript
            // Hidden fields for form population
            isset($item['id_tr_depo_hd']) ? $item['id_tr_depo_hd'] : '',
            isset($item['nm_project']) ? $item['nm_project'] : '',
            isset($item['nm_supplier']) ? $item['nm_supplier'] : '',
            isset($item['inv_no']) ? $item['inv_no'] : '',
            isset($item['tipe_deposit']) ? $item['tipe_deposit'] : '',
            isset($item['id_supplier']) ? $item['id_supplier'] : '',
            isset($item['id_project']) ? $item['id_project'] : '',
            isset($item['kd_coa_acc']) ? $item['kd_coa_acc'] : '',
            isset($item['total_depo']) ? number_format($item['total_depo'], 0, ',', '.') : '',
            isset($item['ket_depo']) ? $item['ket_depo'] : '',
            isset($item['date_depo']) ? formatDateForEdit($item['date_depo']) : '',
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
    
    // Get POST parameters (matching form field names)
    $idSupplier = isset($_POST['a_IdVendor']) ? trim($_POST['a_IdVendor']) : '';
    $idProject = isset($_POST['a_IdProject']) ? trim($_POST['a_IdProject']) : '';
    $kdCoaAcc = isset($_POST['a_KdCoaAcc']) ? trim($_POST['a_KdCoaAcc']) : '';
    $totalDepo = isset($_POST['a_TotalDeposit']) ? trim($_POST['a_TotalDeposit']) : '';
    $ketDepo = isset($_POST['a_KetDeposit']) ? trim($_POST['a_KetDeposit']) : '';
    $dateDepo = isset($_POST['a_DateDepo']) ? trim($_POST['a_DateDepo']) : '';
    $tipeDeposit = isset($_POST['a_TipeDeposit']) ? trim($_POST['a_TipeDeposit']) : 'a';
    $invNo = isset($_POST['a_InvNo']) ? trim($_POST['a_InvNo']) : '';
    
    // Validate required fields
    if (empty($dateDepo) || $idSupplier == 'null' || $idProject == 'null' || $kdCoaAcc == 'null' || empty($totalDepo) || empty($ketDepo) || empty($invNo)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan'
        ]);
        exit;
    }
    
    // Clean and format total deposit
    $totalDepo = trim(preg_replace("/[^0-9,]/", "", $totalDepo), ".,");
    $totalDepo = trim(preg_replace("/[,]/", ".", $totalDepo), ".,");
    
    // Convert date format from DD-MM-YYYY to YYYY-MM-DD
    $dateDepo = TglMysql_Vuk($dateDepo);
    
    // Call API to create deposit
    $apiResponse = FinanceApi::apiCreateDeposit($dateDepo, $idSupplier, $idProject, $kdCoaAcc, $totalDepo, $ketDepo, $tipeDeposit, $invNo);
    
    // Check API response
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : 'Transaksi gagal, Silahkan ulangi kembali';
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . htmlspecialchars($errorMsg)
        ]);
        exit;
    }
    
    // Success response
    echo json_encode([
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>Deposit berhasil dibuat'
    ]);
}

function edit(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Get POST parameters (matching form field names)
    $idTrDepoHd = isset($_POST['a_IdDraft']) ? trim($_POST['a_IdDraft']) : '';
    $idSupplier = isset($_POST['a_IdVendor']) ? trim($_POST['a_IdVendor']) : '';
    $idProject = isset($_POST['a_IdProject']) ? trim($_POST['a_IdProject']) : '';
    $kdCoaAcc = isset($_POST['a_KdCoaAcc']) ? trim($_POST['a_KdCoaAcc']) : '';
    $totalDepo = isset($_POST['a_TotalDeposit']) ? trim($_POST['a_TotalDeposit']) : '';
    $ketDepo = isset($_POST['a_KetDeposit']) ? trim($_POST['a_KetDeposit']) : '';
    $dateDepo = isset($_POST['a_DateDepo']) ? trim($_POST['a_DateDepo']) : '';
    $tipeDeposit = isset($_POST['a_TipeDeposit']) ? trim($_POST['a_TipeDeposit']) : 'a';
    $invNo = isset($_POST['a_InvNo']) ? trim($_POST['a_InvNo']) : '';
    
    // Validate required fields
    if (empty($idTrDepoHd) || empty($dateDepo) || $idSupplier == 'null' || $idProject == 'null' || $kdCoaAcc == 'null' || empty($totalDepo) || empty($ketDepo) || empty($invNo)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan'
        ]);
        exit;
    }
    
    // Clean and format total deposit
    $totalDepo = trim(preg_replace("/[^0-9,]/", "", $totalDepo), ".,");
    $totalDepo = trim(preg_replace("/[,]/", ".", $totalDepo), ".,");
    
    // Convert date format from DD-MM-YYYY to YYYY-MM-DD
    $dateDepo = TglMysql_Vuk($dateDepo);
    
    // Call API to update deposit
    $apiResponse = FinanceApi::apiUpdateDeposit($idTrDepoHd, $dateDepo, $idSupplier, $idProject, $kdCoaAcc, $totalDepo, $ketDepo, $tipeDeposit, $invNo);
    
    // Check API response
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : 'Transaksi gagal, Silahkan ulangi kembali';
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . htmlspecialchars($errorMsg)
        ]);
        exit;
    }
    
    // Success response
    echo json_encode([
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>Deposit berhasil diedit'
    ]);
}

function delete(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Get POST parameters (matching form field names)
    $idTrDepoHd = isset($_POST['a_IdDraft']) ? trim($_POST['a_IdDraft']) : '';
    
    // Validate required fields
    if (empty($idTrDepoHd)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia'
        ]);
        exit;
    }
    
    // Call API to delete deposit
    $apiResponse = FinanceApi::apiDeleteDeposit($idTrDepoHd);
    
    // Check API response
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : 'Transaksi gagal, silahkan refresh browser dan ulangi kembali';
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . htmlspecialchars($errorMsg)
        ]);
        exit;
    }
    
    // Success response
    echo json_encode([
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>Deposit berhasil dihapus'
    ]);
}

function submit(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Get POST parameters (matching form field names)
    $idTrDepoHd = isset($_POST['a_IdDraft']) ? trim($_POST['a_IdDraft']) : '';
    
    // Validate required fields
    if (empty($idTrDepoHd)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia'
        ]);
        exit;
    }
    
    // Call API to submit deposit
    $apiResponse = FinanceApi::apiSubmitDeposit($idTrDepoHd);
    
    // Check API response
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : 'Transaksi gagal, Silahkan ulangi kembali';
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . htmlspecialchars($errorMsg)
        ]);
        exit;
    }
    
    // Success response
    echo json_encode([
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>Deposit berhasil di-submit'
    ]);
}

function unsubmit(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Get POST parameters (matching form field names)
    $idTrDepoHd = isset($_POST['a_IdDraft']) ? trim($_POST['a_IdDraft']) : '';
    
    // Validate required fields
    if (empty($idTrDepoHd)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia'
        ]);
        exit;
    }
    
    // Call API to unsubmit deposit
    $apiResponse = FinanceApi::apiUnsubmitDeposit($idTrDepoHd);
    
    // Check API response
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : 'Transaksi gagal, Silahkan ulangi kembali';
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . htmlspecialchars($errorMsg)
        ]);
        exit;
    }
    
    // Success response
    echo json_encode([
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>Deposit berhasil di-unsubmit'
    ]);
}

function post(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Get POST parameters (matching form field names)
    $idTrDepoHd = isset($_POST['a_IdDraft']) ? trim($_POST['a_IdDraft']) : '';
    
    // Validate required fields
    if (empty($idTrDepoHd)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia'
        ]);
        exit;
    }
    
    // Call API to post deposit
    $apiResponse = FinanceApi::apiPostDeposit($idTrDepoHd);
    
    // Check API response
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : 'Transaksi gagal, Silahkan ulangi kembali';
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . htmlspecialchars($errorMsg)
        ]);
        exit;
    }
    
    // Get NoTransaksi from response if available
    $noTransaksi = '';
    if (isset($apiResponse['data']['no_transaksi'])) {
        $noTransaksi = $apiResponse['data']['no_transaksi'];
    }
    
    // Success response
    $successMsg = '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>Deposit berhasil di-post';
    if ($noTransaksi) {
        $successMsg .= '<br>No. Transaksi: ' . htmlspecialchars($noTransaksi);
    }
    
    echo json_encode([
        'status' => 'sukses',
        'pesan' => $successMsg
    ]);
}

/**
 * Format date from API response for edit form (datepicker expects DD-MM-YYYY)
 * Handles various date formats from API (ISO 8601, YYYY-MM-DD, etc.)
 */
function formatDateForEdit($date) {
    if (empty($date)) {
        return '';
    }
    
    // If date is already in YYYY-MM-DD format, convert to DD-MM-YYYY
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $matches)) {
        return $matches[3] . '-' . $matches[2] . '-' . $matches[1];
    }
    
    // If date is in ISO 8601 format (with time), extract date part
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})T/', $date, $matches)) {
        return $matches[3] . '-' . $matches[2] . '-' . $matches[1];
    }
    
    // If date is already in DD-MM-YYYY format, return as is
    if (preg_match('/^(\d{2})-(\d{2})-(\d{4})$/', $date)) {
        return $date;
    }
    
    // Try to parse with strtotime and format
    $timestamp = strtotime($date);
    if ($timestamp !== false) {
        return date('d-m-Y', $timestamp);
    }
    
    // If all else fails, return as is
    return $date;
}

