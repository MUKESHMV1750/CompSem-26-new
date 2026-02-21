<?php
include 'includes/db.php';
include 'includes/header.php';

// Get Event ID
if (isset($_GET['id'])) {
    $event_id = intval($_GET['id']);
    
    // Auto-fix for testing: Update Event 8 to 2026 if it's 2025
    if ($event_id == 8) {
         $conn->query("UPDATE events SET event_date = '2026-03-12' WHERE id = 8 AND event_date < '2026-01-01'");
    }

    $sql = "SELECT * FROM events WHERE id = $event_id";
    $result = $conn->query($sql);

    // Fetch Student Coordinators (Unified Table)
    $student_sql = "SELECT * FROM coordinators WHERE event_id = $event_id AND type = 'student'";
    $student_result = $conn->query($student_sql);

    // Fetch Staff Coordinators (Unified Table)
    $staff_sql = "SELECT * FROM coordinators WHERE event_id = $event_id AND type = 'staff'";
    $staff_result = $conn->query($staff_sql);

    if ($result->num_rows > 0) {
        $event = $result->fetch_assoc();
    } else {
        echo "<script>window.location.href='index.php';</script>";
        exit();
    }
} else {
    echo "<script>window.location.href='index.php';</script>";
    exit();
}
?>

<!-- Event Header -->
<div class="events-header <?php echo ($event['category'] == 'non-technical') ? 'theme-green' : ''; ?>" data-aos="fade-down">
    <div class="container">
        <div class="header-icon">
            <i class="fas fa-edit"></i>
        </div>
        <h1><?php echo htmlspecialchars($event['event_name']); ?></h1>
        <p class="mb-3"><span class="badge bg-light text-dark rounded-pill px-3 py-2"><?php echo ucfirst($event['category']); ?> Event</span></p>
    </div>
</div>

