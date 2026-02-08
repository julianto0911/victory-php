<?php
/**
 * Outflow Controller
 * 
 * Handles all business logic for outflow operations.
 * Replaces SaveIndex.php with proper MVC architecture.
 */
session_start();

// Include required files
require_once(__DIR__ . '/BaseController.php');
require_once(__DIR__ . '/../models/BaseModel.php');
require_once(__DIR__ . '/../models/OutflowModel.php');
require_once(__DIR__ . '/../models/VoucherModel.php');
require_once(__DIR__ . '/../config/constants.php');
require_once(__DIR__ . '/../../../../Connection/DbaConnection.php');
require_once(__DIR__ . '/../../../../Function/TglMysql_Vuk.php'); 

date_default_timezone_set('Asia/Jakarta');


class OutflowController extends BaseController {
    private $outflowModel;
    private $voucherModel;
    
    public function __construct() {
        global $koneksi;
        $this->outflowModel = new OutflowModel($koneksi);
        $this->voucherModel = new VoucherModel($koneksi);
    }
    
    /**
     * Handle save action (Save_AddOutflow)
     */
    public function save() {
        $this->requireSession();
        
        // Validate required parameters
        $required = ['IdNcbHd', 'IdCashBank', 'IdDetailCashBank', 'TotalNcbHdSatuan'];
        $missing = $this->validateRequired($required);
        if (!empty($missing)) {
            $this->jsonError('Missing required parameters: ' . implode(', ', $missing));
        }
        
        $idNcbHd = $this->getPost('IdNcbHd');
        $idCashBank = $this->getPost('IdCashBank');
        $idDetailCashBank = $this->getPost('IdDetailCashBank');
        $totalAll = $this->getPost('TotalNcbHdSatuan');
        $tipeTransHd = $this->getPost('TipeTransHd');
        $tglNcbHd = TglMysql_Vuk($this->getPost('TglNcbHd_Form'));
        $internalMemo = strtoupper($this->getPost('InternalMemo_Form'));
        $idSupplier = $this->getPost('IdSupplier');
        $jumlahDataVb = (int)$this->getPost('JumlahDataVb');
        
        // Check status
        $currentStatus = $this->outflowModel->getStatus($idNcbHd);
        if ($currentStatus !== STATUS_OPEN && $currentStatus !== STATUS_LOCKED) {
            $this->redirectWithAlert(
                $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                'Transaksi gagal karena status transaksi sudah berubah'
            );
        }
        
        if (empty($idNcbHd) || empty($idCashBank) || empty($idDetailCashBank)) {
            $this->redirectWithAlert(
                $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                'Transaksi gagal - data tidak lengkap'
            );
        }
        
        if ($totalAll <= 0) {
            $this->redirectWithAlert(
                $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                'Total transaksi harus lebih besar dari Nol'
            );
        }
        
        // Start transaction
        $this->outflowModel->beginTransaction();
        
        $jumlahDataSave = 0;
        $jumlahDataCurrentPay = 0;
        
        // Process each detail
        for ($i = 1; $i <= $jumlahDataVb; $i++) {
            $idFinInvTag = $this->getPost('IdFinInvTag-' . $i);
            $currentPay = $this->getPost('CurrentPay-' . $i);
            $tipeTrans = $this->getPost('TipeTrans-' . $i);
            $kdCoaAcc = $this->getPost('KdCoaAcc-' . $i);
            $idProjectTagihan = $this->getPost('IdProjectTagihan-' . $i);
            $invDate = $this->getPost('InvDate-' . $i);
            
            if ($currentPay != 0 && $currentPay != '') {
                $jumlahDataCurrentPay++;
                
                $detailData = [
                    'IdNcbHd' => $idNcbHd,
                    'NoDetailTrans' => $idFinInvTag,
                    'TipeTrans' => $tipeTrans,
                    'KdCoaDetail' => $kdCoaAcc,
                    'e_amount' => $currentPay,
                    'e_InvDate' => $invDate,
                    'e_IdProject' => $idProjectTagihan,
                    'UserId' => $this->getUserId()
                ];
                
                if ($this->outflowModel->saveDetail($detailData)) {
                    $jumlahDataSave++;
                }
            }
        }
        
        // Update header if all details saved successfully
        if ($jumlahDataCurrentPay == $jumlahDataSave) {
            $statusUpdate = ($currentStatus == STATUS_OPEN) ? STATUS_LOCKED : $currentStatus;
            $statusCondition = ($currentStatus == STATUS_OPEN) ? STATUS_OPEN : STATUS_LOCKED;
            
            $updateData = [
                'StatusNcbHd' => $statusUpdate,
                'TotalNcbHd' => $totalAll,
                'InputBy' => $this->getUserId(),
                'CashBank' => $idCashBank,
                'IdCashBankDetail' => $idDetailCashBank,
                'IdSupplier' => $idSupplier,
                'TglNcbHd' => $tglNcbHd,
                'InternalMemo' => $internalMemo
            ];
            
            if ($this->outflowModel->update($idNcbHd, $updateData, $statusCondition)) {
                $this->outflowModel->commit();
                $this->redirectWithAlert(
                    $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                    'Data berhasil disimpan, Vendor berhasil dikunci'
                );
            } else {
                $this->outflowModel->rollback();
                $this->redirectWithAlert(
                    $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                    'Transakasi gagal, silahkan ulangi kembali q5'
                );
            }
        } else {
            $this->outflowModel->rollback();
            $this->redirectWithAlert(
                $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                'Transakasi gagal, silahkan ulangi kembali 1'
            );
        }
    }
    
