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
include('../../../../API/VendorApi.php');
include('../../../../Function/CompressImage.php');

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
    case "add_doc":
        addDocument();
        break;
    case "del_doc":
        deleteDocument();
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
    
    // Map DataTables column index to sort field
    // Column indices: 0=No, 1=ID(hidden), 2=Name, 3=Address, 4=Details, 5=Documents, 6=Action
    // API allowed sort fields: "name", "address"
    $sortFields = ["name", "name", "name", "address", "name", "name", "name"]; // Map to API sort fields
    $sort = isset($sortFields[$orderColumn]) ? $sortFields[$orderColumn] : "name";
    
    // Calculate page number (DataTables uses start/length, API uses page/size)
    $page = ($length > 0) ? floor($start / $length) + 1 : 1;
    $size = $length > 0 ? $length : 25;
    
    // Call API
    $apiResponse = VendorApi::apiGetVendorList($page, $size, $searchValue, $sort, $orderDir);
    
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
    $rowNumber = $start + 1; // Start numbering from current page
    
    foreach ($data as $item) {
        // Format vendor data (handle null values from API)
        $idSupplier = $item['id_supplier'] ?? '';
        $nmSupplier = $item['nm_supplier'] ?? '';
        $almtSupplier = $item['almt_supplier'] ?? '';
        $nmCity = $item['nm_city'] ?? '';
        $nmCountry = $item['nm_country'] ?? '';
        $officeTelp = $item['office_telp'] ?? '';
        $faxNo = $item['fax_no'] ?? '';
        $pic = $item['pic'] ?? '';
        $picContact = $item['pic_contact'] ?? '';
        $emailVendor = $item['email_vendor'] ?? '';
        $website = $item['website'] ?? '';
        $taxId = $item['tax_id'] ?? 1;
        $npwp = $item['npwp'] ?? '';
        $ketVendor = $item['ket_vendor'] ?? '';
        $statusSupplier = $item['status_supplier'] ?? 'y';
        $fotoTaxId = $item['foto_tax_id'] ?? '';
        
        // Format documents
        $documents = isset($item['documents']) && is_array($item['documents']) ? $item['documents'] : [];
        $documentsHtml = '';
        foreach ($documents as $doc) {
            $idTrUpload = $doc['id_tr_upload'] ?? '';
            $nmMsDoc = $doc['nm_ms_doc'] ?? '';
            $nmFile = $doc['nm_file'] ?? '';
            $fileLokasi = $doc['file_lokasi'] ?? '';
            $idMsDoc = $doc['id_ms_doc'] ?? null;
            
            if ($fileLokasi && $nmFile) {
                $documentsHtml .= '<div class="row"><div class="col-sm-10"><a href="' . htmlspecialchars($fileLokasi . $nmFile) . '" target="_new">' . htmlspecialchars($nmMsDoc) . '</a></div><div class="col-sm-2"><a data-toggle="modal" data-target="#Form_DelDoc" onclick="DelDoc(' . $idTrUpload . ')" class="text-danger">Del </a></div></div>';
                $documentsHtml .= '<input type="number" value="' . $idTrUpload . '" id="IdTrUpload_view-' . $idTrUpload . '" hidden>';
                $documentsHtml .= '<input type="number" value="' . ($idMsDoc ? $idMsDoc : '') . '" id="IdMsDoc_view-' . $idTrUpload . '" hidden>';
                $documentsHtml .= '<input type="text" value="' . htmlspecialchars($nmSupplier) . '" id="NmSupplier_view-' . $idTrUpload . '" hidden>';
                $documentsHtml .= '<input type="text" value="' . htmlspecialchars($fileLokasi) . '" id="FileLokasi_view-' . $idTrUpload . '" hidden>';
                $documentsHtml .= '<input type="text" value="' . htmlspecialchars($nmFile) . '" id="NmFile_view-' . $idTrUpload . '" hidden>';
            }
        }
        
        // Format status
        $statusKata = ($statusSupplier == 'y') ? '<span class="badge badge-success text-xs col-sm">Active</span>' : '<span class="badge badge-danger text-xs col-sm">Passive</span>';
        
        // Format website
        $websiteTable = ($website != '') ? '<a href="' . htmlspecialchars($website) . '" target="_new" style="color:green;">Click Here</a>' : '<quote class="text-danger">Not Available</quote>';
        
        // Format tax ID
        $taxIdKata = '';
        if ($taxId == 1) {
            $taxIdKata = 'No Tax';
        } else if ($taxId == 2) {
            $taxIdKata = 'NPWP';
        } else if ($taxId == 3) {
            $taxIdKata = 'NIK';
        }
        
        // Format details HTML
        $detailsHtml = '<div class="row"><div class="col-5">Office Phone</div><div class="col-7">: ' . htmlspecialchars($officeTelp) . '</div></div>';
        $detailsHtml .= '<div class="row"><div class="col-5">Office Fax</div><div class="col-7">: ' . htmlspecialchars($faxNo) . '</div></div>';
        $detailsHtml .= '<div class="row"><div class="col-5">Contact Person</div><div class="col-7">: ' . htmlspecialchars($pic) . '</div></div>';
        $detailsHtml .= '<div class="row"><div class="col-5">PIC Mobile</div><div class="col-7">: ' . htmlspecialchars($picContact) . '</div></div>';
        $detailsHtml .= '<div class="row"><div class="col-5">Official Email</div><div class="col-7">: ' . htmlspecialchars($emailVendor) . '</div></div>';
        $detailsHtml .= '<div class="row"><div class="col-5">Website</div><div class="col-7">: ' . $websiteTable . '</div></div>';
        $detailsHtml .= '<div class="row"><div class="col-5">' . $taxIdKata . '</div><div class="col-7">: ' . htmlspecialchars($npwp) . '</div></div>';
        
        // Format name with remark
        $nameHtml = htmlspecialchars($nmSupplier);
        if (!empty($ketVendor)) {
            $nameHtml .= '<br><br><quote class="text-muted">Remark</quote><br>' . htmlspecialchars($ketVendor);
        }
        
        // Format address
        $addressParts = [];
        if (!empty($nmCity)) {
            $addressParts[] = $nmCity;
        }
        if (!empty($nmCountry)) {
            $addressParts[] = $nmCountry;
        }
        $addressHtml = !empty($addressParts) ? htmlspecialchars(implode(', ', $addressParts)) : '';
        if (!empty($almtSupplier)) {
            $addressHtml .= ($addressHtml ? '<br>' : '') . htmlspecialchars($almtSupplier);
        }
        
        // Format each row - Note: Action buttons will be added in JavaScript
        $formattedData[] = [
            $rowNumber++, // No
            $idSupplier, // ID (hidden)
            $nameHtml, // Name with Remark
            $addressHtml, // Address
            $detailsHtml, // Details
            $documentsHtml, // Documents
            '', // Action buttons will be added in JavaScript
            $statusKata, // Status (for reference, not displayed in column)
            // Hidden fields for edit/delete operations
            $nmSupplier,
            $almtSupplier,
            $nmCity,
            $nmCountry,
            $officeTelp,
            $faxNo,
            $pic,
            $picContact,
            $emailVendor,
            $website,
            $taxId,
            $npwp,
            $ketVendor,
            $statusSupplier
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
    $name = isset($_POST['NmVendor']) ? trim($_POST['NmVendor']) : '';
    $address = isset($_POST['AlmtVendor']) ? trim($_POST['AlmtVendor']) : '';
    $city = isset($_POST['NmCity']) ? trim($_POST['NmCity']) : '';
    $country = isset($_POST['NmCountry']) ? trim($_POST['NmCountry']) : '';
    $officeTelp = isset($_POST['NoTelp']) ? trim($_POST['NoTelp']) : '';
    $faxNo = isset($_POST['NoFax']) ? trim($_POST['NoFax']) : '';
    $pic = isset($_POST['NmPic']) ? trim($_POST['NmPic']) : '';
    $picContact = isset($_POST['NoPic']) ? trim($_POST['NoPic']) : '';
    $emailVendor = isset($_POST['EmailVendor']) ? trim($_POST['EmailVendor']) : '';
    $website = isset($_POST['WebVendor']) ? trim($_POST['WebVendor']) : '';
    $taxId = isset($_POST['TaxId']) ? trim($_POST['TaxId']) : '';
    $npwp = isset($_POST['TaxNo']) ? trim($_POST['TaxNo']) : '';
    $ketVendor = isset($_POST['KetVendor']) ? trim($_POST['KetVendor']) : '';
    
    // Validate required fields
    if (empty($name) || empty($city) || empty($country) || empty($taxId) || $taxId == 'null') {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi data minimal Nama Vendor, City, Country, dan Tax Identification'
        ]);
        exit;
    }
    
    // Validate NPWP/NIK if taxId is not 1 (No Tax)
    if ($taxId != 1 && empty($npwp)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> NPWP / NIK tidak boleh kosong'
        ]);
        exit;
    }
    
    // Format the data (ucwords like the old code)
    $name = ucwords(strtolower($name));
    $address = ucwords(strtolower($address));
    $city = ucwords(strtolower($city));
    $country = ucwords(strtolower($country));
    $pic = ucwords(strtolower($pic));
    $ketVendor = ucfirst(strtolower($ketVendor));
    
    // Prepare optional fields
    $addressParam = (!empty($address)) ? $address : null;
    $officeTelpParam = (!empty($officeTelp)) ? $officeTelp : null;
    $faxNoParam = (!empty($faxNo)) ? $faxNo : null;
    $npwpParam = (!empty($npwp)) ? $npwp : null;
    $picParam = (!empty($pic)) ? $pic : null;
    $picContactParam = (!empty($picContact)) ? $picContact : null;
    $emailVendorParam = (!empty($emailVendor)) ? $emailVendor : null;
    $websiteParam = (!empty($website)) ? $website : null;
    $ketVendorParam = (!empty($ketVendor)) ? $ketVendor : null;
    
    // Call API to create vendor
    $apiResponse = VendorApi::apiCreateVendor(
        $name,
        $addressParam,
        $city,
        $country,
        $officeTelpParam,
        $faxNoParam,
        $npwpParam,
        $picParam,
        $picContactParam,
        $emailVendorParam,
        $websiteParam,
        (int)$taxId,
        $ketVendorParam,
        'y',
        null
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
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>' . $name . ' berhasil dibuat'
    ]);
}

