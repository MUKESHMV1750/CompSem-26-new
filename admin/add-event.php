<?php
include '../includes/db.php';
include '../includes/auth.php';
check_login();

// Ensure db schema is up to date (Table creation)
$conn->query("CREATE TABLE IF NOT EXISTS coordinators (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    type ENUM('student', 'staff') NOT NULL,
    name VARCHAR(100) NOT NULL,
    dept VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    photo VARCHAR(255),
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
)");

// Ensure columns exist (Soft check)
$conn->query("ALTER TABLE events ADD COLUMN IF NOT EXISTS event_time TIME AFTER event_date");
$conn->query("ALTER TABLE events ADD COLUMN IF NOT EXISTS reg_open DATETIME AFTER description");
$conn->query("ALTER TABLE events ADD COLUMN IF NOT EXISTS reg_close DATETIME AFTER reg_open");

$event_access = $_SESSION['event_access'];
$edit_mode = false;
$event = [
    'event_name' => '',
    'category' => '',
    'event_type' => '',
    'venue' => '',
    'event_date' => '',
    'event_time' => '',
    'reg_open' => '',
    'reg_close' => '',
    'description' => '',
    'image_url' => ''
];
$student_coords = [];
$staff_coords = [];

$success_message = "";
$error_message = "";

// Check Edit Mode
if (isset($_GET['edit_id'])) {
    $edit_mode = true;
    $edit_id = $_GET['edit_id'];
    
    if ($event_access != 'all' && $event_access != $edit_id) {
        die("Access Denied");
    }

    $sql = "SELECT * FROM events WHERE id = $edit_id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $event = $result->fetch_assoc();
        
        // Ensure coordinators table exists
        $conn->query("CREATE TABLE IF NOT EXISTS coordinators (
            id INT AUTO_INCREMENT PRIMARY KEY,
            event_id INT NOT NULL,
            type ENUM('student', 'staff') NOT NULL,
            name VARCHAR(100) NOT NULL,
            dept VARCHAR(100) NOT NULL,
            phone VARCHAR(20),
            photo VARCHAR(255),
            FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
        )");

        // Fetch Coordinators
        $c_sql = "SELECT * FROM coordinators WHERE event_id = $edit_id";
        $c_res = $conn->query($c_sql);
        if ($c_res) {
            while($row = $c_res->fetch_assoc()) {
                if ($row['type'] == 'student') {
                    $student_coords[] = $row;
                } else {
                    $staff_coords[] = $row;
                }
            }
        }
    }
} else {
    if ($event_access != 'all') {
        die("Access Denied: Only Super Admins can add new events.");
    }
}

// Function to handle image upload
function uploadImage($file, $prefix) {
    if (isset($file) && $file['error'] == 0) {
        $target_dir = "../assets/images/coordinators/";
        if (!file_exists($target_dir)) { @mkdir($target_dir, 0777, true); }
        
        $ext = pathinfo($file["name"], PATHINFO_EXTENSION);
        $filename = $prefix . "_" . time() . uniqid() . "." . $ext;
        $target_file = $target_dir . $filename;
        
        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            return "assets/images/coordinators/" . $filename; // Store relative path
        }
    }
    return null;
}

