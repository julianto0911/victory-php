<?php
/**
 * Outflow Model
 * 
 * Handles all database operations for outflow transactions (tr_ncb_hd and tr_ncb_dt).
 */
require_once(__DIR__ . '/BaseModel.php');
require_once(__DIR__ . '/../config/constants.php');

class OutflowModel extends BaseModel {
    
    /**
     * Get outflow header by ID
     * 
     * @param string $idNcbHd Outflow ID
     * @return array|null Outflow data or null if not found
     */
    public function getById($idNcbHd) {
        $id = $this->escape($idNcbHd);
        $sql = "SELECT
                    IdNcbHd,
                    TglNcbHd,
                    TotalNcbHd,
                    KetNcbHd,
                    CashBank,
                    IdCashBankDetail,
                    StatusNcbHd,
                    IdMsVoucher,
                    TipeTransHd,
                    IdSupplier,
                    InputBy,
                    InputDate,
                    InternalMemo,
                    KeluarMasuk,
                    PostBy,
                    PostDate
                FROM
                    tr_ncb_hd
                WHERE
                    IdNcbHd = '$id'
                LIMIT 1";
        
        $result = $this->query($sql);
        return $this->fetchAssoc($result);
    }
    
    /**
     * Get outflow status by ID
     * 
     * @param string $idNcbHd Outflow ID
     * @return string|null Status or null if not found
     */
    public function getStatus($idNcbHd) {
        $id = $this->escape($idNcbHd);
        $sql = "SELECT StatusNcbHd FROM tr_ncb_hd WHERE IdNcbHd = '$id' LIMIT 1";
        $result = $this->query($sql);
        $row = $this->fetchAssoc($result);
        return $row ? $row['StatusNcbHd'] : null;
    }
    
    /**
     * Get list of outflows with filters
     * 
     * @param array $filters Filter options (date_from, date_to, status, etc.)
     * @return array Array of outflow records
     */
    public function getList($filters = []) {
        $dateFrom = isset($filters['date_from']) ? $this->escape($filters['date_from']) : date('Y-m-d', strtotime('-1 month'));
        $dateTo = isset($filters['date_to']) ? $this->escape($filters['date_to']) : date('Y-m-d');
        $status = isset($filters['status']) ? $this->escape($filters['status']) : '';
        $direction = isset($filters['direction']) ? $this->escape($filters['direction']) : DIRECTION_OUT;
        
        $sql = "SELECT
                    tr_ncb_hd.IdNcbHd,
                    tr_ncb_hd.TglNcbHd,
                    tr_ncb_hd.TotalNcbHd,
                    tr_ncb_hd.KetNcbHd,
                    tr_ncb_hd.CashBank,
                    tr_ncb_hd.IdCashBankDetail,
                    tr_ncb_hd.StatusNcbHd,
                    tr_ncb_hd.IdMsVoucher,
                    tr_ncb_hd.TipeTransHd,
                    tr_ncb_hd.IdSupplier,
                    tr_ncb_hd.InputBy,
                    tr_ncb_hd.InternalMemo
                FROM
                    tr_ncb_hd
                WHERE
                    tr_ncb_hd.KeluarMasuk = '$direction' AND
                    tr_ncb_hd.TglNcbHd >= '$dateFrom'";
        
        if ($status !== '') {
            $sql .= " AND tr_ncb_hd.StatusNcbHd = '$status'";
        }
        
        $sql .= " ORDER BY tr_ncb_hd.TglNcbHd DESC, tr_ncb_hd.IdNcbHd DESC";
        
        $result = $this->query($sql);
        return $this->fetchAll($result);
    }
    
