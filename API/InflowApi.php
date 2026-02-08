<?php

require_once __DIR__ . '/ApiClient.php';

/**
 * CashBank Inflow API Wrapper
 * Provides static methods to interact with the Go API cashbank inflow endpoints
 */
class InflowApi {
    /**
     * Get CashBank Inflow list with pagination using Go API
     * Token is retrieved from session variable
     * 
     * @param int $page Page number (default: 1)
     * @param int $size Page size/limit (default: 25)
     * @param string|null $keyword Search keyword (optional)
     * @param string|null $sort Sort column (optional)
     * @param string|null $order Sort order: 'asc' or 'desc' (optional)
     * @param string|null $status Status filter (optional: 'a', 'g', 'b', 'c', 'd', 'e')
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetInflowList($page = 1, $size = 25, $keyword = null, $sort = null, $order = null, $status = null) {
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
            
            if ($status !== null && $status !== '') {
                $queryParams['status'] = $status;
            }
            
            $response = $client->get('/api/v1/finance/cashbank/inflow', $queryParams);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get Inflow List Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get Inflow List Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get CashBank Inflow detail by ID using Go API
     * Token is retrieved from session variable
     * 
     * @param string $id Inflow transaction ID (IdNcbHd)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetInflowDetail($id) {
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
            
            $response = $client->get('/api/v1/finance/cashbank/inflow/' . urlencode($id));
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get Inflow Detail Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get Inflow Detail Error: ' . $e->getMessage());
            return false;
        }
    }
}

