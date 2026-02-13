<?php ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Email Verification - SAVEnBank PH</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-lg max-w-md text-center">
        <?php if (isset($success)): ?>
            <h2 class="text-3xl font-bold text-green-600 mb-4">✓ Email Verified!</h2>
            <p class="mb-6"><?php echo htmlspecialchars($success); ?></p>
            <a href="/savenbank/login" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Go to Login
            </a>
        <?php else: ?>
            <h2 class="text-3xl font-bold text-red-600 mb-4">✗ Verification Failed</h2>
            <p class="mb-6"><?php echo htmlspecialchars($error ?? 'Unknown error'); ?></p>
            <a href="/savenbank/register" class="text-blue-600 hover:underline">Back to Register</a>
        <?php endif; ?>
    </div>
</body>
</html>