    /**
     * Handle reset action (Save_ResetOutflow)
     */
    public function reset() {
        $this->requireSession();
        
        $idNcbHd = $this->getPost('IdNcbHd');
        $tipeTransHd = $this->getPost('TipeTransHd');
        
        if (empty($idNcbHd)) {
            $this->jsonError('IdNcbHd is required');
        }
        
        // Check status
        $currentStatus = $this->outflowModel->getStatus($idNcbHd);
        if ($currentStatus !== STATUS_LOCKED) {
            $this->redirectWithAlert(
                $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                'Transaksi gagal karena status transaksi sudah berubah'
            );
        }
        
        // Start transaction
        $this->outflowModel->beginTransaction();
        
        // Delete all details
        $deleteDetails = $this->outflowModel->deleteAllDetails($idNcbHd);
        
        // Reset header
        $updateData = [
            'StatusNcbHd' => STATUS_OPEN,
            'TotalNcbHd' => 0,
            'InputBy' => $this->getUserId(),
            'CashBank' => null,
            'IdCashBankDetail' => null,
            'IdSupplier' => null,
            'TglNcbHd' => date('Y-m-d'),
            'InternalMemo' => null
        ];
        
        $updateHeader = $this->outflowModel->update($idNcbHd, $updateData, STATUS_LOCKED);
        
        if ($deleteDetails && $updateHeader) {
            $this->outflowModel->commit();
            $this->redirectWithAlert(
                $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                'Transaksi berhasil direset'
            );
        } else {
            $this->outflowModel->rollback();
            $this->redirectWithAlert(
                $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                'Transaksi gagal, Silahkan ulangi kembali'
            );
        }
    }
    
