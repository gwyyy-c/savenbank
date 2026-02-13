<?php 

class User {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    // Find user by email
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Create new user
    public function create($data) {
        $sql = "INSERT INTO users (firstname, lastname, email, hash_password) 
                VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['firstname'],
            $data['lastname'],
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT)
        ]);
    }
}

?>