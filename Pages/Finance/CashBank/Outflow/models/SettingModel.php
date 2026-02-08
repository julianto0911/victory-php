<?php
/**
 * Setting Model
 * 
 * Handles database operations for outflow settings (changing bank, reopening, etc.).
 */
require_once(__DIR__ . '/BaseModel.php');
require_once(__DIR__ . '/../config/constants.php');

class SettingModel extends BaseModel {
    
    /**
     * Change cash/bank for an outflow
     * 
     * @param string $idNcbHd Outflow header ID
     * @param string $cashBank Cash or bank type
     * @param string $idCashBankDetail Cash/bank detail ID
     * @param string $currentStatus Current status (for validation)
     * @return bool True on success
     */
    public function changeBank($idNcbHd, $cashBank, $idCashBankDetail, $currentStatus = STATUS_POSTED) {
        $id = $this->escape($idNcbHd);
        $bank = $this->escape($cashBank);
        $detail = $this->escape($idCashBankDetail);
        $status = $this->escape($currentStatus);
        
        $sql = "UPDATE tr_ncb_hd
                SET CashBank = '$bank',
                    IdCashBankDetail = '$detail'
                WHERE IdNcbHd = '$id' AND StatusNcbHd = '$status'";
        
        return $this->query($sql) !== false;
    }
    
    /**
     * Reopen outflow (change status from POSTED back to SUBMITTED)
     * 
     * @param string $idNcbHd Outflow header ID
     * @return bool True on success
     */
    public function reopen($idNcbHd) {
        $id = $this->escape($idNcbHd);
        
        // Change status from POSTED to SUBMITTED
        $sql = "UPDATE tr_ncb_hd
                SET StatusNcbHd = '" . STATUS_SUBMITTED . "'
                WHERE IdNcbHd = '$id' AND StatusNcbHd = '" . STATUS_POSTED . "'";
        
        return $this->query($sql) !== false;
    }
    
    /**
     * Delete all payments for an outflow (used when reopening)
     * 
     * @param string $idNcbHd Outflow header ID
     * @return bool True on success
     */
    public function deleteAllPayments($idNcbHd) {
        $id = $this->escape($idNcbHd);
        $sql = "DELETE FROM tr_ncb_payment WHERE IdNcbHd = '$id'";
        return $this->query($sql) !== false;
    }
    
    /**
     * Void complete outflow (change status to completed and void)
     * 
     * @param string $idNcbHd Outflow header ID
     * @return bool True on success
     */
    public function voidComplete($idNcbHd) {
        $id = $this->escape($idNcbHd);
        
        // This operation may vary based on business logic
        // For now, just updating status - can be enhanced later
        $sql = "UPDATE tr_ncb_hd
                SET StatusNcbHd = '" . STATUS_COMPLETED . "'
                WHERE IdNcbHd = '$id'";
        
        return $this->query($sql) !== false;
    }
    
    /**
     * Get COA code for cash/bank
     * 
     * @param string $cashBank Cash or bank type
     * @param string $idCashBankDetail Cash/bank detail ID
     * @return string|null COA code or null if not found
     */
    public function getCoaCode($cashBank, $idCashBankDetail) {
        $bank = $this->escape($cashBank);
        $detail = $this->escape($idCashBankDetail);
        
        if ($bank == 'cash') {
            $sql = "SELECT KdCoaDetail AS KdCoaSumberDana
                    FROM ms_kas
                    WHERE IdMsKas = '$detail'";
        } else if ($bank == 'bank') {
            $sql = "SELECT KdCoaDetail AS KdCoaSumberDana
                    FROM ms_bank
                    WHERE IdMsBank = '$detail'";
        } else {
            return null;
        }
        
        $result = $this->query($sql);
        $row = $this->fetchAssoc($result);
        return $row ? $row['KdCoaSumberDana'] : null;
    }
}