    /**
     * Create new outflow header
     * 
     * @param array $data Outflow data
     * @return bool True on success
     */
    public function create($data) {
        $required = ['IdNcbHd', 'TipeTransHd', 'UserId'];
        $missing = $this->validateRequired($data, $required);
        if (!empty($missing)) {
            error_log("OutflowModel::create - Missing required fields: " . implode(', ', $missing));
            return false;
        }
        
        $idNcbHd = $this->escape($data['IdNcbHd']);
        $tipeTransHd = $this->escape($data['TipeTransHd']);
        $userId = $this->escape($data['UserId']);
        $tglNcbHd = isset($data['TglNcbHd']) ? $this->escape($data['TglNcbHd']) : date('Y-m-d');
        
        $sql = "INSERT INTO tr_ncb_hd
                    (IdNcbHd, TipeTransHd, TglNcbHd, StatusNcbHd, KeluarMasuk, InputBy, InputDate)
                VALUES
                    ('$idNcbHd', '$tipeTransHd', '$tglNcbHd', '" . STATUS_OPEN . "', '" . DIRECTION_OUT . "', '$userId', NOW())";
        
        return $this->query($sql) !== false;
    }
    
    /**
     * Update outflow header
     * 
     * @param string $idNcbHd Outflow ID
     * @param array $data Data to update
     * @param string $currentStatus Current status (for validation)
     * @return bool True on success
     */
    public function update($idNcbHd, $data, $currentStatus = null) {
        $id = $this->escape($idNcbHd);
        
        // Build update fields
        $updates = [];
        
        if (isset($data['TotalNcbHd'])) {
            $updates[] = "TotalNcbHd = '" . $this->escape($data['TotalNcbHd']) . "'";
        }
        if (isset($data['CashBank'])) {
            $updates[] = "CashBank = '" . $this->escape($data['CashBank']) . "'";
        }
        if (isset($data['IdCashBankDetail'])) {
            $updates[] = "IdCashBankDetail = '" . $this->escape($data['IdCashBankDetail']) . "'";
        }
        if (isset($data['IdSupplier'])) {
            $updates[] = "IdSupplier = '" . $this->escape($data['IdSupplier']) . "'";
        }
        if (isset($data['TglNcbHd'])) {
            $updates[] = "TglNcbHd = '" . $this->escape($data['TglNcbHd']) . "'";
        }
        if (isset($data['InternalMemo'])) {
            $updates[] = "InternalMemo = '" . $this->escape($data['InternalMemo']) . "'";
        }
        if (isset($data['StatusNcbHd'])) {
            $updates[] = "StatusNcbHd = '" . $this->escape($data['StatusNcbHd']) . "'";
        }
        if (isset($data['InputBy'])) {
            $updates[] = "InputBy = '" . $this->escape($data['InputBy']) . "'";
            $updates[] = "InputDate = NOW()";
        }
        if (isset($data['PostBy'])) {
            $updates[] = "PostBy = '" . $this->escape($data['PostBy']) . "'";
            $updates[] = "PostDate = NOW()";
        }
        if (isset($data['IdMsVoucher'])) {
            $updates[] = "IdMsVoucher = '" . $this->escape($data['IdMsVoucher']) . "'";
        }
        
        if (empty($updates)) {
            return false;
        }
        
        $sql = "UPDATE tr_ncb_hd SET " . implode(', ', $updates) . " WHERE IdNcbHd = '$id'";
        
        // Add status condition if provided
        if ($currentStatus !== null) {
            $status = $this->escape($currentStatus);
            $sql .= " AND StatusNcbHd = '$status'";
        }
        
        return $this->query($sql) !== false;
    }
    
    /**
     * Update outflow status
     * 
     * @param string $idNcbHd Outflow ID
     * @param string $newStatus New status
     * @param string $currentStatus Current status (for validation)
     * @return bool True on success
     */
    public function updateStatus($idNcbHd, $newStatus, $currentStatus = null) {
        return $this->update($idNcbHd, ['StatusNcbHd' => $newStatus], $currentStatus);
    }
    
    /**
     * Get outflow details by header ID
     * 
     * @param string $idNcbHd Outflow header ID
     * @return array Array of detail records
     */
    public function getDetails($idNcbHd) {
        $id = $this->escape($idNcbHd);
        $sql = "SELECT
                    IdNcbDt,
                    IdNcbHd,
                    TipeTrans,
                    NoDetailTrans,
                    KdCoaDetail,
                    e_amount,
                    e_InvDate,
                    e_IdProject,
                    LastUpdateBy,
                    LastUpdateDate
                FROM
                    tr_ncb_dt
                WHERE
                    IdNcbHd = '$id'
                ORDER BY
                    IdNcbDt";
        
        $result = $this->query($sql);
        return $this->fetchAll($result);
    }
    
