<?php
include '../includes/db.php';
include '../includes/auth.php';
check_login();

// Restrict access to Super Admins only
if ($_SESSION['event_access'] != 'all') {
    die("Access Denied: You do not have permission to manage admins.");
}

$success_message = "";
$error_message = "";

// Handle Role/Access Update
if (isset($_POST['update_role'])) {
    $admin_id = $_POST['admin_id'];
    $new_role = $_POST['role'];
    $new_status = $_POST['status'];
    $new_event_access = ($new_role == 'super_admin') ? NULL : $_POST['event_access'];

    // Prevent changing your own role to something else if you are the one logged in (locking yourself out?)
    if ($admin_id == $_SESSION['admin_id'] && ($new_role != 'super_admin' || $new_status != 'active')) {
        $error_message = "You cannot remove your own Super Admin role or de-activate yourself.";
    } else {
        $stmt = $conn->prepare("UPDATE admin SET role = ?, status = ?, event_access = ? WHERE id = ?");
        $stmt->bind_param("sssi", $new_role, $new_status, $new_event_access, $admin_id);
        if ($stmt->execute()) {
            $success_message = "Admin updated successfully.";
        } else {
            $error_message = "Error updating admin: " . $conn->error;
        }
        $stmt->close();
    }
}

// Handle Delete Admin
if (isset($_GET['delete'])) {
    $admin_id = $_GET['delete'];
    if ($admin_id == $_SESSION['admin_id']) {
        $error_message = "You cannot delete your own account.";
    } else {
        $stmt = $conn->prepare("DELETE FROM admin WHERE id = ?");
        $stmt->bind_param("i", $admin_id);
        if ($stmt->execute()) {
            $success_message = "Admin deleted successfully.";
        } else {
            $error_message = "Error deleting admin: " . $conn->error;
        }
        $stmt->close();
    }
}

// Fetch Admins
$sql = "SELECT * FROM admin";
$result = $conn->query($sql);

// Fetch Events for Dropdown
$events_result = $conn->query("SELECT id, event_name FROM events ORDER BY event_name ASC");
$events = [];
while ($row = $events_result->fetch_assoc()) {
    $events[] = $row;
}

$page_title = "Manage Admins";
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/topbar.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="action-grid p-3 bg-white rounded-4 shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                   <h5 class="mb-1">Admin Management</h5>
                   <p class="text-muted small mb-0">Control access levels and user roles</p>
                </div>
                <a href="add-admin.php" class="btn btn-primary d-flex align-items-center gap-2">
                    <i class="fas fa-user-plus"></i> Add New Admin
                </a>
            </div>
        </div>
    </div>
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

<div class="table-card">
    <div class="table-header">
        <h4><i class="fas fa-users-cog me-2" style="color: #667eea;"></i>System Administrators</h4>
    </div>
    
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Access</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $is_super = ($row['role'] == 'super_admin');
                        $role_badge = $is_super ? 'badge-primary' : 'badge-info';
                        $role_text = $is_super ? 'Super Admin' : 'Event Admin';
                        
                        $status_badge = ($row['status'] == 'active') ? 'badge-success' : 'badge-warning';
                        $status_text = ucfirst($row['status']);
                        
                        // Find event name if event admin
                        $access_text = "All Events";
                        if (!$is_super && $row['event_access']) {
                            foreach ($events as $evt) {
                                if ($evt['id'] == $row['event_access']) {
                                    $access_text = $evt['event_name'];
                                    break;
                                }
                            }
                        } elseif ($is_super) {
                            $access_text = "Full Access";
                        } else {
                            $access_text = "No Access";
                        }
                        
                        ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td class="fw-bold text-dark"><?php echo htmlspecialchars($row['username']); ?></td>
                            <td><span class="badge <?php echo $role_badge; ?>"><?php echo $role_text; ?></span></td>
                            <td><small class="text-secondary"><?php echo htmlspecialchars($access_text); ?></small></td>
                            <td><span class="badge <?php echo $status_badge; ?>"><?php echo $status_text; ?></span></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['id']; ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <?php if ($row['id'] != $_SESSION['admin_id']): ?>
                                <a href="manage-admins.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this admin?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <form method="POST" action="manage-admins.php">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Admin: <?php echo htmlspecialchars($row['username']); ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="admin_id" value="<?php echo $row['id']; ?>">
                                            
                                            <div class="mb-3">
                                                <label class="form-label">Role</label>
                                                <select name="role" class="form-select" onchange="toggleEventSelect(this, <?php echo $row['id']; ?>)">
                                                    <option value="super_admin" <?php echo ($row['role'] == 'super_admin') ? 'selected' : ''; ?>>Super Admin</option>
                                                    <option value="event_admin" <?php echo ($row['role'] == 'event_admin') ? 'selected' : ''; ?>>Event Admin</option>
                                                </select>
                                            </div>
                                            
                                            <div class="mb-3" id="eventSelectContainer<?php echo $row['id']; ?>" style="display: <?php echo ($row['role'] == 'event_admin') ? 'block' : 'none'; ?>;">
                                                <label class="form-label">Event Access</label>
                                                <select name="event_access" class="form-select">
                                                    <?php foreach ($events as $event): ?>
                                                        <option value="<?php echo $event['id']; ?>" <?php echo ($row['event_access'] == $event['id']) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($event['event_name']); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Status</label>
                                                <select name="status" class="form-select">
                                                    <option value="active" <?php echo ($row['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                                    <option value="inactive" <?php echo ($row['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" name="update_role" class="btn btn-primary">Save Changes</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center py-4'>No admins found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function toggleEventSelect(selectObj, id) {
    var container = document.getElementById('eventSelectContainer' + id);
    if (selectObj.value === 'event_admin') {
        container.style.display = 'block';
    } else {
        container.style.display = 'none';
    }
}
</script>

<?php include 'includes/footer.php'; ?>
