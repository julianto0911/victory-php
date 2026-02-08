<?php

require_once __DIR__ . '/ApiClient.php';

/**
 * Finance API Wrapper
 * Provides static methods to interact with the Go API finance endpoints
 */
class FinanceApi {
    /**
     * Get Deposits list with pagination using Go API
     * Token is retrieved from session variable
     * 
     * @param int $page Page number (default: 1)
     * @param int $size Page size/limit (default: 25)
     * @param string|null $keyword Search keyword (optional)
     * @param string|null $sort Sort column (optional)
     * @param string|null $order Sort order: 'asc' or 'desc' (optional)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetDepositList($page = 1, $size = 25, $keyword = null, $sort = null, $order = null) {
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
            
            $response = $client->get('/api/v1/finance/deposits', $queryParams);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get Deposit List Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get Deposit List Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create Deposit using Go API
     * Token is retrieved from session variable
     * 
     * @param string $dateDepo Deposit date (YYYY-MM-DD format)
     * @param int $idSupplier Supplier ID (required)
     * @param int $idProject Project ID (required)
     * @param string $kdCoaAcc COA Account Code (required)
     * @param float $totalDepo Total deposit amount (required)
     * @param string $ketDepo Description/notes (required)
     * @param string $tipeDeposit Deposit type (required, default: 'a')
     * @param string $invNo Invoice number (required)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiCreateDeposit($dateDepo, $idSupplier, $idProject, $kdCoaAcc, $totalDepo, $ketDepo, $tipeDeposit, $invNo) {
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
                'date_depo' => $dateDepo,
                'id_supplier' => (int)$idSupplier,
                'id_project' => (int)$idProject,
                'kd_coa_acc' => $kdCoaAcc,
                'total_depo' => (float)$totalDepo,
                'ket_depo' => $ketDepo,
                'tipe_deposit' => $tipeDeposit,
                'inv_no' => $invNo
            ];
            
            $response = $client->post('/api/v1/finance/deposits', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Create Deposit Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Create Deposit Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update Deposit using Go API
     * Token is retrieved from session variable
     * 
     * @param int $idTrDepoHd Deposit ID (required)
     * @param string $dateDepo Deposit date (YYYY-MM-DD format)
     * @param int $idSupplier Supplier ID (required)
     * @param int $idProject Project ID (required)
     * @param string $kdCoaAcc COA Account Code (required)
     * @param float $totalDepo Total deposit amount (required)
     * @param string $ketDepo Description/notes (required)
     * @param string $tipeDeposit Deposit type (required)
     * @param string $invNo Invoice number (required)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiUpdateDeposit($idTrDepoHd, $dateDepo, $idSupplier, $idProject, $kdCoaAcc, $totalDepo, $ketDepo, $tipeDeposit, $invNo) {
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
                'id_tr_depo_hd' => (int)$idTrDepoHd,
                'date_depo' => $dateDepo,
                'id_supplier' => (int)$idSupplier,
                'id_project' => (int)$idProject,
                'kd_coa_acc' => $kdCoaAcc,
                'total_depo' => (float)$totalDepo,
                'ket_depo' => $ketDepo,
                'tipe_deposit' => $tipeDeposit,
                'inv_no' => $invNo
            ];
            
            $response = $client->put('/api/v1/finance/deposits', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Update Deposit Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Update Deposit Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete Deposit using Go API
     * Token is retrieved from session variable
     * 
     * @param int $idTrDepoHd Deposit ID to delete
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiDeleteDeposit($idTrDepoHd) {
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
            
            $response = $client->delete('/api/v1/finance/deposits/' . urlencode($idTrDepoHd));
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Delete Deposit Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Delete Deposit Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Submit Deposit using Go API
     * Token is retrieved from session variable
     * 
     * @param int $idTrDepoHd Deposit ID to submit
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiSubmitDeposit($idTrDepoHd) {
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
            
            $response = $client->post('/api/v1/finance/deposits/' . urlencode($idTrDepoHd) . '/submit', []);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Submit Deposit Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Submit Deposit Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Unsubmit Deposit using Go API
     * Token is retrieved from session variable
     * 
     * @param int $idTrDepoHd Deposit ID to unsubmit
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiUnsubmitDeposit($idTrDepoHd) {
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
            
            $response = $client->post('/api/v1/finance/deposits/' . urlencode($idTrDepoHd) . '/unsubmit', []);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Unsubmit Deposit Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Unsubmit Deposit Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Post Deposit using Go API
     * Token is retrieved from session variable
     * 
     * @param int $idTrDepoHd Deposit ID to post
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiPostDeposit($idTrDepoHd) {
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
            
            $response = $client->post('/api/v1/finance/deposits/' . urlencode($idTrDepoHd) . '/post', []);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Post Deposit Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Post Deposit Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get DP Reconciliation list using Go API
     * Token is retrieved from session variable
     * 
     * @return array|false Returns response data on success, false on failure
     */
    /**
     * Get DP Reconciliation list with pagination using Go API
     * Token is retrieved from session variable
     * 
     * @param int $page Page number (default: 1)
     * @param int $size Page size/limit (default: 25)
     * @param string|null $keyword Search keyword (optional)
     * @param string|null $sort Sort column (optional)
     * @param string|null $order Sort order: 'asc' or 'desc' (optional)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetDpReconciliationList($page = 1, $size = 25, $keyword = null, $sort = null, $order = null) {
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
            
            $response = $client->get('/api/v1/finance/dp-reconciliation', $queryParams);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get DP Reconciliation List Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get DP Reconciliation List Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get Internal Flow list with pagination using Go API
     * 
     * @param int $page Page number (default: 1)
     * @param int $size Page size/limit (default: 25)
     * @param string|null $keyword Search keyword (optional)
     * @param string|null $sort Sort column (optional)
     * @param string|null $order Sort order: 'asc' or 'desc' (optional)
     * @param string|null $status Status filter: 'a', 'g', 'b', 'c', 'e', 'v' (optional)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetInternalFlowList($page = 1, $size = 25, $keyword = null, $sort = null, $order = null, $status = null) {
        try {
            $client = new ApiClient();
            
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            if ($token !== null) {
                $client->setToken($token);
            }
            
            $queryParams = [
                'page' => (int)$page,
                'size' => (int)$size
            ];
            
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
                $queryParams['status_string'] = $status;
            }
            
            $response = $client->get('/api/v1/finance/cashbank/internal-flow', $queryParams);
            
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get Internal Flow List Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get Internal Flow List Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get Internal Flow detail by ID
     * 
     * @param string $idIntTrans Internal Flow transaction ID
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetInternalFlowDetail($idIntTrans) {
        try {
            $client = new ApiClient();
            
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            if ($token !== null) {
                $client->setToken($token);
            }
            
            $data = ['id_int_trans' => $idIntTrans];
            $response = $client->post('/api/v1/finance/cashbank/internal-flow/detail', $data);
            
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get Internal Flow Detail Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get Internal Flow Detail Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Create Internal Flow transaction
     * 
     * @param array $data Transaction data
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiCreateInternalFlow($data) {
        try {
            $client = new ApiClient();
            
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            if ($token !== null) {
                $client->setToken($token);
            }
            
            $response = $client->post('/api/v1/finance/cashbank/internal-flow', $data);
            
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Create Internal Flow Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Create Internal Flow Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update Internal Flow transaction
     * 
     * @param array $data Transaction data
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiUpdateInternalFlow($data) {
        try {
            $client = new ApiClient();
            
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            if ($token !== null) {
                $client->setToken($token);
            }
            
            $response = $client->put('/api/v1/finance/cashbank/internal-flow', $data);
            
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Update Internal Flow Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Update Internal Flow Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete Internal Flow transaction
     * 
     * @param string $idIntTrans Internal Flow transaction ID
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiDeleteInternalFlow($idIntTrans) {
        try {
            $client = new ApiClient();
            
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            if ($token !== null) {
                $client->setToken($token);
            }
            
            $data = ['id_int_trans' => $idIntTrans];
            $response = $client->delete('/api/v1/finance/cashbank/internal-flow', $data);
            
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Delete Internal Flow Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Delete Internal Flow Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Submit Internal Flow transaction
     * 
     * @param string $idIntTrans Internal Flow transaction ID
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiSubmitInternalFlow($idIntTrans) {
        try {
            $client = new ApiClient();
            
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            if ($token !== null) {
                $client->setToken($token);
            }
            
            $data = ['id_int_trans' => $idIntTrans];
            $response = $client->post('/api/v1/finance/cashbank/internal-flow/submit', $data);
            
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Submit Internal Flow Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Submit Internal Flow Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Unsubmit Internal Flow transaction
     * 
     * @param string $idIntTrans Internal Flow transaction ID
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiUnsubmitInternalFlow($idIntTrans) {
        try {
            $client = new ApiClient();
            
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            if ($token !== null) {
                $client->setToken($token);
            }
            
            $data = ['id_int_trans' => $idIntTrans];
            $response = $client->post('/api/v1/finance/cashbank/internal-flow/unsubmit', $data);
            
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Unsubmit Internal Flow Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Unsubmit Internal Flow Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Post Internal Flow transaction
     * 
     * @param string $idIntTrans Internal Flow transaction ID
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiPostInternalFlow($idIntTrans) {
        try {
            $client = new ApiClient();
            
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            if ($token !== null) {
                $client->setToken($token);
            }
            
            $data = ['id_int_trans' => $idIntTrans];
            $response = $client->post('/api/v1/finance/cashbank/internal-flow/post', $data);
            
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Post Internal Flow Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Post Internal Flow Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Receive Internal Flow transaction
     * 
     * @param string $idIntTrans Internal Flow transaction ID
     * @param array $data Receive data (bank_ref_asal, bank_ref_tujuan, tgl_rec_int_trans, kd_coa_cost, jumlah_cost, beban_biaya_ke)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiReceiveInternalFlow($idIntTrans, $data) {
        try {
            $client = new ApiClient();
            
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            if ($token !== null) {
                $client->setToken($token);
            }
            
            // Ensure id_int_trans is in the data array
            $data['id_int_trans'] = $idIntTrans;
            $response = $client->post('/api/v1/finance/cashbank/internal-flow/receive', $data);
            
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Receive Internal Flow Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Receive Internal Flow Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Void Internal Flow transaction
     * 
     * @param string $idIntTrans Internal Flow transaction ID
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiVoidInternalFlow($idIntTrans, $idMsVoucher) {
        try {
            $client = new ApiClient();
            
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            if ($token !== null) {
                $client->setToken($token);
            }
            
            $data = [
                'id_int_trans' => $idIntTrans,
                'id_ms_voucher' => $idMsVoucher
            ];
            $response = $client->post('/api/v1/finance/cashbank/internal-flow/void', $data);
            
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Void Internal Flow Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Void Internal Flow Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Cancel Internal Flow transaction (reverses posted transaction)
     * 
     * @param string $idIntTrans Internal Flow transaction ID
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiCancelInternalFlow($idIntTrans) {
        try {
            $client = new ApiClient();
            
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            if ($token !== null) {
                $client->setToken($token);
            }
            
            $data = ['id_int_trans' => $idIntTrans];
            $response = $client->post('/api/v1/finance/cashbank/internal-flow/cancel', $data);
            
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Cancel Internal Flow Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Cancel Internal Flow Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get open transaction (status='a') for current user
     * 
     * @return array|false Returns response data with id_int_trans on success, false on failure
     */
    public static function apiGetOpenInternalFlowTransaction() {
        try {
            $client = new ApiClient();
            
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            if ($token !== null) {
                $client->setToken($token);
            }
            
            $response = $client->get('/api/v1/finance/cashbank/internal-flow/open-transaction');
            
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get Open Internal Flow Transaction Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get Open Internal Flow Transaction Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Create draft Internal Flow transaction (minimal transaction with status='a')
     * 
     * @return array|false Returns response data with id_int_trans on success, false on failure
     */
    public static function apiCreateDraftInternalFlow() {
        try {
            $client = new ApiClient();
            
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            if ($token !== null) {
                $client->setToken($token);
            }
            
            $response = $client->post('/api/v1/finance/cashbank/internal-flow/draft', []);
            
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Create Draft Internal Flow Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Create Draft Internal Flow Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get journal entries by NoRef
     * 
     * @param string $noRef The reference number (IdIntTrans)
     * @return array|false Returns response data with journal entries on success, false on failure
     */
    public static function apiGetJournalEntriesByNoRef($noRef) {
        try {
            $client = new ApiClient();
            
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            if ($token !== null) {
                $client->setToken($token);
            }
            
            $response = $client->get('/api/v1/finance/cashbank/internal-flow/journal-entries?no_ref=' . urlencode($noRef));
            
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get Journal Entries Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get Journal Entries Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get COA detail by code
     * 
     * @param string $kdCoaDetail The COA detail code
     * @return array|false Returns response data with COA detail on success, false on failure
     */
    public static function apiGetCoaDetailByCode($kdCoaDetail) {
        try {
            $client = new ApiClient();
            
            $token = null;
            if (session_status() === PHP_SESSION_ACTIVE) {
                $token = $_SESSION['api_token'] ?? null;
            }
            
            if ($token !== null) {
                $client->setToken($token);
            }
            
            $response = $client->get('/api/v1/finance/cashbank/internal-flow/coa-detail?kd_coa_detail=' . urlencode($kdCoaDetail));
            
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get COA Detail Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get COA Detail Error: ' . $e->getMessage());
            return false;
        }
    }
}

