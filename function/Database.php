<?php

class Database {
    private $host;
    private $username;
    private $password;
    private $database;
    private $conn;
    private static $instance = null;
    

    private function __construct() {
        try {
            
            $this->host = getenv('DB_HOST') ?: 'localhost';
            $this->username = getenv('DB_USERNAME') ?: '';
            $this->password = getenv('DB_PASSWORD') ?: '';
            $this->database = getenv('DB_DATABASE') ?: 'buynsell';
            
            $this->conn = new mysqli($this->host, $this->username, $this->password);
            
            if ($this->conn->connect_error) {
                error_log("DB connection failed: " . $this->conn->connect_error); throw new Exception("Database unavailable");
            }
            
            if ($this->conn->select_db($this->database)) {
                // Database exists, continue
            } else {
                // If configured database doesn't exist, try khareedbecho as fallback
                if ($this->conn->select_db("khareedbecho")) {
                    $this->database = "khareedbecho";
                } else {
                    // Create database if neither exists
                    $sql = "CREATE DATABASE IF NOT EXISTS {$this->database}";
                    if ($this->conn->query($sql) !== TRUE) {
                        error_log("DB create failed: " . $this->conn->error); throw new Exception("Database unavailable");
                    }
                    $this->conn->select_db($this->database);
                }
            }
        } catch (Exception $e) {
            error_log($e->getMessage()); die("Database unavailable. Please try again later.");
        }
    }
    
    /**
     * Get singleton instance
     * 
     * @return Database The database instance
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Get database connection
     * 
     * @return mysqli The database connection
     */
    public function getConnection() {
        return $this->conn;
    }
    
    /**
     * Execute a prepared statement query with parameters
     * 
     * @param string $sql The SQL query with placeholders
     * @param string $types The types of parameters (i=integer, s=string, d=double, b=blob)
     * @param array $params The parameters to bind
     * @return mysqli_stmt|bool The statement object or false on failure
     */
    public function executeQuery($sql, $types = "", $params = []) {
        try {
            $stmt = $this->conn->prepare($sql);
            
            if ($stmt === false) {
                error_log("DB prepare failed: " . $this->conn->error); throw new Exception("Database error");
            }
            
            if (!empty($params)) {
                // Bind parameters if they exist
                $bindParams = array($types);
                foreach ($params as $key => $value) {
                    $bindParams[] = &$params[$key];
                }
                call_user_func_array(array($stmt, 'bind_param'), $bindParams);
            }
            
            if (!$stmt->execute()) {
                error_log("DB execute failed: " . $stmt->error); throw new Exception("Database error");
            }
            
            return $stmt;
        } catch (Exception $e) {
            error_log($e->getMessage()); die("Database error. Please try again later.");
        }
    }
    
    /**
     * Insert data into a table
     * 
     * @param string $table The table name
     * @param array $data Associative array of column names and values
     * @return int|bool The inserted ID or false on failure
     */
    public function insert($table, $data) {
        $columns = array_keys($data);
        $values = array_values($data);
        $types = "";
        $placeholders = "";
        
        foreach ($values as $value) {
            if (is_int($value)) {
                $types .= "i";
            } elseif (is_double($value)) {
                $types .= "d";
            } elseif (is_string($value)) {
                $types .= "s";
            } else {
                $types .= "b";
            }
            $placeholders .= "?, ";
        }
        
        $placeholders = rtrim($placeholders, ", ");
        $columns = "`" . implode("`, `", $columns) . "`";
        
        $sql = "INSERT INTO `$table` ($columns) VALUES ($placeholders)";
        $stmt = $this->executeQuery($sql, $types, $values);
        
        if ($stmt) {
            $insertId = $this->conn->insert_id;
            $stmt->close();
            return $insertId;
        }
        
        return false;
    }
    
