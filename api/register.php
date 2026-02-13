<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Header: Content-Type');

require_once '../config/config.php';
require_once '../config/db_connect.php';
require_once '../helpers/functions.php';
require_once '../helpers/email.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// REQUIRE POST FOR API SUBMISSIONS
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Sorry, method not allowed. Use POST.', [], 405);
}

// READ RAW INPUT AND TRY JSON
$raw = file_get_contents('php://input');
$raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
$data = null;

if ($raw !== null && $raw !== '') {
    $data = json_decode($raw, true);

    // IF JSON FAILED, TRY PARSING AS QUERY STRING 
    if (json_last_error() !== JSON_ERROR_NONE) {
        parse_str($raw, $parsed);
        if (!empty($parsed)) {
            $data = $parsed;
        } else {
            // LOG RAW INPUT FOR DEBUGGING AND RETURN A CLEAR ERROR
            @file_put_contents(__DIR__ . '/debug_input.log', date('c') . " INVALID_JSON_RAW:[" . substr($raw, 0, 2000) . "]" . PHP_EOL, FILE_APPEND);
            sendResponse(false, 'Invalid JSON format', [], 400);
        }
    }

} else {
    // FALLBACK TO $_POST WHEN NO RAW BODY (FORM SUBMISSIONS FROM BROWSER)
    if (!empty($_POST)) {
        $data = $_POST;
    } else {
        sendResponse(false, 'No input provided', [], 400);
    }
}

// SANITIZE AND VALIDATION
$firstname = trim($data['firstname'] ?? '');
$lastname = trim($data['lastname'] ?? '');
$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');
$confirm_password = trim($data['confirm_password'] ?? '');

$errors = [];

if (empty($firstname)) {
    $errors[] = "First name is required";
} elseif (strlen($firstname) < 2) {
    $errors[] = "First name must be at least 2 characters";
}

if (empty($lastname)) {
    $errors[] = "Last name is required";
}

if (empty($email)) {
    $errors[] = "Email is required";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format";
}

if (empty($password)) {
    $errors[] = "Password is required";
} elseif (strlen($password) < 12) {
    $errors[] = "Password must be at least 12 characters";
} elseif ($password !== $confirm_password) {
    $errors[] = "Passwords do not match";
}

if (!empty($errors)) {
    sendResponse(false, 'Validation failed', ['errors' => $errors], 422);
}

// VALIDATE EMAIL USING ABSTRACT API
$emailValidation = validateEmailWithAPI($email);

if (!$emailValidation['is_valid']) {
    sendResponse(false, $emailValidation['message'], [
        'errors' => ['Email validation failed: ' . $emailValidation['message']],
        'validation_details' => $emailValidation
    ], 422);
}

// CHECK IF EMAIL ALREADY EXISTS
try {
    $stmt = $pdo->prepare("SELECT id, email_verified FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // ALLOW RE-REGISTRATION IF EMAIL EXIST BUT NOT YET VERIFIED
        if ($user['email_verified'] == 0) {
            $verification_token = verificationToken();
            $token_expiry = date('Y-m-d H:i:s', strtotime('+24 hours'));
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // UPDATE USERS IN DB (FOR VERIFICATION)
            $sql = "UPDATE users SET 
                    firstname = ?, 
                    lastname = ?, 
                    hash_password = ?, 
                    verification_token = ?, 
                    token_expiry = ?,
                    updated_at = NOW()
                    WHERE email = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$firstname, $lastname, $hashed_password, $verification_token, $token_expiry, $email]);
            
            // SEND VERIFICATION EMAIL
            $emailSent = sendVerificationEmail($email, $firstname, $verification_token);
            
            sendResponse(true, 'Account updated. Please check your email to verify your account.', [
                'email' => $email,
                'email_sent' => $emailSent,
                'message' => 'A verification link has been sent to your email address.'
            ], 200);
        } else {
            sendResponse(false, 'Email already exists and is verified', ['errors' => ['This email is already registered and verified']], 409);
        }
    }
    
    // NEW USER WITH THE VERIFICATION TOKEN
    $verification_token = verificationToken();
    $token_expiry = date('Y-m-d H:i:s', strtotime('+24 hours'));
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (firstname, lastname, email, hash_password, verification_token, token_expiry, email_verified, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, 0, NOW())";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$firstname, $lastname, $email, $hashed_password, $verification_token, $token_expiry]);
    
    $user_id = $pdo->lastInsertId();
    
    $emailSent = sendVerificationEmail($email, $firstname, $verification_token);
    
    if (!$emailSent) {
        error_log("Failed to send verification email to: " . $email);
    }
    
    sendResponse(true, 'Account created successfully. Please check your email to verify your account.', [
        'user_id' => $user_id,
        'email' => $email,
        'firstname' => $firstname,
        'lastname' => $lastname,
        'email_sent' => $emailSent,
        'verification_required' => true,
        'message' => 'A verification link has been sent to your email address. Please verify within 24 hours.'
    ], 201);
    
} catch(PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    sendResponse(false, 'Database error occurred', ['errors' => ['Unable to create account']], 500);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAVEnBank PH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-radial-blue {
            background: radial-gradient(circle at center, #81e0e7 0%, #8f5691 100%);
        }
    </style>
</head>
<body class="bg-radial-blue flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 m-10 shadow-md w-full h-full max-w-md rounded-lg">
        <h2 class="text-4xl font-bold mb-4 text-center text-blue-600">SIGN UP</h2>
        <p class="text-sm text-gray-600 text-center justify-center mb-6">Join us today and get your free cash!</p>
        
        <?php if (!empty($errors)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                    <input type="text" name="firstname" placeholder="e.g. Juan" 
                        value="<?php echo htmlspecialchars($firstname ?? ''); ?>" required
                        class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 hover:border-blue-500">
              
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                    <input type="text" name="lastname" placeholder="e.g. Dela Cruz" 
                        value="<?php echo htmlspecialchars($lastname ?? ''); ?>" required 
                        class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 hover:border-blue-500">
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" placeholder="e.g. jdelacruz@email.com" 
                        value="<?php echo htmlspecialchars($email ?? ''); ?>" required 
                        class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 hover:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Create your Password</label>
                    <input type="password" name="password" required 
                        class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 hover:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Confirm your Password</label>
                    <input type="password" name="confirm_password" required 
                        class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 hover:border-blue-500">
                </div>
            </div>

            <button type="submit" 
                class="w-full bg-blue-600 text-white mt-4 py-2 px-4 rounded-md hover:bg-blue-700 transition duration-200 font-semibold">
                Create account
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-gray-600">
            Already have an account? <a href="login.php" class="text-blue-600 hover:underline">Login</a>
        </p>
    </div>
</body>
</html>