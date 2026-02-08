<?php

require_once __DIR__ . '/ApiClient.php';

/**
 * Inventory API Wrapper
 * Provides static methods to interact with the Go API inventory endpoints
 */
class InventoryApi {
    /**
     * Get Master Barang (Items) list with pagination using Go API
     * Token is retrieved from session variable
     * 
     * @param int $page Page number (default: 1)
     * @param int $size Page size/limit (default: 25)
     * @param string|null $keyword Search keyword (optional)
     * @param string|null $sort Sort column (optional)
     * @param string|null $order Sort order: 'asc' or 'desc' (optional)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetBarangList($page = 1, $size = 25, $keyword = null, $sort = null, $order = null) {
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
            
            $response = $client->get('/api/v1/master/barang', $queryParams);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get Barang List Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get Barang List Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get Master Merek (Brands) list with pagination using Go API
     * Token is retrieved from session variable
     * 
     * @param int $page Page number (default: 1)
     * @param int $size Page size/limit (default: 25)
     * @param string|null $keyword Search keyword (optional)
     * @param string|null $sort Sort column (optional)
     * @param string|null $order Sort order: 'asc' or 'desc' (optional)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetMerekList($page = 1, $size = 25, $keyword = null, $sort = null, $order = null) {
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
            
            $response = $client->get('/api/v1/master/merek', $queryParams);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get Merek List Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get Merek List Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create Master Merek (Brand) using Go API
     * Token is retrieved from session variable
     * 
     * @param string $name Brand name (required)
     * @param string $description Brand description/notes (required)
     * @param string $status Status ('y' for active, 'n' for passive, default: 'y')
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiCreateMerek($name, $description, $status = 'y') {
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
                'name' => $name,
                'description' => $description,
                'status' => $status
            ];
            
            $response = $client->post('/api/v1/master/merek', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Create Merek Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Create Merek Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create Master Barang (Item) using Go API
     * Token is retrieved from session variable
     * 
     * @param string $nmBarang Item name (required)
     * @param int $idMsMerek Brand ID (required)
     * @param int $idMsItemSat Unit ID (required)
     * @param int $kdMsCoaProjectDt COA Project Detail Code (required)
     * @param string|null $ketBarang Description/notes (optional)
     * @param string $statusBarang Status ('y' for active, 'n' for passive, default: 'y')
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiCreateBarang($nmBarang, $idMsMerek, $idMsItemSat, $kdMsCoaProjectDt, $ketBarang = null, $statusBarang = 'y') {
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
            
            // Get lastInputBy from session
            $lastInputBy = $_SESSION['UserId'] ?? null;
            
            // Prepare request data
            $data = [
                'nm_barang' => $nmBarang,
                'id_ms_merek' => (int)$idMsMerek,
                'id_ms_item_sat' => (int)$idMsItemSat,
                'kd_ms_coa_project_dt' => (int)$kdMsCoaProjectDt,
                'status_barang' => $statusBarang,
                'last_update_by' => $lastInputBy
            ];
            
            // Add ket_barang only if provided
            if ($ketBarang !== null && $ketBarang !== '') {
                $data['ket_barang'] = $ketBarang;
            }
            
            $response = $client->post('/api/v1/master/barang', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Create Barang Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Create Barang Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update Master Barang (Item) using Go API
     * Token is retrieved from session variable
     * 
     * @param string $idBarang Item ID (required)
     * @param string $nmBarang Item name (required)
     * @param int $idMsItemSat Unit ID (required)
     * @param int $kdMsCoaProjectDt COA Project Detail Code (required)
     * @param string|null $ketBarang Description/notes (optional)
     * @param string $statusBarang Status ('y' for active, 'n' for passive) (required)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiUpdateBarang($idBarang, $nmBarang, $idMsItemSat, $kdMsCoaProjectDt, $ketBarang = null, $statusBarang = 'y') {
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
            
            // Get lastInputBy from session
            $lastInputBy = $_SESSION['UserId'] ?? null;
            
            // Prepare request data
            $data = [
                'id_barang' => $idBarang,
                'nm_barang' => $nmBarang,
                'id_ms_item_sat' => (int)$idMsItemSat,
                'kd_ms_coa_project_dt' => (int)$kdMsCoaProjectDt,
                'status_barang' => $statusBarang,
                'last_update_by' => $lastInputBy
            ];
            
            // Add ket_barang only if provided
            if ($ketBarang !== null && $ketBarang !== '') {
                $data['ket_barang'] = $ketBarang;
            }
            
            $response = $client->put('/api/v1/master/barang', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Update Barang Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Update Barang Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update Master Merek (Brand) using Go API
     * Token is retrieved from session variable
     * 
     * @param int $id Brand ID (required)
     * @param string $name Brand name (required)
     * @param string $description Brand description/notes (required)
     * @param string $status Status ('y' for active, 'n' for passive) (required)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiUpdateMerek($id, $name, $description, $status) {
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
                'id' => (int)$id,
                'name' => $name,
                'description' => $description,
                'status' => $status
            ];
            
            $response = $client->put('/api/v1/master/merek', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Update Merek Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Update Merek Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete Master Merek (Brand) using Go API
     * Token is retrieved from session variable
     * 
     * @param int $id Brand ID to delete
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiDeleteMerek($id) {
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
            
            $response = $client->delete('/api/v1/master/merek/' . urlencode($id));
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Delete Merek Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Delete Merek Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete Master Barang (Item) using Go API
     * Token is retrieved from session variable
     * 
     * @param string $idBarang Item ID to delete
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiDeleteBarang($idBarang) {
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
            
            $response = $client->delete('/api/v1/master/barang/' . urlencode($idBarang));
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Delete Barang Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Delete Barang Error: ' . $e->getMessage());
            return false;
        }
    }
    
}

