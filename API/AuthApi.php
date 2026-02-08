<?php

require_once __DIR__ . '/ApiClient.php';

/**
 * Authentication API Wrapper
 * Provides static methods to interact with the Go API authentication endpoints
 */
class AuthApi {
    /**
     * Login user using Go API
     * Automatically stores token in session on successful login
     * 
     * @param string $userId User ID
     * @param string $password Password
     * @param string $corpId Corporate ID
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiLogin($userId, $password, $corpId) {
        try {
            $client = new ApiClient();
            
            $data = [
                'user_id' => $userId,
                'password' => $password,
                'corp_id' => $corpId,
            ];
            
            $response = $client->post('/login', $data);
            
            // Store token in session if login successful
            if (isset($response['code']) && $response['code'] == 200) {
                if (isset($response['data']['token'])) {
                    $token = $response['data']['token'];
                    
                    // Store token in session if available
                    if (session_status() === PHP_SESSION_NONE) {
                        session_start();
                    }
                    if (session_status() === PHP_SESSION_ACTIVE) {
                        $_SESSION['api_token'] = $token;
                    }
                }
                
                return $response['data'];
            }
            
            return false;
        } catch (Exception $e) {
            error_log('API Login Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Validate token using Go API
     * Token is retrieved from session variable
     * 
     * @return array|false Returns user data if valid, false if invalid
     */
    public static function apiValidateToken() {
        try {
            // Get token from session
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            if ($token === null) {
                return false;
            }
            
            $client = new ApiClient();
            
            // Token should be sent in body, not Authorization header
            $data = [
                'token' => $token,
            ];
            
            $response = $client->post('/api/v1/auth/validate-token', $data);
            
            if (isset($response['code']) && $response['code'] == 200) {
                $data = $response['data'];
                if (isset($data['valid']) && $data['valid'] === true) {
                    return $data;
                }
            }
            
            return false;
        } catch (Exception $e) {
            error_log('API Validate Token Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Logout user using Go API
     * Token is retrieved from session variable
     * Automatically clears token from session on successful logout
     * 
     * @return bool Returns true on success, false on failure
     */
    public static function apiLogout() {
        try {
            // Get token from session
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            if ($token === null) {
                return false;
            }
            
            $client = new ApiClient();
            $client->setToken($token);
            
            $response = $client->post('/api/v1/auth/logout', []);
            
            // Clear token from session if logout successful
            if (isset($response['code']) && $response['code'] == 200) {
                if (session_status() === PHP_SESSION_ACTIVE) {
                    unset($_SESSION['api_token']);
                }
                return true;
            }
            
            return false;
        } catch (Exception $e) {
            error_log('API Logout Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Check if API is available
     * 
     * @return bool
     */
    public static function isApiAvailable() {
        try {
            $client = new ApiClient();
            return $client->isAvailable();
        } catch (Exception $e) {
            return false;
        }
    }
}

