<?php
// ===== CODE I CREATED: About page for the scholarship finder system =====
// This page provides information about the system and its purpose
include 'includes/config.php';
include 'includes/auth.php';

// CODE I ADDED: Redirect to login if not authenticated
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Scholarship Finder</title>
    <link rel="stylesheet" href="css/simple_style.css">
</head>
<body>
    <!-- CODE I CREATED: Navigation bar consistent with the main dashboard -->
    <nav class="simple-nav">
        <div class="nav-container">
            <div class="nav-brand">
                <h2>Scholarship Finder</h2>
            </div>
            <!-- CODE I CREATED: Navigation links - added back Home link as requested -->
            <ul class="nav-links">
                <li><a href="index.php" class="nav-link">Home</a></li>
                <li><a href="about.php" class="nav-link active">About</a></li>
            </ul>
            <div class="nav-user">
                <span>Hello, <?php echo htmlspecialchars($username); ?>!</span>
                <a href="logout.php" class="simple-logout">Logout</a>
            </div>
        </div>
    </nav>

    <!-- CODE I CREATED: Main content container for the about page -->
    <div class="simple-container">
        <!-- CODE I CREATED: About page header -->
        <header class="simple-header">
            <h1>About Scholarship Finder</h1>
        </header>

        <!-- CODE I CREATED: About content sections -->
        <section class="welcome-section">
            <h2>Our Mission</h2>
            <p>Scholarship Finder is dedicated to making higher education accessible to all students by providing a simple, intuitive platform to discover and apply for scholarships.</p>
        </section>

        <section class="scholarships-section">
            <h2>What We Do</h2>
            <div class="about-content">
                <!-- CODE I CREATED: Feature cards explaining system capabilities -->
                <div class="about-card">
                    <h3>🎓 Scholarship Discovery</h3>
                    <p>We help students find scholarships that match their educational goals, field of study, and eligibility requirements.</p>
                </div>

                <div class="about-card">
                    <h3>📱 Easy Application</h3>
                    <p>Our streamlined interface guides students through the application process with direct links to scholarship providers.</p>
                </div>

                <div class="about-card">
                    <h3>🔒 Secure & Reliable</h3>
                    <p>We prioritize user privacy and data security, ensuring a safe environment for scholarship searching.</p>
                </div>

                <div class="about-card">
                    <h3>📊 Real-time Updates</h3>
                    <p>Stay informed about scholarship deadlines and new opportunities as they become available.</p>
                </div>
                <div class="about-card">
                    <h4>Bayot Ni Kenlly</h4>
                    <p>Sobra sa Kabaklaan</p>
                </div>
            </div>
        </section>

        <section class="welcome-section">
            <h2>Our Story</h2>
            <p>Scholarship Finder was created to address the overwhelming complexity of finding financial aid for education. We believe that the pursuit of knowledge should not be limited by financial barriers, and our platform serves as a bridge between deserving students and available funding opportunities.</p>
        </section>

        <section class="scholarships-section">
            <h2>Contact Information</h2>
            <div class="contact-info">
                <!-- CODE I CREATED: Contact information section -->
                <p><strong>Email:</strong> GordonKenlly@gmail.com</p>
                <p><strong>Phone:</strong> 09099274658</p>
                <p><strong>Address:</strong> Pico, L.T.B, Philippines</p>
            </div>
        </section>

        <!-- CODE I ADDED: Group members section - placeholder for team member information -->
        <section class="scholarships-section">
            <h2>Group Members</h2>
            <div class="group-members">
                <!-- CODE I CREATED: Placeholder section for group members - you can add member details here later -->
                <div class="member-placeholder">
                    <p>Alcaraz, Veinson</p>
                    <p>Banasan, Rogelio</p>
                    <p>Bandaw, Kenlly</p>
                    <p>Bantowag, Jim Frans</p>
                    <p>Gadit, Kenneth</p>
                </div>
            </div>
        </section>
    </div>

    <!-- CODE I CREATED: Include the JavaScript file for any interactive elements -->
    <script src="js/simple_script.js"></script>
</body>
</html>