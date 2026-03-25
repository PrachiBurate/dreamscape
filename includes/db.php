<?php
require_once 'config.php';

class Database {
    private $conn;
    
    public function __construct() {
        try {
            $this->conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
    
    public function getConnection() {
        return $this->conn;
    }
    
    public function query($sql, $params = []) {
        try {
            // Log the SQL query and parameters
            error_log("Executing SQL: $sql | Params: " . json_encode($params));
            
            $stmt = $this->conn->prepare($sql);
            
            // Bind each parameter individually
            foreach ($params as $key => $value) {
                $type = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
                
                // Handle both named parameters and question marks
                if (is_string($key)) {
                    $stmt->bindValue(":$key", $value, $type);
                } else {
                    $stmt->bindValue($key + 1, $value, $type);
                }
            }
            
            if (!$stmt->execute()) {
                $errorInfo = $stmt->errorInfo();
                error_log("SQL Query Failed: $sql | Error: " . $errorInfo[2]);
                throw new PDOException($errorInfo[2]);
            }
            return $stmt;
        } catch (PDOException $e) {
            error_log("SQL Query Error: $sql | Error: " . $e->getMessage());
            throw $e;
        }
    }

    public function select($sql, $params = []) {
        // Log select queries
        error_log("Select Query: $sql | Params: " . json_encode($params));
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function selectOne($sql, $params = []) {
        // Log selectOne queries
        error_log("SelectOne Query: $sql | Params: " . json_encode($params));
        $stmt = $this->query($sql, $params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function insert($table, $data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        $this->query($sql, $data);
        
        return $this->conn->lastInsertId();
    }
    
    public function update($table, $data, $where, $whereParams = []) {
        // Log the data being updated
        error_log("Update Data for table $table: " . json_encode($data));
        
        $set = [];
        foreach (array_keys($data) as $column) {
            $set[] = "{$column} = :{$column}";
        }
        
        $sql = "UPDATE {$table} SET " . implode(', ', $set) . " WHERE {$where}";
        
        $params = array_merge($data, $whereParams);
        $this->query($sql, $params);
    }
    
    public function delete($table, $where, $params = []) {
        $sql = "DELETE FROM {$table} WHERE {$where}";
        
        try {
            $stmt = $this->query($sql, $params);
            return $stmt->rowCount(); // Return number of affected rows
        } catch (PDOException $e) {
            error_log("Database delete error: " . $e->getMessage());
            throw $e;
        }
    }
}

$db = new Database();
?>