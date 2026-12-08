
<?php
require_once "../includes/auth.php";
require_once "../config/database.php";

$message = "";
$token = null;

$today = date("Y-m-d");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    try {
        // Start database transaction
        $conn->beginTransaction();

        // Create today's counter if it does not exist
        $ensureCounter = $conn->prepare(
            "INSERT INTO daily_counters (token_date, last_number)
             VALUES (?, 0)
             ON DUPLICATE KEY UPDATE last_number = last_number"
        );

        $ensureCounter->execute([$today]);

        // Lock today's counter row
        $counterQuery = $conn->prepare(
            "SELECT last_number
             FROM daily_counters
             WHERE token_date = ?
             FOR UPDATE"
        );

        $counterQuery->execute([$today]);

        $lastNumber = (int)$counterQuery->fetchColumn();

        // Check whether patient already has an active token
        $checkToken = $conn->prepare(
            "SELECT token_number
             FROM tokens
             WHERE user_id = ?
             AND token_date = ?
             AND status IN ('waiting', 'called')
             LIMIT 1"
        );

        $checkToken->execute([
            $_SESSION["user_id"],
            $today
        ]);

        $existingToken = $checkToken->fetch();

        if ($existingToken) {

            $conn->rollBack();

            $message = "You already have an active token today: Q"
                     . str_pad($existingToken["token_number"], 3, "0", STR_PAD_LEFT);

        } else {

            // Generate next token number
            $newNumber = $lastNumber + 1;

            // Update daily counter
            $updateCounter = $conn->prepare(
                "UPDATE daily_counters
                 SET last_number = ?
                 WHERE token_date = ?"
            );

            $updateCounter->execute([
                $newNumber,
                $today
            ]);

            // Insert new token
            $insertToken = $conn->prepare(
                "INSERT INTO tokens
                 (user_id, token_number, token_date, status)
                 VALUES (?, ?, ?, 'waiting')"
            );

            $insertToken->execute([
                $_SESSION["user_id"],
                $newNumber,
                $today
            ]);

            // Save transaction
            $conn->commit();

            $token = "Q" . str_pad($newNumber, 3, "0", STR_PAD_LEFT);

            $message = "Your token has been booked successfully!";
        }

    } catch (PDOException $e) {

        if ($conn->inTransaction()) {
            $conn->rollBack();
        }

        error_log($e->getMessage());
        $message = "Something went wrong. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Book Token - QueueLess Lite</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

    <div class="header">

        <h1>QueueLess Lite</h1>

        <h2>Book Your Queue Token</h2>

        <p>Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!</p>

    </div>

    <div class="card">

    <?php if ($message !== ""): ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <?php if ($token !== null): ?>

        <h2>Your Token Number</h2>

        <div class="token">
            <?php echo htmlspecialchars($token); ?>
        </div>

        <p>Please wait for your turn.</p>

    <?php endif; ?>

    <form method="POST">
        <button type="submit">Book My Token</button>
    </form>

    <br>

    <a href="dashboard.php" class="btn">Back to Dashboard</a>

</div>

</div>

</body>
</html>
