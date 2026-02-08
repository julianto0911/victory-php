<?php

/**
 * API Client for Go ERP API
 * Handles HTTP requests to the new Go API backend
 */
class ApiClient {
    // Default configuration
    const DEFAULT_TIMEOUT = 30;
    
    private $baseUrl;
    private $timeout;
    private $token;
    
    /**
     * Constructor
     * 
     * @param string $baseUrl Base URL of the API (e.g., http://localhost:8080/api/v1)
     * @param int $timeout Request timeout in seconds (default: 30)
     */
    public function __construct($baseUrl = null, $timeout = null) {
        // Get default base URL from environment if not provided
        if ($baseUrl === null) {
            $this->baseUrl = getenv('API_BASE_URL'); 
        } else {
            $this->baseUrl = rtrim($baseUrl, '/');
        }
 
        $this->timeout = $timeout !== null ? $timeout : self::DEFAULT_TIMEOUT;
        $this->token = null;
    }
    
    /**
     * Set authentication token
     * 
     * @param string $token JWT token
     */
    public function setToken($token) {
        $this->token = $token;
    }
    
    /**
     * Get current authentication token
     * 
     * @return string|null
     */
    public function getToken() {
        return $this->token;
    }
    
    /**
     * Make HTTP GET request
     * 
     * @param string $endpoint API endpoint (e.g., '/auth/validate-token')
     * @param array $queryParams Query parameters
     * @return array Response data
     * @throws Exception
     */
    public function get($endpoint, $queryParams = []) {
        $url = $this->baseUrl . $endpoint;
        
        if (!empty($queryParams)) {
            $url .= '?' . http_build_query($queryParams);
        }
        
        return $this->request('GET', $url, null);
    }
    
    /**
     * Make HTTP POST request
     * 
     * @param string $endpoint API endpoint
     * @param array $data Request body data
     * @return array Response data
     * @throws Exception
     */
    public function post($endpoint, $data = []) {
        $url = $this->baseUrl . $endpoint;
        return $this->request('POST', $url, $data);
    }
    
    /**
     * Make HTTP PUT request
     * 
     * @param string $endpoint API endpoint
     * @param array $data Request body data
     * @return array Response data
     * @throws Exception
     */
    public function put($endpoint, $data = []) {
        $url = $this->baseUrl . $endpoint;
        return $this->request('PUT', $url, $data);
    }
    
    /**
     * Make HTTP DELETE request
     * 
     * @param string $endpoint API endpoint
     * @param array $data Request body data
     * @return array Response data
     * @throws Exception
     */
    public function delete($endpoint, $data = []) {
        $url = $this->baseUrl . $endpoint;
        return $this->request('DELETE', $url, $data);
    }
    
    /**
     * Make HTTP request
     * 
     * @param string $method HTTP method (GET, POST, PUT, DELETE)
     * @param string $url Full URL
     * @param array|null $data Request body data
     * @return array Response data
     * @throws Exception
     */
    private function request($method, $url, $data = null) {
        $ch = curl_init();
        
        // Set basic options
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => false, // Set to true in production with proper SSL
            CURLOPT_SSL_VERIFYHOST => false, // Set to 2 in production
        ]);
        
        // Set method-specific options
        switch (strtoupper($method)) {
            case 'POST':
                curl_setopt($ch, CURLOPT_POST, true);
                if ($data !== null) {
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
                }
                break;
                
            case 'PUT':
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
                if ($data !== null) {
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
                }
                break;
                
            case 'DELETE':
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
                if ($data !== null) {
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
                }
                break;
                
            case 'GET':
            default:
                // GET is default, no additional options needed
                break;
        }
        
        // Set headers
        $headers = [
            'Content-Type: application/json',
            'Accept: application/json',
        ];
        
        // Add authorization header if token is set
        if ($this->token !== null) {
            $headers[] = 'Authorization: Bearer ' . $this->token;
        }
        
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
        // Execute request
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        
        // Note: curl_close() is not needed in PHP 8.0+ as CurlHandle is automatically closed
        
        // Handle cURL errors
        if ($response === false || !empty($error)) {
            throw new Exception('API Request failed: ' . ($error ?: 'Unknown error'));
        }
        
        // Parse JSON response
        $responseData = json_decode($response, true);
        
        // Handle JSON decode errors
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('Invalid JSON response: ' . json_last_error_msg());
        }
        
        // Return response data regardless of HTTP status code
        // Caller can check the 'code' field in response to determine success/failure
        // This allows callers to access error messages from the API
        return $responseData;
    }
    
    /**
     * Check if API is available
     * 
     * @return bool
     */
    public function isAvailable() {
        try {
            // Try a simple request (you might want to add a health check endpoint)
            $ch = curl_init($this->baseUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
            curl_setopt($ch, CURLOPT_NOBODY, true);
            curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            
            return $httpCode > 0;
        } catch (Exception $e) {
            return false;
        }
    }
}

