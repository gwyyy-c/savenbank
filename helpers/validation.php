<?php

// VALIDATE INPUTS (Firstname, Lastname, email, password)
function validateFirstname($firstname) {
    if (empty($firstname)) {
        return "First name is required";
    }
    if (strlen($firstname) < 2) {
        return "First name must be at least 2 characters";
    }
    if (strlen($firstname) > 50) {
        return "First name cannot exceed 50 characters";
    }
    if (!preg_match("/^[a-zA-Z\s'-]+$/", $firstname)) {
        return "First name contains invalid characters";
    }
    return null; // VALID
}

function validateLastname($lastname) {
    if (empty($lastname)) {
        return "Last name is required";
    }
    if (strlen($lastname) < 2) {
        return "Last name must be at least 2 characters";
    }
    if (strlen($lastname) > 50) {
        return "Last name cannot exceed 50 characters";
    }
    if (!preg_match("/^[a-zA-Z\s'-]+$/", $lastname)) {
        return "Last name contains invalid characters";
    }
    return null; 
}

function validateEmail($email) {
    if (empty($email)) {
        return "Email is required";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid email format";
    }
    if (strlen($email) > 255) {
        return "Email is too long";
    }
    return null; 
}

function validatePassword($password) {
    if (empty($password)) {
        return "Password is required";
    }
    if (strlen($password) < 12) {
        return "Password must be at least 12 characters";
    }
    if (strlen($password) > 128) {
        return "Password is too long";
    }
    if (!preg_match('/[A-Z]/', $password)) {
        return "Password must contain at least one uppercase letter";
    }
    if (!preg_match('/[a-z]/', $password)) {
        return "Password must contain at least one lowercase letter";
    }
    if (!preg_match('/[0-9]/', $password)) {
        return "Password must contain at least one number";
    }
    if (!preg_match('/[!@#$%^&*()_+\-=\[\]{};:\'",.<>?\/\\|`~]/', $password)) {
        return "Password must contain at least one special character";
    }
    return null; 
}


function validatePasswordMatch($password, $confirm_password) {
    if ($password !== $confirm_password) {
        return "Passwords do not match";
    }
    return null; 
}

// VALIDATE DATA
function validateRegistrationData($data) {
    $errors = [];
    
    $firstnameError = validateFirstname($data['firstname'] ?? '');
    if ($firstnameError) {
        $errors[] = $firstnameError;
    }
    
    $lastnameError = validateLastname($data['lastname'] ?? '');
    if ($lastnameError) {
        $errors[] = $lastnameError;
    }
    
    $emailError = validateEmail($data['email'] ?? '');
    if ($emailError) {
        $errors[] = $emailError;
    }
    
    $passwordError = validatePassword($data['password'] ?? '');
    if ($passwordError) {
        $errors[] = $passwordError;
    }
    
    // VALIDATE PASSWORD MATCH
    if (!($data['password'] ?? '') || !($data['confirm_password'] ?? '')) {
        $errors[] = "Both password fields are required";
    } else {
        $matchError = validatePasswordMatch($data['password'], $data['confirm_password']);
        if ($matchError) {
            $errors[] = $matchError;
        }
    }
    
    return $errors;
}


function validateLoginData($email, $password) {
    $errors = [];
    
    if (empty($email) || empty($password)) {
        $errors[] = "Email and password are required";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    return $errors;
}


function sanitizeAndValidate($data) {
    $sanitized = [];
    
    foreach ($data as $key => $value) {
        if (is_array($value)) {
            $sanitized[$key] = sanitizeAndValidate($value);
        } else {
            $sanitized[$key] = htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
        }
    }
    
    return $sanitized;
}

?>