function edit(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Get POST parameters
    $id = isset($_POST['IdSupplier_FormEdit']) ? trim($_POST['IdSupplier_FormEdit']) : '';
    $name = isset($_POST['NmSupplier_FormEdit']) ? trim($_POST['NmSupplier_FormEdit']) : '';
    $address = isset($_POST['AlmtSupplier_FormEdit']) ? trim($_POST['AlmtSupplier_FormEdit']) : '';
    $city = isset($_POST['NmCity_FormEdit']) ? trim($_POST['NmCity_FormEdit']) : '';
    $country = isset($_POST['NmCountry_FormEdit']) ? trim($_POST['NmCountry_FormEdit']) : '';
    $officeTelp = isset($_POST['OfficeTelp_FormEdit']) ? trim($_POST['OfficeTelp_FormEdit']) : '';
    $faxNo = isset($_POST['FaxNo_FormEdit']) ? trim($_POST['FaxNo_FormEdit']) : '';
    $pic = isset($_POST['Pic_FormEdit']) ? trim($_POST['Pic_FormEdit']) : '';
    $picContact = isset($_POST['PicContact_FormEdit']) ? trim($_POST['PicContact_FormEdit']) : '';
    $emailVendor = isset($_POST['EmailVendor_FormEdit']) ? trim($_POST['EmailVendor_FormEdit']) : '';
    $website = isset($_POST['Website_FormEdit']) ? trim($_POST['Website_FormEdit']) : '';
    $taxId = isset($_POST['TaxId_FormEdit']) ? trim($_POST['TaxId_FormEdit']) : '';
    $npwp = isset($_POST['Npwp_FormEdit']) ? trim($_POST['Npwp_FormEdit']) : '';
    $ketVendor = isset($_POST['KetVendor_FormEdit']) ? trim($_POST['KetVendor_FormEdit']) : '';
    $status = isset($_POST['StatusSupplier_FormEdit']) ? trim($_POST['StatusSupplier_FormEdit']) : '';
    
    // Validate required fields
    if (empty($id) || empty($name) || empty($city) || empty($country) || empty($taxId) || $taxId == 'null' || empty($status)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Isi semua data yang diperlukan'
        ]);
        exit;
    }
    
    // Validate NPWP/NIK if taxId is not 1 (No Tax)
    if ($taxId != 1 && empty($npwp)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> NPWP / NIK tidak boleh kosong'
        ]);
        exit;
    }
    
    // Format the data (ucwords like the old code)
    $name = ucwords(strtolower($name));
    $address = ucwords(strtolower($address));
    $city = ucwords(strtolower($city));
    $country = ucwords(strtolower($country));
    $pic = ucwords(strtolower($pic));
    $ketVendor = ucfirst(strtolower($ketVendor));
    
    // Prepare optional fields
    $addressParam = (!empty($address)) ? $address : null;
    $officeTelpParam = (!empty($officeTelp)) ? $officeTelp : null;
    $faxNoParam = (!empty($faxNo)) ? $faxNo : null;
    $npwpParam = (!empty($npwp)) ? $npwp : null;
    $picParam = (!empty($pic)) ? $pic : null;
    $picContactParam = (!empty($picContact)) ? $picContact : null;
    $emailVendorParam = (!empty($emailVendor)) ? $emailVendor : null;
    $websiteParam = (!empty($website)) ? $website : null;
    $ketVendorParam = (!empty($ketVendor)) ? $ketVendor : null;
    
    // Call API to update vendor
    $apiResponse = VendorApi::apiUpdateVendor(
        (int)$id,
        $name,
        $addressParam,
        $city,
        $country,
        $officeTelpParam,
        $faxNoParam,
        $npwpParam,
        $picParam,
        $picContactParam,
        $emailVendorParam,
        $websiteParam,
        (int)$taxId,
        $ketVendorParam,
        $status,
        null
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
    
    // Call API to delete vendor
    $apiResponse = VendorApi::apiDeleteVendor($id);
    
    // Check API response
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : 'Transaksi gagal, silahkan refresh browser dan ulangi kembali';
        
        // Check if error is about vendor being used
        if (stripos($errorMsg, 'terpakai') !== false || stripos($errorMsg, 'used') !== false) {
            $errorMsg = 'Vendor ini tidak bisa dihapus karena sudah digunakan. Silahkan di Passivekan jika tidak terpakai lagi.';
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

function addDocument(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Get POST parameters
    $vendorId = isset($_POST['IdPoHd_FormAddDoc']) ? trim($_POST['IdPoHd_FormAddDoc']) : '';
    $idMsDoc = isset($_POST['IdMsDoc_FormAddDoc']) ? trim($_POST['IdMsDoc_FormAddDoc']) : '';
    $ketUpload = isset($_POST['a_KetUpload']) ? trim($_POST['a_KetUpload']) : '';
    $nmSupplier = isset($_POST['a_NmSupplier']) ? trim($_POST['a_NmSupplier']) : '';
    $fotoFile = isset($_FILES['Foto_FormAddDoc']['name']) ? $_FILES['Foto_FormAddDoc']['name'] : '';
    
    // Validate required fields
    if (empty($vendorId) || empty($idMsDoc) || $idMsDoc == 'null' || empty($fotoFile)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !'
        ]);
        exit;
    }
    
    // File upload settings
    $fileLocation = 'UploadFile/MasterData/MasterSupplier/';
    $uploadPath = "../../../../" . $fileLocation;
    
    // Create directory if it doesn't exist
    if (!file_exists($uploadPath)) {
        if (!mkdir($uploadPath, 0755, true)) {
            echo json_encode([
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Gagal membuat direktori upload, Silahkan ulangi kembali !'
            ]);
            exit;
        }
    }
    
    $randomDate = date('dmYHis');
    
    // File info
    $fileName_1 = basename($_FILES["Foto_FormAddDoc"]["name"]);
    $fileName = $randomDate . '-' . $fileName_1;
    $imageUploadPath = $uploadPath . $fileName;
    $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);
    
    // Image temp source
    $imageTemp = $_FILES["Foto_FormAddDoc"]["tmp_name"];
    
    $lanjut = false;
    
    // Handle PDF files
    if (strtolower($fileType) == 'pdf') {
        $uploadPdf = move_uploaded_file($imageTemp, $uploadPath . $fileName);
        if ($uploadPdf) {
            $lanjut = true;
        } else {
            echo json_encode([
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !'
            ]);
            exit;
        }
    } else {
        // Handle image files
        $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
        if (in_array(strtolower($fileType), $allowTypes)) {
            // Compress image
            $compressedImage = compressImage($imageTemp, $imageUploadPath, 25);
            if ($compressedImage) {
                $lanjut = true;
            } else {
                if (file_exists($uploadPath . $fileName)) {
                    unlink($uploadPath . $fileName);
                }
                echo json_encode([
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !'
                ]);
                exit;
            }
        } else {
            echo json_encode([
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Maaf, hanya JPG, JPEG, PNG, GIF & PDF yang diperbolehkan. !'
            ]);
            exit;
        }
    }
    
    // If file upload successful, record in database via API
    if ($lanjut) {
        // Prepare ketUpload
        $ketUploadParam = (!empty($ketUpload)) ? $ketUpload : null;
        
        // Call API to create document record
        $apiResponse = VendorApi::apiCreateVendorDocument(
            (int)$vendorId,
            (int)$idMsDoc,
            $fileName,
            $fileLocation,
            $ketUploadParam
        );
        
        // Check API response
        if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
            // If API fails, try to remove the uploaded file
            if (file_exists($uploadPath . $fileName)) {
                unlink($uploadPath . $fileName);
            }
            
            $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : 'Transaksi gagal, Silahkan ulangi kembali !';
            echo json_encode([
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . $errorMsg
            ]);
            exit;
        }
        
        // Success response
        echo json_encode([
            'status' => 'sukses',
            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                        Document untuk supplier ' . htmlspecialchars($nmSupplier) . ' berhasil diupload'
        ]);
        exit;
    }
}

