<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

include 'db_config.php';

$users = [];
$error = "";

try {
    $stmt = $conn->query("SELECT id, firstname, lastname, email, created_at FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}

// Get current user info
$currentUserEmail = $_SESSION['user_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User List - SAVEnBank PH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-radial-blue {
            background: radial-gradient(circle at center, #81e0e7 0%, #8f5691 100%);
        }
    </style>
</head>
<body class="bg-radial-blue min-h-screen p-6">
    
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-blue-600">User List</h1>
                    <p class="text-gray-600">Total Users: <?php echo count($users); ?></p>
                </div>
                <div class="flex gap-2">
                    <a href="dashboard.php" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Back to Dashboard</a>
                    <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Logout</a>
                </div>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- User Table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Initials</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registered</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php 
                        // LOOP through users array
                        if (count($users) > 0):
                            foreach ($users as $index => $user): 
                                // STRING METHODS
                                $fullname = $user['firstname'] . ' ' . $user['lastname']; // Concatenation
                                $initials = strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1));
                                $formattedDate = date('M d, Y', strtotime($user['created_at']));
                                
                                // CONDITIONAL - Check if current user
                                $isCurrentUser = ($user['email'] === $currentUserEmail);
                                $rowClass = $isCurrentUser ? 'bg-blue-50' : '';
                        ?>
                            <tr class="<?php echo $rowClass; ?> hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    #<?php echo $user['id']; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold">
                                                <?php echo $initials; ?>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                <?php echo htmlspecialchars($fullname); ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo htmlspecialchars($user['email']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold">
                                    <?php echo $initials; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo $formattedDate; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if ($isCurrentUser): ?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            You
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                            Member
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php 
                            endforeach;
                        else:
                        ?>
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                    No users found
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-gray-600 text-sm font-medium">Total Users</h3>
                <p class="text-3xl font-bold text-blue-600"><?php echo count($users); ?></p>
                <p class="text-sm text-gray-500 mt-2">Type: <?php echo gettype($users); ?> (Array)</p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-gray-600 text-sm font-medium">Your Position</h3>
                <p class="text-3xl font-bold text-green-600">
                    <?php 
                    // LOOP to find current user position
                    $position = 0;
                    for ($i = 0; $i < count($users); $i++) {
                        if ($users[$i]['email'] === $currentUserEmail) {
                            $position = $i + 1;
                            break;
                        }
                    }
                    echo $position > 0 ? "#$position" : "N/A";
                    ?>
                </p>
                <p class="text-sm text-gray-500 mt-2">In registration order</p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-gray-600 text-sm font-medium">Latest User</h3>
                <p class="text-xl font-bold text-purple-600">
                    <?php 
                    // Display first user (latest due to ORDER BY DESC)
                    if (count($users) > 0) {
                        echo htmlspecialchars($users[0]['firstname']);
                    } else {
                        echo "None";
                    }
                    ?>
                </p>
                <p class="text-sm text-gray-500 mt-2">Most recent signup</p>
            </div>
        </div>
    </div>
</body>
</html>