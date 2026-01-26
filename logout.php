<?php
session_start();

// Store username before destroying session
$username = $_SESSION['user_firstname'] ?? 'User';
$_SESSION = [];

// DESTROYING THE SESSION
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logged Out - SAVEnBank PH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-radial-blue {
            background: radial-gradient(circle at center, #81e0e7 0%, #8f5691 100%);
        }
    </style>
</head>
<body class="bg-radial-blue flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 m-10 shadow-md w-full max-w-md rounded-lg text-center">
        <div class="mb-6">
            <svg class="mx-auto h-20 w-20 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>
        </div>
        
        <h2 class="text-4xl font-bold mb-4 text-gray-800">Logged Out</h2>
        <p class="text-gray-600 mb-6">Goodbye, <?php echo htmlspecialchars($username); ?>! Logged out.</p>
        
        <div class="space-y-3">
            <a href="login.php" class="block w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition duration-200 font-semibold">
                Login Again
            </a>
            <a href="index.php" class="block w-full bg-gray-600 text-white py-2 px-4 rounded-md hover:bg-gray-700 transition duration-200 font-semibold">
                Create New Account
            </a>
        </div>
        
        <p class="mt-6 text-sm text-gray-500">
            Your session has been cleared and all data has been secured.
        </p>
    </div>
    
    <!-- REDIRECT-->
    <script>
        setTimeout(function() {
            window.location.href = 'login.php';
        }, 5000);
    </script>
</body>
</html>