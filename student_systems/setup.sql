-- ============================================
-- Student Management System - Database Setup
-- ============================================
-- Run these commands in pgAdmin or psql terminal

-- Step 1: Create the database
CREATE DATABASE student_db;

-- Step 2: Connect to student_db, then run:

-- Step 3: Create the students table
CREATE TABLE students (
    id SERIAL PRIMARY KEY,          -- Auto-increment primary key
    name VARCHAR(100) NOT NULL,     -- Student full name
    email VARCHAR(100) NOT NULL,    -- Student email address
    phone VARCHAR(20) NOT NULL,     -- Student phone number
    course VARCHAR(100) NOT NULL,   -- Course enrolled in
    address TEXT NOT NULL,          -- Student address
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP  -- Record creation time
);

-- Step 4: Create the admins table for login
CREATE TABLE admins (
    id SERIAL PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Step 5: Insert a default admin user
-- Username: admin | Password: admin123
-- Password is hashed using PHP's password_hash() with PASSWORD_DEFAULT
INSERT INTO admins (username, password) 
VALUES ('admin', '$2y$10$YourHashedPasswordHere');

-- NOTE: Use the helper below to generate the correct hash.
-- Run this PHP snippet once to get the hash:
--   <?php echo password_hash('admin123', PASSWORD_DEFAULT); ?>
-- Then replace '$2y$10$YourHashedPasswordHere' with the output.

-- Alternatively, run the setup_admin.php file provided to auto-create the admin.

-- Step 6: Insert some sample students (optional)
INSERT INTO students (name, email, phone, course, address) VALUES
('Aarav Sharma', 'aarav@example.com', '9801234567', 'BCA', 'Kathmandu, Nepal'),
('Sita Poudel', 'sita@example.com', '9807654321', 'BIT', 'Pokhara, Nepal'),
('Rajan Thapa', 'rajan@example.com', '9812345678', 'CSIT', 'Lalitpur, Nepal'),
('Anita Gurung', 'anita@example.com', '9823456789', 'BCA', 'Bhaktapur, Nepal'),
('Bikash KC', 'bikash@example.com', '9834567890', 'BIM', 'Chitwan, Nepal');
