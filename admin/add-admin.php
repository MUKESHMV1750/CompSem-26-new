<?php
include '../includes/db.php';
include '../includes/auth.php';
check_login();

// Only allow 'super_admin' to see this
if ($_SESSION['role'] != 'super_admin') {
    die("Access Denied: You do not have permission to create new admins.");
}

$success_message = "";
$error_message = "";

// Fetch Events for Dropdown
$events_result = $conn->query("SELECT id, event_name FROM events ORDER BY event_name ASC");
$events = [];
while ($row = $events_result->fetch_assoc()) {
    $events[] = $row;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];
    $event_access = ($role == 'super_admin') ? NULL : $_POST['event_access'];

    if (empty($username) || empty($password) || empty($role)) {
        $error_message = "All fields are required.";
    } elseif ($role == 'event_admin' && empty($event_access)) {
        $error_message = "Please select an event for the Event Admin.";
    } elseif ($password !== $confirm_password) {
        $error_message = "Passwords do not match.";
    } else {
        // Check if username exists
        $check_stmt = $conn->prepare("SELECT id FROM admin WHERE username = ?");
        $check_stmt->bind_param("s", $username);
        $check_stmt->execute();
        $check_stmt->store_result();
        
        if ($check_stmt->num_rows > 0) {
            $error_message = "Username already exists. Please choose another.";
        } else {
            // Insert
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $insert_stmt = $conn->prepare("INSERT INTO admin (username, password, role, event_access) VALUES (?, ?, ?, ?)");
            $insert_stmt->bind_param("ssss", $username, $hashed_password, $role, $event_access);
            
            if ($insert_stmt->execute()) {
                $success_message = "New admin account created successfully!";
                // Clear fields
                $username = "";
            } else {
                $error_message = "Error creating admin: " . $conn->error;
            }
            $insert_stmt->close();
        }
        $check_stmt->close();
    }
}

$page_title = "Add New Admin";
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/topbar.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="table-card">
            <div class="table-header border-bottom pb-3 mb-4">
                <h4><i class="fas fa-user-plus me-2" style="color: #667eea;"></i>Create Admin Account</h4>
                <a href="manage-admins.php" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Back to Admins
                </a>
            </div>

            <?php if ($success_message): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="username" class="form-label fw-bold text-secondary">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                        <input type="text" class="form-control" id="username" name="username" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label fw-bold text-secondary">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="confirm_password" class="form-label fw-bold text-secondary">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label fw-bold text-secondary">Role</label>
                    <select class="form-select" id="role" name="role" required onchange="toggleEventSelect()">
                        <option value="">Select Role</option>
                        <option value="super_admin">Super Admin (Access All)</option>
                        <option value="event_admin">Event Admin (Specific Event)</option>
                    </select>
                </div>

                <div class="mb-4" id="eventSelectContainer" style="display: none;">
                    <label for="event_access" class="form-label fw-bold text-secondary">Assign Event Access</label>
                    <select class="form-select" id="event_access" name="event_access">
                        <option value="">Select Event</option>
                        <?php foreach ($events as $evt): ?>
                            <option value="<?php echo $evt['id']; ?>">
                                <?php echo htmlspecialchars($evt['event_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text">This user will only be able to manage the selected event.</div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i> Create Admin Account
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleEventSelect() {
    var role = document.getElementById('role').value;
    var container = document.getElementById('eventSelectContainer');
    if (role === 'event_admin') {
        container.style.display = 'block';
        document.getElementById('event_access').required = true;
    } else {
        container.style.display = 'none';
        document.getElementById('event_access').required = false;
        document.getElementById('event_access').value = "";
    }
}
</script>

<?php include 'includes/footer.php'; ?>
