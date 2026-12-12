
<?php
session_start();

require_once "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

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

    <main class="auth-page">

        <div class="auth-card">

            <h1 class="auth-brand">QueueLess Lite</h1>

            <h2>Patient Login</h2>

            <p class="auth-subtitle">
                Welcome back! Login to manage your queue token.
            </p>

            <?php if ($message !== ""): ?>

                <p class="message">
                    <?php echo htmlspecialchars($message); ?>
                </p>

            <?php endif; ?>

            <form method="POST" action="">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                >

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >

                <button type="submit" class="auth-submit">
                    Login
                </button>

            </form>

            <div class="auth-register">
                Don't have an account?
                <a href="register.php">Create Account</a>
            </div>

            <p class="auth-home">
                <a href="index.php">← Back to Home</a>
            </p>

        </div>

    </main>

</body>
</html>
