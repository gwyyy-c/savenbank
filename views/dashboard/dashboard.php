<?php

session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../auth/login.php");
    exit();
}

// LOAD DATABASE CONNECTION
require_once '../../config/config.php';
require_once '../../config/db_connect.php';
require_once '../../helpers/functions.php';
require_once '../../views/layouts/header.php';

$firstname = $_SESSION['user_firstname'] ?? 'User';
$lastname = $_SESSION['user_lastname'] ?? '';
$email = $_SESSION['user_email'] ?? '';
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
$new_bal = $userStats['account_balance'] + $bonus;


// USER COUNT
$totalUsers = 0;
try {
    if (isset($pdo) && $pdo instanceof PDO) {
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $totalUsers = (int)($result['total'] ?? 0);
    } elseif (isset($host, $dbname, $username, $password)) {
        // Fallback: try to create a local PDO if credentials are available
        $localPdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $localPdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $localPdo->query("SELECT COUNT(*) as total FROM users");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $totalUsers = (int)($result['total'] ?? 0);
    } else {
        $totalUsers = 0;
    }

} catch(PDOException $e) {
    error_log('Dashboard DB error: ' . $e->getMessage());
    $totalUsers = 0;
}


?>

<main class="bg-radial-blue min-h-screen p-6">
    
    <div class="max-w-6xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-blue-600">Welcome, <?php echo htmlspecialchars($firstname); ?>!</h1>
                    <p class="text-gray-600">Account: <?php echo htmlspecialchars($fullname); ?></p>
                    <p class="text-sm text-gray-500">Session duration: <?php echo $minutes; ?>m <?php echo $seconds; ?>s</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="bg-blue-600 text-white w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold">
                        <?php echo $initials; ?>
                    </div>
                    <div class="flex flex-col gap-2">
                        <a href="user_list.php" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 text-center text-sm">View Users</a>
                        <a href="../../logout.php" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 text-center text-sm">Logout</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-gray-600 text-sm font-medium">Account Balance</h3>
                <p class="text-3xl font-bold text-green-600">$<?php echo number_format($userStats['account_balance'], 2); ?></p>
                <p class="text-sm text-gray-500 mt-2">Type: <?php echo gettype($userStats['account_balance']); ?> </p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-gray-600 text-sm font-medium">Total Transactions</h3>
                <p class="text-3xl font-bold text-blue-600"><?php echo $userStats['total_transactions']; ?></p>
                <p class="text-sm text-gray-500 mt-2">Type: <?php echo gettype($userStats['total_transactions']); ?> </p>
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
            <p class="text-xl font-bold text-green-600">New Balance: $<?php echo number_format($new_bal, 2); ?></p>
            
            <div class="mt-4">
                <h3 class="font-semibold mb-2">Your Bonus Status:</h3>
                <?php
                // HIERARCHY 
                if ($userStats['account_balance'] >= 5000) {
                    echo '<p class="text-green-600">✓ Platinum tier: 10% bonus!</p>';
                } elseif ($userStats['account_balance'] >= 2000) {
                    echo '<p class="text-blue-600">✓ Gold tier: 7% bonus!</p>';
                } elseif ($userStats['account_balance'] >= 500) {
                    echo '<p class="text-orange-600">✓ Silver tier: 5% bonus!</p>';
                } else {
                    echo '<p class="text-gray-600">✓ Bronze tier: 2% bonus!</p>';
                }
                
                echo '<h3 class="font-semibold mt-4 mb-2">Membership Benefits:</h3>';
                switch ($userStats['membership_level']) {
                    case 'Platinum':
                        echo '<p>• All Gold benefits plus priority support</p>';
                        break;
                    case 'Gold':
                        echo '<p>• All Silver benefits plus monthly bonuses</p>';
                        break;
                    case 'Silver':
                        echo '<p>• All Bronze benefits plus free transactions</p>';
                        break;
                    case 'Bronze':
                        echo '<p>• Basic account features</p>';
                        break;
                    default:
                        echo '<p>• Standard features</p>';
                        break;
                }

                ?>
            </div>
        </div>
    </div>
</main>
<?php require_once '../../views/layouts/footer.php'; ?>
