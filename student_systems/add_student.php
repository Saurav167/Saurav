<?php
// ============================================
// add_student.php - Add New Student
// ============================================
// Form to add a new student record to the database.

session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$success = "";
$error = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get and sanitize form data
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $phone   = trim($_POST['phone']);
    $course  = trim($_POST['course']);
    $address = trim($_POST['address']);

    // --- Validation ---
    if (empty($name) || empty($email) || empty($phone) || empty($course) || empty($address)) {
        $error = "All fields are required. Please fill in every field.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error = "Phone number must be exactly 10 digits.";
    } else {
        // Escape data to prevent SQL injection
        $name    = pg_escape_string($conn, $name);
        $email   = pg_escape_string($conn, $email);
        $phone   = pg_escape_string($conn, $phone);
        $course  = pg_escape_string($conn, $course);
        $address = pg_escape_string($conn, $address);

        // Insert into database
        $query = "INSERT INTO students (name, email, phone, course, address) 
                  VALUES ('$name', '$email', '$phone', '$course', '$address')";
        $result = pg_query($conn, $query);

        if ($result) {
            $success = "Student added successfully!";
            // Clear form values after success
            $name = $email = $phone = $course = $address = "";
        } else {
            $error = "Failed to add student. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="brand-icon">🎓</div>
                <div>
                    <h2>StudentMS</h2>
                    <span>Management System</span>
                </div>
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-link">
                    <span class="nav-icon">📊</span> Dashboard
                </a>
                <a href="add_student.php" class="nav-link active">
                    <span class="nav-icon">➕</span> Add Student
                </a>
                <a href="view_students.php" class="nav-link">
                    <span class="nav-icon">👥</span> View Students
                </a>
            </nav>
            <div class="sidebar-footer">
                <a href="logout.php" class="nav-link" style="color:var(--danger);">
                    <span class="nav-icon">🚪</span> Logout
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <div>
                    <h1>➕ Add New Student</h1>
                    <p>Fill in the details to register a new student</p>
                </div>
                <a href="view_students.php" class="btn btn-outline">👥 View All Students</a>
            </div>

            <!-- Alert Messages -->
            <?php if (!empty($success)): ?>
                <div class="alert alert-success">✅ <?php echo $success; ?></div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">⚠️ <?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Add Student Form -->
            <div class="card">
                <form action="add_student.php" method="POST" id="addForm">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" 
                                   placeholder="e.g. Aarav Sharma"
                                   value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" 
                                   placeholder="e.g. aarav@example.com"
                                   value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="text" id="phone" name="phone" 
                                   placeholder="e.g. 9801234567" maxlength="10"
                                   value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="course">Course</label>
                            <input type="text" id="course" name="course" 
                                   placeholder="e.g. BCA, BIT, CSIT"
                                   value="<?php echo isset($course) ? htmlspecialchars($course) : ''; ?>" required>
                        </div>

                        <div class="form-group full-width">
                            <label for="address">Address</label>
                            <textarea id="address" name="address" 
                                      placeholder="e.g. Kathmandu, Nepal" required><?php echo isset($address) ? htmlspecialchars($address) : ''; ?></textarea>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-success">💾 Save Student</button>
                            <button type="reset" class="btn btn-outline">🔄 Clear Form</button>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <!-- Client-side Validation -->
    <script>
        document.getElementById('addForm').addEventListener('submit', function(e) {
            var name = document.getElementById('name').value.trim();
            var email = document.getElementById('email').value.trim();
            var phone = document.getElementById('phone').value.trim();
            var course = document.getElementById('course').value.trim();
            var address = document.getElementById('address').value.trim();

            // Check all fields are filled
            if (!name || !email || !phone || !course || !address) {
                e.preventDefault();
                alert('Please fill in all fields.');
                return;
            }

            // Validate phone is 10 digits
            if (!/^[0-9]{10}$/.test(phone)) {
                e.preventDefault();
                alert('Phone number must be exactly 10 digits.');
                return;
            }

            // Basic email check
            if (!email.includes('@') || !email.includes('.')) {
                e.preventDefault();
                alert('Please enter a valid email address.');
                return;
            }
        });
    </script>
</body>
</html>
<?php pg_close($conn); ?>