<div class="container mb-5 <?php echo ($event['category'] == 'non-technical') ? 'theme-green' : ''; ?>" data-aos="fade-up">

    <!-- Event Info Row -->
    <div class="row align-items-center mb-5 text-white">
        <div class="col-md-8">
            <h2 class="display-6 fw-bold"><?php echo htmlspecialchars($event['event_name']); ?></h2>
            <p class="h5 text-white-50">
                <strong class="text-white">Venue:</strong> <?php echo htmlspecialchars($event['venue']); ?> 
                | <strong class="text-white">Date:</strong> <?php echo date('F d, Y', strtotime($event['event_date'])); ?>
                <?php if(!empty($event['event_time'])): ?>
                    at <?php echo date('h:i A', strtotime($event['event_time'])); ?>
                <?php endif; ?>
            </p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <h3 class="mb-1"><strong>Event Date:</strong> <?php echo date('F d, Y', strtotime($event['event_date'])); ?></h3>
            <?php 
                $status = '<span class="text-success fw-bold">Open for Registration</span>';
                $can_register = true;
                $now = new DateTime();
                
                // Logic Flow:
                // 1. If event date passed -> Completed
                // 2. If reg_close set and passed -> Registration Closed
                // 3. If reg_open set and future -> Registration Not Started
                // 4. Else -> Open

                $event_end = new DateTime($event['event_date']);
                $event_end->modify('+1 day'); // Assume event ends at end of day if only date provided?

                if ($now > $event_end) {
                    $status = '<span class="text-danger fw-bold">Completed</span>';
                    $can_register = false;
                } else {
                     if (!empty($event['reg_open']) && $event['reg_open'] != '0000-00-00 00:00:00') {
                        $open_time = new DateTime($event['reg_open']);
                        if ($now < $open_time) {
                            $status = '<span class="text-warning fw-bold">Opens: ' . $open_time->format('d M, h:i A') . '</span>';
                            $can_register = false;
                        }
                    }

                    if (!empty($event['reg_close']) && $event['reg_close'] != '0000-00-00 00:00:00') {
                        $close_time = new DateTime($event['reg_close']);
                        if ($now > $close_time) {
                            $status = '<span class="text-danger fw-bold">Closed: ' . $close_time->format('d M, h:i A') . '</span>';
                            $can_register = false;
                        } else {
                            // If open and has a close date, showing "Closes: ..." is helpful info
                             if ($can_register) {
                                 $status = '<span class="text-success fw-bold">Open (Closes: ' . $close_time->format('d M, h:i A') . ')</span>';
                             }
                        }
                    }
                }
                echo $status;
            ?>
        </div>
    </div>

    <div class="glass-card p-4 p-md-5 mb-5 position-relative overflow-hidden">
        <!-- Background Decoration -->
        <div class="position-absolute top-0 end-0 p-5 opacity-10">
            <i class="fas fa-laptop-code fa-10x text-white"></i>
        </div>

        <div class="position-relative z-1">
            <h2 class="h3 fw-bold text-white mb-4 border-bottom border-light pb-2">Description</h2>
            
            <!-- Note Box -->
            <div class="p-4 bg-white bg-opacity-10 rounded mb-4 border border-white border-opacity-10">
                <h5 class="text-warning mb-2"><i class="fas fa-exclamation-circle me-2"></i>Note</h5>
                <p class="text-white-50 mb-0 font-monospace small">This event may require team participation. Please check the rules regarding team size and composition.</p>
            </div>
            
            <p class="text-white lead mb-5" style="line-height: 1.8; text-align: justify;">
                <?php echo nl2br(htmlspecialchars($event['description'])); ?>
            </p>

            <?php if($can_register): ?>
                <div class="text-center">
                    <a href="register.php?event_id=<?php echo $event['id']; ?>" class="btn-view d-inline-block px-5 py-3 fs-5">Register Now</a>
                </div>
            <?php else: ?>
                <div class="text-center">
                    <h3 class="text-danger fw-bold">
                        <?php 
                            if ($now > $event_end) echo "Event Completed";
                            elseif (!empty($event['reg_open']) && $event['reg_open'] != '0000-00-00 00:00:00' && $now < new DateTime($event['reg_open'])) echo "Registration Opens on " . date('M d, h:i A', strtotime($event['reg_open']));
                            elseif (!empty($event['reg_close']) && $event['reg_close'] != '0000-00-00 00:00:00' && $now > new DateTime($event['reg_close'])) echo "Registration Closed";
                            else echo "Registration Not Available";
                        ?>
                    </h3>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Coordinators Section -->
    <div class="row g-4 mb-5">
        <!-- Student Coordinators -->
        <div class="col-lg-6" data-aos="fade-right">
            <h3 class="h3 fw-bold text-white mb-4">Student Coordinators</h3>
            <div class="row g-3">
                <?php if ($student_result->num_rows > 0): ?>
                    <?php while($sc = $student_result->fetch_assoc()): ?>
                    <div class="col-12">
                        <div class="glass-card p-3 d-flex align-items-center hover-lift">
                            <div class="flex-shrink-0 me-3">
                                <?php if (!empty($sc['photo'])): ?>
                                    <img src="<?php echo htmlspecialchars($sc['photo']); ?>" alt="Coordinator Photo" class="rounded object-fit-contain" style="width: auto; height: 60px;">
                                <?php else: ?>
                                    <div class="bg-white bg-opacity-25 rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                        <i class="fas fa-user-graduate fa-lg text-white"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="mb-1 text-white"><?php echo htmlspecialchars($sc['name']); ?></h5>
                                <p class="mb-0 text-white-50 small"><?php echo htmlspecialchars($sc['dept']); ?></p>
                                <p class="mb-0 text-white-50 small"><i class="fas fa-phone-alt me-1"></i> <a href="tel:<?php echo htmlspecialchars($sc['phone']); ?>" class="text-white text-decoration-none"><?php echo htmlspecialchars($sc['phone']); ?></a></p>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-white-50">No student coordinators listed.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Staff Coordinators -->
        <div class="col-lg-6" data-aos="fade-left">
            <h3 class="h3 fw-bold text-white mb-4">Staff Coordinators</h3>
            <div class="row g-3">
                <?php if ($staff_result->num_rows > 0): ?>
                    <?php while($stc = $staff_result->fetch_assoc()): ?>
                    <div class="col-12">
                        <div class="glass-card p-3 d-flex align-items-center hover-lift">
                            <div class="flex-shrink-0 me-3">
                                <?php if (!empty($stc['photo'])): ?>
                                    <img src="<?php echo htmlspecialchars($stc['photo']); ?>" alt="Coordinator Photo" class="rounded object-fit-contain" style="width: auto; height: 60px;">
                                <?php else: ?>
                                    <div class="bg-white bg-opacity-25 rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                        <i class="fas fa-chalkboard-teacher fa-lg text-white"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="mb-1 text-white"><?php echo htmlspecialchars($stc['name']); ?></h5>
                                <p class="mb-0 text-white-50 small"><?php echo htmlspecialchars($stc['dept']); ?></p>
                                <!-- Staff Phone might not be available or public, showing if it exists -->
                                <?php if(!empty($stc['phone'])): ?>
                                    <p class="mb-0 text-white-50 small"><i class="fas fa-phone-alt me-1"></i> <?php echo htmlspecialchars($stc['phone']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-white-50">No staff coordinators listed.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Contact Us Section (Static as requested in model) -->
    <section id="contacts" class="pt-5 border-top border-light border-opacity-10 position-relative">
        <h2 class="text-center text-white mb-5 display-6 fw-bold">Contact Us</h2>
        
        <div class="glass-card p-4 p-md-5">
            <div class="row g-4 justify-content-center">
                
                <!-- Contact Items -->
                <div class="col-md-6 col-lg-4 text-center">
                    <div class="p-3 hover-lift transition-all">
                        <h5 class="text-white fw-bold mb-1" style="font-family: 'Anta', sans-serif;">Mr. M. T. Ravi Prakasham</h5>
                        <p class="text-white-50 small mb-2">General Secretary(O), CSEA</p>
                        <a href="tel:+918754602767" class="d-block text-warning text-decoration-none small mb-1">+91 8754602767</a>
                        <a href="mailto:raviprakasham116@gmail.com" class="d-block text-warning text-decoration-none small">raviprakasham116@gmail.com</a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 text-center">
                    <div class="p-3 hover-lift transition-all">
                        <h5 class="text-white fw-bold mb-1" style="font-family: 'Anta', sans-serif;">Mr. S. Aravind</h5>
                        <p class="text-white-50 small mb-2">General Secretary(F), CSEA</p>
                        <a href="tel:+918778278866" class="d-block text-warning text-decoration-none small mb-1">+91 8778278866</a>
                        <a href="mailto:aravind9180@gmail.com" class="d-block text-warning text-decoration-none small">aravind9180@gmail.com</a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 text-center">
                    <div class="p-3 hover-lift transition-all">
                        <h5 class="text-white fw-bold mb-1" style="font-family: 'Anta', sans-serif;">Ms. J. V. Vishnupriya</h5>
                        <p class="text-white-50 small mb-2">General Secretary(O), CSI</p>
                        <a href="tel:+919342523988" class="d-block text-warning text-decoration-none small mb-1">+91 9342523988</a>
                        <a href="mailto:johnvijay141704@gmail.com" class="d-block text-warning text-decoration-none small">johnvijay141704@gmail.com</a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 text-center">
                    <div class="p-3 hover-lift transition-all">
                        <h5 class="text-white fw-bold mb-1" style="font-family: 'Anta', sans-serif;">Mr. R. Amirthanathan</h5>
                        <p class="text-white-50 small mb-2">General Secretary(F), CSI</p>
                        <a href="tel:+918610504901" class="d-block text-warning text-decoration-none small mb-1">+91 8610504901</a>
                        <a href="mailto:amirth300324@gmail.com" class="d-block text-warning text-decoration-none small">amirth300324@gmail.com</a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 text-center">
                    <div class="p-3 hover-lift transition-all">
                        <h5 class="text-white fw-bold mb-1" style="font-family: 'Anta', sans-serif;">Mr. S. Keerthivasan</h5>
                        <p class="text-white-50 small mb-2">President, IEI</p>
                        <a href="tel:+919443077459" class="d-block text-warning text-decoration-none small mb-1">+91 9443077459</a>
                        <a href="mailto:keerthi77459@gmail.com" class="d-block text-warning text-decoration-none small">keerthi77459@gmail.com</a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 text-center">
                    <div class="p-3 hover-lift transition-all">
                        <h5 class="text-white fw-bold mb-1" style="font-family: 'Anta', sans-serif;">Dr. R. Bhavani</h5>
                        <p class="text-white-50 small mb-2">Professor & Head</p>
                        <a href="tel:+919865791290" class="d-block text-warning text-decoration-none small mb-1">+91 9865791290</a>
                        <a href="mailto:bhavaniaucse@gmail.com" class="d-block text-warning text-decoration-none small">bhavaniaucse@gmail.com</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

</div>

<?php include 'includes/footer.php'; ?>
