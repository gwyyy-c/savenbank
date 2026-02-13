<?php

function verificationToken($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

// SEND JSON RESPONSE --> API 
function sendResponse($success = true, $message = '', $data = [], $statusCode = 200) {
    http_response_code($statusCode);
    
    $response = [
        'success' => $success,
        'message' => $message,
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    header('Content-Type: application/json');
    echo json_encode($response, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit();
}

// SANITIZE INPUTS
function sanitizeInput($input, $type = 'string') {
    $input = trim($input);
    
    switch ($type) {
        case 'email':
            return filter_var($input, FILTER_SANITIZE_EMAIL);
        case 'string':
            return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        case 'number':
            return filter_var($input, FILTER_SANITIZE_NUMBER_INT);
        case 'url':
            return filter_var($input, FILTER_SANITIZE_URL);
        default:
            return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    }
}

// CHECK EMAIL
function emailExists($email, $pdo) {
    try {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        return false;
    }
}

// GENERATE ACC NUMBER
function generateAccountNumber() {
    return 'ACC' . date('Y') . rand(100000, 999999);
}

// GENERATE CUSTOMER ID
function generateCustomerID() {
    return 'CUST' . time() . rand(1000, 9999);
}


function redirectWithMessage($location, $message, $type = 'success') { // REDIRECT
    $_SESSION['redirect_message'] = $message;
    $_SESSION['message_type'] = $type;
    header("Location: " . $location);
    exit();
}

// DISPLAY A MESSAGE
function getFlashMessage() {
    if (isset($_SESSION['redirect_message'])) {
        $message = $_SESSION['redirect_message'];
        $type = $_SESSION['message_type'] ?? 'success';
        unset($_SESSION['redirect_message']);

        unset($_SESSION['message_type']);
        
        return [
            'message' => $message,
            'type' => $type
        ];
    }
    return null;
}


function formatDate($date, $format = 'M d, Y') {
    try {
        $dateObj = new DateTime($date);
        return $dateObj->format($format);
    } catch (Exception $e) {
        return $date;
    }
}

// DISPLAY USER INITIALS
function getUserInitials($firstname, $lastname) {
    $first = strtoupper(substr($firstname, 0, 1));
    $last = strtoupper(substr($lastname, 0, 1));
    return $first . $last;
}


function isSessionValid() {
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        return false;
    }
    
    if (!isset($_SESSION['login_time'])) {
        return false;
    }
    
    // Check session timeout (1 hour)
    $elapsed = time() - $_SESSION['login_time'];
    if ($elapsed > 3600) {
        session_destroy();
        return false;
    }
    
    return true;
}

//  REQUIRE LOGIN
function requireLogin() {
    if (!isSessionValid()) {
        header("Location: /forms/views/auth/login.php");
        exit();
    }
}

// CHECK IF ALREADY LOGIN
function isLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

?>
