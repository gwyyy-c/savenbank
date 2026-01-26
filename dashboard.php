<?php 

session_start();


if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

$firstname = $_SESSION['user_firstname'] ?? 'User';
$lastname = $_SESSION['user_lastname'] ?? '';
$email = $_SESSION['user_lastname'] ?? '';
$login_time = $_SESSION['login_time'] ?? time();


//SESSION DURATION
$session_duration = time() - $login_time;
$minutes = floor($session_duration / 60);
$seconds = $session_duration % 60;

$userStats = [
    'account_balance' => 1000.00,
    'total_transactions' => 15,
    'is_verified' => true,
    'membership_level' => 'Gold',
];

$fullname = $firstname . ' ' . $lastname;
$initials = strtoupper(substr($firstname, 0, 1) . substr($lastname, 0, 1));

//USER STATUS
$bonus = $userStats['account_balance'] * 0.05;
$new_bal = $userStats['account_balance'] = $bonus;


// USER COUNT
$totalUsers = 0;
try {
    $pdo = new PDO("mysqql:host=$host;dbname=$dbname", $username, $hash_password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT COUNTT(*) as total FROM users");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $totalUsers = $result['total'];

} catch(PDOException $e) {
    $totalUsers = 0;   
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SAVEnBank PH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-radial-blue {
            background: radial-gradient(circle at center, #81e0e7 0%, #8f5691 100%);
        }
    </style>
</head>
<body class="bg-radial-blue min-h-screen p-6">
    
    <div class="max-w-6xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-blue-600">Welcome, <?php echo htmlspecialchars($firstname); ?>!</h1>
                    <p class="text-gray-600">Account: <?php echo htmlspecialchars($email); ?></p>
                    <p class="text-sm text-gray-500">Session duration: <?php echo $minutes; ?>m <?php echo $seconds; ?>s</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="bg-blue-600 text-white w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold">
                        <?php echo $initials; ?>
                    </div>
                    <div class="flex flex-col gap-2">
                        <a href="user_list.php" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 text-center text-sm">View Users</a>
                        <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 text-center text-sm">Logout</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-gray-600 text-sm font-medium">Account Balance</h3>
                <p class="text-3xl font-bold text-green-600">$<?php echo number_format($userStats['account_balance'], 2); ?></p>
                <p class="text-sm text-gray-500 mt-2">Type: <?php echo gettype($userStats['account_balance']); ?> (Float)</p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-gray-600 text-sm font-medium">Total Transactions</h3>
                <p class="text-3xl font-bold text-blue-600"><?php echo $userStats['total_transactions']; ?></p>
                <p class="text-sm text-gray-500 mt-2">Type: <?php echo gettype($userStats['total_transactions']); ?> (Integer)</p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-gray-600 text-sm font-medium">Total Users</h3>
                <p class="text-3xl font-bold text-purple-600"><?php echo $totalUsers; ?></p>
            </div>
        </div>

        <!-- Bonus Calculator -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Bonus Calculator</h2>
            <p class="text-gray-600 mb-2">Current Balance: $<?php echo number_format($userStats['account_balance'], 2); ?></p>
            <p class="text-gray-600 mb-2">5% Bonus: $<?php echo number_format($bonus, 2); ?></p>
            <p class="text-xl font-bold text-green-600">New Balance: $<?php echo number_format($new_balance, 2); ?></p>
            
            <div class="mt-4">
                <h3 class="font-semibold mb-2">Conditional Bonus Levels:</h3>
                <?php
                // IF-ELSEIF-ELSE demonstration
                if ($userStats['account_balance'] >= 5000) {
                    echo '<p class="text-green-600">✓ Platinum tier: 10% bonus!</p>';
                } elseif ($userStats['account_balance'] >= 2000) {
                    echo '<p class="text-blue-600">✓ Gold tier: 7% bonus!</p>';
                } elseif ($userStats['account_balance'] >= 500) {
                    echo '<p class="text-orange-600">✓ Silver tier: 5% bonus!</p>';
                } else {
                    echo '<p class="text-gray-600">✓ Bronze tier: 2% bonus!</p>';
                }
                
                // SWITCH statement demonstration
                echo '<h3 class="font-semibold mt-4 mb-2">Membership Benefits:</h3>';
                switch ($userStats['membership_level']) {
                    case 'Platinum':
                        echo '<p>• All Gold benefits plus priority support</p>';
                    case 'Gold':
                        echo '<p>• All Silver benefits plus monthly bonuses</p>';
                    case 'Silver':
                        echo '<p>• All Bronze benefits plus free transactions</p>';
                    case 'Bronze':
                        echo '<p>• Basic account features</p>';
                        break;
                    default:
                        echo '<p>• Standard features</p>';
                }

                ?>
            </div>
        </div>
    </div>
</body>
</html>