    /**
     * Handle submit action (Save_SubmitOutflow)
     */
    public function submit() {
        $this->requireSession();
        
        // Validate required parameters
        $required = ['IdNcbHd', 'IdCashBank', 'IdDetailCashBank', 'TotalNcbHdSatuan'];
        $missing = $this->validateRequired($required);
        if (!empty($missing)) {
            $this->jsonError('Missing required parameters: ' . implode(', ', $missing));
        }
        
        $idNcbHd = $this->getPost('IdNcbHd');
        $idCashBank = $this->getPost('IdCashBank');
        $idDetailCashBank = $this->getPost('IdDetailCashBank');
        $totalAll = $this->getPost('TotalNcbHdSatuan');
        $tipeTransHd = $this->getPost('TipeTransHd');
        $tglNcbHd = TglMysql_Vuk($this->getPost('TglNcbHd_Form'));
        $internalMemo = strtoupper($this->getPost('InternalMemo_Form'));
        $idSupplier = $this->getPost('IdSupplier');
        $jumlahDataVb = (int)$this->getPost('JumlahDataVb');
        
        // Check status
        $currentStatus = $this->outflowModel->getStatus($idNcbHd);
        if ($currentStatus !== STATUS_LOCKED) {
            $this->redirectWithAlert(
                $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                'Transaksi gagal karena status transaksi sudah berubah'
            );
        }
        
        if ($totalAll <= 0) {
            $this->redirectWithAlert(
                $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                'Total transaksi harus lebih besar dari Nol'
            );
        }
        
        // Start transaction
        $this->outflowModel->beginTransaction();
        
        $jumlahDataSave = 0;
        $jumlahDataCurrentPay = 0;
        
        // Process each detail
        for ($i = 1; $i <= $jumlahDataVb; $i++) {
            $idFinInvTag = $this->getPost('IdFinInvTag-' . $i);
            $currentPay = $this->getPost('CurrentPay-' . $i);
            
            if ($currentPay != 0 && $currentPay != '') {
                $jumlahDataCurrentPay++;
                
                $detailData = [
                    'IdNcbHd' => $idNcbHd,
                    'NoDetailTrans' => $idFinInvTag,
                    'e_amount' => $currentPay,
                    'UserId' => $this->getUserId()
                ];
                
                if ($this->outflowModel->saveDetail($detailData)) {
                    $jumlahDataSave++;
                }
            }
        }
        
        // Update header if all details saved successfully
        if ($jumlahDataCurrentPay == $jumlahDataSave) {
            $updateData = [
                'StatusNcbHd' => STATUS_SUBMITTED,
                'TotalNcbHd' => $totalAll,
                'InputBy' => $this->getUserId(),
                'CashBank' => $idCashBank,
                'IdCashBankDetail' => $idDetailCashBank,
                'IdSupplier' => $idSupplier,
                'TglNcbHd' => $tglNcbHd,
                'InternalMemo' => $internalMemo
            ];
            
            if ($this->outflowModel->update($idNcbHd, $updateData, STATUS_LOCKED)) {
                $this->outflowModel->commit();
                $this->redirectWithAlert(
                    $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                    'Data berhasil disubmit.'
                );
            } else {
                $this->outflowModel->rollback();
                $this->redirectWithAlert(
                    $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                    'Transakasi gagal, silahkan ulangi kembali q5'
                );
            }
        } else {
            $this->outflowModel->rollback();
            $this->redirectWithAlert(
                $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                'Transakasi gagal, silahkan ulangi kembali 3'
            );
        }
    }
    
    /**
     * Handle unsubmit action (Save_UnsubmitOutflow)
     */
    public function unsubmit() {
        $this->requireSession();
        
        $idNcbHd = $this->getPost('IdNcbHd');
        $tipeTransHd = $this->getPost('TipeTransHd');
        
        // Check status
        $currentStatus = $this->outflowModel->getStatus($idNcbHd);
        if ($currentStatus !== STATUS_SUBMITTED) {
            $this->redirectWithAlert(
                $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                'Transaksi gagal karena status transaksi sudah berubah'
            );
        }
        
        $updateData = [
            'StatusNcbHd' => STATUS_LOCKED,
            'InputBy' => $this->getUserId()
        ];
        
        if ($this->outflowModel->update($idNcbHd, $updateData, STATUS_SUBMITTED)) {
            $this->redirectWithAlert(
                $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                'Data submitted successfully'
            );
        } else {
            $this->redirectWithAlert(
                $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                'Transaksi gagal, silahkan ulangi kembali'
            );
        }
    }
    
