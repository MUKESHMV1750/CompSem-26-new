<?php
include 'includes/db.php';
include 'includes/header.php';

// Ensure Columns Exist (Schema Update - Auto Fix)
try { $conn->query("ALTER TABLE registrations ADD COLUMN roll_no VARCHAR(50) AFTER name"); } catch (Exception $e) { }
try { $conn->query("ALTER TABLE registrations ADD COLUMN batch VARCHAR(50) AFTER dept"); } catch (Exception $e) { }
try { $conn->query("ALTER TABLE registrations ADD COLUMN year VARCHAR(20) AFTER batch"); } catch (Exception $e) { }


$success_message = "";
$error_message = "";

// Events Dropdown Data
$events_result = $conn->query("SELECT id, event_name, event_type FROM events ORDER BY event_name ASC");

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_id = $_POST['event_id'] ?? '';
    // If user didn't pick event, might be empty
    
    $name = $_POST['name'];
    $roll_no = $_POST['roll_no'];
    $dept = $_POST['dept'];
    $batch = $_POST['batch'];
    $year = $_POST['year'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $college = $_POST['college'] ?? 'Annamalai University'; 
    $team_members = isset($_POST['team_members']) ? $_POST['team_members'] : '';

    // Basic Validation
    if (empty($event_id) || empty($name) || empty($roll_no) || empty($dept) || empty($phone) || empty($email)) {
        $error_message = "Please fill in all required fields.";
    } else {
        // Validation: Check if default "Select Event" is chosen
        if ($event_id == "") {
             $error_message = "Please select an event.";
        } else {
             // Check Registration Time Validation
            $check_time = $conn->query("SELECT event_date, reg_open, reg_close FROM events WHERE id = " . intval($event_id))->fetch_assoc();
            $now = new DateTime();
            $is_open = true;
            $msg = "Registration is closed."; // Default message

            if ($check_time) {
                // Check if event date passed (Assume end of day)
                $event_end = new DateTime($check_time['event_date']);
                $event_end->modify('+1 day');
                if ($now > $event_end) { $is_open = false; $msg = "Event has ended."; }

                // Check reg_open
                if (!empty($check_time['reg_open']) && $check_time['reg_open'] != '0000-00-00 00:00:00') {
                    if ($now < new DateTime($check_time['reg_open'])) { $is_open = false; $msg = "Registration has not opened yet."; }
                }
                // Check reg_close
                if (!empty($check_time['reg_close']) && $check_time['reg_close'] != '0000-00-00 00:00:00') {
                    if ($now > new DateTime($check_time['reg_close'])) { $is_open = false; $msg = "Registration deadline has passed."; }
                }
            }

            if (!$is_open) {
                $error_message = $msg;
            } else {
                // Prepare Insert
                $stmt = $conn->prepare("INSERT INTO registrations (event_id, name, roll_no, dept, batch, year, phone, email, college, team_members) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("isssssssss", $event_id, $name, $roll_no, $dept, $batch, $year, $phone, $email, $college, $team_members);

                if ($stmt->execute()) {
                    $success_message = "Registration submitted successfully! Your ID: " . $stmt->insert_id;
                    // Reset fields or hide form? Standard is show success only.
                } else {
                    $error_message = "Error: " . $stmt->error;
                }
                $stmt->close();
            }
        }
    }
}
?>

<div class="main-content py-5" style="background-color: #f8f9fa; min-height: 80vh; margin-top: 80px;">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-gradient-primary text-white py-4 position-relative" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
                    <div class="position-absolute top-0 end-0 p-3 opacity-25 text-white">
                         <i class="fas fa-file-signature fa-4x"></i>
                    </div>
                    <h3 class="mb-1 fw-bold text-white"><i class="fas fa-pen-nib me-2"></i>Event Registration</h3>
                    <p class="mb-0 text-white-50">Fill in your details to participate</p>
                </div>
                <div class="card-body p-4 p-md-5 bg-white">
                    
                    <?php if ($success_message): ?>
                        <div class="alert alert-success d-flex align-items-center rounded-3 shadow-sm border-0 bg-success bg-opacity-10 text-success" role="alert">
                            <i class="fas fa-check-circle fs-4 me-3"></i>
                            <div><?php echo $success_message; ?></div>
                        </div>
                        <div class="text-center mt-4">
                            <a href="index.php" class="btn btn-outline-primary px-4 py-2 me-2">Back to Home</a>
                            <a href="register.php" class="btn btn-primary px-4 py-2">Register for Another Event</a>
                        </div>
                    <?php else: ?>
                    
                    <?php if ($error_message): ?>
                        <div class="alert alert-danger d-flex align-items-center rounded-3 shadow-sm border-0 bg-danger bg-opacity-10 text-danger" role="alert">
                             <i class="fas fa-exclamation-triangle fs-4 me-3"></i>
                             <div><?php echo $error_message; ?></div>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <!-- Event Selection -->
                        <div class="mb-4">
                            <label for="event_id" class="form-label fw-bold text-secondary text-uppercase small ls-1">Select Event <span class="text-danger">*</span></label>
                            <select class="form-select form-select-lg border-2 bg-light" id="event_id" name="event_id" required>
                                <option value="" selected disabled>Choose an event...</option>
                                <?php
                                if ($events_result->num_rows > 0) {
                                    while($row = $events_result->fetch_assoc()) {
                                        $selected = (isset($_GET['event_id']) && $_GET['event_id'] == $row['id']) ? 'selected' : '';
                                        echo "<option value='" . $row['id'] . "' $selected>" . htmlspecialchars($row['event_name']) . " (" . ucfirst($row['event_type']) . ")</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>

                        <div class="row g-3">
                            <!-- Personal Details -->
                            <div class="col-12"><h5 class="text-primary border-bottom pb-2 mt-2 fw-bold small text-uppercase ls-1">Student Details</h5></div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control bg-light border-0 py-2" placeholder="Enter your name" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Roll No <span class="text-danger">*</span></label>
                                <input type="text" name="roll_no" class="form-control bg-light border-0 py-2" placeholder="e.g. 2023101001" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Department <span class="text-danger">*</span></label>
                                <select name="dept" class="form-select bg-light border-0 py-2" required>
                                    <option value="" selected disabled>Select Dept</option>
                                    <option value="CSE">CSE</option>
                                    <option value="IT">IT</option>
                                    <option value="ECE">ECE</option>
                                    <option value="EEE">EEE</option>
                                    <option value="MECH">MECH</option>
                                    <option value="CIVIL">CIVIL</option>
                                    <option value="MCA">MCA</option>
                                    <option value="MBA">MBA</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Batch <span class="text-danger">*</span></label>
                                <input type="text" name="batch" class="form-control bg-light border-0 py-2" placeholder="e.g. 2023-27" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Year <span class="text-danger">*</span></label>
                                <select name="year" class="form-select bg-light border-0 py-2" required>
                                    <option value="1">1st Year</option>
                                    <option value="2">2nd Year</option>
                                    <option value="3">3rd Year</option>
                                    <option value="4">4th Year</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control bg-light border-0 py-2" placeholder="student@example.com" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" name="phone" class="form-control bg-light border-0 py-2" placeholder="10-digit number" pattern="[0-9]{10}" required>
                            </div>

                            <!-- College (Hidden or Readonly) -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">College Name</label>
                                <input type="text" name="college" class="form-control border-0" value="Annamalai University" readonly style="background-color: #f1f3f5;">
                            </div>
                        </div>

                        <!-- Team Members (Conditional) -->
                        <div class="mt-4">
                            <label class="form-label fw-semibold">Team Members (If Group Event)</label>
                            <textarea name="team_members" class="form-control bg-light border-0" rows="2" placeholder="Enter names of team members (comma separated)"></textarea>
                            <div class="form-text text-muted small">Leave blank for individual participation.</div>
                        </div>

                        <div class="d-grid gap-2 mt-5">
                            <button type="submit" class="btn btn-primary btn-lg shadow-sm fw-bold">
                                <i class="fas fa-paper-plane me-2"></i>Submit Registration
                            </button>
                            <a href="index.php" class="btn btn-link text-muted text-decoration-none text-center">Cancel</a>
                        </div>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<?php include 'includes/footer.php'; ?>
