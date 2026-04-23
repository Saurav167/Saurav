<?php
// ============================================
// dashboard.php - Admin Dashboard
// ============================================
// Shows system overview with stats and quick links.
// Only accessible to logged-in admins.

session_start();

// Check if admin is logged in, redirect to login if not
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Include database connection
include 'db.php';

// Get total number of students
$total_result = pg_query($conn, "SELECT COUNT(*) as total FROM students");
$total_row = pg_fetch_assoc($total_result);
$total_students = $total_row['total'];

// Get count of distinct courses
$course_result = pg_query($conn, "SELECT COUNT(DISTINCT course) as total FROM students");
$course_row = pg_fetch_assoc($course_result);
$total_courses = $course_row['total'];

// Get 5 most recently added students
$recent_result = pg_query($conn, "SELECT * FROM students ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-layout">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="brand-icon">🎓</div>
                <div>
                    <h2>StudentMS</h2>
                    <span>Management System</span>
                </div>
            </div>

            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-link active">
                    <span class="nav-icon">📊</span> Dashboard
                </a>
                <a href="add_student.php" class="nav-link">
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

        <!-- Main Content Area -->
        <main class="main-content">
            <!-- Page Header -->
            <div class="page-header">
                <div>
                    <h1>📊 Dashboard</h1>
                    <p>Welcome back, <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong>!</p>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">👨‍🎓</div>
                    <div class="stat-value"><?php echo $total_students; ?></div>
                    <div class="stat-label">Total Students</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📚</div>
                    <div class="stat-value"><?php echo $total_courses; ?></div>
                    <div class="stat-label">Courses</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-value">Active</div>
                    <div class="stat-label">System Status</div>
                </div>
            </div>

            <!-- Recent Students Table -->
            <div class="card">
                <div class="card-header">
                    <h2>📋 Recent Students</h2>
                    <a href="view_students.php" class="btn btn-outline btn-sm">View All →</a>
                </div>

                <?php if (pg_num_rows($recent_result) > 0): ?>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Course</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = pg_fetch_assoc($recent_result)): ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                                        <td><span class="badge badge-primary"><?php echo htmlspecialchars($row['course']); ?></span></td>
                                        <td class="actions">
                                            <a href="edit_student.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                                            <a href="delete_student.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">🗑️ Delete</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">📭</div>
                        <h3>No Students Yet</h3>
                        <p>Start by adding your first student record.</p>
                        <a href="add_student.php" class="btn btn-primary" style="margin-top:16px;">➕ Add Student</a>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
<?php pg_close($conn); ?>
