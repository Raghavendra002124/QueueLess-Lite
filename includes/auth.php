
<?php

// Start session if it is not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check whether the patient is logged in
if (!isset($_SESSION["user_id"])) {

    // Redirect to login page
    header("Location: ../login.php");
    exit();

}

// Allow only customer accounts
if ($_SESSION["user_role"] !== "customer") {
    header("Location: ../login.php");
    exit();
}

?>
