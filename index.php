
<?php
require_once "config/database.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>QueueLess Lite - Smart Queue Management</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="home-page">

<div class="container">

    <header class="home-header">
        <div class="home-brand">
            <h1>QueueLess Lite</h1>
            <p>Smart Queue Management System</p>
        </div>

        <span class="home-tag">SMARTER QUEUES. BETTER CARE.</span>
    </header>

    <section class="home-hero">

        <div class="hero-content">

            <span class="hero-label">WELCOME TO QUEUELESS LITE</span>

            <h2>Less Waiting.<br>More Living.</h2>

            <p>
                Book your queue token online, track your position
                and manage your waiting time with a simpler,
                smarter queue experience.
            </p>

            <div class="home-buttons">

                <a href="login.php" class="btn primary-light">
                    Patient Login
                </a>

                <a href="register.php" class="btn outline-light">
                    Register Now
                </a>

                <a href="admin/login.php" class="btn outline-light">
                    Admin Login
                </a>

            </div>

        </div>

        <div class="queue-preview">

            <div class="preview-heading">
                <h3>Queue Preview</h3>
                <span class="preview-live">● Example</span>
            </div>

            <div class="preview-token">
                <span>Q014</span>
                <span class="preview-status">Completed</span>
            </div>

            <div class="preview-token">
                <span>Q015</span>
                <span class="preview-status">Now Serving</span>
            </div>

            <div class="preview-token">
                <span>Q016</span>
                <span class="preview-status">Waiting</span>
            </div>

            <div class="preview-note">
                A simple way to stay informed about your queue.
            </div>

        </div>

    </section>

    <section class="home-features-section">

        <div class="home-section-title">
            <h2>Designed to Make Waiting Easier</h2>
            <p>Simple tools for a smoother queue experience.</p>
        </div>

        <div class="home-features">

            <div class="home-feature">
                <div class="feature-icon">01</div>

                <h3>Easy Token Booking</h3>

                <p>
                    Book your queue token online without standing
                    in long waiting lines.
                </p>
            </div>

            <div class="home-feature">
                <div class="feature-icon">02</div>

                <h3>Queue Status Tracking</h3>

                <p>
                    Check your token status and see how many
                    patients are ahead of you.
                </p>
            </div>

            <div class="home-feature">
                <div class="feature-icon">03</div>

                <h3>Save Your Time</h3>

                <p>
                    Manage your waiting time more efficiently
                    with our smart queue system.
                </p>
            </div>

        </div>

    </section>

    <footer class="home-footer">
        <p>
            QueueLess Lite &copy; <?php echo date("Y"); ?>
            | Smart Queue Management System
        </p>
    </footer>

</div>

</body>
</html>