    /**
     * Check if detail exists
     * 
     * @param string $idNcbHd Header ID
     * @param string $noDetailTrans Detail transaction number
     * @return bool True if exists
     */
    public function detailExists($idNcbHd, $noDetailTrans) {
        $id = $this->escape($idNcbHd);
        $no = $this->escape($noDetailTrans);
        $sql = "SELECT IdNcbDt FROM tr_ncb_dt WHERE IdNcbHd = '$id' AND NoDetailTrans = '$no' LIMIT 1";
        $result = $this->query($sql);
        return $this->numRows($result) > 0;
    }
    
    /**
     * Create or update outflow detail
     * 
     * @param array $data Detail data
     * @return bool True on success
     */
    public function saveDetail($data) {
        $required = ['IdNcbHd', 'NoDetailTrans', 'UserId'];
        $missing = $this->validateRequired($data, $required);
        if (!empty($missing)) {
            error_log("OutflowModel::saveDetail - Missing required fields: " . implode(', ', $missing));
            return false;
        }
        
        $idNcbHd = $this->escape($data['IdNcbHd']);
        $noDetailTrans = $this->escape($data['NoDetailTrans']);
        $userId = $this->escape($data['UserId']);
        
        // Check if exists
        if ($this->detailExists($idNcbHd, $noDetailTrans)) {
            // Update
            $updates = [];
            if (isset($data['e_amount'])) {
                $amount = $this->escape($data['e_amount']);
                if ($amount == 0 || $amount == '') {
                    // Delete if amount is 0
                    return $this->deleteDetail($idNcbHd, $noDetailTrans);
                }
                $updates[] = "e_amount = '$amount'";
            }
            if (isset($data['TipeTrans'])) {
                $updates[] = "TipeTrans = '" . $this->escape($data['TipeTrans']) . "'";
            }
            if (isset($data['KdCoaDetail'])) {
                $updates[] = "KdCoaDetail = '" . $this->escape($data['KdCoaDetail']) . "'";
            }
            if (isset($data['e_InvDate'])) {
                $updates[] = "e_InvDate = '" . $this->escape($data['e_InvDate']) . "'";
            }
            if (isset($data['e_IdProject'])) {
                $updates[] = "e_IdProject = '" . $this->escape($data['e_IdProject']) . "'";
            }
            $updates[] = "LastUpdateBy = '$userId'";
            $updates[] = "LastUpdateDate = NOW()";
            
            $sql = "UPDATE tr_ncb_dt SET " . implode(', ', $updates) . 
                   " WHERE IdNcbHd = '$idNcbHd' AND NoDetailTrans = '$noDetailTrans'";
        } else {
            // Insert
            $tipeTrans = isset($data['TipeTrans']) ? $this->escape($data['TipeTrans']) : '';
            $kdCoa = isset($data['KdCoaDetail']) ? $this->escape($data['KdCoaDetail']) : '';
            $amount = isset($data['e_amount']) ? $this->escape($data['e_amount']) : '0';
            $invDate = isset($data['e_InvDate']) ? $this->escape($data['e_InvDate']) : '';
            $idProject = isset($data['e_IdProject']) ? $this->escape($data['e_IdProject']) : '';
            
            if ($amount == 0 || $amount == '') {
                return true; // Skip if amount is 0
            }
            
            $sql = "INSERT INTO tr_ncb_dt
                        (IdNcbHd, TipeTrans, NoDetailTrans, KdCoaDetail, LastUpdateBy, LastUpdateDate, e_InvDate, e_amount, e_IdProject)
                    VALUES
                        ('$idNcbHd', '$tipeTrans', '$noDetailTrans', '$kdCoa', '$userId', NOW(), '$invDate', '$amount', '$idProject')";
        }
        
        return $this->query($sql) !== false;
    }
    
