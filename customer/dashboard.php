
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

    <title>QueueLess Lite - Patient Dashboard</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

    <header class="customer-welcome">

        <span class="customer-label">PATIENT PORTAL</span>

        <h1>Welcome to QueueLess Lite!</h1>

        <h2>
            Hello, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!
        </h2>

        <p>Your personal queue dashboard.</p>

    </header>

    <section class="customer-panel">

        <div class="customer-panel-title">
            <h2>Your Live Queue</h2>
            <p>View your current token and queue position.</p>
        </div>

        <?php if ($myToken): ?>

            <div class="customer-queue-layout">

                <div class="customer-token-box">

                    <p>YOUR TOKEN NUMBER</p>

                    <div class="token">
                        Q<?php echo str_pad(
                            $myToken["token_number"],
                            3,
                            "0",
                            STR_PAD_LEFT
                        ); ?>
                    </div>

                </div>

                <div class="customer-position-box">

                    <p>PATIENTS AHEAD</p>

                    <div class="number">
                        <?php echo $patientsAhead; ?>
                    </div>

                    <p>Queue position: <?php echo $patientsAhead + 1; ?></p>

                </div>

            </div>

            <div class="customer-status-line">

                <strong>Current Status:</strong>

                <span class="status status-<?php echo htmlspecialchars($myToken["status"]); ?>">
                    <?php echo htmlspecialchars(ucfirst($myToken["status"])); ?>
                </span>

            </div>

            <?php if ($myToken["status"] === "called"): ?>

                <div class="customer-turn-message">
                    It's your turn! Please proceed.
                </div>

            <?php else: ?>

                <div class="customer-wait-message">
                    Please wait for your turn. You can check your queue status here.
                </div>

            <?php endif; ?>

        <?php else: ?>

            <div class="customer-empty">

                <h3>No Active Token</h3>

                <p>You don't have an active token today. Book one to join the queue.</p>

                <a href="book_token.php" class="btn">
                    Book Your Token
                </a>

            </div>

        <?php endif; ?>

    </section>

    <section class="customer-panel">

        <div class="customer-panel-title">
            <h2>Quick Actions</h2>
            <p>Manage your tokens and account.</p>
        </div>

        <div class="customer-actions">

            <a href="book_token.php" class="btn">
                Book a Token
            </a>

            <a href="my_tokens.php" class="btn">
                My Tokens
            </a>

            <a href="../logout.php" class="btn logout-btn">
                Logout
            </a>

        </div>

    </section>

</div>

</body>
</html>
