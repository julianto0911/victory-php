<?php

require_once __DIR__ . '/ApiClient.php';

/**
 * Customer API Wrapper
 * Provides static methods to interact with the Go API customer endpoints
 */
class CustomerApi {
    /**
     * Get Master Customer list with pagination using Go API
     * Token is retrieved from session variable
     * 
     * @param int $page Page number (default: 1)
     * @param int $size Page size/limit (default: 25)
     * @param string|null $keyword Search keyword (optional)
     * @param string|null $sort Sort column (optional)
     * @param string|null $order Sort order: 'asc' or 'desc' (optional)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetCustomerList($page = 1, $size = 25, $keyword = null, $sort = null, $order = null) {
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
            
            $response = $client->get('/api/v1/master/finance/customers', $queryParams);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get Customer List Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get Customer List Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create Master Customer using Go API
     * Token is retrieved from session variable
     * 
     * @param string $nmCustomer Customer name (required)
     * @param string|null $gelar Title (optional)
     * @param string $almtCust Address (required)
     * @param string $telpCust Phone (required)
     * @param string|null $emailCust Email (optional)
     * @param int $typeCust Customer type (1=company, 2=individual) (required)
     * @param string $typeTaxId Tax ID type (required)
     * @param string $npwp NPWP number (required)
     * @param string $statusCust Status ('y' for active, 'n' for passive, default: 'y')
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiCreateCustomer($nmCustomer, $gelar, $almtCust, $telpCust, 
        $emailCust, $typeCust, $typeTaxId, $npwp, $statusCust = 'y') {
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
            
            // Get lastUpdateBy from session
            $lastUpdateBy = $_SESSION['UserId'] ?? null;
            
            // Prepare request data
            $data = [
                'nm_customer' => $nmCustomer,
                'almt_cust' => $almtCust,
                'telp_cust' => $telpCust,
                'type_cust' => (int)$typeCust,
                'type_tax_id' => $typeTaxId,
                'npwp' => $npwp,
                'status_cust' => $statusCust,
                'last_update_by' => $lastUpdateBy
            ];
            
            // Add optional fields only if provided
            if ($gelar !== null && $gelar !== '' && $gelar !== 'null') {
                $data['gelar'] = $gelar;
            }
            
            if ($emailCust !== null && $emailCust !== '') {
                $data['email_cust'] = $emailCust;
            }
            
            $response = $client->post('/api/v1/master/finance/customers', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Create Customer Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Create Customer Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update Master Customer using Go API
     * Token is retrieved from session variable
     * 
     * @param string $idCustomer Customer ID (required)
     * @param string $nmCustomer Customer name (required)
     * @param string|null $gelar Title (optional)
     * @param string $almtCust Address (required)
     * @param string $telpCust Phone (required)
     * @param string|null $emailCust Email (optional)
     * @param int $typeCust Customer type (1=company, 2=individual) (required)
     * @param string $typeTaxId Tax ID type (required)
     * @param string $npwp NPWP number (required)
     * @param string $statusCust Status ('y' for active, 'n' for passive) (required)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiUpdateCustomer($idCustomer, $nmCustomer, $gelar, $almtCust, 
        $telpCust, $emailCust, $typeCust, $typeTaxId, $npwp, $statusCust) {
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
            
            // Get lastUpdateBy from session
            $lastUpdateBy = $_SESSION['UserId'] ?? null;
            
            // Prepare request data
            $data = [
                'id_customer' => $idCustomer,
                'nm_customer' => $nmCustomer,
                'almt_cust' => $almtCust,
                'telp_cust' => $telpCust,
                'type_cust' => (int)$typeCust,
                'type_tax_id' => $typeTaxId,
                'npwp' => $npwp,
                'status_cust' => $statusCust,
                'last_update_by' => $lastUpdateBy
            ];
            
            // Add optional fields only if provided
            if ($gelar !== null && $gelar !== '' && $gelar !== 'null') {
                $data['gelar'] = $gelar;
            }
            
            if ($emailCust !== null && $emailCust !== '') {
                $data['email_cust'] = $emailCust;
            }
            
            $response = $client->put('/api/v1/master/finance/customers', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Update Customer Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Update Customer Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete Master Customer using Go API
     * Token is retrieved from session variable
     * 
     * @param string $idCustomer Customer ID to delete
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiDeleteCustomer($idCustomer) {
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
            
            $response = $client->delete('/api/v1/master/finance/customers/' . urlencode($idCustomer));
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Delete Customer Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Delete Customer Error: ' . $e->getMessage());
            return false;
        }
    }
    
}

