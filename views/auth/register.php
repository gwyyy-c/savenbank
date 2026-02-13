<?php
require_once '../../views/layouts/header.php'; 

// session_start();

require_once '../../config/config.php';
require_once '../../config/db_connect.php';
require_once '../../helpers/functions.php';
require_once '../../helpers/email.php';
require_once '../../helpers/validation.php';

$errors = [];
$success = '';
$firstname = '';
$lastname = '';
$email = '';
$password = '';
$confirm_password = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // SANITIZE AND VALIDATE
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    // VALIDATION CHECKS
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

    // IF NO VALIDATION ERRORS, PROCEED WITH REGISTRATION
    if (empty($errors)) {
        try {
            // CHECK IF EMAIL ALREADY EXISTS
            $stmt = $pdo->prepare("SELECT id, email_verified FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // ALLOW RE-REGISTRATION IF EMAIL EXIST BUT NOT YET VERIFIED
                if ($user['email_verified'] == 0) {
                    $verification_token = verificationToken();
                    $token_expiry = date('Y-m-d H:i:s', strtotime('+24 hours'));
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    
                    // UPDATE USER IN DB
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
                    sendVerificationEmail($email, $firstname, $verification_token);
                    $success = 'Account updated. Please check your email to verify your account.';
                } else {
                    $errors[] = "This email is already registered and verified";
                }
            } else {
                // CREATE NEW USER
                $verification_token = verificationToken();
                $token_expiry = date('Y-m-d H:i:s', strtotime('+24 hours'));
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                $sql = "INSERT INTO users (firstname, lastname, email, hash_password, verification_token, token_expiry, email_verified, created_at) 
                        VALUES (?, ?, ?, ?, ?, ?, 0, NOW())";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$firstname, $lastname, $email, $hashed_password, $verification_token, $token_expiry]);
                
                // SEND VERIFICATION EMAIL
                sendVerificationEmail($email, $firstname, $verification_token);
                $success = 'Account created successfully. Please check your email to verify your account.';
                
                // RESET FORM
                $firstname = '';
                $lastname = '';
                $email = '';
                $password = '';
                $confirm_password = '';
            }
        } catch(PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            $errors[] = "An error occurred while creating your account. Please try again.";
        }
    }
}
?>

<div class="bg-radial-blue flex items-center justify-center min-h-screen">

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
                        <!-- HTMLSPECIALCHARS IS A SECURITY FUNCTION -->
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
</div>

<?php require_once '../../views/layouts/footer.php'; ?>