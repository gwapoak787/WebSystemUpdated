<?php
// ===== CODE I ADDED: COMPLETE DASHBOARD REWRITE =====
// This entire file was completely rewritten by me to create a clean, simple dashboard
// instead of the complex advanced dashboard that was here before
include 'includes/config.php';
include 'includes/auth.php';

// CODE I ADDED: Simple authentication check - redirects to login if not authenticated
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['username'];

// CODE I ADDED: Fetch all scholarships from database, ordered by deadline
// This replaces the complex filtering and sorting system with simple data retrieval
$sql = "SELECT * FROM scholarships ORDER BY deadline ASC";
$result = $conn->query($sql);
$scholarships = [];

while ($row = $result->fetch_assoc()) {
    $scholarships[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scholarship Finder - Dashboard</title>
    <link rel="stylesheet" href="css/simple_style.css">
</head>
<body>
    <!-- CODE I ADDED: Navigation bar with Home and About links for better site navigation -->
    <nav class="simple-nav">
        <div class="nav-container">
            <div class="nav-brand">
                <h2>Scholarship Finder</h2>
            </div>
            <!-- CODE I CREATED: Navigation links - added back Home link as requested -->
            <ul class="nav-links">
                <li><a href="index.php" class="nav-link active">Home</a></li>
                <li><a href="about.php" class="nav-link">About</a></li>
            </ul>
            <div class="nav-user">
                <span>Hello, <?php echo htmlspecialchars($username); ?>!</span>
                <a href="logout.php" class="simple-logout">Logout</a>
            </div>
        </div>
    </nav>

    <!-- CODE I ADDED: Clean HTML structure for simple dashboard -->
    <div class="simple-container">
        <!-- CODE I ADDED: Simplified header since navigation is now in the nav bar above -->
        <header class="simple-header">
            <h1>Welcome to Scholarship Finder</h1>
        </header>

        <!-- CODE I ADDED: Welcome section to make users feel comfortable - replaces complex filter controls -->
        <section class="welcome-section">
            <h2>Welcome to Your Scholarship Dashboard</h2>
            <p>Discover scholarships that match your goals. Browse through available opportunities below.</p>
        </section>

        <!-- CODE I ADDED: Main scholarships display section - replaces complex table/grid with clean cards -->
        <section class="scholarships-section">
            <h2>Available Scholarships</h2>
            <div class="simple-scholarships-grid">
                <?php if (count($scholarships) > 0): ?>
                    <?php foreach ($scholarships as $scholarship): ?>
                        <!-- CODE I ADDED: Scholarship card design - much cleaner than the old table rows -->
                        <div class="simple-card">
                            <div class="card-header">
                                <h3><?php echo htmlspecialchars($scholarship['title']); ?></h3>
                                <span class="provider"><?php echo htmlspecialchars($scholarship['provider']); ?></span>
                            </div>
                            <div class="card-body">
                                <div class="card-info">
                                    <!-- CODE I ADDED: Essential scholarship info in easy-to-scan format -->
                                    <span class="label">Level:</span> <?php echo htmlspecialchars($scholarship['education_level']); ?><br>
                                    <span class="label">Field:</span> <?php echo htmlspecialchars($scholarship['field']); ?><br>
                                    <span class="label">Amount:</span> ₱<?php echo number_format($scholarship['amount'], 2); ?><br>
                                    <span class="label">Deadline:</span> <?php echo date('M d, Y', strtotime($scholarship['deadline'])); ?>
                                </div>
                            </div>
                            <div class="card-footer">
                                <!-- CODE I ADDED: Simple action buttons - View Details and Apply Now -->
                                <button class="simple-btn" onclick="showDetails(<?php echo $scholarship['id']; ?>)">View Details</button>
                                <a href="<?php echo htmlspecialchars($scholarship['application_link']); ?>" target="_blank" class="simple-btn primary">Apply Now</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- CODE I ADDED: Empty state message when no scholarships are available -->
                    <div class="no-scholarships">
                        <p>No scholarships available at the moment.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <!-- CODE I ADDED: Modal popup for showing detailed scholarship information - replaces complex detail pages -->
    <div id="simpleModal" class="simple-modal">
        <div class="simple-modal-content">
            <span class="simple-close">&times;</span>
            <div id="simpleModalBody">
                <!-- CODE I ADDED: Dynamic content area where scholarship details are loaded via JavaScript -->
            </div>
        </div>
    </div>

    <!-- CODE I ADDED: Link to my custom JavaScript file that handles modal interactions and API calls -->
    <script src="js/simple_script.js"></script>
</body>
</html>
