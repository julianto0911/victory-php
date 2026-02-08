<?php
/**
 * Voucher Model
 * 
 * Handles voucher generation and management for outflow transactions.
 */
require_once(__DIR__ . '/BaseModel.php');

class VoucherModel extends BaseModel {
    
    /**
     * Generate new voucher number
     * 
     * Format: VUK/VCR/YY/MM/XXXX
     * Example: VUK/VCR/25/01/0001
     * 
     * @param string $prefix Voucher prefix (default: 'VCR')
     * @return string Generated voucher number
     */
    public function generateVoucherNumber($prefix = 'VCR') {
        $prefix = $this->escape($prefix);
        $tgl = date('y/m');
        
        // Get max voucher number for current month
        $sql = "SELECT MAX(IdMsVoucher) as maxid 
                FROM sys_voucher 
                WHERE IdMsVoucher LIKE 'VUK/$prefix/$tgl/%'";
        
        $result = $this->query($sql);
        $row = $this->fetchAssoc($result);
        $maxid = $row['maxid'] ?? '';
        
        // Extract sequence number (last 4 digits)
        $no_urut = substr($maxid, -4);
        if ($no_urut == "" || !is_numeric($no_urut)) {
            $new_urut = 1;
        } else {
            $new_urut = (int)$no_urut + 1;
        }
        
        // Format: VUK/VCR/YY/MM/XXXX
        $voucherNumber = "VUK/$prefix/" . $tgl . "/" . sprintf("%04s", $new_urut);
        
        return $voucherNumber;
    }
    
    /**
     * Create voucher record
     * 
     * @param string $voucherNumber Voucher number
     * @param string $userId User ID who issued the voucher
     * @param string $idTransaksi Transaction ID
     * @param string $statusVoucher Voucher status (default: 'U')
     * @return bool True on success
     */
    public function create($voucherNumber, $userId, $idTransaksi, $statusVoucher = 'U') {
        $voucher = $this->escape($voucherNumber);
        $user = $this->escape($userId);
        $trans = $this->escape($idTransaksi);
        $status = $this->escape($statusVoucher);
        
        $sql = "INSERT INTO sys_voucher
                    (IdMsVoucher, IssuedBy, IssuedDate, StatusVoucher, IdTransaksi)
                VALUES
                    ('$voucher', '$user', NOW(), '$status', '$trans')";
        
        return $this->query($sql) !== false;
    }
    
    /**
     * Get voucher by transaction ID
     * 
     * @param string $idTransaksi Transaction ID
     * @return array|null Voucher data or null if not found
     */
    public function getByTransactionId($idTransaksi) {
        $trans = $this->escape($idTransaksi);
        $sql = "SELECT * FROM sys_voucher WHERE IdTransaksi = '$trans' LIMIT 1";
        $result = $this->query($sql);
        return $this->fetchAssoc($result);
    }
    
    /**
     * Delete voucher by transaction ID
     * 
     * @param string $idTransaksi Transaction ID
     * @return bool True on success
     */
    public function deleteByTransactionId($idTransaksi) {
        $trans = $this->escape($idTransaksi);
        $sql = "DELETE FROM sys_voucher WHERE IdTransaksi = '$trans'";
        return $this->query($sql) !== false;
    }
}

