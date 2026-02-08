<?php

require_once __DIR__ . '/ApiClient.php';

/**
 * Vendor API Wrapper
 * Provides static methods to interact with the Go API vendor endpoints
 */
class VendorApi {
    /**
     * Get Master Vendor list with pagination using Go API
     * Token is retrieved from session variable
     * 
     * @param int $page Page number (default: 1)
     * @param int $size Page size/limit (default: 25)
     * @param string|null $keyword Search keyword (optional)
     * @param string|null $sort Sort column (optional)
     * @param string|null $order Sort order: 'asc' or 'desc' (optional)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiGetVendorList($page = 1, $size = 25, $keyword = null, $sort = null, $order = null) {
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
            
            $response = $client->get('/api/v1/master/vendor', $queryParams);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Get Vendor List Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Get Vendor List Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create Master Vendor using Go API
     * Token is retrieved from session variable
     * 
     * @param string $name Vendor name (required)
     * @param string|null $address Address (optional)
     * @param string $city City (required)
     * @param string $country Country (required)
     * @param string|null $officeTelp Office telephone (optional)
     * @param string|null $faxNo Fax number (optional)
     * @param string|null $npwp NPWP/NIK (optional)
     * @param string|null $pic Contact person (optional)
     * @param string|null $picContact PIC mobile phone (optional)
     * @param string|null $emailVendor Email (optional)
     * @param string|null $website Website (optional)
     * @param int $taxId Tax ID (1=No Tax, 2=NPWP, 3=NIK) (required)
     * @param string|null $ketVendor Remarks (optional)
     * @param string $status Status ('y' for active, 'n' for passive, default: 'y')
     * @param string|null $fotoTaxId Photo Tax ID file path (optional)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiCreateVendor($name, $address = null, $city, $country, $officeTelp = null, $faxNo = null, $npwp = null, $pic = null, $picContact = null, $emailVendor = null, $website = null, $taxId, $ketVendor = null, $status = 'y', $fotoTaxId = null) {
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
                'city' => $city,
                'country' => $country,
                'tax_id' => (int)$taxId,
                'status' => $status
            ];
            
            // Add optional fields
            if ($address !== null && $address !== '') {
                $data['address'] = $address;
            }
            if ($officeTelp !== null && $officeTelp !== '') {
                $data['office_telp'] = $officeTelp;
            }
            if ($faxNo !== null && $faxNo !== '') {
                $data['fax_no'] = $faxNo;
            }
            if ($npwp !== null && $npwp !== '') {
                $data['npwp'] = $npwp;
            }
            if ($pic !== null && $pic !== '') {
                $data['pic'] = $pic;
            }
            if ($picContact !== null && $picContact !== '') {
                $data['pic_contact'] = $picContact;
            }
            if ($emailVendor !== null && $emailVendor !== '') {
                $data['email_vendor'] = $emailVendor;
            }
            if ($website !== null && $website !== '') {
                $data['website'] = $website;
            }
            if ($ketVendor !== null && $ketVendor !== '') {
                $data['ket_vendor'] = $ketVendor;
            }
            if ($fotoTaxId !== null && $fotoTaxId !== '') {
                $data['foto_tax_id'] = $fotoTaxId;
            }
            
            $response = $client->post('/api/v1/master/vendor', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Create Vendor Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Create Vendor Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update Master Vendor using Go API
     * Token is retrieved from session variable
     * 
     * @param int $id Vendor ID (required)
     * @param string $name Vendor name (required)
     * @param string|null $address Address (optional)
     * @param string $city City (required)
     * @param string $country Country (required)
     * @param string|null $officeTelp Office telephone (optional)
     * @param string|null $faxNo Fax number (optional)
     * @param string|null $npwp NPWP/NIK (optional)
     * @param string|null $pic Contact person (optional)
     * @param string|null $picContact PIC mobile phone (optional)
     * @param string|null $emailVendor Email (optional)
     * @param string|null $website Website (optional)
     * @param int $taxId Tax ID (1=No Tax, 2=NPWP, 3=NIK) (required)
     * @param string|null $ketVendor Remarks (optional)
     * @param string $status Status ('y' for active, 'n' for passive) (required)
     * @param string|null $fotoTaxId Photo Tax ID file path (optional)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiUpdateVendor($id, $name, $address = null, $city, $country, $officeTelp = null, $faxNo = null, $npwp = null, $pic = null, $picContact = null, $emailVendor = null, $website = null, $taxId, $ketVendor = null, $status, $fotoTaxId = null) {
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
                'city' => $city,
                'country' => $country,
                'tax_id' => (int)$taxId,
                'status' => $status
            ];
            
            // Add optional fields
            if ($address !== null && $address !== '') {
                $data['address'] = $address;
            }
            if ($officeTelp !== null && $officeTelp !== '') {
                $data['office_telp'] = $officeTelp;
            }
            if ($faxNo !== null && $faxNo !== '') {
                $data['fax_no'] = $faxNo;
            }
            if ($npwp !== null && $npwp !== '') {
                $data['npwp'] = $npwp;
            }
            if ($pic !== null && $pic !== '') {
                $data['pic'] = $pic;
            }
            if ($picContact !== null && $picContact !== '') {
                $data['pic_contact'] = $picContact;
            }
            if ($emailVendor !== null && $emailVendor !== '') {
                $data['email_vendor'] = $emailVendor;
            }
            if ($website !== null && $website !== '') {
                $data['website'] = $website;
            }
            if ($ketVendor !== null && $ketVendor !== '') {
                $data['ket_vendor'] = $ketVendor;
            }
            if ($fotoTaxId !== null && $fotoTaxId !== '') {
                $data['foto_tax_id'] = $fotoTaxId;
            }
            
            $response = $client->put('/api/v1/master/vendor', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Update Vendor Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Update Vendor Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete Master Vendor using Go API
     * Token is retrieved from session variable
     * 
     * @param int $id Vendor ID to delete
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiDeleteVendor($id) {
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
            
            $response = $client->delete('/api/v1/master/vendor/' . urlencode($id));
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Delete Vendor Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Delete Vendor Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create vendor document record in database using Go API
     * Note: File upload should be handled by legacy PHP code first, then call this API to record it
     * Token is retrieved from session variable
     * 
     * @param int $vendorId Vendor ID (required)
     * @param int $idMsDoc Document type ID (required)
     * @param string $fileName File name (required)
     * @param string $fileLocation File location/path (required)
     * @param string|null $ketUpload Upload notes/description (optional)
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiCreateVendorDocument($vendorId, $idMsDoc, $fileName, $fileLocation, $ketUpload = null) {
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
                'vendor_id' => (int)$vendorId,
                'id_ms_doc' => (int)$idMsDoc,
                'file_name' => $fileName,
                'file_location' => $fileLocation,
            ];
            
            if ($ketUpload !== null && $ketUpload !== '') {
                $data['ket_upload'] = $ketUpload;
            }
            
            $response = $client->post('/api/v1/master/vendor/document', $data);
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Create Vendor Document Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Create Vendor Document Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete vendor document record from database using Go API
     * Note: File deletion should be handled by legacy PHP code first, then call this API to delete the record
     * Token is retrieved from session variable
     * 
     * @param int $idTrUpload Document upload ID to delete
     * @return array|false Returns response data on success, false on failure
     */
    public static function apiDeleteVendorDocument($idTrUpload) {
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
            
            $response = $client->delete('/api/v1/master/vendor/document/' . urlencode($idTrUpload));
            
            // Log error if response code is not 200
            if ($response && isset($response['code']) && $response['code'] != 200) {
                $errorMessage = $response['message'] ?? 'Unknown error';
                error_log('API Delete Vendor Document Error (Code: ' . $response['code'] . '): ' . $errorMessage);
            }
            
            return $response;
        } catch (Exception $e) {
            error_log('API Delete Vendor Document Error: ' . $e->getMessage());
            return false;
        }
    }
}

