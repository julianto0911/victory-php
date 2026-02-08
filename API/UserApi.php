<?php

require_once __DIR__ . '/ApiClient.php';

/**
 * User API Wrapper
 * Provides static methods to interact with the Go API user endpoints
 */
class UserApi {
    /**
     * Get user levels and locations using Go API
     * Token is retrieved from session variable
     * 
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetUserLevels() {
        try {
            $client = new ApiClient();
            
            // Get token from session
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            if ($token !== null) {
                $client->setToken($token);
            }
            
            $response = $client->get('/api/v1/master/user/list');
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get User Levels Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get User Levels Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create a new user using Go API
     * Token is retrieved from session variable
     * 
     * @param string $userId User ID (required)
     * @param string $userPassword User password in plain text (required)
     * @param string $userName User name (required)
     * @param int $idUserLevel User level ID (required)
     * @param int $idSysUserLoc User location ID (required)
     * @param string|null $signFile Signature file path (optional)
     * @param string $statusUser User status, defaults to 'y' (optional)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiCreateUser(
        $userId,
        $userPassword,
        $userName,
        $idUserLevel,
        $idSysUserLoc,
        $signFile = null,
        $statusUser = 'y',
        $idDivision = null
    ) {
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
             
            // Get lastInputBy from session if not provided
            $lastInputBy = $_SESSION['UserId'] ?? null;
            
            // Prepare request data
            $data = [
                'user_id' => $userId,
                'user_password' => $userPassword,
                'user_name' => $userName,
                'id_user_level' => (int)$idUserLevel,
                'id_sys_user_loc' => (int)$idSysUserLoc,
                'status_user' => $statusUser,
                'last_input_by' => $lastInputBy
            ];
            
            // Add sign_file only if provided
            if ($signFile !== null && $signFile !== '') {
                $data['sign_file'] = $signFile;
            }
            
            $response = $client->post('/api/v1/master/user', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Create User Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Create User Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update an existing user using Go API
     * Token is retrieved from session variable
     * 
     * @param string $userId User ID (required)
     * @param string $userPassword User password in plain text (required, empty string if not updating password)
     * @param string $userName User name (required)
     * @param int $idUserLevel User level ID (required)
     * @param int $idSysUserLoc User location ID (required)
     * @param string $statusUser User status (required)
     * @param string|null $signFile Signature file path (optional)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiUpdateUser(
        $userId,
        $userPassword,
        $userName,
        $idUserLevel,
        $idSysUserLoc,
        $statusUser,
        $signFile = null,
        $idDivision = null
    ) {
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
                'user_id' => $userId,
                'user_password' => $userPassword,
                'user_name' => $userName,
                'id_user_level' => (int)$idUserLevel,
                'id_sys_user_loc' => (int)$idSysUserLoc,
                'status_user' => $statusUser,
                'last_input_by' => $lastInputBy
            ];
            
            // Add id_division only if provided (can be empty string to clear division)
            if ($idDivision !== null) {
                if ($idDivision === '') {
                    $data['id_division'] = null;
                } else {
                    $data['id_division'] = (int)$idDivision;
                }
            }
            
            // Add sign_file only if provided
            if ($signFile !== null && $signFile !== '') {
                $data['sign_file'] = $signFile;
            }
            
            $response = $client->put('/api/v1/master/user', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Update User Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Update User Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get user access list using Go API
     * Token is retrieved from session variable
     * 
     * @param string $userId User ID (required)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetUserAccessList($userId) {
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
            
            $response = $client->get('/api/v1/master/user/access-list/' . urlencode($userId));
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get User Access List Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get User Access List Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Save user access using Go API
     * Token is retrieved from session variable
     * 
     * @param string $userId User ID (required)
     * @param int $menuId Menu ID (required)
     * @param string $menuType Menu type: 'access', 'input', 'posting', or 'approve' (required)
     * @param int $value Permission value: 1 for granted, 0 for denied (required)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiSaveAccess($userId, $menuId, $menuType, $value) {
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
                'user_id' => $userId,
                'menu_id' => (int)$menuId,
                'menu_type' => $menuType,
                'value' => $value
            ];
            
            $response = $client->post('/api/v1/master/user/save-access', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Save Access Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Save Access Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get project user list for a specific user using Go API
     * Token is retrieved from session variable
     * 
     * @param string $userId User ID (required)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetProjectUserList($userId) {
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
            
            $response = $client->get('/api/v1/master/project/list/' . urlencode($userId));
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get Project User List Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get Project User List Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get User list with pagination using Go API
     * Token is retrieved from session variable
     * 
     * @param int $page Page number (default: 1)
     * @param int $size Page size/limit (default: 25)
     * @param string|null $keyword Search keyword (optional)
     * @param string|null $sort Sort column (optional, allowed: "user_id", "user_name", "user_level", "user_location", "division_name")
     * @param string|null $order Sort order: 'asc' or 'desc' (optional)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetUserListPage($page = 1, $size = 25, $keyword = null, $sort = null, $order = null) {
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
            
            $response = $client->get('/api/v1/master/user/page', $queryParams);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get User List Page Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get User List Page Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get user by ID using Go API
     * 
     * @param string $userId User ID
     * @return array|false Returns response data with user details on success, false on failure
     */
    public static function apiGetUserByID($userId) {
        try {
            $client = new ApiClient();
            
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            if ($token !== null) {
                $client->setToken($token);
            }
            
            $response = $client->get('/api/v1/master/user/' . urlencode($userId));
            
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get User By ID Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get User By ID Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get Master Division list with pagination using Go API
     * Token is retrieved from session variable
     * 
     * @param int $page Page number (default: 1)
     * @param int $size Page size/limit (default: 25)
     * @param string|null $keyword Search keyword (optional)
     * @param string|null $sort Sort column (optional, allowed: "name")
     * @param string|null $order Sort order: 'asc' or 'desc' (optional)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetDivisionList($page = 1, $size = 25, $keyword = null, $sort = null, $order = null) {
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
            
            $response = $client->get('/api/v1/master/division', $queryParams);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get Division List Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get Division List Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create Master Division using Go API
     * Token is retrieved from session variable
     * 
     * @param string $name Division name (required)
     * @param string $status Status ('y' for active, 'n' for passive, default: 'y')
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiCreateDivision($name, $status = 'y') {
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
                'status' => $status
            ];
            
            $response = $client->post('/api/v1/master/division', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Create Division Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Create Division Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update Master Division using Go API
     * Token is retrieved from session variable
     * 
     * @param int $id Division ID (required)
     * @param string $name Division name (required)
     * @param string $status Status ('y' for active, 'n' for passive) (required)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiUpdateDivision($id, $name, $status) {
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
                'status' => $status
            ];
            
            $response = $client->put('/api/v1/master/division', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Update Division Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Update Division Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete Master Division using Go API
     * Token is retrieved from session variable
     * 
     * @param int $id Division ID to delete
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiDeleteDivision($id) {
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
            
            $response = $client->delete('/api/v1/master/division/' . urlencode($id));
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Delete Division Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Delete Division Error: ' . $e->getMessage());
            return false;
        }
    }
}

