<?php

require_once __DIR__ . '/ApiClient.php';

/**
 * Bank API Wrapper
 * Provides static methods to interact with the Go API bank endpoints
 */
class BankApi {
    /**
     * Get Master Bank list with pagination using Go API
     * Token is retrieved from session variable
     * 
     * @param int $page Page number (default: 1)
     * @param int $size Page size/limit (default: 25)
     * @param string|null $keyword Search keyword (optional)
     * @param string|null $sort Sort column (optional)
     * @param string|null $order Sort order: 'asc' or 'desc' (optional)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetBankList($page = 1, $size = 25, $keyword = null, $sort = null, $order = null) {
        try {
            $client = new ApiClient();
            
            // Get token from session
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            // Set token for Authorization header
            if ($token !== null) {
                $client->setToken($token);
            }
            
            // Build query parameters
            $queryParams = [
                'page' => (int)$page,
                'size' => (int)$size
            ];
            
            // Add optional parameters
            if ($keyword !== null && $keyword !== '') {
                $queryParams['keyword'] = $keyword;
            }
            
            if ($sort !== null && $sort !== '') {
                $queryParams['sort'] = $sort;
            }
            
            if ($order !== null && $order !== '') {
                $queryParams['order'] = $order;
            }
            
            $response = $client->get('/api/v1/master/finance/bank', $queryParams);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get Bank List Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get Bank List Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create Master Bank using Go API
     * Token is retrieved from session variable
     * 
     * @param string $nmMsBank Bank name (required)
     * @param string $noRekening Account number (required)
     * @param string $nmRekening Account name (required)
     * @param string|null $cabangRekening Branch name (optional)
     * @param string|null $swift Swift code (optional)
     * @param int $kdCoaDetail COA detail code (required)
     * @param string|null $ketMsBank Description (optional)
     * @param int|null $idSysBankRekon Reconciliation ID (required)
     * @param string $statusMsBank Status ('y' for active, 'n' for passive, default: 'y')
     * @param string $posisiBank Position ('ho' or 'branch', default: 'ho')
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiCreateBank($nmMsBank, $noRekening, $nmRekening, $cabangRekening, 
        $swift, $kdCoaDetail, $ketMsBank, $idSysBankRekon, $statusMsBank = 'y', $posisiBank = 'ho') {
        try {
            $client = new ApiClient();
            
            // Get token from session
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            // Set token for Authorization header
            if ($token !== null) {
                $client->setToken($token);
            }
            
            // Prepare request data
            $data = [
                'nm_ms_bank' => $nmMsBank,
                'no_rekening' => $noRekening,
                'nm_rekening' => $nmRekening,
                'kd_coa_detail' => (int)$kdCoaDetail,
                'id_sys_bank_rekon' => $idSysBankRekon !== null && $idSysBankRekon !== '' ? (int)$idSysBankRekon : null,
                'status_ms_bank' => $statusMsBank,
                'posisi_bank' => $posisiBank
            ];
            
            // Add optional fields only if provided
            if ($cabangRekening !== null && $cabangRekening !== '') {
                $data['cabang_rekening'] = $cabangRekening;
            }
            
            if ($swift !== null && $swift !== '') {
                $data['swift'] = $swift;
            }
            
            if ($ketMsBank !== null && $ketMsBank !== '') {
                $data['ket_ms_bank'] = $ketMsBank;
            }
            
            $response = $client->post('/api/v1/master/finance/bank', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Create Bank Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Create Bank Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update Master Bank using Go API
     * Token is retrieved from session variable
     * 
     * @param int $idMsBank Bank ID (required)
     * @param string $nmMsBank Bank name (required)
     * @param string $noRekening Account number (required)
     * @param string $nmRekening Account name (required)
     * @param string|null $cabangRekening Branch name (optional)
     * @param string|null $swift Swift code (optional)
     * @param int $kdCoaDetail COA detail code (required)
     * @param string|null $ketMsBank Description (optional)
     * @param int|null $idSysBankRekon Reconciliation ID (required)
     * @param string $statusMsBank Status ('y' for active, 'n' for passive) (required)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiUpdateBank($idMsBank, $nmMsBank, $noRekening, $nmRekening, 
        $cabangRekening, $swift, $kdCoaDetail, $ketMsBank, $idSysBankRekon, $statusMsBank) {
        try {
            $client = new ApiClient();
            
            // Get token from session
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            // Set token for Authorization header
            if ($token !== null) {
                $client->setToken($token);
            }
            
            // Prepare request data
            $data = [
                'id_ms_bank' => (int)$idMsBank,
                'nm_ms_bank' => $nmMsBank,
                'no_rekening' => $noRekening,
                'nm_rekening' => $nmRekening,
                'kd_coa_detail' => (int)$kdCoaDetail,
                'id_sys_bank_rekon' => $idSysBankRekon !== null && $idSysBankRekon !== '' ? (int)$idSysBankRekon : null,
                'status_ms_bank' => $statusMsBank
            ];
            
            // Add optional fields only if provided
            if ($cabangRekening !== null && $cabangRekening !== '') {
                $data['cabang_rekening'] = $cabangRekening;
            }
            
            if ($swift !== null && $swift !== '') {
                $data['swift'] = $swift;
            }
            
            if ($ketMsBank !== null && $ketMsBank !== '') {
                $data['ket_ms_bank'] = $ketMsBank;
            }
            
            $response = $client->put('/api/v1/master/finance/bank', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Update Bank Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Update Bank Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete Master Bank using Go API
     * Token is retrieved from session variable
     * 
     * @param int $idMsBank Bank ID to delete
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiDeleteBank($idMsBank) {
        try {
            $client = new ApiClient();
            
            // Get token from session
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            // Set token for Authorization header
            if ($token !== null) {
                $client->setToken($token);
            }
            
            $response = $client->delete('/api/v1/master/finance/bank/' . urlencode($idMsBank));
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Delete Bank Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Delete Bank Error: ' . $e->getMessage());
            return false;
        }
    }
    
}