    /**
     * Handle post action (Save_SavePost)
     * This is a complex operation that handles voucher generation and invoice status updates
     */
    public function post() {
        $this->requireSession();
        
        $idNcbHd = $this->getPost('IdNcbHd');
        $tipeTransHd = $this->getPost('TipeTransHd');
        
        // Check status
        $currentStatus = $this->outflowModel->getStatus($idNcbHd);
        if ($currentStatus !== STATUS_SUBMITTED) {
            $this->redirectWithAlert(
                $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                'Transaksi gagal diposting karena status transaksi sudah berubah'
            );
        }
        
        // Generate voucher number
        $voucherNumber = $this->voucherModel->generateVoucherNumber('VCR');
        
        // Create voucher record
        if (!$this->voucherModel->create($voucherNumber, $this->getUserId(), $idNcbHd, 'U')) {
            $this->redirectWithAlert(
                $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                'Generate nomor voucher gagal, Silahkan ulangi kembali'
            );
        }
        
        // Start transaction for posting
        $this->outflowModel->beginTransaction();
        
        // Update outflow header status to POSTED
        $updateData = [
            'StatusNcbHd' => STATUS_POSTED,
            'IdMsVoucher' => $voucherNumber,
            'PostBy' => $this->getUserId()
        ];
        
        if (!$this->outflowModel->update($idNcbHd, $updateData, STATUS_SUBMITTED)) {
            $this->voucherModel->deleteByTransactionId($idNcbHd);
            $this->outflowModel->rollback();
            $this->redirectWithAlert(
                $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                'Posting gagal, Silahkan ulangi kembali'
            );
        }
        
        // Get details for posting (using batch queries to fix N+1 problem)
        $details = $this->outflowModel->getDetailsForPosting($idNcbHd);
        $jumlahData = count($details);
        $berhasil = 0;
        
        if ($jumlahData > 0) {
            // Collect invoice IDs
            $invoiceIds = [];
            $detailData = [];
            foreach ($details as $detail) {
                $invoiceIds[] = $detail['NoDetailTrans'];
                $detailData[$detail['NoDetailTrans']] = $detail;
            }
            
            // Batch query for invoice totals (fixes N+1)
            $invoiceTotals = $this->outflowModel->getInvoiceTotals($invoiceIds);
            
            // Batch query for total paid amounts (fixes N+1)
            $totalPaid = $this->outflowModel->getTotalPaid($invoiceIds);
            
            // Process each detail transaction
            foreach ($detailData as $noDetailTrans => $data) {
                $tipeTrans = $data['TipeTrans'];
                $curentPay = $data['CurentPay'];
                $totalInv = isset($invoiceTotals[$noDetailTrans]) ? $invoiceTotals[$noDetailTrans] : 0;
                $totalPaidAmount = isset($totalPaid[$noDetailTrans]) ? $totalPaid[$noDetailTrans] : 0;
                
                // If full payment and vendor bill, update invoice status
                if ($totalInv == $totalPaidAmount && $tipeTrans == 'V') {
                    if ($this->outflowModel->updateInvoiceStatusToPaid($noDetailTrans)) {
                        $berhasil++;
                    }
                } else {
                    // Partial payment or not vendor bill - just count as success
                    $berhasil++;
                }
            }
        }
        
        // Commit if all operations successful
        if ($berhasil == $jumlahData) {
            $this->outflowModel->commit();
            $this->redirectWithAlert(
                $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                'Transaksi berhasil di posting'
            );
        } else {
            $this->outflowModel->rollback();
            $this->voucherModel->deleteByTransactionId($idNcbHd);
            $this->redirectWithAlert(
                $this->getRedirectUrl($idNcbHd, $tipeTransHd),
                'Posting gagal, Silahkan ulangi kembali'
            );
        }
    }
    
    /**
     * Get redirect URL
     * 
     * @param string $idNcbHd Outflow ID
     * @param string $tipeTransHd Transaction type
     * @return string Redirect URL
     */
    private function getRedirectUrl($idNcbHd, $tipeTransHd) {
        $a = ('detail_1=2&detail_2=K&detail_3=' . $idNcbHd . '&detail_4=' . $tipeTransHd);
        return '../../../../media?page=d232&' . $a;
    }
}

// Route requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new OutflowController();
    
    if (isset($_POST['Save_AddOutflow'])) {
        $controller->save();
    } elseif (isset($_POST['Save_ResetOutflow'])) {
        $controller->reset();
    } elseif (isset($_POST['Save_SubmitOutflow'])) {
        $controller->submit();
    } elseif (isset($_POST['Save_UnsubmitOutflow'])) {
        $controller->unsubmit();
    } elseif (isset($_POST['Save_SavePost'])) {
        $controller->post();
    } else {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'pesan' => 'Invalid action']);
    }
} else {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'pesan' => 'Method not allowed']);
}

