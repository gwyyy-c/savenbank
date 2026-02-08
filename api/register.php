<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Header: Content-Type');


if ($_SERVER ['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once '../db_connect.php';

function sendVerificationEmail($email, $firstname, $verification_token) {
    $subject = "Verify your SAVEnBank account";
    $verification_link = "http://localhost/forms/api/emailverify.php?token=" . $verification_token;

    $message = " 
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #81e0e7 0%, #8f5691 100%); color: white; padding: 20px; text-align: center; }
            .content { background: #f9f9f9; padding: 30px; }
            .button { display: inline-block; padding: 12px 30px; background: #2563eb; color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
            .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>Welcome to SAVEnBank PH!</h1>
            </div>
            <div class='content'>
                <p>Hello <strong>{$firstname}</strong>,</p>
                <p>Thank you for registering with SAVEnBank PH. To complete your registration and activate your account, please verify your email address by clicking the button below:</p>
                <p style='text-align: center;'>
                    <a href='{$verification_link}' class='button'>Verify Email Address</a>
                </p>
                <p>Or copy and paste this link into your browser:</p>
                <p style='word-break: break-all; background: #e9ecef; padding: 10px; border-radius: 5px;'>{$verification_link}</p>
                <p><strong>This verification link will expire in 24 hours.</strong></p>
                <p>If you didn't create an account with SAVEnBank PH, please ignore this email.</p>
            </div>
            <div class='footer'>
                <p>&copy; 2026 SAVEnBank PH. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html> 
    ";

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: SAVEnBank PH <noreply@savenbank.ph>" . "\r\n";

    // SEND EMAIL
    $sent = mail($email, $subject, $message, $headers);

    return $sent;
}

// VALIDATE EMAIL (USING ABSTRACT API)
function validateEmailWithAPI($email) {
    $api_key = 'd242f654f9a34e7d8bcc42c08ab374d6';
    
    if ($api_key === 'd242f654f9a34e7d8bcc42c08ab374d6') {
        return [
            'is_valid' => true,
            'message' => 'Email validation API not configured',
            'quality_score' => 0.85
        ];
    }
    
    $url = "https://emailreputation.abstractapi.com/v1/?api_key=d242f654f9a34e7d8bcc42c08ab374d6&email=" . urlencode($email);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code !== 200 || !$response) {
        return [
            'is_valid' => true,
            'message' => 'Email validation service unavailable',
            'quality_score' => 0.5
        ];
    }
    
    // CHECKS IF (1) EMAIL CAN RECEIVE MESSAGE, (2) IS IN CORRECT FORMAT, AND (3) IS A TEMPORARY EMAIL
    $data = json_decode($response, true);
    
    if (!is_array($data)) {
        return [
            'is_valid' => true,
            'message' => 'Email validation response invalid',
            'quality_score' => 0.5
        ];
    }
    
    $is_valid = (
        ($data['deliverability'] ?? null) === 'DELIVERABLE' &&
        ($data['is_valid_format']['value'] ?? false) === true &&
        ($data['is_disposable_email']['value'] ?? false) === false
    );
    
    return [
        'is_valid' => $is_valid,
        'message' => $is_valid ? 'Email validated successfully' : 'Invalid or disposable email address',
        'quality_score' => $data['quality_score'] ?? 0,
        'is_disposable' => $data['is_disposable_email']['value'] ?? false,
        'details' => $data
    ];
}

// VERIFY CUSTOMER ACCOUNT WITH SOAP/WSDL
function verifyCISAccountWithSOAP($email, $firstname, $lastname) {
    try {
        // CALL SOAP SERVICE WITH NULL WSDL
        $client = new SoapClient(null, [
            'uri' => 'http://localhost/forms/api/soap_server.php',
            'location' => 'http://localhost/forms/api/soap_server.php',
            'trace' => 1,
            'exceptions' => true
        ]);
        
        // CALL YOUR SOAP SERVICE METHOD
        $response = $client->verifyCustomer([
            'email' => $email,
            'firstName' => $firstname,
            'lastName' => $lastname
        ]);
        
        // CHECK RESPONSE
        if ($response->status === 'SUCCESS') {
            return [
                'is_verified' => true,
                'account_number' => $response->accountNumber,
                'customer_id' => $response->customerId,
                'message' => $response->message
            ];
        } else {
            return [
                'is_verified' => false,
                'message' => $response->message,
                'account_number' => null,
                'customer_id' => null
            ];
        }
        
    } catch (SoapFault $e) {
        error_log("SOAP Error: " . $e->getMessage());
        return [
            'is_verified' => false,
            'message' => 'SOAP service error: ' . $e->faultstring,
            'account_number' => null,
            'customer_id' => null
        ];
    } catch (Exception $e) {
        error_log("Verification Error: " . $e->getMessage());
        return [
            'is_verified' => false,
            'message' => 'Verification service unavailable',
            'account_number' => null,
            'customer_id' => null
        ];
    }
}

// UNIQUE TOKEN VERIFICATION
function verificationToken() {
    return bin2hex(random_bytes(32)); 
}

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

// REQUIRE POST FOR API SUBMISSIONS
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die(json_encode(["success" => false, "message" => "Sorry, method not allowed. Use POST."], JSON_UNESCAPED_SLASHES));
}

// READ RAW INPUT AND TRY JSON FIRST (STRIP BOM IF PRESENT)
$raw = file_get_contents('php://input');
$raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
$data = null;

if ($raw !== null && $raw !== '') {
    $data = json_decode($raw, true);

    // IF JSON FAILED, TRY PARSING AS QUERY STRING (FORM-ENCODED RAW)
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

// VERIFY CUSTOMER ACCOUNT WITH SOAP API
$soapVerification = verifyCISAccountWithSOAP($email, $firstname, $lastname);

if (!$soapVerification['is_verified']) {
    sendResponse(false, 'Account verification failed', [
        'errors' => ['Could not verify your account: ' . $soapVerification['message']],
        'verification_details' => $soapVerification
    ], 422);
}

// STORE ACCOUNT DETAILS FROM SOAP RESPONSE
$account_number = $soapVerification['account_number'];
$customer_id = $soapVerification['customer_id'];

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
                    account_number = ?,
                    customer_id = ?,
                    updated_at = NOW()
                    WHERE email = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$firstname, $lastname, $hashed_password, $verification_token, $token_expiry, $account_number, $customer_id, $email]);
            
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
    
    $sql = "INSERT INTO users (firstname, lastname, email, hash_password, verification_token, token_expiry, account_number, customer_id, email_verified, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, NOW())";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$firstname, $lastname, $email, $hashed_password, $verification_token, $token_expiry, $account_number, $customer_id]);
    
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
        'account_number' => $account_number,
        'customer_id' => $customer_id,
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