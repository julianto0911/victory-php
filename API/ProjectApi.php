<?php

require_once __DIR__ . '/ApiClient.php';

/**
 * Project API Wrapper
 * Provides static methods to interact with the Go API project endpoints
 */
class ProjectApi {
    /**
     * Get Project COA (Chart of Accounts) using Go API
     * Token is retrieved from session variable
     * 
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetCOA() {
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
            
            $response = $client->get('/api/v1/master/project/coa');
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get Project COA Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get Project COA Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Create COA Detail using Go API
     * Token is retrieved from session variable
     * 
     * @param int $detailId COA Detail ID (4 digit numeric)
     * @param int $masterId COA Master/Header ID
     * @param string $detailName COA Detail Name
     * @param string|null $description COA Description (optional)
     * @param string $status Status ('y' for active, 'n' for passive)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiCreateCOADetail($detailId, $masterId, $detailName, $description = null, $status = 'y') {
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
            
            $data = [
                'detail_id' => (int)$detailId,
                'master_id' => (int)$masterId,
                'detail_name' => $detailName,
                'description' => $description,
                'status' => $status
            ];
            
            $response = $client->post('/api/v1/master/project/coa/detail', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Create COA Detail Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Create COA Detail Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update COA Detail using Go API
     * Token is retrieved from session variable
     * 
     * @param int $detailId COA Detail ID (4 digit numeric)
     * @param int $masterId COA Master/Header ID
     * @param string $detailName COA Detail Name
     * @param string|null $description COA Description (optional)
     * @param string $status Status ('y' for active, 'n' for passive)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiUpdateCOADetail($detailId, $detailName, $description = null, $status = 'y') {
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
            
            $data = [
                'detail_id' => (int)$detailId,
                'detail_name' => $detailName,
                'description' => $description,
                'status' => $status
            ];
            
            $response = $client->put('/api/v1/master/project/coa/detail', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Update COA Detail Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Update COA Detail Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete COA Detail using Go API
     * Token is retrieved from session variable
     * 
     * @param int $id COA Detail ID to delete
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiDeleteCOADetail($id) {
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
            
            $response = $client->delete('/api/v1/master/project/coa/detail/' . (int)$id);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Delete COA Detail Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Delete COA Detail Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get Project Documentations using Go API
     * Token is retrieved from session variable
     * 
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetDocumentations() {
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
            
            $response = $client->get('/api/v1/master/project/doc');
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get Documentations Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get Documentations Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Create Documentation using Go API
     * Token is retrieved from session variable
     * 
     * @param string $name Documentation name
     * @param string $description Documentation description
     * @param string $status Status ('y' for active, 'n' for passive)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiCreateDocumentation($name, $description, $status = 'y') {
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
            
            $data = [
                'name' => $name,
                'description' => $description,
                'status' => $status
            ];
            
            $response = $client->post('/api/v1/master/project/doc', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Create Documentation Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Create Documentation Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update Documentation using Go API
     * Token is retrieved from session variable
     * 
     * @param int $id Documentation ID
     * @param string $name Documentation name
     * @param string $description Documentation description
     * @param string $status Status ('y' for active, 'n' for passive)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiUpdateDocumentation($id, $name, $description, $status = 'y') {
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
            
            $data = [
                'id' => (int)$id,
                'name' => $name,
                'description' => $description,
                'status' => $status
            ];
            
            $response = $client->put('/api/v1/master/project/doc', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Update Documentation Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Update Documentation Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Save Project Member using Go API
     * Token is retrieved from session variable
     * 
     * @param string $projectId Project ID
     * @param string $userId User ID
     * @param int $value Value: 1 to add member, 0 to remove member
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiSaveMember($projectId, $userId, $value) {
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
            
            $data = [
                'project_id' => (int)$projectId,
                'user_id' => $userId,
                'value' => (int)$value
            ];
            
            $response = $client->post('/api/v1/master/project/save-member', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Save Project Member Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Save Project Member Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get Legal Documents using Go API
     * Token is retrieved from session variable
     * 
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetLegalDocuments() {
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
            
            $response = $client->get('/api/v1/master/project/legal-document');
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get Legal Documents Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get Legal Documents Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Create Legal Document using Go API
     * Token is retrieved from session variable
     * 
     * @param int $idMsDoc Documentation category ID (required)
     * @param string $name Legal document name (required)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiCreateLegalDocument($idMsDoc, $name) {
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
             
            
            $data = [
                'id_ms_doc' => (int)$idMsDoc,
                'name' => $name
            ];
            
            $response = $client->post('/api/v1/master/project/legal-document', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Create Legal Document Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Create Legal Document Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update Legal Document using Go API
     * Token is retrieved from session variable
     * 
     * @param int $id Legal document ID (required)
     * @param int $idMsDoc Documentation category ID (required)
     * @param string $name Legal document name (required)
     * @param string $status Status ('y' for active, 'n' for passive) (required)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiUpdateLegalDocument($id, $idMsDoc, $name, $status) {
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
            
            $data = [
                'id' => (int)$id,
                'id_ms_doc' => (int)$idMsDoc,
                'name' => $name,
                'status' => $status
            ];
            
            $response = $client->put('/api/v1/master/project/legal-document', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Update Legal Document Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Update Legal Document Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get Project Preliminaries using Go API
     * Token is retrieved from session variable
     * 
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetPreliminaries() {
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
            
            $response = $client->get('/api/v1/master/project/preliminary');
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get Preliminaries Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get Preliminaries Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Create Preliminary using Go API
     * Token is retrieved from session variable
     * 
     * @param string $name Preliminary name (required)
     * @param string $coaCode COA Project Detail Code (required)
     * @param string|null $description Preliminary description (optional)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiCreatePreliminary($name, $coaCode, $description = null) {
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
            
            $data = [
                'name' => $name,
                'code' => (int)$coaCode,
                'description' => $description
            ];
            
            $response = $client->post('/api/v1/master/project/preliminary', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Create Preliminary Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Create Preliminary Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update Preliminary using Go API
     * Token is retrieved from session variable
     * 
     * @param string $id Preliminary ID (required)
     * @param string $name Preliminary name (required)
     * @param string $coaCode COA Project Detail Code (required)
     * @param string|null $description Preliminary description (optional)
     * @param string $status Status ('y' for active, 'n' for passive)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiUpdatePreliminary($id, $name, $coaCode,$coaDetail, $description = null, $status = 'y') {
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
            
            $data = [
                'id' => $id,
                'name' => $name,
                'coa_code' => (int)$coaCode,
                'coa_detail' => (int)$coaDetail,
                'description' => $description,
                'status' => $status
            ];
            
            $response = $client->put('/api/v1/master/project/preliminary', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Update Preliminary Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Update Preliminary Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete Preliminary using Go API
     * Token is retrieved from session variable
     * 
     * @param string $id Preliminary ID to delete
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiDeletePreliminary($id) {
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
            
            $response = $client->delete('/api/v1/master/project/preliminary/' . $id);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Delete Preliminary Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Delete Preliminary Error: ' . $e->getMessage());
            return false;
        }
    }
}

