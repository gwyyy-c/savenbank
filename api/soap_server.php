<?php
header('Content-Type: text/xml; charset=utf-8');
require_once '../db_connect.php';

// DEFIN SOAP SERVICE CLASS
class AccountVerificationService {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // VERIFY CUSTOMER
    public function verifyCustomer($email, $firstName, $lastName) {
        try {
            // Query your existing database
            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            
            $result = new stdClass();
            
            if ($stmt->rowCount() > 0) {
                $result->status = 'SUCCESS';
                $result->message = 'Customer found';
                $result->accountNumber = 'ACC-' . str_pad($stmt->fetchColumn(), 6, '0', STR_PAD_LEFT);
                $result->customerId = 'CUST-' . uniqid();
            } else {
                $result->status = 'FAILED';
                $result->message = 'Customer not found';
                $result->accountNumber = null;
                $result->customerId = null;
            }
            
            return $result;
            
        } catch (Exception $e) {
            $result = new stdClass();
            $result->status = 'ERROR';
            $result->message = $e->getMessage();
            return $result;
        }
    }
}

// HANDLE SOAP REQUESTS
try {
    $options = [
        'uri' => 'http://localhost/forms/api/soap_server.php',
        'location' => 'http://localhost/forms/api/soap_server.php',
    ];
    
    $server = new SoapServer(null, $options);
    
    // CREATE PDO CONNECTION
    $service = new AccountVerificationService($pdo);
    $server->setObject($service);
    $server->handle();
    
} catch (Exception $e) {
    error_log("SOAP Server Error: " . $e->getMessage());
    echo "Error: " . $e->getMessage();
}
?>
