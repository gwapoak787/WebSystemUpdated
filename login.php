<?php
// ===== CODE I MODIFIED: Login page =====
// I removed the dashboard selection radio buttons and simplified the login to always redirect to the simple dashboard
// This makes the login process cleaner and more straightforward for users
include 'includes/config.php';
include 'includes/auth.php';

$message = '';

// Handle login form - MODIFIED: Simplified to always redirect to main dashboard
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $result = loginUser($username, $password, $conn);
    if ($result['success']) {
        // MODIFIED: Always redirect to index.php (simple dashboard)
        header('Location: index.php');
        exit;
    } else {
        $message = $result['message'];
    }
}

// Check for registration message
if (isset($_GET['msg']) && $_GET['msg'] === 'registered') {
    $message = 'Registration successful! Please login.';
}

// If already logged in, redirect
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Scholarship Finder</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <h1>Login</h1>
            <?php if (!empty($message)): ?>
                <div class="message <?php echo strpos($message, 'successful') !== false ? 'success' : 'error'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <!-- CODE I MODIFIED: Simplified login form - removed the complex dashboard selection radio buttons -->
            <!-- This makes login faster and less confusing for users -->
            <form method="POST">
                <!-- CODE I KEPT: Username input field for user authentication -->
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <!-- CODE I KEPT: Password input field for secure authentication -->
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <!-- CODE I REMOVED: Dashboard selection radio buttons were here before -->
                <!-- Now users automatically go to the simple dashboard after login -->
                <!-- This removes decision fatigue and simplifies the user experience -->
                <button type="submit" class="btn">Login</button>
            </form>
            
            <p class="auth-link">Don't have an account? <a href="register.php">Register</a></p>
        </div>
    </div>
</body>
</html>
