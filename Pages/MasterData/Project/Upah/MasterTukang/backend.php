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
require_once('../../../../../API/TukangApi.php');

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
    // Column indices: 0=No, 1=Tukang, 2=Identitas, 3=Alamat, 4=Contact, 5=Tax, 6=Spesifikasi, 7=Keterangan, 8=Status, 9=Action
    // API allowed sort fields: "id", "name", "id_pengenal", "alamat", "hp", "keterangan", "tukang_hd"
    $sortFields = ["id", "id", "name", "id_pengenal", "alamat", "hp", "tukang_hd", "keterangan", "name"];
    $sort = isset($sortFields[$orderColumn]) ? $sortFields[$orderColumn] : "id";
    
    // Calculate page number (DataTables uses start/length, API uses page/size)
    $page = ($length > 0) ? floor($start / $length) + 1 : 1;
    $size = $length > 0 ? $length : 25;
    
    // Call API
    $apiResponse = TukangApi::apiGetTukangList($page, $size, $searchValue, $sort, $orderDir);
    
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
        $idMandor = isset($item['id_mandor']) ? $item['id_mandor'] : '';
        $nmMandor = isset($item['nm_mandor']) ? ucwords(strtolower($item['nm_mandor'])) : '';
        $jenisIdPengenal_original = isset($item['jenis_id_pengenal']) ? $item['jenis_id_pengenal'] : '';
        $jenisIdPengenal = strtoupper($jenisIdPengenal_original); // Uppercase for display
        $noIdPengenal = isset($item['no_id_pengenal']) ? $item['no_id_pengenal'] : '';
        $almtMandor = isset($item['almt_mandor']) ? $item['almt_mandor'] : '';
        $noHpMandor = isset($item['no_hp_mandor']) ? $item['no_hp_mandor'] : '';
        $noKontakCadangan = isset($item['no_kontak_cadangan']) ? $item['no_kontak_cadangan'] : '';
        $npwpMandor = isset($item['npwp_mandor']) ? $item['npwp_mandor'] : '';
        $nmTukangHd = isset($item['nm_tukang_hd']) ? $item['nm_tukang_hd'] : '';
        $ketMandor = isset($item['ket_mandor']) ? ucfirst(strtolower($item['ket_mandor'] ?? '')) : '';
        $statusMandor = isset($item['status_mandor']) ? $item['status_mandor'] : 'y';
        $fotoIdMandor = isset($item['foto_id_mandor']) ? $item['foto_id_mandor'] : '';
        $fotoDiriMandor = isset($item['foto_diri_mandor']) ? $item['foto_diri_mandor'] : '';
        $fotoNpwp = isset($item['foto_npwp']) ? $item['foto_npwp'] : '';
        $idTukangHd = isset($item['id_tukang_hd']) ? $item['id_tukang_hd'] : '';
        
        // Format status badge
        $statusBadge = $statusMandor == 'y' 
            ? '<span class="badge badge-success text-xs col-12">Active</span>' 
            : '<span class="badge badge-danger text-xs col-12">Passive</span>';
        
        // Format tukang cell with ID, name, and photo link
        $tukangCell = '<quote class="text-muted">' . htmlspecialchars($idMandor, ENT_QUOTES, 'UTF-8') . '</quote><br>' .
                      htmlspecialchars($nmMandor, ENT_QUOTES, 'UTF-8') . '<br>' .
                      '<a class="example-image-link text-info" href="UploadFile/MasterData/Upah/MasterTukang/FotoDiri/' . htmlspecialchars($fotoDiriMandor, ENT_QUOTES, 'UTF-8') . '" data-lightbox="example-set">Foto</a>';
        
        // Format identitas cell
        $identitasCell = '<quote class="text-muted">' . htmlspecialchars($jenisIdPengenal, ENT_QUOTES, 'UTF-8') . '</quote><br>' .
                        htmlspecialchars($noIdPengenal, ENT_QUOTES, 'UTF-8') . '<br>' .
                        '<a class="example-image-link text-info" href="UploadFile/MasterData/Upah/MasterTukang/IdPengenal/' . htmlspecialchars($fotoIdMandor, ENT_QUOTES, 'UTF-8') . '" data-lightbox="example-set">Click Here</a>';
        
        // Format contact cell
        $contactCell = '<i class="fa-brands fa-square-whatsapp text-success"></i> ' . htmlspecialchars($noHpMandor, ENT_QUOTES, 'UTF-8') . '<br>' .
                      '<i class="fa-solid fa-square-phone"></i> ' . htmlspecialchars($noKontakCadangan, ENT_QUOTES, 'UTF-8');
        
        // Format tax cell
        $taxCell = htmlspecialchars($npwpMandor, ENT_QUOTES, 'UTF-8') . '<br>' .
                  '<a class="example-image-link text-info" href="UploadFile/MasterData/Upah/MasterTukang/Npwp/' . htmlspecialchars($fotoNpwp, ENT_QUOTES, 'UTF-8') . '" data-lightbox="example-set">Click Here</a>';
        
        $formattedData[] = [
            $rowNumber++, // No
            $tukangCell, // Tukang (with ID, name, photo)
            $identitasCell, // Identitas
            htmlspecialchars($almtMandor, ENT_QUOTES, 'UTF-8'), // Alamat
            $contactCell, // Contact
            $taxCell, // Tax
            htmlspecialchars($nmTukangHd, ENT_QUOTES, 'UTF-8'), // Spesifikasi
            htmlspecialchars($ketMandor, ENT_QUOTES, 'UTF-8'), // Keterangan
            $statusBadge, // Status
            '', // Action buttons will be added in JavaScript
            // Hidden columns for form population
            $idMandor, // id_mandor (hidden)
            $nmMandor, // nm_mandor (hidden)
            $jenisIdPengenal_original, // jenis_id_pengenal (hidden) - use original lowercase value for form
            $noIdPengenal, // no_id_pengenal (hidden)
            $almtMandor, // almt_mandor (hidden)
            $fotoIdMandor, // foto_id_mandor (hidden)
            $noHpMandor, // no_hp_mandor (hidden)
            $noKontakCadangan, // no_kontak_cadangan (hidden)
            $idTukangHd, // id_tukang_hd (hidden)
            $npwpMandor, // npwp_mandor (hidden)
            $ketMandor, // ket_mandor (hidden)
            $statusMandor, // status_mandor (hidden)
            $fotoDiriMandor, // foto_diri_mandor (hidden)
            $fotoNpwp, // foto_npwp (hidden)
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
    $nmMandor = isset($_POST['NmMandor']) ? trim($_POST['NmMandor']) : '';
    $jenisIdPengenal = isset($_POST['JenisIdPengenal']) ? trim($_POST['JenisIdPengenal']) : '';
    $noIdPengenal = isset($_POST['NoIdPengenal']) ? trim($_POST['NoIdPengenal']) : '';
    $noHpMandor_kotor = isset($_POST['NoHpMandor']) ? trim($_POST['NoHpMandor']) : '';
    $noHpMandor = preg_replace('/\_/', '', $noHpMandor_kotor);
    $noKontakCadangan_kotor = isset($_POST['NoKontakCadangan']) ? trim($_POST['NoKontakCadangan']) : '';
    $noKontakCadangan = preg_replace('/\_/', '', $noKontakCadangan_kotor);
    $idTukangHd = isset($_POST['IdTukangHd']) ? trim($_POST['IdTukangHd']) : '';
    $npwpMandor = isset($_POST['NpwpMandor']) ? trim($_POST['NpwpMandor']) : '';
    $almtMandor = isset($_POST['AlmtMandor']) ? trim($_POST['AlmtMandor']) : '';
    $ketMandor = isset($_POST['KetMandor']) ? trim($_POST['KetMandor']) : '';
    
    $fotoIdMandor = isset($_FILES['FotoIdMandor']['name']) ? $_FILES['FotoIdMandor']['name'] : '';
    $fotoDiriMandor = isset($_FILES['FotoDiriMandor']['name']) ? $_FILES['FotoDiriMandor']['name'] : '';
    $fotoNpwp = isset($_FILES['FotoNpwp']['name']) ? $_FILES['FotoNpwp']['name'] : '';
    
    // Validate required fields
    if (empty($nmMandor) || empty($jenisIdPengenal) || $jenisIdPengenal == 'null' || empty($noIdPengenal) || empty($noHpMandor) || empty($idTukangHd) || $idTukangHd == 'null' || empty($almtMandor) || empty($fotoIdMandor)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !'
        ]);
        exit;
    }
    
    // Format the data (ucwords like the old code)
    $nmMandor = ucwords(strtolower($nmMandor));
    $almtMandor = ucwords(strtolower($almtMandor));
    $ketMandor = !empty($ketMandor) ? ucfirst(strtolower($ketMandor)) : null;
    $npwpMandor = !empty($npwpMandor) ? $npwpMandor : null;
    $noKontakCadangan = !empty($noKontakCadangan) ? $noKontakCadangan : null;
    
    // Handle file uploads
    $RandomName = preg_replace('/\ /', '', $nmMandor);
    $RandomDate = date('dmYHis');
    
    // Upload FotoIdMandor
    $pathTujuan_FotoIdMandor = "../../../../../UploadFile/MasterData/Upah/MasterTukang/IdPengenal/";
    
    // Create directory if it doesn't exist
    if (!is_dir($pathTujuan_FotoIdMandor)) {
        if (!mkdir($pathTujuan_FotoIdMandor, 0775, true)) {
            echo json_encode([
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Gagal membuat direktori untuk foto identitas'
            ]);
            exit;
        }
    }
    
    $target_FotoIdMandor = $RandomName . '_' . $RandomDate . '_' . $fotoIdMandor;
    $tmpTujuan_FotoIdMandor = $_FILES['FotoIdMandor']['tmp_name'];
    
    if (!move_uploaded_file($tmpTujuan_FotoIdMandor, $pathTujuan_FotoIdMandor . $target_FotoIdMandor)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Gagal mengupload foto identitas'
        ]);
        exit;
    }
    
    // Upload FotoDiriMandor (optional)
    $target_FotoDiriMandor = '';
    if (!empty($fotoDiriMandor)) {
        $pathTujuan_FotoDiriMandor = "../../../../../UploadFile/MasterData/Upah/MasterTukang/FotoDiri/";
        
        // Create directory if it doesn't exist
        if (!is_dir($pathTujuan_FotoDiriMandor)) {
            mkdir($pathTujuan_FotoDiriMandor, 0775, true);
        }
        
        $target_FotoDiriMandor = $RandomName . '_' . $RandomDate . '_' . $fotoDiriMandor;
        $tmpTujuan_FotoDiriMandor = $_FILES['FotoDiriMandor']['tmp_name'];
        move_uploaded_file($tmpTujuan_FotoDiriMandor, $pathTujuan_FotoDiriMandor . $target_FotoDiriMandor);
    }
    
    // Upload FotoNpwp (optional)
    $target_FotoNpwp = null;
    if (!empty($fotoNpwp)) {
        $pathTujuan_FotoNpwp = "../../../../../UploadFile/MasterData/Upah/MasterTukang/Npwp/";
        
        // Create directory if it doesn't exist
        if (!is_dir($pathTujuan_FotoNpwp)) {
            mkdir($pathTujuan_FotoNpwp, 0775, true);
        }
        
        $target_FotoNpwp = $RandomName . '_' . $RandomDate . '_' . $fotoNpwp;
        $tmpTujuan_FotoNpwp = $_FILES['FotoNpwp']['tmp_name'];
        move_uploaded_file($tmpTujuan_FotoNpwp, $pathTujuan_FotoNpwp . $target_FotoNpwp);
    }
    
    // Call API to create tukang
    $apiResponse = TukangApi::apiCreateTukang(
        $nmMandor,
        $jenisIdPengenal,
        $noIdPengenal,
        $almtMandor,
        $target_FotoIdMandor,
        $target_FotoDiriMandor,
        $noHpMandor,
        $idTukangHd,
        $noKontakCadangan,
        $npwpMandor,
        $target_FotoNpwp,
        $ketMandor,
        'y'
    );
    
    // Check API response
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        // Delete uploaded files on failure
        $file_FotoIdMandor = $pathTujuan_FotoIdMandor . $target_FotoIdMandor;
        if (file_exists($file_FotoIdMandor)) {
            unlink($file_FotoIdMandor);
        }
        
        if (!empty($target_FotoDiriMandor)) {
            $file_FotoDiriMandor = $pathTujuan_FotoDiriMandor . $target_FotoDiriMandor;
            if (file_exists($file_FotoDiriMandor)) {
                unlink($file_FotoDiriMandor);
            }
        }
        
        if ($target_FotoNpwp) {
            $file_FotoNpwp = $pathTujuan_FotoNpwp . $target_FotoNpwp;
            if (file_exists($file_FotoNpwp)) {
                unlink($file_FotoNpwp);
            }
        }
        
        $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : 'Transaksi gagal, Silahkan ulangi kembali';
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . $errorMsg
        ]);
        exit;
    }
    
    // Get created tukang ID from response if available
    $idMandor = isset($apiResponse['data']['id_mandor']) ? $apiResponse['data']['id_mandor'] : '';
    
    // Success response
    echo json_encode([
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>Tukang ID ' . ($idMandor ? $idMandor . ' bernama ' : '') . $nmMandor . ' berhasil disimpan'
    ]);
    exit;
}

