
<?php
require_once "../config/database.php";
require_once "../includes/auth.php";

// Get logged-in customer's ID
$user_id = $_SESSION["user_id"];

// Find customer's active token for today
$stmt = $conn->prepare("
    SELECT token_number, token_date, status
    FROM tokens
    WHERE user_id = ?
    AND token_date = CURDATE()
    AND status IN ('waiting', 'called')
    ORDER BY created_at DESC
    LIMIT 1
");

$stmt->execute([$user_id]);
$myToken = $stmt->fetch();

// Calculate patients ahead
$patientsAhead = 0;

if ($myToken) {

    $queueStmt = $conn->prepare("
        SELECT COUNT(*)
        FROM tokens
        WHERE token_date = ?
        AND token_number < ?
        AND status IN ('waiting', 'called')
    ");

    $queueStmt->execute([
        $myToken["token_date"],
        $myToken["token_number"]
    ]);

    $patientsAhead = (int) $queueStmt->fetchColumn();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>QueueLess - Patient Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>
    <div class="container">

    <div class="header">

    <h1>Welcome to QueueLess Lite!</h1>

    <h2>
        Hello, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!
    </h2>

    <p>You are successfully logged in.</p>

    <h3>Patient Dashboard</h3>

</div>

    <div class="card">

        <h2>Your Live Queue</h2>

        <?php if ($myToken): ?>

            <p>Your Token Number</p>

            <div class="token">
                Q<?php echo str_pad(
                    $myToken["token_number"],
                    3,
                    "0",
                    STR_PAD_LEFT
                ); ?>
            </div>

            <p>
                Status:
                <span class="status status-<?php echo htmlspecialchars($myToken["status"]); ?>">
                <?php echo htmlspecialchars($myToken["status"]); ?>
                </span>
            </p>

            <p>Patients ahead of you:</p>

            <div class="number">
                <?php echo $patientsAhead; ?>
            </div>

            <p class="message">
                Your queue position:
                <?php echo $patientsAhead + 1; ?>
            </p>

            <?php if ($myToken["status"] === "called"): ?>

                <h3 style="color:green;">
                    It's your turn! Please proceed.
                </h3>

            <?php else: ?>

                <p>Please wait for your turn.</p>

            <?php endif; ?>

        <?php else: ?>

            <p>You don't have an active token today.</p>

            <a href="book_token.php">Book Your Token</a>

        <?php endif; ?>

    </div>

    <div class="card">

        <h3>Quick Actions</h3>

        <a href="book_token.php" class="btn">Book a Token</a>

        <a href="my_tokens.php" class="btn">My Tokens</a>

        <a href="../logout.php" class="btn">Logout</a>

    </div>

</div>
</body>
</html>

