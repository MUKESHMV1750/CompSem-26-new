<?php
// includes/functions.php

function getTotalEvents() {
    global $conn;
    if (!$conn) return 0;
    
    $sql = "SELECT COUNT(*) as total FROM events";
    $result = $conn->query($sql);
    if ($result && $row = $result->fetch_assoc()) {
        return $row['total'];
    }
    return 0;
}

function getUserRegistrations() {
    // Placeholder: Since there is no student login system apparent yet, return 0.
    // If you add student login, use $_SESSION['user_id'] to filter.
    return 0;
}

function getTotalWins() {
    // Placeholder for achievements/wins logic
    return 0;
}
?>