<?php 
require_once __DIR__ . '/../models/user.php';

class AuthController {
    private $userModel;
    
    public function __construct($database) {
        $this->userModel = new User($database);
    }
    
    // VALIDATE USER INPUT
    private function validate($data) {
        $errors = [];
        
        if (empty($data['firstname']) || strlen($data['firstname']) < 2) {
            $errors[] = "First name must be at least 2 characters";
        }
        if (empty($data['lastname']) || strlen($data['lastname']) < 2) {
            $errors[] = "Last name must be at least 2 characters";
        }
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format";
        }
        if (empty($data['password']) || strlen($data['password']) < 12) {
            $errors[] = "Password must be at least 12 characters";
        }
        if (($data['password'] ?? '') !== ($data['confirm_password'] ?? '')) {
            $errors[] = "Passwords do not match";
        }
        
        return $errors;
    }
    
    // HANDLES REGISTRATION
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = $this->validate($_POST);
            
            if (empty($errors)) {
                $sanitized = [
                    'firstname' => htmlspecialchars($_POST['firstname']),
                    'lastname' => htmlspecialchars($_POST['lastname']),
                    'email' => filter_var($_POST['email'], FILTER_SANITIZE_EMAIL),
                    'password' => $_POST['password']
                ];
                
                $this->userModel->create($sanitized);
                header('Location: /success');
                exit();
            } else {
                require_once __DIR__ . '/../views/auth/register.php';
            }
        } else {
            require_once __DIR__ . '/../views/auth/register.php';
        }
    }
}

?>