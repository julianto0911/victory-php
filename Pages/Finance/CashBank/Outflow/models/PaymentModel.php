<?php
/**
 * Payment Model
 * 
 * Handles all database operations for payment records (tr_ncb_payment).
 */
require_once(__DIR__ . '/BaseModel.php');
require_once(__DIR__ . '/../config/constants.php');

class PaymentModel extends BaseModel {
    
    /**
     * Get payment by ID
     * 
     * @param int $idPayment Payment ID
     * @return array|null Payment data or null if not found
     */
    public function getById($idPayment) {
        $id = (int)$idPayment;
        $sql = "SELECT * FROM tr_ncb_payment WHERE IdNcbPayment = $id LIMIT 1";
        $result = $this->query($sql);
        return $this->fetchAssoc($result);
    }
    
    /**
     * Get all payments for an outflow
     * 
     * @param string $idNcbHd Outflow header ID
     * @return array Array of payment records
     */
    public function getByOutflowId($idNcbHd) {
        $id = $this->escape($idNcbHd);
        $sql = "SELECT
                    IdNcbPayment,
                    IdNcbHd,
                    TglBayar,
                    TotalBayar,
                    BiayaBank,
                    NoReff,
                    FotoBukti,
                    StatusNcbPayment,
                    InputBy,
                    InputDate,
                    PostBy,
                    PostDate,
                    TypeKurs,
                    NilaiKurs,
                    TypePembulatan,
                    NilaiPembulatan
                FROM
                    tr_ncb_payment
                WHERE
                    IdNcbHd = '$id'
                ORDER BY
                    InputDate DESC";
        
        $result = $this->query($sql);
        return $this->fetchAll($result);
    }
    
    /**
     * Get total paid amount for an outflow
     * 
     * @param string $idNcbHd Outflow header ID
     * @return float Total paid amount
     */
    public function getTotalPaid($idNcbHd) {
        $id = $this->escape($idNcbHd);
        $sql = "SELECT SUM(TotalBayar) AS TotalPembayaran
                FROM tr_ncb_payment
                WHERE IdNcbHd = '$id'";
        
        $result = $this->query($sql);
        $row = $this->fetchAssoc($result);
        return $row ? (float)$row['TotalPembayaran'] : 0;
    }
    
    /**
     * Create new payment record
     * 
     * @param array $data Payment data
     * @return int|false Payment ID on success, false on failure
     */
    public function create($data) {
        $required = ['IdNcbHd', 'TglBayar', 'TotalBayar', 'UserId'];
        $missing = $this->validateRequired($data, $required);
        if (!empty($missing)) {
            error_log("PaymentModel::create - Missing required fields: " . implode(', ', $missing));
            return false;
        }
        
        $idNcbHd = $this->escape($data['IdNcbHd']);
        $tglBayar = $this->escape($data['TglBayar']);
        $totalBayar = $this->escape($data['TotalBayar']);
        $userId = $this->escape($data['UserId']);
        $biayaBank = isset($data['BiayaBank']) ? $this->escape($data['BiayaBank']) : '0';
        $noRef = isset($data['NoReff']) ? $this->escape($data['NoReff']) : '';
        $fotoBukti = isset($data['FotoBukti']) ? $this->escape($data['FotoBukti']) : '';
        $typeKurs = isset($data['TypeKurs']) ? $this->escape($data['TypeKurs']) : '';
        $nilaiKurs = isset($data['NilaiKurs']) ? $this->escape($data['NilaiKurs']) : '0';
        $typePembulatan = isset($data['TypePembulatan']) ? $this->escape($data['TypePembulatan']) : '';
        $nilaiPembulatan = isset($data['NilaiPembulatan']) ? $this->escape($data['NilaiPembulatan']) : '0';
        
        $sql = "INSERT INTO tr_ncb_payment
                    (IdNcbHd, TglBayar, TotalBayar, BiayaBank, NoReff, FotoBukti, 
                     StatusNcbPayment, InputBy, InputDate, TypeKurs, NilaiKurs, 
                     TypePembulatan, NilaiPembulatan)
                VALUES
                    ('$idNcbHd', '$tglBayar', '$totalBayar', '$biayaBank', '$noRef', '$fotoBukti',
                     'a', '$userId', NOW(), '$typeKurs', '$nilaiKurs',
                     '$typePembulatan', '$nilaiPembulatan')";
        
        if ($this->query($sql)) {
            return $this->lastInsertId();
        }
        return false;
    }
    
    /**
     * Update payment status to posted
     * 
     * @param int $idPayment Payment ID
     * @param string $userId User ID
     * @param string $currentStatus Current status (for validation)
     * @return bool True on success
     */
    public function post($idPayment, $userId, $currentStatus = 'a') {
        $id = (int)$idPayment;
        $user = $this->escape($userId);
        $status = $this->escape($currentStatus);
        
        $sql = "UPDATE tr_ncb_payment
                SET StatusNcbPayment = 'b',
                    PostBy = '$user',
                    PostDate = NOW()
                WHERE IdNcbPayment = $id AND StatusNcbPayment = '$status'";
        
        return $this->query($sql) !== false;
    }
    
    /**
     * Delete payment record
     * 
     * @param int $idPayment Payment ID
     * @return bool True on success
     */
    public function delete($idPayment) {
        $id = (int)$idPayment;
        $sql = "DELETE FROM tr_ncb_payment WHERE IdNcbPayment = $id";
        return $this->query($sql) !== false;
    }
    
    /**
     * Update outflow status when payment is added
     * Changes status from 'c' (POSTED) to 'd' (ON_PAYMENT)
     * 
     * @param string $idNcbHd Outflow header ID
     * @return bool True on success
     */
    public function updateOutflowStatusToOnPayment($idNcbHd) {
        $id = $this->escape($idNcbHd);
        $sql = "UPDATE tr_ncb_hd
                SET StatusNcbHd = '" . STATUS_ON_PAYMENT . "'
                WHERE IdNcbHd = '$id' AND StatusNcbHd = '" . STATUS_POSTED . "'";
        
        return $this->query($sql) !== false;
    }
    
    /**
     * Update outflow status based on total payment
     * If full payment, change to 'e' (COMPLETED), otherwise stay 'd' (ON_PAYMENT)
     * 
     * @param string $idNcbHd Outflow header ID
     * @param float $totalVoucher Total voucher amount
     * @return bool True on success
     */
    public function updateOutflowStatusByPayment($idNcbHd, $totalVoucher) {
        $id = $this->escape($idNcbHd);
        $total = (float)$totalVoucher;
        $totalPaid = $this->getTotalPaid($idNcbHd);
        
        $newStatus = ($totalPaid >= $total) ? STATUS_COMPLETED : STATUS_ON_PAYMENT;
        
        $sql = "UPDATE tr_ncb_hd
                SET StatusNcbHd = '$newStatus'
                WHERE IdNcbHd = '$id' AND StatusNcbHd = '" . STATUS_ON_PAYMENT . "'";
        
        return $this->query($sql) !== false;
    }
}

