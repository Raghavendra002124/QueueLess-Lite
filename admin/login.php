
<?php
session_start();

require_once "../config/database.php";

$message = "";

// Process admin login form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {

        $message = "Please enter email and password.";

    } else {

        try {

            // Find admin account
            $sql = "SELECT * FROM users WHERE email = ? AND role = 'admin'";

            $stmt = $conn->prepare($sql);
            $stmt->execute([$email]);

            $admin = $stmt->fetch();

            // Verify password
            if ($admin && password_verify($password, $admin["password"])) {

                session_regenerate_id(true);

                $_SESSION["user_id"] = $admin["id"];
                $_SESSION["user_name"] = $admin["name"];
                $_SESSION["user_role"] = $admin["role"];

                header("Location: dashboard.php");
                exit();

            } else {

                $message = "Invalid admin email or password.";

            }

        } catch (PDOException $e) {

            error_log($e->getMessage());
            $message = "Something went wrong. Please try again.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login - QueueLess Lite</title>

    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

    <div class="form-container">

        <h1>QueueLess Lite</h1>

        <h2>Admin Login</h2>

        <p>Login to manage the clinic queue.</p>

        <?php if ($message !== ""): ?>

            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>

        <?php endif; ?>

        <form method="POST">

            <label>Email Address</label>

            <input
                type="email"
                name="email"
                placeholder="Enter admin email"
                required
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Enter admin password"
                required
            >

            <button type="submit">Admin Login</button>

        </form>

        <p>
            <a href="../index.php">Back to Home</a>
        </p>

        <p>
            <a href="../login.php">Patient Login</a>
        </p>

    </div>

</body>
</html>