function deleteDocument(){
    // Set JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Get POST parameters
    $idTrUpload = isset($_POST['a_IdTrUpload']) ? trim($_POST['a_IdTrUpload']) : '';
    $fileLokasi = isset($_POST['FileLokasi_FormDelDoc']) ? trim($_POST['FileLokasi_FormDelDoc']) : '';
    $nmFile = isset($_POST['NmFile_FormDelDoc']) ? trim($_POST['NmFile_FormDelDoc']) : '';
    $nmSupplier = isset($_POST['a_NmSupplier']) ? trim($_POST['a_NmSupplier']) : '';
    
    // Validate required fields
    if (empty($idTrUpload)) {
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !'
        ]);
        exit;
    }
    
    // Delete file first (legacy process)
    if (!empty($fileLokasi) && !empty($nmFile)) {
        $pathTujuan = "../../../../" . $fileLokasi;
        $fileBarang = $pathTujuan . $nmFile;
        if (file_exists($fileBarang)) {
            unlink($fileBarang);
        }
    }
    
    // Call API to delete document record
    $apiResponse = VendorApi::apiDeleteVendorDocument((int)$idTrUpload);
    
    // Check API response
    if ($apiResponse === false || !isset($apiResponse['code']) || $apiResponse['code'] != 200) {
        $errorMsg = isset($apiResponse['message']) ? $apiResponse['message'] : 'Delete document gagal, Silahkan ulangi kembali !';
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ' . $errorMsg
        ]);
        exit;
    }
    
    // Success response
    echo json_encode([
        'status' => 'sukses',
        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                    Document untuk vendor ' . htmlspecialchars($nmSupplier) . ' berhasil dihapus'
    ]);
    exit;
}

