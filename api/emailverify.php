<?php 

header('Content-Type: application/json');
require_once '../db_connect.php';

//JSON RESPONSE
function sendResponse($success, $message, $data = [], $http_code = 200) {
    http_response_code($http_code);
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit();
}

// VERIFICATION TOKEN FROM
$token = $_GET['token'] ?? '';

if (empty($token)) {
    sendResponse(false, 'Verification token is required', [], 400);
}

// FIND AND VERIFY USER
try {
    $stmt = $pdo->prepare("
        SELECT id, email, firstname, email_verified, token_expiry 
        FROM users 
        WHERE verification_token = ?
    ");
    $stmt->execute([$token]);
    
    if ($stmt->rowCount() === 0) {
        sendResponse(false, 'Invalid verification token', ['error' => 'Token not found'], 404);
    }
    
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user['email_verified'] == 1) {
        sendResponse(true, 'Email already verified', [
            'email' => $user['email'],
            'already_verified' => true
        ], 200);
    }
    
    // CHECK IF TOKEN HAS EXPIRED
    $current_time = date('Y-m-d H:i:s');
    if ($current_time > $user['token_expiry']) {
        sendResponse(false, 'Verification token has expired', [
            'error' => 'Token expired',
            'expired_at' => $user['token_expiry'],
            'email' => $user['email'],
            'message' => 'Please request a new verification email'
        ], 410);
    }
    
    // UPDATE USER
    $update_stmt = $pdo->prepare("
        UPDATE users 
        SET email_verified = 1, 
            verification_token = NULL, 
            token_expiry = NULL,
            verified_at = NOW(),
            updated_at = NOW()
        WHERE id = ?
    ");
    $update_stmt->execute([$user['id']]);
    
    // A SESSION WITH AUTO-LOGIN
    session_start();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['firstname'] = $user['firstname'];
    
    sendResponse(true, 'Email verified successfully! Your account is now active.', [
        'email' => $user['email'],
        'firstname' => $user['firstname'],
        'verified_at' => date('Y-m-d H:i:s'),
        'auto_login' => true
    ], 200);
    
} catch(PDOException $e) {
    error_log("Database error during verification: " . $e->getMessage());
    sendResponse(false, 'Database error occurred', ['error' => 'Unable to verify email'], 500);
}



?>