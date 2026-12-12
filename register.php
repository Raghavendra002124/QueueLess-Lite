
<?php
require_once "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // Check empty fields
    if (
        empty($name) ||
        empty($email) ||
        empty($password) ||
        empty($confirm_password)
    ) {

        $message = "Please fill in all fields.";

    }

    // Validate email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    }

    // Check password length
    elseif (strlen($password) < 6) {

        $message = "Password must contain at least 6 characters.";

    }

    // Check password confirmation
    elseif ($password !== $confirm_password) {

        $message = "Passwords do not match.";

    }

    else {

        try {

            // Check whether email already exists
            $check = $conn->prepare(
                "SELECT id FROM users WHERE email = ?"
            );

            $check->execute([$email]);

            if ($check->fetch()) {

                $message = "Email already registered.";

            } else {

                // Securely hash the password
                $hashed_password = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Insert new patient
                $sql = "INSERT INTO users (name, email, password, role)
                        VALUES (?, ?, ?, 'customer')";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    $name,
                    $email,
                    $hashed_password
                ]);

                $message = "Registration successful! You can now login.";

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

    <title>Patient Registration - QueueLess Lite</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <main class="auth-page">

        <div class="auth-card">

            <h1 class="auth-brand">QueueLess Lite</h1>

            <h2>Patient Registration</h2>

            <p class="auth-subtitle">
                Create your account to book queue tokens easily.
            </p>

            <?php if ($message !== ""): ?>

                <p class="message">
                    <?php echo htmlspecialchars($message); ?>
                </p>

            <?php endif; ?>

            <form method="POST" action="">

                <label for="name">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your full name"
                    required
                >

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
                    placeholder="Minimum 6 characters"
                    minlength="6"
                    required
                >

                <label for="confirm_password">Confirm Password</label>

                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Re-enter your password"
                    required
                >

                <button type="submit" class="auth-submit">
                    Create Account
                </button>

            </form>

            <div class="auth-register">
                Already registered?
                <a href="login.php">Login Here</a>
            </div>

            <p class="auth-home">
                <a href="index.php">← Back to Home</a>
            </p>

        </div>

    </main>

</body>
</html>
