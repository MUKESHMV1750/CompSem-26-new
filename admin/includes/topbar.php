<?php
$username = $_SESSION['username'] ?? 'User';
?>
<!-- Main Content -->
<div class="main-content">
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="page-title">
            <h2><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h2>
            <p>Welcome back, <?php echo htmlspecialchars($username); ?>!</p>
        </div>
        
        <div class="top-bar-actions">
            <button class="menu-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="notification-badge">
                <i class="far fa-bell"></i>
                <span class="badge-count">3</span>
            </div>
            
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt me-2"></i>Logout
            </a>
        </div>
    </div>
