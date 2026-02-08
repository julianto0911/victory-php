<?php
/**
 * Base Controller Class
 * 
 * Provides common controller functionality for all controllers
 * in the Outflow module.
 */
class BaseController {
    
    /**
     * Get current user ID from session
     * 
     * @return int|null User ID or null if not set
     */
    protected function getUserId() {
        return $_SESSION['UserId'] ?? null;
    }
    
    /**
     * Get current user name from session
     * 
     * @return string|null User name or null if not set
     */
    protected function getUserName() {
        return $_SESSION['UserName'] ?? null;
    }
    
    /**
     * Get current user level from session
     * 
     * @return int|null User level or null if not set
     */
    protected function getUserLevel() {
        return $_SESSION['IdUserLevel'] ?? null;
    }
    
    /**
     * Get user division from session
     * 
     * @return int|null Division ID or null if not set
     */
    protected function getUserDivision() {
        return $_SESSION['MyIdDivision'] ?? null;
    }
    
    /**
     * Get project access from session
     * 
     * @return string|null Project access or null if not set
     */
    protected function getProjectAccess() {
        return $_SESSION['IdProjectAccess'] ?? null;
    }
    
    /**
     * Check if user has input permission
     * 
     * @return bool True if user can input
     */
    protected function canInput() {
        return isset($_SESSION['ValidasiInput']) && $_SESSION['ValidasiInput'] == '1';
    }
    
    /**
     * Check if user has post permission
     * 
     * @return bool True if user can post
     */
    protected function canPost() {
        return isset($_SESSION['ValidasiPost']) && $_SESSION['ValidasiPost'] == '1';
    }
    
    /**
     * Check if user has approve permission
     * 
     * @return bool True if user can approve
     */
    protected function canApprove() {
        return isset($_SESSION['ValidasiApprove']) && $_SESSION['ValidasiApprove'] == '1';
    }
    
    /**
     * Validate session - ensure user is logged in
     * 
     * @return bool True if valid session
     */
    protected function validateSession() {
        if (empty($this->getUserId()) || empty($this->getUserName())) {
            return false;
        }
        return true;
    }
    
    /**
     * Require session - redirect if not logged in
     * 
     * @return void
     */
    protected function requireSession() {
        if (!$this->validateSession()) {
            $this->jsonResponse('error', 'Session expired. Please login again.');
        }
    }
    
    /**
     * Get POST parameter with default value
     * 
     * @param string $key Parameter key
     * @param mixed $default Default value
     * @return mixed Parameter value or default
     */
    protected function getPost($key, $default = '') {
        return $_POST[$key] ?? $default;
    }
    
    /**
     * Get GET parameter with default value
     * 
     * @param string $key Parameter key
     * @param mixed $default Default value
     * @return mixed Parameter value or default
     */
    protected function getGet($key, $default = '') {
        return $_GET[$key] ?? $default;
    }
    
    /**
     * Send JSON response
     * 
     * @param string $status Status (success, error, gagal)
     * @param string $message Message to display
     * @param mixed $data Additional data
     * @return void
     */
    protected function jsonResponse($status, $message, $data = null) {
        header('Content-Type: application/json');
        $response = [
            'status' => $status,
            'pesan' => $message
        ];
        if ($data !== null) {
            $response['data'] = $data;
        }
        echo json_encode($response);
        exit;
    }
    
    /**
     * Send success JSON response
     * 
     * @param string $message Success message
     * @param mixed $data Additional data
     * @return void
     */
    protected function jsonSuccess($message, $data = null) {
        $this->jsonResponse('success', $message, $data);
    }
    
    /**
     * Send error JSON response
     * 
     * @param string $message Error message
     * @param mixed $data Additional data
     * @return void
     */
    protected function jsonError($message, $data = null) {
        $this->jsonResponse('gagal', $message, $data);
    }
    
    /**
     * Redirect to URL
     * 
     * @param string $url URL to redirect to
     * @return void
     */
    protected function redirect($url) {
        echo "<script>document.location.href='$url';</script>";
        exit;
    }
    
    /**
     * Redirect with alert message
     * 
     * @param string $url URL to redirect to
     * @param string $message Alert message
     * @return void
     */
    protected function redirectWithAlert($url, $message) {
        echo "<script>window.alert('$message'); document.location.href='$url';</script>";
        exit;
    }
    
    /**
     * Validate required POST parameters
     * 
     * @param array $required Required parameter names
     * @return array Empty array if valid, array of missing parameters if invalid
     */
    protected function validateRequired($required) {
        $missing = [];
        foreach ($required as $param) {
            if (!isset($_POST[$param]) || $_POST[$param] === '' || $_POST[$param] === null) {
                $missing[] = $param;
            }
        }
        return $missing;
    }
    
    /**
     * Escape string for safe output
     * 
     * @param string $value Value to escape
     * @return string Escaped value
     */
    protected function escape($value) {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

