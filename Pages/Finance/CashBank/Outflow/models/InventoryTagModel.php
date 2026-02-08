<?php
/**
 * Inventory Tag Model
 * 
 * Handles database operations for inventory tags (expense details) in outflow transactions.
 */
require_once(__DIR__ . '/BaseModel.php');
require_once(__DIR__ . '/../config/constants.php');

class InventoryTagModel extends BaseModel {
    
    /**
     * Check if detail exists
     * 
     * @param string $idNcbHd Header ID
     * @param string $idFinInvTag Inventory tag ID
     * @param string $tipeTrans Transaction type
     * @param string $kdCoaDetail COA code
     * @return bool True if exists
     */
    public function detailExists($idNcbHd, $idFinInvTag, $tipeTrans, $kdCoaDetail) {
        $id = $this->escape($idNcbHd);
        $tag = $this->escape($idFinInvTag);
        $tipe = $this->escape($tipeTrans);
        $coa = $this->escape($kdCoaDetail);
        
        $sql = "SELECT IdNcbDt 
                FROM tr_ncb_dt
                WHERE IdNcbHd = '$id' AND
                      NoDetailTrans = '$tag' AND
                      TipeTrans = '$tipe' AND
                      KdCoaDetail = '$coa'";
        
        $result = $this->query($sql);
        return $this->numRows($result) > 0;
    }
    
    /**
     * Create inventory tag detail
     * 
     * @param array $data Detail data
     * @return bool True on success
     */
    public function create($data) {
        $required = ['IdNcbHd', 'IdFinInvTag', 'TipeTransaksi', 'KdCoaDetail', 'Amount', 'UserId'];
        $missing = $this->validateRequired($data, $required);
        if (!empty($missing)) {
            error_log("InventoryTagModel::create - Missing required fields: " . implode(', ', $missing));
            return false;
        }
        
        $idNcbHd = $this->escape($data['IdNcbHd']);
        $idFinInvTag = strtoupper($this->escape($data['IdFinInvTag']));
        $tipeTrans = $this->escape($data['TipeTransaksi']);
        $kdCoaDetail = $this->escape($data['KdCoaDetail']);
        $amount = $this->escape($data['Amount']);
        $userId = $this->escape($data['UserId']);
        
        $ketNcbDt = isset($data['KetNcbDt']) ? ucfirst(strtolower($this->escape($data['KetNcbDt']))) : '';
        $invDate = isset($data['InvDate']) ? $this->escape($data['InvDate']) : date('Y-m-d');
        $idProject = isset($data['e_IdProject']) ? $this->escape($data['e_IdProject']) : '';
        
        // Check if already exists
        if ($this->detailExists($idNcbHd, $idFinInvTag, $tipeTrans, $kdCoaDetail)) {
            return false; // Duplicate
        }
        
        $sql = "INSERT INTO tr_ncb_dt
                    (IdNcbHd, TipeTrans, NoDetailTrans, KdCoaDetail, LastUpdateBy, LastUpdateDate, 
                     e_KetNcbDt, e_InvDate, e_amount, e_IdProject)
                VALUES
                    ('$idNcbHd', '$tipeTrans', '$idFinInvTag', '$kdCoaDetail', '$userId', NOW(),
                     '$ketNcbDt', '$invDate', '$amount', '$idProject')";
        
        return $this->query($sql) !== false;
    }
    
    /**
     * Delete inventory tag detail
     * 
     * @param string $idNcbHd Header ID
     * @param string $idFinInvTag Inventory tag ID
     * @return bool True on success
     */
    public function delete($idNcbHd, $idFinInvTag) {
        $id = $this->escape($idNcbHd);
        $tag = $this->escape($idFinInvTag);
        
        $sql = "DELETE FROM tr_ncb_dt
                WHERE IdNcbHd = '$id' AND NoDetailTrans = '$tag'";
        
        return $this->query($sql) !== false;
    }
    
    /**
     * Update supplier in outflow header (for expense type)
     * 
     * @param string $idNcbHd Header ID
     * @param string $idSupplier Supplier ID
     * @return bool True on success
     */
    public function updateSupplier($idNcbHd, $idSupplier) {
        $id = $this->escape($idNcbHd);
        $supplier = $this->escape($idSupplier);
        
        $sql = "UPDATE tr_ncb_hd
                SET IdSupplier = '$supplier'
                WHERE IdNcbHd = '$id' AND
                      StatusNcbHd IN ('" . STATUS_OPEN . "','" . STATUS_LOCKED . "') AND
                      TipeTransHd = 'E'";
        
        return $this->query($sql) !== false;
    }
    
    /**
     * Get supplier from outflow header
     * 
     * @param string $idNcbHd Header ID
     * @return string|null Supplier ID or null
     */
    public function getSupplier($idNcbHd) {
        $id = $this->escape($idNcbHd);
        $sql = "SELECT IdSupplier FROM tr_ncb_hd WHERE IdNcbHd = '$id' LIMIT 1";
        $result = $this->query($sql);
        $row = $this->fetchAssoc($result);
        return $row ? $row['IdSupplier'] : null;
    }
    
    /**
     * Validate supplier matches (for expense type)
     * 
     * @param string $idNcbHd Header ID
     * @param string $idSupplier Supplier ID to check
     * @return bool True if matches or header has no supplier
     */
    public function validateSupplier($idNcbHd, $idSupplier) {
        $currentSupplier = $this->getSupplier($idNcbHd);
        return empty($currentSupplier) || $currentSupplier == $idSupplier;
    }
}

