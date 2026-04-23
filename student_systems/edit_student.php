<?php
// ============================================
// edit_student.php - Edit Student Record
// ============================================
// Pre-fills form with existing data and updates on submit.

session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$success = "";
$error = "";

// Get the student ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// If no valid ID, redirect to view page
if ($id <= 0) {
    header("Location: view_students.php");
    exit();
}

// Fetch student data from database
$query = "SELECT * FROM students WHERE id = $id";
$result = pg_query($conn, $query);

// If student not found, redirect
if (!$result || pg_num_rows($result) == 0) {
    header("Location: view_students.php");
    exit();
}

// Get the student record
$student = pg_fetch_assoc($result);

// Handle form submission (UPDATE)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get and sanitize form data
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $phone   = trim($_POST['phone']);
    $course  = trim($_POST['course']);
    $address = trim($_POST['address']);

    // --- Validation ---
    if (empty($name) || empty($email) || empty($phone) || empty($course) || empty($address)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error = "Phone number must be exactly 10 digits.";
    } else {
        // Escape data
        $name    = pg_escape_string($conn, $name);
        $email   = pg_escape_string($conn, $email);
        $phone   = pg_escape_string($conn, $phone);
        $course  = pg_escape_string($conn, $course);
        $address = pg_escape_string($conn, $address);

        // Update the student record
        $update_query = "UPDATE students SET 
                            name = '$name', 
                            email = '$email', 
                            phone = '$phone', 
                            course = '$course', 
                            address = '$address' 
                         WHERE id = $id";
        $update_result = pg_query($conn, $update_query);

        if ($update_result) {
            $success = "Student updated successfully!";
            // Refresh student data
            $student = array(
                'name' => $name, 'email' => $email, 'phone' => $phone,
                'course' => $course, 'address' => $address
            );
        } else {
            $error = "Failed to update student. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student - Student Management System</title>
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
                <a href="add_student.php" class="nav-link">
                    <span class="nav-icon">➕</span> Add Student
                </a>
                <a href="view_students.php" class="nav-link active">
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
                    <h1>✏️ Edit Student</h1>
                    <p>Update details for student #<?php echo $id; ?></p>
                </div>
                <a href="view_students.php" class="btn btn-outline">← Back to Students</a>
            </div>

            <!-- Alert Messages -->
            <?php if (!empty($success)): ?>
                <div class="alert alert-success">✅ <?php echo $success; ?></div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">⚠️ <?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Edit Student Form -->
            <div class="card">
                <form action="edit_student.php?id=<?php echo $id; ?>" method="POST" id="editForm">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" 
                                   value="<?php echo htmlspecialchars($student['name']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($student['email']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="text" id="phone" name="phone" maxlength="10"
                                   value="<?php echo htmlspecialchars($student['phone']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="course">Course</label>
                            <input type="text" id="course" name="course" 
                                   value="<?php echo htmlspecialchars($student['course']); ?>" required>
                        </div>

                        <div class="form-group full-width">
                            <label for="address">Address</label>
                            <textarea id="address" name="address" required><?php echo htmlspecialchars($student['address']); ?></textarea>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">💾 Update Student</button>
                            <a href="view_students.php" class="btn btn-outline">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <!-- Client-side Validation -->
    <script>
        document.getElementById('editForm').addEventListener('submit', function(e) {
            var phone = document.getElementById('phone').value.trim();
            var email = document.getElementById('email').value.trim();

            if (!/^[0-9]{10}$/.test(phone)) {
                e.preventDefault();
                alert('Phone number must be exactly 10 digits.');
                return;
            }

            if (!email.includes('@') || !email.includes('.')) {
                e.preventDefault();
                alert('Please enter a valid email address.');
            }
        });
    </script>
</body>
</html>
<?php pg_close($conn); ?>
