<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' - SAVEnBank PH' : 'SAVEnBank PH'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .bg-radial-blue {
            background: radial-gradient(circle at center, #81e0e7 0%, #8f5691 100%);
        }
        .gradient-text {
            background: linear-gradient(135deg, #2563eb 0%, #8f5691 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .nav-link {
            position: relative;
            color: #1f2937;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .nav-link:hover {
            color: #2563eb;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, #2563eb 0%, #8f5691 100%);
            transition: width 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
    </style>
</head>
<body>
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <div class="bg-radial-blue text-white px-4 py-2 rounded-lg font-bold text-xl">
                        <i class="fas fa-piggy-bank mr-2"></i>SAVENBank PH
                    </div>
                </div>

                <!-- NavBar-->
                <div class="hidden md:flex items-left space-x-8">
                    <a href="<?php echo isset($_SESSION['logged_in']) ? '/forms/views/dashboard/dashboard.php' : '/forms/views/auth/login.php'; ?>" class="nav-link">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </div>

                <!-- Auth Buttons -->
                <div class="flex items-center space-x-4">
                    <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
                        <div class="hidden sm:flex items-center space-x-4">
                            <span class="text-sm text-gray-600">
                                Welcome, <strong><?php echo htmlspecialchars($_SESSION['user_firstname'] ?? 'User'); ?></strong>
                            </span>
                            <div class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-lg">
                                <?php 
                                    $first = isset($_SESSION['user_firstname']) ? substr($_SESSION['user_firstname'], 0, 1) : 'U';
                                    $last = isset($_SESSION['user_lastname']) ? substr($_SESSION['user_lastname'], 0, 1) : 'S';
                                    echo strtoupper($first . $last);
                                ?>
                            </div>
                        </div>
                        <a href="/forms/logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition duration-200">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </a>
                    <?php else: ?>
                        <a href="/forms/views/auth/login.php" class="text-blue-600 hover:text-blue-700 font-semibold transition duration-200">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login
                        </a>
                        <a href="/forms/views/auth/register.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200">
                            <i class="fas fa-user-plus mr-2"></i>Sign Up
                        </a>
                    <?php endif; ?>
                </div>
            </div>
    </nav>

    <!-- Toggle Script -->
    <script>
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
