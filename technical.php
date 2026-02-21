<?php
include 'includes/db.php';
include 'includes/header.php';
?>

<style>
    /* Glassmorphism Page Header */
    .events-header {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        padding: 80px 0 40px;
        margin-bottom: 40px;
        position: relative;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        text-align: center;
    }
    
    .events-header h1 {
        font-size: 3.5rem;
        font-weight: 800;
        color: #fff;
        text-shadow: 0 0 20px rgba(102, 126, 234, 0.6);
        margin-bottom: 1rem;
    }
    
    .events-header p {
        font-size: 1.2rem;
        color: rgba(255, 255, 255, 0.8);
        max-width: 600px;
        margin: 0 auto;
    }
    
    .header-icon {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 2.5rem;
        color: #fff;
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 0 15px rgba(102, 126, 234, 0.3);
    }
    
    /* Glass Filter Bar */
    .filter-bar {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .search-box {
        flex: 1;
        min-width: 250px;
        position: relative;
    }
    
    .search-box i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(255, 255, 255, 0.6);
    }
    
    .search-box input {
        width: 100%;
        padding: 12px 20px 12px 45px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 50px;
        color: #fff;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }
    
    .search-box input::placeholder {
        color: rgba(255, 255, 255, 0.4);
    }
    
    .search-box input:focus {
        background: rgba(255, 255, 255, 0.1);
        border-color: #667eea;
        outline: none;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
    }
    
    .filter-btn {
        padding: 8px 20px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 50px;
        background: rgba(255, 255, 255, 0.05);
        color: rgba(255, 255, 255, 0.8);
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .filter-btn.active, .filter-btn:hover {
        background: rgba(102, 126, 234, 0.3);
        border-color: #667eea;
        color: #fff;
        box-shadow: 0 0 10px rgba(102, 126, 234, 0.2);
    }
    
    /* Glass Event Cards */
    .event-card {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s ease;
        height: 100%;
        position: relative;
        display: flex;
        flex-direction: column;
    }
    
    .event-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        background: rgba(255, 255, 255, 0.08);
        border-color: rgba(255, 255, 255, 0.2);
    }
    
    .event-image {
        height: 180px;
        position: relative;
        background: linear-gradient(45deg, rgba(102, 126, 234, 0.2), rgba(118, 75, 162, 0.2));
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .event-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: absolute;
        top: 0;
        left: 0;
    }
    
    .event-icon-large {
        font-size: 4rem;
        color: rgba(255, 255, 255, 0.3);
        transition: all 0.5s ease;
    }
    
    .event-card:hover .event-icon-large {
        transform: scale(1.1) rotate(5deg);
        color: rgba(255, 255, 255, 0.5);
    }
    
    .event-status {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 5px 15px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        backdrop-filter: blur(5px);
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .status-upcoming {
        background: rgba(25, 118, 210, 0.2);
        color: #90caf9;
        border: 1px solid rgba(144, 202, 249, 0.3);
    }
    
    .status-ongoing {
        background: rgba(56, 142, 60, 0.2);
        color: #a5d6a7;
        border: 1px solid rgba(165, 214, 167, 0.3);
        animation: pulse 2s infinite;
    }
    
    .status-closed {
        background: rgba(211, 47, 47, 0.2);
        color: #ef9a9a;
        border: 1px solid rgba(239, 154, 154, 0.3);
    }
    
    .event-content {
        padding: 25px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    
    .event-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 10px;
    }
    
    .event-meta {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.6);
        margin-bottom: 15px;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    
    .event-meta i {
        color: #667eea;
        width: 20px;
        text-align: center;
        margin-right: 5px;
    }
    
    .event-description {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 20px;
        flex-grow: 1;
    }
    
    .btn-view {
        display: inline-block;
        padding: 10px 25px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        text-decoration: none;
        border-radius: 50px;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        width: 100%;
        text-align: center;
        margin-top: auto;
    }
    
    .btn-view:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
        color: white;
    }
    
    /* No Events State */
    .no-events {
        text-align: center;
        padding: 50px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .no-events i {
        font-size: 4rem;
        color: rgba(255, 255, 255, 0.2);
        margin-bottom: 20px;
    }
    
    .no-events h3 {
        color: #fff;
        margin-bottom: 10px;
    }
    
    .no-events p {
        color: rgba(255, 255, 255, 0.6);
    }

    @media (max-width: 768px) {
        .events-header h1 {
            font-size: 2.5rem;
        }
        .filter-bar {
            flex-direction: column;
            align-items: stretch;
        }
        .filter-buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
        }
    }
</style>

<!-- Events Header -->
<div class="events-header" data-aos="fade-down">
    <div class="container">
        <div class="header-icon">
            <i class="fas fa-microchip"></i>
        </div>
        <h1>Technical Events</h1>
        <p>Explore cutting-edge technical competitions, workshops, and hackathons</p>
    </div>
</div>

<!-- Main Content -->
<div class="container mb-5">
    
    <!-- Filter Bar -->
    <div class="filter-bar" data-aos="fade-up">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Search events..." onkeyup="filterEvents()">
        </div>
        <div class="filter-buttons text-center text-md-end mt-3 mt-md-0">
            <button class="filter-btn active" onclick="filterByCategory('all')">All</button>
            <button class="filter-btn" onclick="filterByCategory('hackathon')">Hackathons</button>
            <button class="filter-btn" onclick="filterByCategory('workshop')">Workshops</button>
            <button class="filter-btn" onclick="filterByCategory('coding')">Coding</button>
        </div>
    </div>
    
    <!-- Events Grid -->
    <div class="row" id="eventsGrid">
        <?php
        // Get technical events
        $sql = "SELECT * FROM events WHERE category = 'technical' ORDER BY event_date ASC";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                
                // Determine event status
                $today = date('Y-m-d');
                $eventDate = $row['event_date'];
                $status = '';
                $statusClass = '';
                
                if ($eventDate > $today) {
                    $status = 'Upcoming';
                    $statusClass = 'status-upcoming';
                } elseif ($eventDate == $today) {
                    $status = 'Live Now';
                    $statusClass = 'status-ongoing';
                } else {
                    $status = 'Closed';
                    $statusClass = 'status-closed';
                }
                
                // Determine icon based on name
                $eventName = strtolower($row['event_name']);
                $icon = 'fa-code';
                if (strpos($eventName, 'hackathon') !== false) $icon = 'fa-laptop-code';
                elseif (strpos($eventName, 'workshop') !== false) $icon = 'fa-chalkboard-teacher';
                elseif (strpos($eventName, 'quiz') !== false) $icon = 'fa-question-circle';
                elseif (strpos($eventName, 'coding') !== false) $icon = 'fa-terminal';
                
                ?>
                
                <div class="col-lg-4 col-md-6 mb-4 event-item" data-category="<?php echo strtolower($row['category']); ?>" data-aos="flip-left">
                    <div class="event-card">
                        <div class="event-image">
                            <?php if (!empty($row['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['event_name']); ?>">
                            <?php else: ?>
                                <i class="fas <?php echo $icon; ?> event-icon-large"></i>
                            <?php endif; ?>
                            <span class="event-status <?php echo $statusClass; ?>">
                                <?php echo $status; ?>
                            </span>
                        </div>
                        
                        <div class="event-content">
                            <h3 class="event-title"><?php echo htmlspecialchars($row['event_name']); ?></h3>
                            
                            <div class="event-meta">
                                <div><i class="fas fa-calendar-alt"></i> <?php echo date("d M Y", strtotime($row['event_date'])); ?></div>
                                <div><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($row['venue']); ?></div>
                            </div>
                            
                            <p class="event-description">
                                <?php echo htmlspecialchars(substr($row['description'], 0, 100)) . '...'; ?>
                            </p>
                            
                            <a href="event-details.php?id=<?php echo $row['id']; ?>" class="btn-view">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
                
                <?php
            }
        } else {
            ?>
            <div class="col-12" data-aos="fade-in">
                <div class="no-events">
                    <i class="fas fa-calendar-times"></i>
                    <h3>No Technical Events Found</h3>
                    <p>Check back later for upcoming technical events.</p>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</div>

<script>
// Search functionality
function filterEvents() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toUpperCase();
    const eventItems = document.getElementsByClassName('event-item');
    
    for (let i = 0; i < eventItems.length; i++) {
        const title = eventItems[i].getElementsByClassName('event-title')[0];
        if (title) {
            const textValue = title.textContent || title.innerText;
            if (textValue.toUpperCase().indexOf(filter) > -1) {
                eventItems[i].style.display = ""; // Show parent col
            } else {
                eventItems[i].style.display = "none";
            }
        }
    }
}

// Category filter
function filterByCategory(category) {
    const eventItems = document.getElementsByClassName('event-item');
    const filterButtons = document.getElementsByClassName('filter-btn');
    
    // Update active button
    for (let i = 0; i < filterButtons.length; i++) {
        filterButtons[i].classList.remove('active');
    }
    
    // Fix: `event` is passed implicitly in inline handlers, but better to be safe
    if(typeof event !== 'undefined' && event.target) {
        event.target.classList.add('active');
    }

    // Filter events
    for (let i = 0; i < eventItems.length; i++) {
        const title = eventItems[i].getElementsByClassName('event-title')[0];
        if (category === 'all') {
            eventItems[i].style.display = "";
        } else {
             // Heuristic: check if title contains the keyword
             const textValue = title.textContent || title.innerText;
             if (textValue.toLowerCase().includes(category)) {
                 eventItems[i].style.display = "";
             } else {
                 eventItems[i].style.display = "none";
             }
        }
    }
}
</script>

<?php include 'includes/footer.php'; ?>