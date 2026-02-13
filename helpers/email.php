<?php

// SEND VERIFICATION EMAIL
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
    // $sent = mail($email, $subject, $message, $headers);

    // return $sent;
}

// VALIDATE EMAIL (USING ABSTRACT API)
function validateEmailWithAPI($email) {
    $api_key = getenv('EMAIL_VALIDATION_API_KEY') ?: '';
    
    if (empty($api_key)) {
        return [
            'is_valid' => true,
            'message' => 'Email validation API not configured',
            'quality_score' => 0.85
        ];
    }
    
    $url = "https://emailreputation.abstractapi.com/v1/?api_key=" . urlencode($api_key) . "&email=" . urlencode($email);
    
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

?>
