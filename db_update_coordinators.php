<?php
include 'includes/db.php';

// Create Student Coordinators Table
$sql1 = "CREATE TABLE IF NOT EXISTS student_coordinators (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    dept VARCHAR(100),
    phone VARCHAR(20),
    photo VARCHAR(255),
    year VARCHAR(20),
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
)";

if ($conn->query($sql1) === TRUE) {
    echo "Table 'student_coordinators' created or already exists.<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create Staff Coordinators Table
$sql2 = "CREATE TABLE IF NOT EXISTS staff_coordinators (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    dept VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100),
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
)";

if ($conn->query($sql2) === TRUE) {
    echo "Table 'staff_coordinators' created or already exists.<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Add missing columns if tables existed but columns didn't
$columns_student = $conn->query("SHOW COLUMNS FROM student_coordinators");
$existing_cols_student = [];
while($row = $columns_student->fetch_assoc()) {
    $existing_cols_student[] = $row['Field'];
}

if (!in_array('dept', $existing_cols_student)) {
    $conn->query("ALTER TABLE student_coordinators ADD COLUMN dept VARCHAR(100)");
    echo "Added 'dept' to student_coordinators.<br>";
}
if (!in_array('photo', $existing_cols_student)) {
    $conn->query("ALTER TABLE student_coordinators ADD COLUMN photo VARCHAR(255)");
    echo "Added 'photo' to student_coordinators.<br>";
}

$columns_staff = $conn->query("SHOW COLUMNS FROM staff_coordinators");
$existing_cols_staff = [];
while($row = $columns_staff->fetch_assoc()) {
    $existing_cols_staff[] = $row['Field'];
}

if (!in_array('dept', $existing_cols_staff)) {
    $conn->query("ALTER TABLE staff_coordinators ADD COLUMN dept VARCHAR(100)");
    echo "Added 'dept' to staff_coordinators.<br>";
}
if (!in_array('phone', $existing_cols_staff)) {
    $conn->query("ALTER TABLE staff_coordinators ADD COLUMN phone VARCHAR(20)");
    echo "Added 'phone' to staff_coordinators.<br>";
}

echo "Database update complete.";
?>
