
<?php
session_start();

require_once "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {

        $message = "Please enter email and password.";

    } else {

        try {

            // Find the patient using their email
            $sql = "SELECT * FROM users WHERE email = ? AND role = 'customer'";

            $stmt = $conn->prepare($sql);
            $stmt->execute([$email]);

            $user = $stmt->fetch();

            // Verify the entered password
            if ($user && password_verify($password, $user["password"])) {

                // Create a fresh session ID
                session_regenerate_id(true);

                // Store patient information in session
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["name"];
                $_SESSION["user_role"] = $user["role"];

                header("Location: customer/dashboard.php");
                exit();

            } else {

                $message = "Invalid email or password.";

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

    <title>Patient Login - QueueLess Lite</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <div class="form-container">

        <h1>QueueLess Lite</h1>

        <h2>Patient Login</h2>

        <p>Welcome back! Login to manage your queue token.</p>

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
                placeholder="Enter your email"
                required
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <button type="submit">Login</button>

        </form>

        <p>Don't have an account?</p>

        <a href="register.php" class="btn">Create Account</a>

        <p>
            <a href="index.php">Back to Home</a>
        </p>

    </div>

</body>
</html>
