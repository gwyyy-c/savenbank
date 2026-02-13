<?php
class UserList {
    protected $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    // GET ALL USER DETAILS
    public function getAll() {
        try {
            $stmt = $this->db->query("
                SELECT id, firstname, lastname, email, email_verified, created_at 
                FROM users 
                ORDER BY created_at DESC
            ");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [];
        }
    }
   
    public function getPaginated($page = 1, $perPage = 20) {
        try {
            $offset = ($page - 1) * $perPage;
            
            $stmt = $this->db->prepare("
                SELECT id, firstname, lastname, email, email_verified, created_at 
                FROM users 
                ORDER BY created_at DESC 
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$perPage, $offset]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [];
        }
    }
    
    // USER TOTAL COUNT
    public function getCount() {
        try {
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM users");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return intval($result['total'] ?? 0);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return 0;
        }
    }
    
    // USER POSITION AND LATEST
    public function getUserPosition($email) {
        try {
            $stmt = $this->db->prepare("
                SELECT COUNT(*) as position 
                FROM users 
                WHERE created_at <= (SELECT created_at FROM users WHERE email = ?)
            ");
            $stmt->execute([$email]);
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return intval($result['position'] ?? 0);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return 0;
        }
    }
    
    public function getLatest() {
        try {
            $stmt = $this->db->query("
                SELECT id, firstname, lastname, email, created_at 
                FROM users 
                ORDER BY created_at DESC 
                LIMIT 1
            ");
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return null;
        }
    }
    
   // GET VERIFIED USERS
    public function getVerifiedUsers() {
        try {
            $stmt = $this->db->query("
                SELECT id, firstname, lastname, email, created_at 
                FROM users 
                WHERE email_verified = 1 
                ORDER BY created_at DESC
            ");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [];
        }
    }
    
   // GET UNVERIFIED USERS
    public function getUnverifiedUsers() {
        try {
            $stmt = $this->db->query("
                SELECT id, firstname, lastname, email, created_at 
                FROM users 
                WHERE email_verified = 0 
                ORDER BY created_at DESC
            ");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [];
        }
    }
}

?>
