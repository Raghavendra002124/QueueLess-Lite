
<?php

// Start session if not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check whether a user is logged in
if (!isset($_SESSION["user_id"])) {

    // Redirect to admin login
    header("Location: ../admin/login.php");
    exit();

}

// Allow only admin accounts
if (!isset($_SESSION["user_role"]) ||
    $_SESSION["user_role"] !== "admin") {

    // Prevent customer access
    header("Location: ../login.php");
    exit();

}

?>
