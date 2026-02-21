<?php
include 'includes/db.php';

// Check if 'role' column exists
$check_col = $conn->query("SHOW COLUMNS FROM admin LIKE 'role'");
if ($check_col->num_rows == 0) {
    echo "Updating database to support roles...<br>";
    
    // Add role column
    $sql = "ALTER TABLE admin ADD COLUMN role ENUM('super_admin', 'event_admin') NOT NULL DEFAULT 'event_admin' AFTER password";
    if ($conn->query($sql) === TRUE) {
        echo "Column 'role' added successfully.<br>";
        
        // Update existing admins based on event_access
        $update = "UPDATE admin SET role = 'super_admin' WHERE event_access = 'all'";
        if ($conn->query($update) === TRUE) {
            echo "Existing super admins updated.<br>";
        }
        
        // Fix event_access for super admins to be NULL (optional but cleaner)
        $conn->query("UPDATE admin SET event_access = NULL WHERE role = 'super_admin'");
        
    } else {
        echo "Error adding column: " . $conn->error . "<br>";
    }
} else {
    echo "Column 'role' already exists.<br>";
}

// Check if 'status' column exists
$check_status = $conn->query("SHOW COLUMNS FROM admin LIKE 'status'");
if ($check_status->num_rows == 0) {
    echo "Updating database to support admin status...<br>";
    $sql = "ALTER TABLE admin ADD COLUMN status ENUM('active', 'pending') NOT NULL DEFAULT 'pending' AFTER role";
    if ($conn->query($sql) === TRUE) {
        echo "Column 'status' added successfully.<br>";
        // Approve existing admins
        $conn->query("UPDATE admin SET status = 'active'");
    } else {
         echo "Error adding 'status' column: " . $conn->error . "<br>";
    }
} else {
    echo "Column 'status' already exists.<br>";
}

echo "Done! You can now <a href='admin/login.php'>Login</a>.";
?>