    /**
     * Update data in a table
     * 
     * @param string $table The table name
     * @param array $data Associative array of column names and values to update
     * @param string $whereColumn The column name for the WHERE clause
     * @param mixed $whereValue The value for the WHERE clause
     * @param string $whereType The type of the where value (i, s, d, b)
     * @return bool True on success, false on failure
     */
    public function update($table, $data, $whereColumn, $whereValue, $whereType = "i") {
        $columns = array_keys($data);
        $values = array_values($data);
        $types = "";
        $setClause = "";
        
        foreach ($values as $value) {
            if (is_int($value)) {
                $types .= "i";
            } elseif (is_double($value)) {
                $types .= "d";
            } elseif (is_string($value)) {
                $types .= "s";
            } else {
                $types .= "b";
            }
            
            $setClause .= "`" . array_shift($columns) . "` = ?, ";
        }
        
        $setClause = rtrim($setClause, ", ");
        $types .= $whereType; // Add type for WHERE value
        $values[] = $whereValue; // Add WHERE value to parameters
        
        $sql = "UPDATE `$table` SET $setClause WHERE `$whereColumn` = ?";
        $stmt = $this->executeQuery($sql, $types, $values);
        
        if ($stmt) {
            $affected = $stmt->affected_rows;
            $stmt->close();
            return $affected > 0;
        }
        
        return false;
    }
    
    /**
     * Select data from a table
     * 
     * @param string $table The table name
     * @param array $columns The columns to select (empty for all columns)
     * @param string $whereColumn The column name for the WHERE clause (empty for no WHERE)
     * @param mixed $whereValue The value for the WHERE clause
     * @param string $whereType The type of the where value (i, s, d, b)
     * @return array|bool The result set as an associative array or false on failure
     */
    public function select($table, $columns = [], $whereColumn = "", $whereValue = null, $whereType = "i") {
        $columnsStr = empty($columns) ? "*" : "`" . implode("`, `", $columns) . "`";
        $params = [];
        $types = "";
        
        $sql = "SELECT $columnsStr FROM `$table`";
        
        if (!empty($whereColumn)) {
            $sql .= " WHERE `$whereColumn` = ?";
            $params[] = $whereValue;
            $types = $whereType;
        }
        
        $stmt = $this->executeQuery($sql, $types, $params);
        
        if ($stmt) {
            $result = $stmt->get_result();
            $data = [];
            
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
            
            $stmt->close();
            return $data;
        }
        
        return false;
    }
    
    /**
     * Select a single row from a table
     * 
     * @param string $table The table name
     * @param array $columns The columns to select (empty for all columns)
     * @param string $whereColumn The column name for the WHERE clause
     * @param mixed $whereValue The value for the WHERE clause
     * @param string $whereType The type of the where value (i, s, d, b)
     * @return array|bool The result row as an associative array or false on failure
     */
    public function selectOne($table, $columns = [], $whereColumn, $whereValue, $whereType = "i") {
        $result = $this->select($table, $columns, $whereColumn, $whereValue, $whereType);
        
        if ($result && count($result) > 0) {
            return $result[0];
        }
        
        return false;
    }
    
    /**
     * Execute a custom query with prepared statement
     * 
     * @param string $sql The SQL query with placeholders
     * @param string $types The types of parameters
     * @param array $params The parameters to bind
     * @return array|bool The result set as an associative array or false on failure
     */
    public function query($sql, $types = "", $params = []) {
        $stmt = $this->executeQuery($sql, $types, $params);
        
        if ($stmt) {
            $result = $stmt->get_result();
            
            if ($result) {
                $data = [];
                
                while ($row = $result->fetch_assoc()) {
                    $data[] = $row;
                }
                
                $stmt->close();
                return $data;
            } else {
                // For non-SELECT queries
                $affected = $stmt->affected_rows;
                $insertId = $this->conn->insert_id;
                $stmt->close();
                
                return [
                    'affected_rows' => $affected,
                    'insert_id' => $insertId
                ];
            }
        }
        
        return false;
    }
    
    /**
     * Get the last inserted ID
     * 
     * @return int The last inserted ID
     */
    public function getLastInsertId() {
        return $this->conn->insert_id;
    }
    
    /**
     * Close the database connection
     */
    public function close() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
    
    /**
     * Destructor - closes the connection
     */
    public function __destruct() {
        $this->close();
    }
}

// Helper function to get database instance
function getDB() {
    return Database::getInstance();
}
?>