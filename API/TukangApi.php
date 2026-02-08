<?php

require_once __DIR__ . '/ApiClient.php';

/**
 * Tukang API Wrapper
 * Provides static methods to interact with the Go API tukang endpoints
 */
class TukangApi {
    /**
     * Get Master Tukang (Craftsman) list with pagination using Go API
     * Token is retrieved from session variable
     * 
     * @param int $page Page number (default: 1)
     * @param int $size Page size/limit (default: 25)
     * @param string|null $keyword Search keyword (optional)
     * @param string|null $sort Sort column (optional)
     * @param string|null $order Sort order: 'asc' or 'desc' (optional)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetTukangList($page = 1, $size = 25, $keyword = null, $sort = null, $order = null) {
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
            
            $response = $client->get('/api/v1/master/project/upah/tukang', $queryParams);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get Tukang List Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get Tukang List Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create Master Tukang (Craftsman) using Go API
     * Token is retrieved from session variable
     * 
     * @param string $nmMandor Craftsman name (required)
     * @param string $jenisIdPengenal ID type ('ktp' or 'paspor') (required)
     * @param string $noIdPengenal ID number (required)
     * @param string $almtMandor Address (required)
     * @param string $fotoIdMandor ID photo filename (required)
     * @param string $fotoDiriMandor Personal photo filename (required)
     * @param string $noHpMandor WhatsApp number (required)
     * @param string|null $noKontakCadangan Alternative contact (optional)
     * @param int $idTukangHd Craftsman type ID (required)
     * @param string|null $npwpMandor NPWP number (optional)
     * @param string|null $fotoNpwp NPWP photo filename (optional)
     * @param string|null $ketMandor Notes/description (optional)
     * @param string $statusMandor Status ('y' for active, 'n' for passive, default: 'y')
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiCreateTukang($nmMandor, $jenisIdPengenal, $noIdPengenal, $almtMandor, 
        $fotoIdMandor, $fotoDiriMandor, $noHpMandor, $idTukangHd, $noKontakCadangan = null, 
        $npwpMandor = null, $fotoNpwp = null, $ketMandor = null, $statusMandor = 'y') {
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
                'nm_mandor' => $nmMandor,
                'jenis_id_pengenal' => $jenisIdPengenal,
                'no_id_pengenal' => $noIdPengenal,
                'almt_mandor' => $almtMandor,
                'foto_id_mandor' => $fotoIdMandor,
                'foto_diri_mandor' => $fotoDiriMandor,
                'no_hp_mandor' => $noHpMandor,
                'id_tukang_hd' => (int)$idTukangHd,
                'status_mandor' => $statusMandor,
                'last_update_by' => $lastUpdateBy
            ];
            
            // Add optional fields only if provided
            if ($noKontakCadangan !== null && $noKontakCadangan !== '') {
                $data['no_kontak_cadangan'] = $noKontakCadangan;
            }
            
            if ($npwpMandor !== null && $npwpMandor !== '') {
                $data['npwp_mandor'] = $npwpMandor;
            }
            
            if ($fotoNpwp !== null && $fotoNpwp !== '') {
                $data['foto_npwp'] = $fotoNpwp;
            }
            
            if ($ketMandor !== null && $ketMandor !== '') {
                $data['ket_mandor'] = $ketMandor;
            }
            
            $response = $client->post('/api/v1/master/project/upah/tukang', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Create Tukang Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Create Tukang Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update Master Tukang (Craftsman) using Go API
     * Token is retrieved from session variable
     * 
     * @param string $idMandor Craftsman ID (required)
     * @param string $nmMandor Craftsman name (required)
     * @param string $jenisIdPengenal ID type ('ktp' or 'paspor') (required)
     * @param string $noIdPengenal ID number (required)
     * @param string $almtMandor Address (required)
     * @param string $fotoIdMandor ID photo filename (required)
     * @param string $fotoDiriMandor Personal photo filename (required)
     * @param string $noHpMandor WhatsApp number (required)
     * @param string|null $noKontakCadangan Alternative contact (optional)
     * @param int $idTukangHd Craftsman type ID (required)
     * @param string|null $npwpMandor NPWP number (optional)
     * @param string|null $fotoNpwp NPWP photo filename (optional)
     * @param string|null $ketMandor Notes/description (optional)
     * @param string $statusMandor Status ('y' for active, 'n' for passive) (required)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiUpdateTukang($idMandor, $nmMandor, $jenisIdPengenal, $noIdPengenal, 
        $almtMandor, $fotoIdMandor, $fotoDiriMandor, $noHpMandor, $idTukangHd, $statusMandor,
        $noKontakCadangan = null, $npwpMandor = null, $fotoNpwp = null, $ketMandor = null) {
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
                'id_mandor' => $idMandor,
                'nm_mandor' => $nmMandor,
                'jenis_id_pengenal' => $jenisIdPengenal,
                'no_id_pengenal' => $noIdPengenal,
                'almt_mandor' => $almtMandor,
                'foto_id_mandor' => $fotoIdMandor,
                'foto_diri_mandor' => $fotoDiriMandor,
                'no_hp_mandor' => $noHpMandor,
                'id_tukang_hd' => (int)$idTukangHd,
                'status_mandor' => $statusMandor,
                'last_update_by' => $lastUpdateBy
            ];
            
            // Add optional fields only if provided
            if ($noKontakCadangan !== null && $noKontakCadangan !== '') {
                $data['no_kontak_cadangan'] = $noKontakCadangan;
            }
            
            if ($npwpMandor !== null && $npwpMandor !== '') {
                $data['npwp_mandor'] = $npwpMandor;
            }
            
            if ($fotoNpwp !== null && $fotoNpwp !== '') {
                $data['foto_npwp'] = $fotoNpwp;
            }
            
            if ($ketMandor !== null && $ketMandor !== '') {
                $data['ket_mandor'] = $ketMandor;
            }
            
            $response = $client->put('/api/v1/master/project/upah/tukang', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Update Tukang Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Update Tukang Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete Master Tukang (Craftsman) using Go API
     * Token is retrieved from session variable
     * 
     * @param string $idMandor Craftsman ID to delete
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiDeleteTukang($idMandor) {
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
            
            $response = $client->delete('/api/v1/master/project/upah/tukang/' . urlencode($idMandor));
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Delete Tukang Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Delete Tukang Error: ' . $e->getMessage());
            return false;
        }
    }
    
}

