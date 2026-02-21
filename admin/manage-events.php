<?php
include '../includes/db.php';
include '../includes/auth.php';
check_login();

// Get Access Level
$event_access = $_SESSION['event_access'];

// Handle Delete Request
if (isset($_GET['delete_id'])) {
    if ($event_access != 'all' && $event_access != $_GET['delete_id']) {
        $error = "Access denied.";
    } else {
        $delete_id = $_GET['delete_id'];
        $sql = "DELETE FROM events WHERE id = $delete_id";
        if ($conn->query($sql) === TRUE) {
            $message = "Event deleted successfully";
        } else {
            $error = "Error deleting event: " . $conn->error;
        }
    }
}

// Handle Registration Status Toggle
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action_id = intval($_GET['id']);
    if ($event_access != 'all' && $event_access != $action_id) {
        $error = "Access denied.";
    } else {
        if ($_GET['action'] == 'open_reg') {
            // Set open time to now, clear close time
            $conn->query("UPDATE events SET reg_open = NOW(), reg_close = NULL WHERE id = $action_id");
            $message = "Registration opened for event ID: $action_id";
        } elseif ($_GET['action'] == 'close_reg') {
            // Set close time to now
            $conn->query("UPDATE events SET reg_close = NOW() WHERE id = $action_id");
            $message = "Registration closed for event ID: $action_id";
        }
    }
}

// Fetch Events
$where_clause = ($event_access != 'all') ? "WHERE id = $event_access" : "";
$sql = "SELECT * FROM events $where_clause ORDER BY event_date DESC";
$result = $conn->query($sql);

$page_title = "Manage Events";
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/topbar.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-calendar-alt me-2" style="color: #667eea;"></i>All Events</h4>
            <?php if ($event_access == 'all'): ?>
                <a href="add-event.php" class="btn btn-primary d-flex align-items-center gap-2">
                    <i class="fas fa-plus"></i> Add New Event
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if (isset($message)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i><?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="table-card">
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Event Name</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $eventDate = strtotime($row['event_date']);
                        $today = time();
                        $statusClass = $eventDate >= $today ? 'badge-success' : 'badge-secondary';
                        $statusText = $eventDate >= $today ? 'Upcoming' : 'Past';

                        echo "<tr>";
                        echo "<td>
                                <div class='fw-bold text-dark'>" . htmlspecialchars($row['event_name']) . "</div>
                              </td>";
                        echo "<td><span class='badge bg-light text-dark border'>" . ucfirst($row['category']) . "</span></td>";
                        echo "<td>" . ucfirst($row['event_type']) . "</td>";
                        echo "<td>" . date('d M Y', strtotime($row['event_date'])) . "</td>";
                        echo "<td><span class='badge $statusClass'>$statusText</span></td>";
                        echo "<td>
                                <div class='btn-group'>
                                    <a href='add-event.php?edit_id=" . $row['id'] . "' class='btn btn-sm btn-outline-warning' title='Edit'>
                                        <i class='fas fa-edit'></i>
                                    </a>
                                    <a href='manage-events.php?delete_id=" . $row['id'] . "' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"Are you sure you want to delete this event?\")' title='Delete'>
                                        <i class='fas fa-trash'></i>
                                    </a>
                                </div>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center py-4'>No events found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
