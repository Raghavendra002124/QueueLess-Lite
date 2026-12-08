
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

    <style>
        .hero {
            background: #ffffff;
            padding: 60px 30px;
            text-align: center;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
            margin-top: 40px;
        }

        .hero h1 {
            font-size: 38px;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 17px;
            color: #64748b;
            margin-bottom: 25px;
        }

        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .feature-card {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
        }

        .feature-card h3 {
            margin-bottom: 10px;
        }

        .feature-card p {
            color: #64748b;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            color: #64748b;
        }
    </style>

</head>

<body>

<div class="container">

    <div class="header">

        <h1>QueueLess Lite</h1>

        <p>Smart Queue Management System</p>

    </div>

    <div class="hero">

        <h1>Welcome to QueueLess Lite</h1>

        <p>
            Book your queue token online, track your position,
            and save your valuable waiting time.
        </p>

        <div class="hero-buttons">

            <a href="login.php" class="btn">Patient Login</a>

            <a href="register.php" class="btn">Register Now</a>

            <a href="admin/login.php" class="btn">Admin Login</a>

        </div>

    </div>

    <div class="features">

        <div class="feature-card">

            <h3>Easy Token Booking</h3>

            <p>
                Book your queue token online without standing
                in long waiting lines.
            </p>

        </div>

        <div class="feature-card">

            <h3>Live Queue Status</h3>

            <p>
                Check your token status and know how many
                patients are ahead of you.
            </p>

        </div>

        <div class="feature-card">

            <h3>Save Your Time</h3>

            <p>
                Manage your waiting time more efficiently
                with our smart queue system.
            </p>

        </div>

    </div>

    <div class="footer">

        <p>QueueLess Lite &copy; <?php echo date("Y"); ?> | Smart Queue Management System</p>

    </div>

</div>

</body>
</html>
