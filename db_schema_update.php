<?php
include 'includes/db.php';

// Add new columns to events if they don't exist
$alter_events = [
    "ADD COLUMN event_time TIME AFTER event_date",
    "ADD COLUMN reg_open DATETIME AFTER description",
    "ADD COLUMN reg_close DATETIME AFTER reg_open"
];

echo "<h3>Updating Events Table</h3>";
foreach ($alter_events as $query) {
    try {
        $conn->query("ALTER TABLE events " . $query);
        echo "Executed: $query <br>";
    } catch (Exception $e) {
        // Echo success if it failed likely due to existing column, or just ignore
        echo "Skipped (likely exists): $query <br>";
    }
}

// Create Coordinators Table (Unified)
$sql_coordinators = "CREATE TABLE IF NOT EXISTS coordinators (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    type ENUM('student', 'staff') NOT NULL,
    name VARCHAR(100) NOT NULL,
    dept VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    photo VARCHAR(255),
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
)";

echo "<h3>Creating Coordinators Table</h3>";
if ($conn->query($sql_coordinators) === TRUE) {
    echo "Coordinators table created/verified.<br>";
} else {
    echo "Error creating table: " . $conn->error;
}

echo "<br>Database update complete. <a href='admin/dashboard.php'>Go to Dashboard</a>";
?>