    /**
     * Delete outflow detail
     * 
     * @param string $idNcbHd Header ID
     * @param string $noDetailTrans Detail transaction number
     * @return bool True on success
     */
    public function deleteDetail($idNcbHd, $noDetailTrans) {
        $id = $this->escape($idNcbHd);
        $no = $this->escape($noDetailTrans);
        $sql = "DELETE FROM tr_ncb_dt WHERE IdNcbHd = '$id' AND NoDetailTrans = '$no'";
        return $this->query($sql) !== false;
    }
    
    /**
     * Delete all details for an outflow
     * 
     * @param string $idNcbHd Header ID
     * @return bool True on success
     */
    public function deleteAllDetails($idNcbHd) {
        $id = $this->escape($idNcbHd);
        $sql = "DELETE FROM tr_ncb_dt WHERE IdNcbHd = '$id'";
        return $this->query($sql) !== false;
    }
    
    /**
     * Get invoice totals for batch processing (fixes N+1 query problem)
     * 
     * @param array $invoiceIds Array of invoice IDs
     * @return array Associative array [invoiceId => total]
     */
    public function getInvoiceTotals($invoiceIds) {
        if (empty($invoiceIds)) {
            return [];
        }
        
        $escapedIds = array_map(function($id) {
            return "'" . $this->escape($id) . "'";
        }, $invoiceIds);
        $idsList = implode(',', $escapedIds);
        
        $sql = "SELECT IdFinInvTag, TotalInv FROM tr_finance_invtagihan WHERE IdFinInvTag IN ($idsList)";
        $result = $this->query($sql);
        
        $totals = [];
        while ($row = $this->fetchAssoc($result)) {
            $totals[$row['IdFinInvTag']] = round($row['TotalInv'], 3);
        }
        
        return $totals;
    }
    
    /**
     * Get total paid amounts for invoices (fixes N+1 query problem)
     * 
     * @param array $invoiceIds Array of invoice IDs
     * @return array Associative array [invoiceId => totalPaid]
     */
    public function getTotalPaid($invoiceIds) {
        if (empty($invoiceIds)) {
            return [];
        }
        
        $escapedIds = array_map(function($id) {
            return "'" . $this->escape($id) . "'";
        }, $invoiceIds);
        $idsList = implode(',', $escapedIds);
        
        $sql = "SELECT
                    tr_ncb_dt.NoDetailTrans,
                    SUM(tr_ncb_dt.e_amount) AS TotalPaid
                FROM
                    tr_ncb_dt,
                    tr_ncb_hd
                WHERE
                    tr_ncb_dt.NoDetailTrans IN ($idsList) AND
                    tr_ncb_dt.IdNcbHd = tr_ncb_hd.IdNcbHd AND
                    tr_ncb_hd.StatusNcbHd IN ('" . STATUS_POSTED . "','" . STATUS_ON_PAYMENT . "','" . STATUS_COMPLETED . "')
                GROUP BY
                    tr_ncb_dt.NoDetailTrans";
        
        $result = $this->query($sql);
        
        $totals = [];
        while ($row = $this->fetchAssoc($result)) {
            $totals[$row['NoDetailTrans']] = $row['TotalPaid'];
        }
        
        return $totals;
    }
    
    /**
     * Update invoice status to paid (for vendor bills)
     * 
     * @param string $invoiceId Invoice ID
     * @return bool True on success
     */
    public function updateInvoiceStatusToPaid($invoiceId) {
        $id = $this->escape($invoiceId);
        $sql = "UPDATE tr_finance_invtagihan
                SET StatusFinInvTag = 'c'
                WHERE IdFinInvTag = '$id' AND StatusFinInvTag = 'b'";
        return $this->query($sql) !== false;
    }
    
    /**
     * Get outflow details for posting (with amounts)
     * 
     * @param string $idNcbHd Outflow header ID
     * @return array Array of detail records with amounts
     */
    public function getDetailsForPosting($idNcbHd) {
        $id = $this->escape($idNcbHd);
        $sql = "SELECT
                    NoDetailTrans,
                    TipeTrans,
                    e_amount AS CurentPay
                FROM
                    tr_ncb_dt
                WHERE
                    IdNcbHd = '$id' AND
                    e_amount != 0";
        
        $result = $this->query($sql);
        return $this->fetchAll($result);
    }
}

