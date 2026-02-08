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
include('../../../Function/Enkripsi/function.php');

date_default_timezone_set('Asia/Jakarta');

$action = isset($_GET["action"]) ? $_GET["action"] : "";
switch($action){
    case "list":
        getList();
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
    $searchValue = isset($_GET["search"]["value"]) ? trim($_GET["search"]["value"]) : '';
    
    // Calculate page number (DataTables uses start/length, API uses page/size)
    $page = $length > 0 ? floor($start / $length) + 1 : 1;
    $size = $length > 0 ? $length : 25;
    
    // Get sorting parameters
    $sortColumn = null;
    $sortDirection = null;
    if (isset($_GET["order"]) && is_array($_GET["order"]) && count($_GET["order"]) > 0) {
        $orderIndex = intval($_GET["order"][0]["column"]);
        $orderDir = isset($_GET["order"][0]["dir"]) ? strtolower($_GET["order"][0]["dir"]) : 'asc';
        
        // Map DataTables column index to data field
        // Columns: 0=No, 1=PO, 2=Vendor, 3=Project, 4=Type, 5=Doc No, 6=DP Amount, 7=Reconciled, 8=Outstanding, 9=Action
        $sortMap = [
            1 => 'id_po_spk',
            2 => 'vendor', // Will be formatted later
            3 => 'project', // Will be formatted later
            4 => 'tipe_transaksi_kata',
            5 => 'inv_no_po_spk',
            6 => 'total_tagihan_po_spk', // Numeric
            7 => 'total_tagihan_sudah_match', // Numeric
            8 => 'outstanding' // Numeric
        ];
        
        if (isset($sortMap[$orderIndex])) {
            $sortColumn = $sortMap[$orderIndex];
            $sortDirection = $orderDir;
        }
    }
    
    // Note: API doesn't support pagination/sorting yet, so we fetch all data and handle it in PHP
    // Call API without pagination parameters (API will return all data)
    $apiResponse = FinanceApi::apiGetDpReconciliationList();
    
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
    
    // Extract data from API response
    $rawData = [];
    if (isset($apiResponse['data']) && is_array($apiResponse['data'])) {
        // Check if response has pagination structure (data array with items and total)
        if (isset($apiResponse['data']['items']) && is_array($apiResponse['data']['items'])) {
            // Paginated response format
            $rawData = $apiResponse['data']['items'];
        } else {
            // Non-paginated response format (fallback)
            $rawData = $apiResponse['data'];
        }
    }
    
    // Apply search/filtering if provided
    $filteredData = $rawData;
    if (!empty($searchValue)) {
        $filteredData = array_filter($rawData, function($item) use ($searchValue) {
            $searchLower = strtolower($searchValue);
            return (
                (isset($item['id_po_spk']) && stripos($item['id_po_spk'], $searchValue) !== false) ||
                (isset($item['nm_supplier_po_spk']) && stripos($item['nm_supplier_po_spk'], $searchValue) !== false) ||
                (isset($item['nm_project_po_spk']) && stripos($item['nm_project_po_spk'], $searchValue) !== false) ||
                (isset($item['tipe_transaksi_kata']) && stripos($item['tipe_transaksi_kata'], $searchValue) !== false) ||
                (isset($item['inv_no_po_spk']) && stripos($item['inv_no_po_spk'], $searchValue) !== false)
            );
        });
        // Re-index array after filtering
        $filteredData = array_values($filteredData);
    }
    
    // Apply sorting if provided
    if ($sortColumn && $sortDirection) {
        usort($filteredData, function($a, $b) use ($sortColumn, $sortDirection) {
            $valA = null;
            $valB = null;
            
            // Handle special cases for formatted fields
            if ($sortColumn === 'vendor') {
                $valA = isset($a['nm_supplier_po_spk']) ? strtolower($a['nm_supplier_po_spk']) : '';
                $valB = isset($b['nm_supplier_po_spk']) ? strtolower($b['nm_supplier_po_spk']) : '';
            } elseif ($sortColumn === 'project') {
                $valA = isset($a['nm_project_po_spk']) ? strtolower($a['nm_project_po_spk']) : '';
                $valB = isset($b['nm_project_po_spk']) ? strtolower($b['nm_project_po_spk']) : '';
            } else {
                // Direct field access
                $valA = isset($a[$sortColumn]) ? $a[$sortColumn] : '';
                $valB = isset($b[$sortColumn]) ? $b[$sortColumn] : '';
            }
            
            // Handle numeric fields
            if (in_array($sortColumn, ['total_tagihan_po_spk', 'total_tagihan_sudah_match', 'outstanding'])) {
                $valA = floatval($valA);
                $valB = floatval($valB);
            } else {
                // String comparison
                $valA = strtolower(strval($valA));
                $valB = strtolower(strval($valB));
            }
            
            if ($sortDirection === 'asc') {
                return $valA <=> $valB;
            } else {
                return $valB <=> $valA;
            }
        });
    }
    
    // Calculate totals
    $recordsTotal = count($rawData);
    $recordsFiltered = count($filteredData);
    
    // Apply pagination
    $paginatedData = array_slice($filteredData, $start, $length);
    
    // Format data for DataTables
    $formattedData = [];
    $rowNumber = $start + 1; // Start numbering from current page offset
    
    foreach ($paginatedData as $item) {
        // Format vendor
        $vendor = '';
        if (isset($item['id_supplier_po_spk']) && isset($item['nm_supplier_po_spk'])) {
            $vendor = $item['id_supplier_po_spk'] . ' - ' . $item['nm_supplier_po_spk'];
        }
        
        // Format project
        $project = '';
        if (isset($item['id_project_po_spk']) && isset($item['nm_project_po_spk'])) {
            $project = $item['id_project_po_spk'] . ' - ' . $item['nm_project_po_spk'];
        }
        
        // Format amounts
        $dpAmount = isset($item['total_tagihan_po_spk']) ? number_format($item['total_tagihan_po_spk'], 2) : '0.00';
        $reconciled = isset($item['total_tagihan_sudah_match']) ? number_format($item['total_tagihan_sudah_match'], 2) : '0.00';
        $outstanding = isset($item['outstanding']) ? number_format($item['outstanding'], 2) : '0.00';
        
        // Get transaction type text
        $tipeTransaksiKata = isset($item['tipe_transaksi_kata']) ? $item['tipe_transaksi_kata'] : '';
        
        // Build detail link based on transaction type
        $linkDetail = '';
        if (isset($item['jenis']) && $item['jenis'] == 'MPO') {
            $a = ("detail_1={$item['id_project_po_spk']}&detail_2={$item['id_po_spk']}&detail_3=Finance&detail_4=0");
            $linkDetail = "<a href='media?page=J201&$a' class='btn btn-info btn-xs view-btnDpRekon' data-id='{$item['id_po_spk']}' target='WindowTransaksi'><i class='fa-solid fa-paper-plane'></i></a>";
        } else {
            // Determine link access based on transaction type
            $linkAccess = '';
            if (isset($item['tipe_transaksi'])) {
                if ($item['tipe_transaksi'] == 'SBA') {
                    $linkAccess = 'c297';
                } else if ($item['tipe_transaksi'] == 'SMA') {
                    $linkAccess = 'c293';
                } else {
                    $linkAccess = 'C287';
                }
            }
            $a = ("detail_2={$item['id_project_po_spk']}&detail_1={$item['id_po_spk']}&detail_3=Finance&detail_4=0");
            $linkDetail = "<a href='media?page=$linkAccess&$a' class='btn btn-info btn-xs view-btnDpRekon' data-id='{$item['id_po_spk']}' target='WindowTransaksi'><i class='fa-solid fa-paper-plane'></i></a>";
        }
        
        // Format each row
        $formattedData[] = [
            $rowNumber++, // No (sequential number across pages)
            isset($item['id_po_spk']) ? $item['id_po_spk'] : '', // PO
            $vendor, // Vendor
            $project, // Project
            $tipeTransaksiKata, // Type
            isset($item['inv_no_po_spk']) ? $item['inv_no_po_spk'] : '', // Doc No
            $dpAmount, // DP Amount
            $reconciled, // Reconciled
            $outstanding, // Outstanding
            $linkDetail, // Action
            // Hidden fields for link generation
            isset($item['id_po_spk']) ? $item['id_po_spk'] : '',
            isset($item['id_project_po_spk']) ? $item['id_project_po_spk'] : '',
            isset($item['jenis']) ? $item['jenis'] : '',
            isset($item['tipe_transaksi']) ? $item['tipe_transaksi'] : '',
        ];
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

