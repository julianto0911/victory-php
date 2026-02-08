<?php
/**
 * Setting Controller
 * 
 * Handles setting operations using SettingModel (MVC architecture).
 * Falls back to legacy save files for operations not yet fully migrated.
 * 
 * Usage: POST with 'action' parameter:
 * - action=change_bank -> Change cash/bank
 * - action=reopen -> Reopen outflow
 * - action=void_complete -> Void complete outflow
 */
session_start();

require_once(__DIR__ . '/BaseController.php');
require_once(__DIR__ . '/../models/BaseModel.php');
require_once(__DIR__ . '/../models/SettingModel.php');
require_once(__DIR__ . '/../models/OutflowModel.php');
require_once(__DIR__ . '/../config/constants.php');
require_once(__DIR__ . '/../../../../Connection/DbaConnection.php');

date_default_timezone_set('Asia/Jakarta');


class SettingController extends BaseController {
    private $settingModel;
    private $outflowModel;
    
    public function __construct() {
        global $koneksi;
        $this->settingModel = new SettingModel($koneksi);
        $this->outflowModel = new OutflowModel($koneksi);
    }
    
    /**
     * Change cash/bank for an outflow
     */
    public function changeBank() {
        $this->requireSession();
        
        $idNcbHd = $this->getPost('a_IdNcbHd');
        $cashBank = $this->getPost('a_IdCashBankSetting');
        $idCashBankDetail = $this->getPost('a_IdDetailCashBankSetting');
        
        if (empty($idNcbHd) || empty($cashBank) || empty($idCashBankDetail)) {
            $this->jsonError('Missing required parameters');
        }
        
        // Check status
        $currentStatus = $this->outflowModel->getStatus($idNcbHd);
        if ($currentStatus !== STATUS_POSTED) {
            $this->jsonError('Can only change bank when status is POSTED');
        }
        
        // Start transaction
        $this->settingModel->beginTransaction();
        
        if ($this->settingModel->changeBank($idNcbHd, $cashBank, $idCashBankDetail, STATUS_POSTED)) {
            $this->settingModel->commit();
            
            // Return updated view HTML (legacy format)
            ob_start();
            include(__DIR__ . '/../views/detail.php');
            $html = ob_get_contents();
            ob_end_clean();
            
            $this->jsonSuccess('Bank changed successfully', ['html' => $html]);
        } else {
            $this->settingModel->rollback();
            $this->jsonError('Failed to change bank');
        }
    }
    
    /**
     * Reopen outflow
     */
    public function reopen() {
        $this->requireSession();
        
        $idNcbHd = $this->getPost('a_IdNcbHd');
        if (empty($idNcbHd)) {
            $this->jsonError('IdNcbHd is required');
        }
        
        // Check status
        $currentStatus = $this->outflowModel->getStatus($idNcbHd);
        if ($currentStatus !== STATUS_POSTED) {
            $this->jsonError('Can only reopen when status is POSTED');
        }
        
        // Start transaction
        $this->settingModel->beginTransaction();
        
        // Delete all payments
        $deletePayments = $this->settingModel->deleteAllPayments($idNcbHd);
        
        // Reopen outflow
        $reopen = $this->settingModel->reopen($idNcbHd);
        
        if ($deletePayments && $reopen) {
            $this->settingModel->commit();
            
            // Return updated view HTML
            ob_start();
            include(__DIR__ . '/../views/detail.php');
            $html = ob_get_contents();
            ob_end_clean();
            
            $this->jsonSuccess('Outflow reopened successfully', ['html' => $html]);
        } else {
            $this->settingModel->rollback();
            $this->jsonError('Failed to reopen outflow');
        }
    }
    
    /**
     * Void complete outflow
     */
    public function voidComplete() {
        // Route to legacy file for now (has complex logic)
        // TODO: Migrate to use SettingModel
        include(__DIR__ . '/../Setting/Save_Comp_1.php');
        exit;
    }
}

// Route requests
$controller = new SettingController();
$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');

switch($action) {
    case 'change_bank':
    case 'rubah_bank':
        $controller->changeBank();
        break;
        
    case 'reopen':
        $controller->reopen();
        break;
        
    case 'void_complete':
    case 'comp_1':
        $controller->voidComplete();
        break;
        
    default:
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Invalid action parameter. Use: change_bank, reopen, or void_complete'
        ]);
        exit;
}

