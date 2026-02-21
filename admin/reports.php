<?php
include '../includes/db.php';
include '../includes/auth.php';
check_login();

// Get Access Level
$event_access = $_SESSION['event_access'];

// Build WHERE clause base
$event_where = ($event_access != 'all') ? "WHERE e.id = $event_access" : ""; 
$reg_where = ($event_access != 'all') ? "WHERE r.event_id = $event_access" : "";

// --- Report 1: Event Performance (Registrations per event) ---
$event_query = "SELECT e.event_name, e.category, e.event_type, e.event_date, COUNT(r.id) as total_registrations 
                FROM events e 
                LEFT JOIN registrations r ON e.id = r.event_id 
                $event_where 
                GROUP BY e.id 
                ORDER BY total_registrations DESC";
$event_result = $conn->query($event_query);

// --- Report 2: Top Participating Colleges ---
// Note: If event_access is restricted, we only show colleges for that event
$college_query = "SELECT r.college, COUNT(r.id) as student_count 
                  FROM registrations r 
                  JOIN events e ON r.event_id = e.id 
                  $reg_where 
                  GROUP BY r.college 
                  ORDER BY student_count DESC 
                  LIMIT 10";
$college_result = $conn->query($college_query);

// --- Report 3: Top Participating Departments ---
$dept_query = "SELECT r.dept, COUNT(r.id) as student_count 
               FROM registrations r 
               JOIN events e ON r.event_id = e.id 
               $reg_where 
               GROUP BY r.dept 
               ORDER BY student_count DESC 
               LIMIT 10";
$dept_result = $conn->query($dept_query);

// --- Report 4: Registration Timeline (Last 7 days) ---
$timeline_query = "SELECT DATE(r.registration_date) as reg_date, COUNT(r.id) as daily_count 
                   FROM registrations r 
                   JOIN events e ON r.event_id = e.id 
                   $reg_where 
                   AND r.registration_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                   GROUP BY DATE(r.registration_date) 
                   ORDER BY reg_date ASC";
$timeline_result = $conn->query($timeline_query);


$page_title = "Analytics & Reports";
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/topbar.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="mb-0"><i class="fas fa-chart-bar me-2" style="color: #667eea;"></i>Analytics & Reports</h4>
        <p class="text-muted small mt-1">Detailed insights into event performance and participation.</p>
    </div>
</div>

<div class="row">
    <!-- Event Wise Performance -->
    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0 fw-bold"><i class="fas fa-trophy me-2 text-warning"></i>Event Performance</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Event Name</th>
                                <th>Category</th>
                                <th>Date</th>
                                <th class="text-center">Registrations</th>
                                <th class="text-end pe-4">Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($event_result->num_rows > 0): ?>
                                <?php 
                                // Find max for progress bar
                                $max_reg = 0;
                                $data = [];
                                while($row = $event_result->fetch_assoc()) {
                                    $data[] = $row;
                                    if($row['total_registrations'] > $max_reg) $max_reg = $row['total_registrations'];
                                }
                                $max_reg = ($max_reg == 0) ? 1 : $max_reg; // Avoid division by zero
                                
                                foreach($data as $row): 
                                    $percent = ($row['total_registrations'] / $max_reg) * 100;
                                ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-dark"><?php echo htmlspecialchars($row['event_name']); ?></td>
                                    <td><span class="badge bg-light text-secondary border"><?php echo ucfirst($row['category']); ?></span></td>
                                    <td><small class="text-muted"><?php echo date('d M, Y', strtotime($row['event_date'])); ?></small></td>
                                    <td class="text-center fw-bold fs-5"><?php echo $row['total_registrations']; ?></td>
                                    <td class="pe-4" style="width: 20%;">
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar bg-primary" role="progressbar" style="width: <?php echo $percent; ?>%" aria-valuenow="<?php echo $percent; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted">No data available</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Top Colleges -->
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0 fw-bold"><i class="fas fa-university me-2 text-info"></i>Top Participating Colleges</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-borderless mb-0">
                        <tbody>
                            <?php if ($college_result->num_rows > 0): ?>
                                <?php $rank = 1; while($row = $college_result->fetch_assoc()): ?>
                                <tr>
                                    <td style="width: 40px;">
                                        <span class="badge rounded-circle bg-light text-dark border" style="width: 25px; height: 25px; display: flex; align-items: center; justify-content: center;"><?php echo $rank++; ?></span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?php echo htmlspecialchars($row['college']); ?></div>
                                    </td>
                                    <td class="text-end fw-bold text-primary"><?php echo $row['student_count']; ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center text-muted">No data available</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Departments -->
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0 fw-bold"><i class="fas fa-building me-2 text-success"></i>Top Departments</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-borderless mb-0">
                        <tbody>
                            <?php if ($dept_result->num_rows > 0): ?>
                                <?php $rank = 1; while($row = $dept_result->fetch_assoc()): ?>
                                <tr>
                                    <td style="width: 40px;">
                                        <span class="badge rounded-circle bg-light text-dark border" style="width: 25px; height: 25px; display: flex; align-items: center; justify-content: center;"><?php echo $rank++; ?></span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?php echo htmlspecialchars($row['dept']); ?></div>
                                    </td>
                                    <td class="text-end fw-bold text-success"><?php echo $row['student_count']; ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center text-muted">No data available</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Trends Table (Alternative to Chart) -->
    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0 fw-bold"><i class="fas fa-chart-line me-2 text-danger"></i>Registration Trend (Last 7 Days)</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <?php if ($timeline_result->num_rows > 0): ?>
                        <?php while($row = $timeline_result->fetch_assoc()): ?>
                        <div class="col">
                            <div class="p-3 border rounded-3 bg-light">
                                <div class="text-muted small mb-1"><?php echo date('M d', strtotime($row['reg_date'])); ?></div>
                                <div class="h3 mb-0 fw-bold text-dark"><?php echo $row['daily_count']; ?></div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col py-3 text-muted">No recent activity</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
