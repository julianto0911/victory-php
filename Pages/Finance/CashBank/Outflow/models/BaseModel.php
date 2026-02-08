<?php
/**
 * Base Model Class
 * 
 * Provides common database operations and helper methods
 * for all model classes in the Outflow module.
 */
class BaseModel {
    protected $db;
    
    /**
     * Constructor
     * 
     * @param mysqli $db Database connection
     */
    public function __construct($db) {
        $this->db = $db;
    }
    
    /**
     * Escape string for safe database queries
     * 
     * @param string $value Value to escape
     * @return string Escaped value
     */
    protected function escape($value) {
        if ($value === null || $value === '') {
            return '';
        }
        return mysqli_real_escape_string($this->db, trim($value));
    }
    
    /**
     * Execute a database query
     * 
     * @param string $sql SQL query
     * @return mysqli_result|bool Query result
     */
    protected function query($sql) {
        $result = mysqli_query($this->db, $sql);
        if (!$result) {
            error_log("Database query error: " . mysqli_error($this->db) . " | SQL: " . $sql);
        }
        return $result;
    }
    
    /**
     * Fetch associative array from query result
     * 
     * @param mysqli_result $result Query result
     * @return array|null Associative array or null
     */
    protected function fetchAssoc($result) {
        if (!$result) {
            return null;
        }
        return mysqli_fetch_assoc($result);
    }
    
    /**
     * Fetch all rows as associative arrays
     * 
     * @param mysqli_result $result Query result
     * @return array Array of associative arrays
     */
    protected function fetchAll($result) {
        if (!$result) {
            return [];
        }
        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }
    
    /**
     * Get number of rows in result
     * 
     * @param mysqli_result $result Query result
     * @return int Number of rows
     */
    protected function numRows($result) {
        if (!$result) {
            return 0;
        }
        return mysqli_num_rows($result);
    }
    
    /**
     * Get last insert ID
     * 
     * @return int|string Last insert ID
     */
    protected function lastInsertId() {
        return mysqli_insert_id($this->db);
    }
    
    /**
     * Get affected rows from last query
     * 
     * @return int Number of affected rows
     */
    protected function affectedRows() {
        return mysqli_affected_rows($this->db);
    }
    
    /**
     * Begin database transaction
     * 
     * @return bool True on success
     */
    public function beginTransaction() {
        return mysqli_begin_transaction($this->db);
    }
    
    /**
     * Commit database transaction
     * 
     * @return bool True on success
     */
    public function commit() {
        return mysqli_commit($this->db);
    }
    
    /**
     * Rollback database transaction
     * 
     * @return bool True on success
     */
    public function rollback() {
        return mysqli_rollback($this->db);
    }
    
    /**
     * Get last database error
     * 
     * @return string Error message
     */
    protected function getError() {
        return mysqli_error($this->db);
    }
    
    /**
     * Validate required fields
     * 
     * @param array $data Data array
     * @param array $required Required field names
     * @return array Empty array if valid, array of missing fields if invalid
     */
    protected function validateRequired($data, $required) {
        $missing = [];
        foreach ($required as $field) {
            if (!isset($data[$field]) || $data[$field] === '' || $data[$field] === null) {
                $missing[] = $field;
            }
        }
        return $missing;
    }
}