// Handle Form Submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_name = $_POST['event_name'];
    $category = $_POST['category'];
    $event_type = $_POST['event_type'];
    $venue = $_POST['venue'];
    $event_date = $_POST['event_date'];
    $event_time = !empty($_POST['event_time']) ? $_POST['event_time'] : NULL;
    $reg_open = !empty($_POST['reg_open']) ? str_replace('T', ' ', $_POST['reg_open']) : NULL;
    $reg_close = !empty($_POST['reg_close']) ? str_replace('T', ' ', $_POST['reg_close']) : NULL;
    $description = $_POST['description'];
    
    $event_id = 0;

    if (isset($_POST['update_id'])) {
        // Update Event
        $update_id = $_POST['update_id'];
        $event_id = $update_id;
        
        if ($event_access != 'all' && $event_access != $update_id) die("Access Denied");

        $stmt = $conn->prepare("UPDATE events SET event_name=?, category=?, event_type=?, venue=?, event_date=?, event_time=?, reg_open=?, reg_close=?, description=? WHERE id=?");
        $stmt->bind_param("sssssssssi", $event_name, $category, $event_type, $venue, $event_date, $event_time, $reg_open, $reg_close, $description, $update_id);
        
        if ($stmt->execute()) {
            $success_message = "Event updated successfully!";
            // Update local var
            $event = array_merge($event, $_POST);
        } else {
            $error_message = "Error updating event: " . $conn->error;
        }

    } else {
        // Insert Event
        if ($event_access != 'all') die("Access Denied");

        $stmt = $conn->prepare("INSERT INTO events (event_name, category, event_type, venue, event_date, event_time, reg_open, reg_close, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssss", $event_name, $category, $event_type, $venue, $event_date, $event_time, $reg_open, $reg_close, $description);
        
        if ($stmt->execute()) {
            $event_id = $stmt->insert_id;
            $success_message = "New event added successfully!";
        } else {
            $error_message = "Error adding event: " . $conn->error;
        }
    }

    // Handle Coordinators (Delete All & Insert New logic for simplicity in update)
    if ($event_id > 0) {
        $conn->query("DELETE FROM coordinators WHERE event_id = $event_id");

        // Process Student Coordinators
        if (isset($_POST['student_name'])) {
            for ($i = 0; $i < count($_POST['student_name']); $i++) {
                $name = $_POST['student_name'][$i];
                if (empty($name)) continue;
                
                $dept = $_POST['student_dept'][$i];
                $phone = $_POST['student_phone'][$i];
                $old_photo = $_POST['student_existing_photo'][$i] ?? null;
                
                // Upload New Photo
                $photo_path = $old_photo;
                if (isset($_FILES['student_photo']['name'][$i]) && $_FILES['student_photo']['error'][$i] == 0) {
                    $file_data = [
                        'name' => $_FILES['student_photo']['name'][$i],
                        'type' => $_FILES['student_photo']['type'][$i],
                        'tmp_name' => $_FILES['student_photo']['tmp_name'][$i],
                        'error' => $_FILES['student_photo']['error'][$i],
                        'size' => $_FILES['student_photo']['size'][$i]
                    ];
                    $uploaded = uploadImage($file_data, "std_{$event_id}_$i");
                    if ($uploaded) $photo_path = $uploaded;
                }
                
                $stmt = $conn->prepare("INSERT INTO coordinators (event_id, type, name, dept, phone, photo) VALUES (?, 'student', ?, ?, ?, ?)");
                $stmt->bind_param("issss", $event_id, $name, $dept, $phone, $photo_path);
                $stmt->execute();
            }
        }

        // Process Staff Coordinators
        if (isset($_POST['staff_name'])) {
            for ($i = 0; $i < count($_POST['staff_name']); $i++) {
                $name = $_POST['staff_name'][$i];
                if (empty($name)) continue;
                
                $dept = $_POST['staff_dept'][$i];
                $old_photo = $_POST['staff_existing_photo'][$i] ?? null;
                
                // Upload New Photo
                $photo_path = $old_photo;
                if (isset($_FILES['staff_photo']['name'][$i]) && $_FILES['staff_photo']['error'][$i] == 0) {
                     $file_data = [
                        'name' => $_FILES['staff_photo']['name'][$i],
                        'type' => $_FILES['staff_photo']['type'][$i],
                        'tmp_name' => $_FILES['staff_photo']['tmp_name'][$i],
                        'error' => $_FILES['staff_photo']['error'][$i],
                        'size' => $_FILES['staff_photo']['size'][$i]
                    ];
                    $uploaded = uploadImage($file_data, "stf_{$event_id}_$i");
                    if ($uploaded) $photo_path = $uploaded;
                }
                
                $stmt = $conn->prepare("INSERT INTO coordinators (event_id, type, name, dept, photo) VALUES (?, 'staff', ?, ?, ?)");
                $stmt->bind_param("isss", $event_id, $name, $dept, $photo_path);
                $stmt->execute();
            }
        }
        
        // Refresh coords data
        if($edit_mode) {
           // We just updated, reload is messy without redirect, but we have partial data.
           // Since we deleted and re-inserted, easiest is to redirect to self to reload.
           // header("Location: add-event.php?edit_id=$event_id"); // Ideally
        }
    }
}

