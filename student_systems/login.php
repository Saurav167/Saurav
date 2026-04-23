<?php
// ============================================
// login.php - Admin Login Page
// ============================================
// Handles admin authentication with username/password.
// Redirects to dashboard if already logged in.

// Start session to track logged-in users
session_start();

// If user is already logged in, redirect to dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: dashboard.php");
    exit();
}

// Include database connection
include 'db.php';

// Variable to store error messages
$error = "";

// Check if the login form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data and trim whitespace
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Basic validation - check if fields are empty
    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password.";
    } else {
        // Escape special characters to prevent SQL injection
        $username = pg_escape_string($conn, $username);

        // Query the database for the admin user
        $query = "SELECT * FROM admins WHERE username = '$username'";
        $result = pg_query($conn, $query);

        // Check if a matching user was found
        if ($result && pg_num_rows($result) == 1) {
            $admin = pg_fetch_assoc($result);

            // Verify the password against the stored hash
            if (password_verify($password, $admin['password'])) {
                // Password is correct - set session variables
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_id'] = $admin['id'];

                // Redirect to dashboard
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid password. Please try again.";
            }
        } else {
            $error = "Invalid username. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Student Management System - Admin Login">
    <title>Login - Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Login Page Wrapper -->
    <div class="login-wrapper">
        <div class="login-card">
            <!-- Logo & Title -->
            <div class="logo">
                <div class="icon">🎓</div>
                <h1>Student Manager</h1>
                <p>Sign in to your admin account</p>
            </div>

            <!-- Error Message -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form action="login.php" method="POST" id="loginForm">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" 
                           placeholder="Enter your username" 
                           value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" 
                           placeholder="Enter your password" 
                           required>
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    🔐 Sign In
                </button>
            </form>

            <!-- Help Text -->
            <p style="text-align:center; margin-top:20px; font-size:13px; color:var(--text-muted);">
                Default: admin / admin123
            </p>
        </div>
    </div>

    <!-- Client-side Form Validation -->
    <script>
        // Simple form validation before submit
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            var username = document.getElementById('username').value.trim();
            var password = document.getElementById('password').value.trim();

            if (username === '' || password === '') {
                e.preventDefault();
                alert('Please fill in all fields.');
            }
        });
    </script>
</body>
</html>
