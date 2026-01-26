<?php 

session_start();

include 'db_connect.php';

//Variables
$errors = [];
$email = ' ';

if ($_SERVER["REQUEST_METHOD"] == "POST" && $pdo) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $email = strtoLower($email); //email are lowercase

    //VALIDATION
    if (empty($email) || empty($password)) {
        $errors[] = "Input required, fill in all the fields";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);

            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                //Password verification
                if (password_verify($hash_password, $user['hash_password'])) {
                    $_SESSION['logged_in'] = true;
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_firstname'] = $user['firstname'];
                    $_SESSION['user_lastname'] = $user['lastname'];
                    $_SESSION['login_time'] = time();

                    //REDIRECT TO THE DASHBOARD
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $errors[] = "Invalid password. Try again";
                }
            } else {
                $errors[] = "Account does not exist with this email";
            }
        } catch(PDOException $e) {
            $errors[] = "Login error: " . $e->getMessage();
        }
    }
}
                    
//
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SAVEnBank PH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-radial-blue {
            background: radial-gradient(circle at center, #81e0e7 0%, #8f5691 100%);
        }
    </style>
</head>
<body class="bg-radial-blue flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 m-10 shadow-md w-full max-w-md rounded-lg">
        <h2 class="text-4xl font-bold mb-4 text-center text-blue-600">LOGIN</h2>
        <p class="text-sm text-gray-600 text-center mb-6">Welcome back! Access your free cash!</p>
        
        <?php if (!empty($errors)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input type="email" name="email" placeholder="e.g. jdelacruz@email.com" 
                    value="<?php echo htmlspecialchars($email); ?>" required
                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 hover:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                <input type="password" name="password" required
                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 hover:border-blue-500">
            </div>

            <button type="submit" 
                class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition duration-200 font-semibold">
                Login
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-gray-600">
            Don't have an account? <a href="register.php" class="text-blue-600 hover:underline">Sign up</a>
        </p>
    </div>
</body>
</html>