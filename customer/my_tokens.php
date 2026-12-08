
<?php
require_once "../config/database.php";
require_once "../includes/auth.php";

$user_id = $_SESSION['user_id'];

$message = "";

// Generate CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Handle customer cancellation
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cancel_token"])) {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $message = "Invalid request. Please try again.";
    } else {

        $token_id = (int) $_POST["cancel_token"];

        $cancelQuery = $conn->prepare("
            UPDATE tokens
            SET status = 'cancelled'
            WHERE id = ?
            AND user_id = ?
            AND token_date = CURDATE()
            AND status = 'waiting'
        ");

        $cancelQuery->execute([$token_id, $user_id]);

        if ($cancelQuery->rowCount() > 0) {
            $message = "Your token has been cancelled successfully!";
        } else {
            $message = "Token could not be cancelled. Only today's waiting tokens can be cancelled.";
        }
    }
}

// Get customer's token history
$stmt = $conn->prepare("
    SELECT id, token_number, token_date, status, created_at
    FROM tokens
    WHERE user_id = ?
    ORDER BY created_at DESC
");

$stmt->execute([$user_id]);
$tokens = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Tokens - QueueLess Lite</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

    <div class="header">
        <h1>My Queue Tokens</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
    </div>

    <?php if ($message !== ""): ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <?php if (count($tokens) > 0): ?>

        <div class="queue-section">

            <h2>Token History</h2>

            <div class="table-wrapper">

                <table>
                    <tr>
                        <th>Token Number</th>
                        <th>Date</th>
                        <th>Booking Time</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>

                    <?php foreach ($tokens as $token): ?>

                        <tr>
                            <td>
                                <strong>
                                    Q<?php echo str_pad($token['token_number'], 3, '0', STR_PAD_LEFT); ?>
                                </strong>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($token['token_date']); ?>
                            </td>

                            <td>
                                <?php echo date("h:i A", strtotime($token['created_at'])); ?>
                            </td>

                            <td>
                                <span class="status status-<?php echo htmlspecialchars($token['status']); ?>">
                                    <?php echo htmlspecialchars($token['status']); ?>
                                </span>
                            </td>

                            <td>
                                <?php if ($token['status'] === 'waiting' && $token['token_date'] === date("Y-m-d")): ?>

                                    <form method="POST" onsubmit="return confirm('Are you sure you want to cancel this token?');">

                                        <input type="hidden" name="csrf_token"
                                            value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                                        <button type="submit"
                                            name="cancel_token"
                                            value="<?php echo (int) $token['id']; ?>">
                                            Cancel Token
                                        </button>

                                    </form>

                                <?php else: ?>

                                    -

                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </table>

            </div>
        </div>

    <?php else: ?>

        <p class="empty">You haven't booked any tokens yet.</p>

    <?php endif; ?>

    <br>

    <a href="dashboard.php" class="btn">Back to Dashboard</a>

</div>

</body>
</html>
