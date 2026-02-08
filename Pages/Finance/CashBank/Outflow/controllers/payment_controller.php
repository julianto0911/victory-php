<?php
/**
 * Payment Controller
 * 
 * Handles payment operations using PaymentModel (MVC architecture).
 * Falls back to legacy save files for complex operations not yet migrated.
 * 
 * Usage: POST with 'action' parameter:
 * - action=add -> Add payment
 * - action=delete -> Delete payment
 * - action=post -> Post payment
 * - action=void -> Void payment
 */
session_start();

require_once(__DIR__ . '/BaseController.php');
require_once(__DIR__ . '/../models/BaseModel.php');
require_once(__DIR__ . '/../models/PaymentModel.php');
require_once(__DIR__ . '/../models/OutflowModel.php');
require_once(__DIR__ . '/../config/constants.php');
require_once(__DIR__ . '/../../../../Connection/DbaConnection.php');
require_once(__DIR__ . '/../../../../Function/TglMysql_Vuk.php');

date_default_timezone_set('Asia/Jakarta');


class PaymentController extends BaseController {
    private $paymentModel;
    private $outflowModel;
    
    public function __construct() {
        global $koneksi;
        $this->paymentModel = new PaymentModel($koneksi);
        $this->outflowModel = new OutflowModel($koneksi);
    }
    
    /**
     * Get payments for an outflow (AJAX endpoint)
     */
    public function getList() {
        $this->requireSession();
        
        $idNcbHd = $this->getPost('IdNcbHd') ?: $this->getGet('IdNcbHd');
        if (empty($idNcbHd)) {
            $this->jsonError('IdNcbHd is required');
        }
        
        $payments = $this->paymentModel->getByOutflowId($idNcbHd);
        $this->jsonSuccess('Payments retrieved', $payments);
    }
    
    /**
     * Handle add payment (basic validation, complex logic still in legacy file)
     */
    public function add() {
        // For now, route to legacy file as it has complex image upload and journal logic
        // TODO: Migrate full logic to use PaymentModel
        include(__DIR__ . '/../Payment/SaveAddPayment.php');
        exit;
    }
    
    /**
     * Handle delete payment
     */
    public function delete() {
        $this->requireSession();
        
        $idPayment = $this->getPost('IdNcbPayment');
        if (empty($idPayment)) {
            $this->jsonError('IdNcbPayment is required');
        }
        
        // Route to legacy file for now (has complex status update logic)
        // TODO: Migrate to use PaymentModel
        include(__DIR__ . '/../Payment/SaveDelPayment.php');
        exit;
    }
    
    /**
     * Handle post payment
     */
    public function post() {
        // Route to legacy file as it has complex journal entry logic
        // TODO: Migrate to use PaymentModel and JournalModel
        include(__DIR__ . '/../Payment/SavePostPayment.php');
        exit;
    }
    
    /**
     * Handle void payment
     */
    public function void() {
        // Route to legacy file
        include(__DIR__ . '/../Payment/Save_VoidPayment.php');
        exit;
    }
}

// Route requests
$controller = new PaymentController();
$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');

switch($action) {
    case 'add':
        $controller->add();
        break;
        
    case 'delete':
        $controller->delete();
        break;
        
    case 'post':
        $controller->post();
        break;
        
    case 'void':
        $controller->void();
        break;
        
    case 'list':
        $controller->getList();
        break;
        
    default:
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Invalid action parameter. Use: add, delete, post, void, or list'
        ]);
        exit;
}

