<?php
// ============================================
// view_students.php - View All Students
// ============================================
// Displays all students in a table with search functionality.

session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

include 'db.php';

// --- Search Functionality ---
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// Build the query - if search term exists, filter by name
if (!empty($search)) {
    $safe_search = pg_escape_string($conn, $search);
    $query = "SELECT * FROM students WHERE LOWER(name) LIKE LOWER('%$safe_search%') ORDER BY id DESC";
} else {
    $query = "SELECT * FROM students ORDER BY id DESC";
}

$result = pg_query($conn, $query);
$count = pg_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students - Student Management System</title>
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
                    <h1>👥 All Students</h1>
                    <p>Showing <?php echo $count; ?> student record<?php echo $count != 1 ? 's' : ''; ?></p>
                </div>
                <a href="add_student.php" class="btn btn-success">➕ Add New Student</a>
            </div>

            <!-- Student List Card -->
            <div class="card">
                <div class="card-header">
                    <h2>📋 Student Records</h2>
                    <!-- Search Form -->
                    <form action="view_students.php" method="GET" class="search-bar">
                        <input type="text" name="search" 
                               placeholder="🔍 Search by student name..." 
                               value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit" class="btn btn-primary btn-sm">Search</button>
                        <?php if (!empty($search)): ?>
                            <a href="view_students.php" class="btn btn-outline btn-sm">✕ Clear</a>
                        <?php endif; ?>
                    </form>
                </div>

                <?php if (!empty($search)): ?>
                    <div class="alert alert-warning">
                        🔍 Showing results for: "<strong><?php echo htmlspecialchars($search); ?></strong>" (<?php echo $count; ?> found)
                    </div>
                <?php endif; ?>

                <?php if ($count > 0): ?>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Course</th>
                                    <th>Address</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = pg_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                        <td><span class="badge badge-primary"><?php echo htmlspecialchars($row['course']); ?></span></td>
                                        <td><?php echo htmlspecialchars($row['address']); ?></td>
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
                        <?php if (!empty($search)): ?>
                            <h3>No Results Found</h3>
                            <p>No students match your search for "<?php echo htmlspecialchars($search); ?>"</p>
                            <a href="view_students.php" class="btn btn-outline" style="margin-top:16px;">← View All Students</a>
                        <?php else: ?>
                            <h3>No Students Yet</h3>
                            <p>Start by adding your first student record.</p>
                            <a href="add_student.php" class="btn btn-primary" style="margin-top:16px;">➕ Add Student</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
<?php pg_close($conn); ?>
