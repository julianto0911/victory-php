<?php

require_once __DIR__ . '/ApiClient.php';

/**
 * Cash API Wrapper
 * Provides static methods to interact with the Go API cash endpoints
 */
class CashApi {
    /**
     * Get Master Cash list with pagination using Go API
     * Token is retrieved from session variable
     * 
     * @param int $page Page number (default: 1)
     * @param int $size Page size/limit (default: 25)
     * @param string|null $keyword Search keyword (optional)
     * @param string|null $sort Sort column (optional)
     * @param string|null $order Sort order: 'asc' or 'desc' (optional)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetCashList($page = 1, $size = 25, $keyword = null, $sort = null, $order = null) {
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
            
            $response = $client->get('/api/v1/master/finance/cash', $queryParams);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get Cash List Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get Cash List Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create Master Cash using Go API
     * Token is retrieved from session variable
     * 
     * @param string $nmMsKas Cash name (required)
     * @param int $idProject Project ID (required)
     * @param int $kdCoaDetail COA detail code (required)
     * @param string|null $ketMsKas Description (optional)
     * @param string $statusMsKas Status ('y' for active, 'n' for passive, default: 'y')
     * @param string $posisiKas Position ('ho' or 'branch', default: 'branch')
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiCreateCash($nmMsKas, $idProject, $kdCoaDetail, $ketMsKas, 
        $statusMsKas = 'y', $posisiKas = 'branch') {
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
                'nm_ms_kas' => $nmMsKas,
                'id_project' => (int)$idProject,
                'kd_coa_detail' => (int)$kdCoaDetail,
                'status_ms_kas' => $statusMsKas,
                'posisi_kas' => $posisiKas
            ];
            
            // Add optional fields only if provided
            if ($ketMsKas !== null && $ketMsKas !== '') {
                $data['ket_ms_kas'] = $ketMsKas;
            }
            
            $response = $client->post('/api/v1/master/finance/cash', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Create Cash Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Create Cash Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update Master Cash using Go API
     * Token is retrieved from session variable
     * 
     * @param int $idMsKas Cash ID (required)
     * @param string $nmMsKas Cash name (required)
     * @param int $idProject Project ID (required)
     * @param int $kdCoaDetail COA detail code (required)
     * @param string|null $ketMsKas Description (optional)
     * @param string $statusMsKas Status ('y' for active, 'n' for passive) (required)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiUpdateCash($idMsKas, $nmMsKas, $idProject, $kdCoaDetail, 
        $ketMsKas, $statusMsKas) {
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
                'id_ms_kas' => (int)$idMsKas,
                'nm_ms_kas' => $nmMsKas,
                'id_project' => (int)$idProject,
                'kd_coa_detail' => (int)$kdCoaDetail,
                'status_ms_kas' => $statusMsKas
            ];
            
            // Add optional fields only if provided
            if ($ketMsKas !== null && $ketMsKas !== '') {
                $data['ket_ms_kas'] = $ketMsKas;
            }
            
            $response = $client->put('/api/v1/master/finance/cash', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Update Cash Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Update Cash Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete Master Cash using Go API
     * Token is retrieved from session variable
     * 
     * @param int $idMsKas Cash ID to delete
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiDeleteCash($idMsKas) {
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
            
            $response = $client->delete('/api/v1/master/finance/cash/' . urlencode($idMsKas));
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Delete Cash Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Delete Cash Error: ' . $e->getMessage());
            return false;
        }
    }
    
}

