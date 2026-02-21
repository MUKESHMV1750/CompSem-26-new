<?php
$current_page = basename($_SERVER['PHP_SELF']);
$username = $_SESSION['username'] ?? 'User';
$event_access = $_SESSION['event_access'] ?? 'none';
?>
<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h3>CompSem'26</h3>
        <p>Admin Dashboard</p>
    </div>
    
    <div class="user-info">
        <div class="user-name"><?php echo htmlspecialchars($username); ?></div>
        <div class="user-role">
            <?php echo ($event_access == 'all') ? 'Super Admin' : 'Event Admin'; ?>
        </div>
    </div>
    
    <ul class="nav-menu">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="fas fa-dashboard"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="manage-events.php" class="nav-link <?php echo ($current_page == 'manage-events.php' || $current_page == 'add-event.php') ? 'active' : ''; ?>">
                <i class="fas fa-calendar-alt"></i>
                <span>Manage Events</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="registrations.php" class="nav-link <?php echo ($current_page == 'registrations.php') ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <span>Registrations</span>
            </a>
        </li>
        <?php if ($event_access == 'all'): ?>
        <li class="nav-item">
            <a href="manage-admins.php" class="nav-link <?php echo ($current_page == 'manage-admins.php' || $current_page == 'add-admin.php') ? 'active' : ''; ?>">
                <i class="fas fa-user-shield"></i>
                <span>Manage Admins</span>
            </a>
        </li>
        <?php endif; ?>
        <li class="nav-item">
            <a href="reports.php" class="nav-link <?php echo ($current_page == 'reports.php') ? 'active' : ''; ?>">
                <i class="fas fa-chart-bar"></i>
                <span>Reports</span>
            </a>
        </li>
    </ul>
</div>