function edit(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Get POST parameters
    $idMandor = isset($_POST['IdMandor_FormEdit']) ? trim($_POST['IdMandor_FormEdit']) : '';
    $nmMandor = isset($_POST['NmMandor_FormEdit']) ? trim($_POST['NmMandor_FormEdit']) : '';
    $jenisIdPengenal = isset($_POST['JenisIdPengenal_FormEdit']) ? trim($_POST['JenisIdPengenal_FormEdit']) : '';
    $noIdPengenal = isset($_POST['NoIdPengenal_FormEdit']) ? trim($_POST['NoIdPengenal_FormEdit']) : '';
    $noHpMandor_kotor = isset($_POST['NoHpMandor_FormEdit']) ? trim($_POST['NoHpMandor_FormEdit']) : '';
    $noHpMandor = preg_replace('/\_/', '', $noHpMandor_kotor);
    $noKontakCadangan_kotor = isset($_POST['NoKontakCadangan_FormEdit']) ? trim($_POST['NoKontakCadangan_FormEdit']) : '';
    $noKontakCadangan = preg_replace('/\_/', '', $noKontakCadangan_kotor);
    $statusMandor = isset($_POST['StatusMandor_FormEdit']) ? trim($_POST['StatusMandor_FormEdit']) : '';
    $idTukangHd = isset($_POST['IdTukangHd_FormEdit']) ? trim($_POST['IdTukangHd_FormEdit']) : '';
    $npwpMandor = isset($_POST['NpwpMandor_FormEdit']) ? trim($_POST['NpwpMandor_FormEdit']) : '';
    $almtMandor = isset($_POST['AlmtMandor_FormEdit']) ? trim($_POST['AlmtMandor_FormEdit']) : '';
    $ketMandor = isset($_POST['KetMandor_FormEdit']) ? trim($_POST['KetMandor_FormEdit']) : '';
    
    $fotoIdMandor_FormEdit = isset($_FILES['FotoIdMandor_FormEdit']['name']) ? $_FILES['FotoIdMandor_FormEdit']['name'] : '';
    $fotoDiriMandor_FormEdit = isset($_FILES['FotoDiriMandor_FormEdit']['name']) ? $_FILES['FotoDiriMandor_FormEdit']['name'] : '';
    $fotoNpwp_FormEdit = isset($_FILES['FotoNpwp_FormEdit']['name']) ? $_FILES['FotoNpwp_FormEdit']['name'] : '';
    
    // Validate required fields
    if (empty($idMandor) || empty($nmMandor) || empty($jenisIdPengenal) || $jenisIdPengenal == 'null' || empty($noIdPengenal) || empty($noHpMandor) || empty($idTukangHd) || $idTukangHd == 'null' || empty($almtMandor) || empty($statusMandor)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !'
        ]);
        exit;
    }
    
    // Format the data
    $nmMandor = ucwords(strtolower($nmMandor));
    $almtMandor = ucwords(strtolower($almtMandor));
    $ketMandor = !empty($ketMandor) ? ucfirst(strtolower($ketMandor)) : null;
    $npwpMandor = !empty($npwpMandor) ? $npwpMandor : null;
    $noKontakCadangan = !empty($noKontakCadangan) ? $noKontakCadangan : null;
    
    // Get current data from API to preserve existing filenames
    $FotoIdMandor_dba = '';
    $FotoDiriMandor_dba = '';
    $FotoNpwp_dba = '';
    $currentData = TukangApi::apiGetTukangList(1, 1000);
    if ($currentData && isset($currentData['data'])) {
        foreach ($currentData['data'] as $item) {
            if ($item['id_mandor'] == $idMandor) {
                $FotoIdMandor_dba = $item['foto_id_mandor'] ?? '';
                $FotoDiriMandor_dba = $item['foto_diri_mandor'] ?? '';
                $FotoNpwp_dba = $item['foto_npwp'] ?? '';
                break;
            }
        }
    }
    
    // Handle file uploads
    $RandomName = preg_replace('/\ /', '', $nmMandor);
    $RandomDate = date('dmYHis');
    
    // Upload FotoIdMandor (if new file provided)
    $target_FotoIdMandor = $FotoIdMandor_dba;
    if (!empty($fotoIdMandor_FormEdit)) {
        $pathTujuan_FotoIdMandor = "../../../../../UploadFile/MasterData/Upah/MasterTukang/IdPengenal/";
        
        // Create directory if it doesn't exist
        if (!is_dir($pathTujuan_FotoIdMandor)) {
            mkdir($pathTujuan_FotoIdMandor, 0775, true);
        }
        
        $target_FotoIdMandor = $RandomName . '_' . $RandomDate . '_' . $fotoIdMandor_FormEdit;
        $tmpTujuan_FotoIdMandor = $_FILES['FotoIdMandor_FormEdit']['tmp_name'];
        move_uploaded_file($tmpTujuan_FotoIdMandor, $pathTujuan_FotoIdMandor . $target_FotoIdMandor);
        
        // Delete old file
        if (!empty($FotoIdMandor_dba)) {
            $file_FotoIdMandor = $pathTujuan_FotoIdMandor . $FotoIdMandor_dba;
            if (file_exists($file_FotoIdMandor)) {
                unlink($file_FotoIdMandor);
            }
        }
    }
    
    // Upload FotoDiriMandor (if new file provided)
    $target_FotoDiriMandor = $FotoDiriMandor_dba;
    if (!empty($fotoDiriMandor_FormEdit)) {
        $pathTujuan_FotoDiriMandor = "../../../../../UploadFile/MasterData/Upah/MasterTukang/FotoDiri/";
        
        // Create directory if it doesn't exist
        if (!is_dir($pathTujuan_FotoDiriMandor)) {
            mkdir($pathTujuan_FotoDiriMandor, 0775, true);
        }
        
        $target_FotoDiriMandor = $RandomName . '_' . $RandomDate . '_' . $fotoDiriMandor_FormEdit;
        $tmpTujuan_FotoDiriMandor = $_FILES['FotoDiriMandor_FormEdit']['tmp_name'];
        move_uploaded_file($tmpTujuan_FotoDiriMandor, $pathTujuan_FotoDiriMandor . $target_FotoDiriMandor);
        
        // Delete old file
        if (!empty($FotoDiriMandor_dba)) {
            $file_FotoDiriMandor = $pathTujuan_FotoDiriMandor . $FotoDiriMandor_dba;
            if (file_exists($file_FotoDiriMandor)) {
                unlink($file_FotoDiriMandor);
            }
        }
    }
    
    // Upload FotoNpwp (if new file provided)
    $target_FotoNpwp = $FotoNpwp_dba;
    if (!empty($fotoNpwp_FormEdit)) {
        $pathTujuan_FotoNpwp = "../../../../../UploadFile/MasterData/Upah/MasterTukang/Npwp/";
        
        // Create directory if it doesn't exist
        if (!is_dir($pathTujuan_FotoNpwp)) {
            mkdir($pathTujuan_FotoNpwp, 0775, true);
        }
        
        $target_FotoNpwp = $RandomName . '_' . $RandomDate . '_' . $fotoNpwp_FormEdit;
        $tmpTujuan_FotoNpwp = $_FILES['FotoNpwp_FormEdit']['tmp_name'];
        move_uploaded_file($tmpTujuan_FotoNpwp, $pathTujuan_FotoNpwp . $target_FotoNpwp);
        
        // Delete old file
        if (!empty($FotoNpwp_dba)) {
            $file_FotoNpwp = $pathTujuan_FotoNpwp . $FotoNpwp_dba;
            if (file_exists($file_FotoNpwp)) {
                unlink($file_FotoNpwp);
            }
        }
    }
    
    // Call API to update tukang
    $apiResponse = TukangApi::apiUpdateTukang(
        $idMandor,
        $nmMandor,
        $jenisIdPengenal,
        $noIdPengenal,
        $almtMandor,
        $target_FotoIdMandor,
        $target_FotoDiriMandor,
        $noHpMandor,
        $idTukangHd,
        $statusMandor,
        $noKontakCadangan,
        $npwpMandor,
        $target_FotoNpwp,
        $ketMandor
    );
    
    // Check API response
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        // Delete newly uploaded files on failure
        if (!empty($fotoIdMandor_FormEdit) && $target_FotoIdMandor != $FotoIdMandor_dba) {
            $file_FotoIdMandor = $pathTujuan_FotoIdMandor . $target_FotoIdMandor;
            if (file_exists($file_FotoIdMandor)) {
                unlink($file_FotoIdMandor);
            }
        }
        
        if (!empty($fotoDiriMandor_FormEdit) && $target_FotoDiriMandor != $FotoDiriMandor_dba) {
            $file_FotoDiriMandor = $pathTujuan_FotoDiriMandor . $target_FotoDiriMandor;
            if (file_exists($file_FotoDiriMandor)) {
                unlink($file_FotoDiriMandor);
            }
        }
        
        if (!empty($fotoNpwp_FormEdit) && $target_FotoNpwp != $FotoNpwp_dba) {
            $file_FotoNpwp = $pathTujuan_FotoNpwp . $target_FotoNpwp;
            if (file_exists($file_FotoNpwp)) {
                unlink($file_FotoNpwp);
            }
        }
        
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
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>Tukang ID ' . $idMandor . ' bernama ' . $nmMandor . ' berhasil diedit'
    ]);
    exit;
}

function delete(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Check if user confirmed the deletion
    if (!isset($_POST['BtnSave_DelTukang']) || $_POST['BtnSave_DelTukang'] != '1') {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Anda belum menyetujui pernyataan'
        ]);
        exit;
    }
    
    // Get POST parameters
    $idMandor = isset($_POST['IdMandor_FormDel']) ? trim($_POST['IdMandor_FormDel']) : '';
    $nmMandor = isset($_POST['NmMandor_FormDel']) ? trim($_POST['NmMandor_FormDel']) : '';
    
    // Validate required fields
    if (empty($idMandor)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia'
        ]);
        exit;
    }
    
    // Call API to delete tukang
    $apiResponse = TukangApi::apiDeleteTukang($idMandor);
    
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
    $successName = !empty($nmMandor) ? $nmMandor : 'Data';
    echo json_encode([
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>Tukang ID ' . $idMandor . ' - ' . $successName . ' berhasil dihapus'
    ]);
    exit;
}

