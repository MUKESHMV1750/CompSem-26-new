<?php
include 'includes/db.php';
// Update event 8 to a future date in 2026
$sql = "UPDATE events SET event_date = '2026-03-12', reg_close = NULL WHERE id = 8";
if ($conn->query($sql) === TRUE) {
    echo "Event updated successfully to 2026";
} else {
    echo "Error updating record: " . $conn->error;
}
?>