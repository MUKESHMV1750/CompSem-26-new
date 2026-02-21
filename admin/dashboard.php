<?php
include '../includes/db.php';
include '../includes/auth.php';
check_login();

// Get Access Level
$event_access = $_SESSION['event_access'];
$username = $_SESSION['username'];

// Build WHERE clause based on access
$event_where = ($event_access != 'all') ? "WHERE id = $event_access" : "";
$reg_where = ($event_access != 'all') ? "WHERE event_id = $event_access" : "";
$report_where = ($event_access != 'all') ? "WHERE e.id = $event_access" : "";

// Fetch Stats
$total_events = $conn->query("SELECT COUNT(*) as count FROM events $event_where")->fetch_assoc()['count'];
$total_registrations = $conn->query("SELECT COUNT(*) as count FROM registrations $reg_where")->fetch_assoc()['count'];

// Get recent registrations count (last 7 days)
$recent_registrations_query = "SELECT COUNT(*) as count FROM registrations WHERE registration_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
if ($event_access != 'all') {
    $recent_registrations_query .= " AND event_id = $event_access";
}
$recent_registrations = $conn->query($recent_registrations_query)->fetch_assoc()['count'];

// Event Wise Report
$event_report_query = "SELECT e.event_name, e.event_date, e.id as event_id, COUNT(r.id) as reg_count, 
                       (SELECT COUNT(*) FROM registrations WHERE event_id = e.id) as total_reg 
                       FROM events e 
                       LEFT JOIN registrations r ON e.id = r.event_id 
                       $report_where 
                       GROUP BY e.id 
                       ORDER BY reg_count DESC";
$event_report_result = $conn->query($event_report_query);

// Get upcoming events
$upcoming_events = $conn->query("SELECT event_name, event_date FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 5");

$page_title = "Dashboard";
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/topbar.php';
?>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-calendar-check"></i>
        </div>
        <div class="stat-value"><?php echo $total_events; ?></div>
        <div class="stat-label">Total Events</div>
        <div class="stat-trend trend-up">
            <i class="fas fa-arrow-up me-1"></i>+12%
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-user-plus"></i>
        </div>
        <div class="stat-value"><?php echo $total_registrations; ?></div>
        <div class="stat-label">Total Registrations</div>
        <div class="stat-trend trend-up">
            <i class="fas fa-arrow-up me-1"></i>+8%
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon info">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-value"><?php echo $recent_registrations; ?></div>
        <div class="stat-label">New This Week</div>
        <div class="stat-trend trend-up">
            <i class="fas fa-arrow-up me-1"></i>+5%
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-trophy"></i>
        </div>
        <div class="stat-value">12</div>
        <div class="stat-label">Active Events</div>
        <div class="stat-trend trend-down">
            <i class="fas fa-arrow-down me-1"></i>-3%
        </div>
    </div>
</div>

<!-- Action Cards -->
<div class="action-grid">
    <a href="manage-events.php" class="action-card">
        <div class="action-icon" style="background: linear-gradient(135deg, #667eea20, #764ba220); color: #667eea;">
            <i class="fas fa-plus-circle"></i>
        </div>
        <h5>Add New Event</h5>
        <p>Create a new event</p>
    </a>
    
    <a href="registrations.php" class="action-card">
        <div class="action-icon" style="background: linear-gradient(135deg, #28a74520, #20c99720); color: #28a745;">
            <i class="fas fa-file-export"></i>
        </div>
        <h5>Export Data</h5>
        <p>Download registrations</p>
    </a>
    
    <a href="reports.php" class="action-card">
        <div class="action-icon" style="background: linear-gradient(135deg, #ffc10720, #fd7e1420); color: #ffc107;">
            <i class="fas fa-chart-line"></i>
        </div>
        <h5>Analytics</h5>
        <p>View detailed reports</p>
    </a>
    
    <a href="#" class="action-card">
        <div class="action-icon" style="background: linear-gradient(135deg, #17a2b820, #13849620); color: #17a2b8;">
            <i class="fas fa-bell"></i>
        </div>
        <h5>Notifications</h5>
        <p>Send announcements</p>
    </a>
</div>

<!-- Event Wise Registrations Table -->
<div class="table-card">
    <div class="table-header">
        <h4><i class="fas fa-chart-pie me-2" style="color: #667eea;"></i>Event Wise Registrations</h4>
        <a href="reports.php" class="view-all">
            View Full Report <i class="fas fa-arrow-right ms-2"></i>
        </a>
    </div>
    
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Event Name</th>
                    <th>Date</th>
                    <th>Registrations</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($event_report_result->num_rows > 0) {
                    while($row = $event_report_result->fetch_assoc()) {
                        $status = '';
                        $badgeClass = '';
                        $eventDate = strtotime($row['event_date']);
                        $today = time();
                        
                        if ($eventDate > $today) {
                            $status = 'Upcoming';
                            $badgeClass = 'badge-primary';
                        } elseif ($eventDate == $today) {
                            $status = 'Live';
                            $badgeClass = 'badge-success';
                        } else {
                            $status = 'Completed';
                            $badgeClass = 'badge-warning';
                        }
                        ?>
                        <tr>
                            <td>
                                <div class="fw-bold"><?php echo htmlspecialchars($row['event_name']); ?></div>
                            </td>
                            <td><?php echo date('d M Y', $eventDate); ?></td>
                            <td>
                                <span class="fw-bold"><?php echo $row['reg_count']; ?></span>
                                <small class="text-muted">/ <?php echo $row['total_reg']; ?></small>
                            </td>
                            <td>
                                <span class="badge <?php echo $badgeClass; ?>"><?php echo $status; ?></span>
                            </td>
                            <td>
                                <a href="../event-details.php?id=<?php echo $row['event_id']; ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center py-4'>No data available</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Upcoming Events -->
<?php if ($upcoming_events->num_rows > 0): ?>
<div class="table-card">
    <div class="table-header">
        <h4><i class="fas fa-clock me-2" style="color: #667eea;"></i>Upcoming Events</h4>
        <a href="manage-events.php" class="view-all">
            Manage Events <i class="fas fa-arrow-right ms-2"></i>
        </a>
    </div>
    
    <div class="row">
        <?php while($event = $upcoming_events->fetch_assoc()): ?>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="fw-bold" style="color: #1e2a3a;"><?php echo htmlspecialchars($event['event_name']); ?></h6>
                    <p class="text-muted small mb-0">
                        <i class="far fa-calendar-alt me-1 text-primary"></i>
                        <?php echo date('d M Y', strtotime($event['event_date'])); ?>
                    </p>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
