<?php
/**
 * Inventory Tag Controller
 * 
 * Handles inventory tag operations using InventoryTagModel (MVC architecture).
 * 
 * Usage: POST with 'action' parameter:
 * - action=save -> Save inventory tag
 * - action=delete -> Delete inventory tag
 */
session_start();

require_once(__DIR__ . '/BaseController.php');
require_once(__DIR__ . '/../models/BaseModel.php');
require_once(__DIR__ . '/../models/InventoryTagModel.php');
require_once(__DIR__ . '/../models/OutflowModel.php');
require_once(__DIR__ . '/../config/constants.php');
require_once(__DIR__ . '/../../../../Connection/DbaConnection.php');
require_once(__DIR__ . '/../../../../Function/TglMysql_Vuk.php');

date_default_timezone_set('Asia/Jakarta');


class InventoryTagController extends BaseController {
    private $inventoryTagModel;
    private $outflowModel;
    
    public function __construct() {
        global $koneksi;
        $this->inventoryTagModel = new InventoryTagModel($koneksi);
        $this->outflowModel = new OutflowModel($koneksi);
    }
    
    /**
     * Save inventory tag
     */
    public function save() {
        $this->requireSession();
        
        // Get and validate required parameters
        $idFinInvTag = strtoupper($this->getPost('IdFinInvTag'));
        $idNcbHd = $this->getPost('IdNcbHd');
        $tipeTransaksi = $this->getPost('TipeTransaksi', 'E');
        $idSumberDana = $this->getPost('IdSumberDana');
        $idSumberDanaDetail = $this->getPost('IdSumberDanaDetail');
        $kdCoaDetail = $this->getPost('KdCoaDetail');
        $ketNcbDt = $this->getPost('KetNcbDt');
        $invDate = TglMysql_Vuk($this->getPost('InvDate'));
        $idProject = $this->getPost('e_IdProject');
        
        // Parse amount (handle comma format)
        $amountKotor = $this->getPost('Amount');
        $amountKotor1 = trim(preg_replace("/[^0-9,]/", "", $amountKotor), ".,");
        $amount = trim(preg_replace("/[,]/", ".", $amountKotor1), ".,");
        
        $idSupplier = $this->getPost('e_IdSupplier');
        
        // Validate required fields
        if (empty($idFinInvTag) || $idFinInvTag == 'null' || 
            empty($idNcbHd) || 
            empty($kdCoaDetail) || $kdCoaDetail == 'null' ||
            $amount <= 0 || 
            empty($idSupplier) || $idSupplier == 'null') {
            echo 'kosong';
            exit;
        }
        
        // Check outflow status
        $currentStatus = $this->outflowModel->getStatus($idNcbHd);
        if ($currentStatus !== STATUS_OPEN && $currentStatus !== STATUS_LOCKED) {
            echo 'StatusTagihanBerubah';
            exit;
        }
        
        // For expense type, validate supplier
        if ($tipeTransaksi == 'E') {
            if (!$this->inventoryTagModel->validateSupplier($idNcbHd, $idSupplier)) {
                echo 'SupplierTidakSama';
                exit;
            }
        }
        
        // Start transaction
        $this->inventoryTagModel->beginTransaction();
        
        // Create inventory tag detail
        $data = [
            'IdNcbHd' => $idNcbHd,
            'IdFinInvTag' => $idFinInvTag,
            'TipeTransaksi' => $tipeTransaksi,
            'KdCoaDetail' => $kdCoaDetail,
            'Amount' => $amount,
            'UserId' => $this->getUserId(),
            'KetNcbDt' => $ketNcbDt,
            'InvDate' => $invDate,
            'e_IdProject' => $idProject
        ];
        
        if ($this->inventoryTagModel->create($data)) {
            // Update supplier if expense type
            if ($tipeTransaksi == 'E') {
                if ($this->inventoryTagModel->updateSupplier($idNcbHd, $idSupplier)) {
                    $this->inventoryTagModel->commit();
                    echo 'true';
                } else {
                    $this->inventoryTagModel->rollback();
                    echo 'false';
                }
            } else {
                $this->inventoryTagModel->commit();
                echo 'true';
            }
        } else {
            $this->inventoryTagModel->rollback();
            // Check if duplicate
            if ($this->inventoryTagModel->detailExists($idNcbHd, $idFinInvTag, $tipeTransaksi, $kdCoaDetail)) {
                echo 'DataDoubleDt';
            } else {
                echo 'false';
            }
        }
        exit;
    }
    
    /**
     * Delete inventory tag
     */
    public function delete() {
        $this->requireSession();
        
        $idNcbHd = $this->getPost('IdNcbHd');
        $idFinInvTag = $this->getPost('IdFinInvTag');
        
        if (empty($idNcbHd) || empty($idFinInvTag)) {
            $this->jsonError('Missing required parameters');
        }
        
        // Check outflow status
        $currentStatus = $this->outflowModel->getStatus($idNcbHd);
        if ($currentStatus !== STATUS_OPEN && $currentStatus !== STATUS_LOCKED) {
            $this->jsonError('Can only delete when status is OPEN or LOCKED');
        }
        
        if ($this->inventoryTagModel->delete($idNcbHd, $idFinInvTag)) {
            $this->jsonSuccess('Inventory tag deleted successfully');
        } else {
            $this->jsonError('Failed to delete inventory tag');
        }
    }
}

// Route requests
$controller = new InventoryTagController();
$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');

switch($action) {
    case 'save':
    case 'add':
        $controller->save();
        break;
        
    case 'delete':
    case 'del':
        $controller->delete();
        break;
        
    default:
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Invalid action parameter. Use: save or delete'
        ]);
        exit;
}

