<?php

class Transaction {
    protected $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    /**
     * Create a new transaction
     */
    public function create($data) {
        try {
            $sql = "INSERT INTO transactions (user_id, type, amount, description, status, created_at) 
                    VALUES (?, ?, ?, ?, ?, NOW())";
            $stmt = $this->db->prepare($sql);
            
            return $stmt->execute([
                $data['user_id'] ?? null,
                $data['type'] ?? 'unknown',
                $data['amount'] ?? 0,
                $data['description'] ?? '',
                $data['status'] ?? 'pending'
            ]);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get transactions by user ID
     */
    public function getByUserId($userId) {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM transactions 
                WHERE user_id = ? 
                ORDER BY created_at DESC
            ");
            $stmt->execute([$userId]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get all transactions
     */
    public function getAll() {
        try {
            $stmt = $this->db->query("SELECT * FROM transactions ORDER BY created_at DESC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get transaction by ID
     */
    public function getById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM transactions WHERE id = ?");
            $stmt->execute([$id]);
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Update transaction
     */
    public function update($id, $data) {
        try {
            $sql = "UPDATE transactions SET ";
            $params = [];
            $updates = [];
            
            if (isset($data['status'])) {
                $updates[] = "status = ?";
                $params[] = $data['status'];
            }
            
            if (isset($data['description'])) {
                $updates[] = "description = ?";
                $params[] = $data['description'];
            }
            
            if (empty($updates)) {
                return false;
            }
            
            $sql .= implode(", ", $updates) . " WHERE id = ?";
            $params[] = $id;
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($params);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete transaction
     */
    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM transactions WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }
}

?>