$page_title = $edit_mode ? "Edit Event" : "Add New Event";
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/topbar.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <?php if ($success_message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> <?php echo $success_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="<?php echo $edit_mode ? 'fas fa-edit' : 'fas fa-plus-circle'; ?> me-2"></i>
                    <?php echo $page_title; ?>
                </h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="" enctype="multipart/form-data">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="update_id" value="<?php echo $edit_id; ?>">
                    <?php endif; ?>

                    <!-- Basic Info -->
                    <h6 class="fw-bold mb-3 text-secondary border-bottom pb-2">Event Details</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Event Name <span class="text-danger">*</span></label>
                            <input type="text" name="event_name" class="form-control" value="<?php echo htmlspecialchars($event['event_name']); ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required>
                                <option value="technical" <?php echo ($event['category'] == 'technical') ? 'selected' : ''; ?>>Technical</option>
                                <option value="nontechnical" <?php echo ($event['category'] == 'nontechnical') ? 'selected' : ''; ?>>Non-Technical</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Type <span class="text-danger">*</span></label>
                            <select name="event_type" class="form-select" required>
                                <option value="group" <?php echo ($event['event_type'] == 'group') ? 'selected' : ''; ?>>Group</option>
                                <option value="individual" <?php echo ($event['event_type'] == 'individual') ? 'selected' : ''; ?>>Individual</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" name="event_date" class="form-control" value="<?php echo $event['event_date']; ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Time</label>
                            <input type="time" name="event_time" class="form-control" value="<?php echo $event['event_time'] ?? ''; ?>">
                        </div>
                         <div class="col-md-4">
                            <label class="form-label">Venue <span class="text-danger">*</span></label>
                            <input type="text" name="venue" class="form-control" value="<?php echo htmlspecialchars($event['venue']); ?>" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($event['description']); ?></textarea>
                        </div>
                    </div>

                    <!-- Registration Settings -->
                    <h6 class="fw-bold mt-4 mb-3 text-secondary border-bottom pb-2">Registration Settings</h6>
                    
                    <div class="mb-3 d-flex gap-2">
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="setRegistration('open')">
                            <i class="fas fa-calendar-check me-1"></i> Open Registration Now
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="setRegistration('close')">
                            <i class="fas fa-calendar-times me-1"></i> Close Registration Now
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="setRegistration('clear')">
                            <i class="fas fa-eraser me-1"></i> Clear Dates
                        </button>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Registration Opens At</label>
                            <input type="datetime-local" name="reg_open" id="reg_open" class="form-control" 
                                value="<?php echo isset($event['reg_open']) ? date('Y-m-d\TH:i', strtotime($event['reg_open'])) : ''; ?>">
                            <div class="form-text">Leave blank for no restriction</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Registration Closes At</label>
                            <input type="datetime-local" name="reg_close" id="reg_close" class="form-control" 
                                value="<?php echo isset($event['reg_close']) ? date('Y-m-d\TH:i', strtotime($event['reg_close'])) : ''; ?>">
                             <div class="form-text">Leave blank for no restriction</div>
                        </div>
                    </div>

                    <script>
                    function setRegistration(action) {
                        const now = new Date();
                        // Format to YYYY-MM-DDTHH:MM for datetime-local input
                        // Note: JS Date handles timezone locally. data-link to server might be needed if servers differ.
                        // Simple local time approach:
                        const year = now.getFullYear();
                        const month = String(now.getMonth() + 1).padStart(2, '0');
                        const day = String(now.getDate()).padStart(2, '0');
                        const hours = String(now.getHours()).padStart(2, '0');
                        const minutes = String(now.getMinutes()).padStart(2, '0');
                        const currentDatetime = `${year}-${month}-${day}T${hours}:${minutes}`;

                        if (action === 'open') {
                             document.getElementById('reg_open').value = currentDatetime;
                             document.getElementById('reg_close').value = ''; // Clear close date to keep it open indefinitely
                        } else if (action === 'close') {
                             document.getElementById('reg_close').value = currentDatetime;
                             // Optionally keep open date as is or ensure it's before close date
                        } else if (action === 'clear') {
                             document.getElementById('reg_open').value = '';
                             document.getElementById('reg_close').value = '';
                        }
                    }
                    </script>

                    <!-- Coordinators -->
                    <h6 class="fw-bold mt-4 mb-3 text-secondary border-bottom pb-2">Coordinators</h6>
                    
                    <!-- Student Coordinators -->
                    <label class="form-label fw-semibold text-primary">Student Coordinators</label>
                    <div id="student-coords-container">
                        <?php 
                        if (!empty($student_coords)) {
                            foreach($student_coords as $idx => $coord) {
                        ?>
                            <div class="coordinator-row row g-2 mb-2 align-items-end">
                                <div class="col-md-3">
                                    <input type="text" name="student_name[]" class="form-control form-control-sm" placeholder="Name" value="<?php echo htmlspecialchars($coord['name']); ?>">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="student_dept[]" class="form-control form-control-sm" placeholder="Dept" value="<?php echo htmlspecialchars($coord['dept']); ?>">
                                </div>
                                <div class="col-md-2">
                                    <input type="text" name="student_phone[]" class="form-control form-control-sm" placeholder="Phone" value="<?php echo htmlspecialchars($coord['phone']); ?>">
                                </div>
                                <div class="col-md-3">
                                    <input type="hidden" name="student_existing_photo[]" value="<?php echo $coord['photo']; ?>">
                                    <input type="file" name="student_photo[]" class="form-control form-control-sm">
                                    <?php if($coord['photo']): ?>
                                        <small><a href="../<?php echo $coord['photo']; ?>" target="_blank">View Photo</a></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                        <?php 
                            }
                        } else { 
                            // Empty row template if no coords
                        ?>
                            <div class="coordinator-row row g-2 mb-2 align-items-end">
                                <div class="col-md-3">
                                    <input type="text" name="student_name[]" class="form-control form-control-sm" placeholder="Name">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="student_dept[]" class="form-control form-control-sm" placeholder="Dept">
                                </div>
                                <div class="col-md-2">
                                    <input type="text" name="student_phone[]" class="form-control form-control-sm" placeholder="Phone">
                                </div>
                                <div class="col-md-3">
                                    <input type="file" name="student_photo[]" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    <button type="button" class="btn btn-sm btn-light border mt-1 mb-3" onclick="addStudentRow()">
                        <i class="fas fa-plus text-success"></i> Add Student Coordinator
                    </button>

                    <!-- Staff Coordinators -->
                    <br>
                    <label class="form-label fw-semibold text-success">Staff Coordinators</label>
                    <div id="staff-coords-container">
                        <?php 
                        if (!empty($staff_coords)) {
                            foreach($staff_coords as $idx => $coord) {
                        ?>
                            <div class="coordinator-row row g-2 mb-2 align-items-end">
                                <div class="col-md-4">
                                    <input type="text" name="staff_name[]" class="form-control form-control-sm" placeholder="Name" value="<?php echo htmlspecialchars($coord['name']); ?>">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" name="staff_dept[]" class="form-control form-control-sm" placeholder="Dept" value="<?php echo htmlspecialchars($coord['dept']); ?>">
                                </div>
                                <div class="col-md-3">
                                    <input type="hidden" name="staff_existing_photo[]" value="<?php echo $coord['photo']; ?>">
                                    <input type="file" name="staff_photo[]" class="form-control form-control-sm">
                                    <?php if($coord['photo']): ?>
                                        <small><a href="../<?php echo $coord['photo']; ?>" target="_blank">View Photo</a></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                        <?php 
                            }
                        } else { 
                        ?>
                            <div class="coordinator-row row g-2 mb-2 align-items-end">
                                <div class="col-md-4">
                                    <input type="text" name="staff_name[]" class="form-control form-control-sm" placeholder="Name">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" name="staff_dept[]" class="form-control form-control-sm" placeholder="Dept">
                                </div>
                                <div class="col-md-3">
                                    <input type="file" name="staff_photo[]" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    <button type="button" class="btn btn-sm btn-light border mt-1" onclick="addStaffRow()">
                        <i class="fas fa-plus text-success"></i> Add Staff Coordinator
                    </button>

                    <div class="text-end mt-4 pt-3 border-top">
                        <a href="manage-events.php" class="btn btn-light border me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <?php echo $edit_mode ? 'Update Event' : 'Create Event'; ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Remove row functionality
document.addEventListener('click', function(e) {
    if (e.target && e.target.closest('.remove-row')) {
        e.target.closest('.coordinator-row').remove();
    }
});

function addStudentRow() {
    const container = document.getElementById('student-coords-container');
    const div = document.createElement('div');
    div.className = 'coordinator-row row g-2 mb-2 align-items-end';
    div.innerHTML = `
        <div class="col-md-3">
            <input type="text" name="student_name[]" class="form-control form-control-sm" placeholder="Name">
        </div>
        <div class="col-md-3">
            <input type="text" name="student_dept[]" class="form-control form-control-sm" placeholder="Dept">
        </div>
        <div class="col-md-2">
            <input type="text" name="student_phone[]" class="form-control form-control-sm" placeholder="Phone">
        </div>
        <div class="col-md-3">
            <input type="file" name="student_photo[]" class="form-control form-control-sm">
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="fas fa-times"></i></button>
        </div>
    `;
    container.appendChild(div);
}

function addStaffRow() {
    const container = document.getElementById('staff-coords-container');
    const div = document.createElement('div');
    div.className = 'coordinator-row row g-2 mb-2 align-items-end';
    div.innerHTML = `
        <div class="col-md-4">
            <input type="text" name="staff_name[]" class="form-control form-control-sm" placeholder="Name">
        </div>
        <div class="col-md-4">
            <input type="text" name="staff_dept[]" class="form-control form-control-sm" placeholder="Dept">
        </div>
        <div class="col-md-3">
            <input type="file" name="staff_photo[]" class="form-control form-control-sm">
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="fas fa-times"></i></button>
        </div>
    `;
    container.appendChild(div);
}
</script>

<?php include 'includes/footer.php'; ?>
