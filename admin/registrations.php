<?php
include '../includes/db.php';
include '../includes/auth.php';
check_login();
$event_access = $_SESSION['event_access'];
$where_clause = ($event_access != 'all') ? "WHERE r.event_id = $event_access" : "";

// Handle Export
if (isset($_GET['export'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=registrations_' . date('Y-m-d') . '.csv');
    $output = fopen('php://output', 'w');
    fputcsv($output, array('ID', 'Event Name', 'Student Name', 'College', 'Department', 'Phone', 'Email', 'Team Members', 'Date'));

    $sql = "SELECT r.id, e.event_name, r.name, r.college, r.dept, r.phone, r.email, r.team_members, r.registration_date 
            FROM registrations r 
            JOIN events e ON r.event_id = e.id 
            $where_clause
            ORDER BY r.registration_date DESC";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit();
}

// Fetch Registrations
$sql = "SELECT r.id, e.event_name, r.name, r.college, r.dept, r.phone, r.email, r.team_members, r.registration_date 
        FROM registrations r 
        JOIN events e ON r.event_id = e.id 
        $where_clause
        ORDER BY r.registration_date DESC";
$result = $conn->query($sql);

$page_title = "Registrations";
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/topbar.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-users me-2" style="color: #667eea;"></i>All Registrations</h4>
            <a href="registrations.php?export=true" class="btn btn-success d-flex align-items-center gap-2">
                <i class="fas fa-file-excel"></i> Export to Excel
            </a>
        </div>
    </div>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student Info</th>
                    <th>College/Dept</th>
                    <th>Event</th>
                    <th>Contact</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['name']); ?></div>
                                <?php if($row['team_members']): ?>
                                    <small class="text-muted d-block" title="Team Members"><i class="fas fa-users me-1"></i> <?php echo htmlspecialchars($row['team_members']); ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div><?php echo htmlspecialchars($row['college']); ?></div>
                                <small class="text-muted"><?php echo htmlspecialchars($row['dept']); ?></small>
                            </td>
                            <td>
                                <span class="badge badge-primary"><?php echo htmlspecialchars($row['event_name']); ?></span>
                            </td>
                            <td>
                                <div><i class="fas fa-phone-alt me-1 text-muted small"></i> <?php echo htmlspecialchars($row['phone']); ?></div>
                                <div><i class="fas fa-envelope me-1 text-muted small"></i> <?php echo htmlspecialchars($row['email']); ?></div>
                            </td>
                            <td>
                                <small><?php echo date('d M Y', strtotime($row['registration_date'])); ?></small>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center py-4'>No registrations found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
