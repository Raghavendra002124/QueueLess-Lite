<?php
require_once "../includes/admin_auth.php";
require_once "../config/database.php";
// Generate CSRF token for secure admin actions
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Message for admin actions
$action_message = "";

// Process Call Next Patient action
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["call_next"])) {

    try {

        // Verify CSRF token
        if (
            !isset($_POST["csrf_token"]) ||
            !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
        ) {
            throw new Exception("Invalid security token. Please refresh.");
        }

        $conn->beginTransaction();

        // Lock today's counter to serialize queue actions
        $lockStmt = $conn->prepare("
            SELECT last_number
            FROM daily_counters
            WHERE token_date = CURDATE()
            FOR UPDATE
        ");
        $lockStmt->execute();

        // Check whether another patient is already called
        $calledStmt = $conn->prepare("
            SELECT id
            FROM tokens
            WHERE token_date = CURDATE()
            AND status = 'called'
            LIMIT 1
        ");
        $calledStmt->execute();

        if ($calledStmt->fetch()) {

            throw new Exception(
                "A patient is already being served. Complete that token first."
            );

        }

        // Find the earliest waiting patient
        $nextStmt = $conn->prepare("
            SELECT id, token_number
            FROM tokens
            WHERE token_date = CURDATE()
            AND status = 'waiting'
            ORDER BY token_number ASC
            LIMIT 1
            FOR UPDATE
        ");

        $nextStmt->execute();
        $nextToken = $nextStmt->fetch();

        if (!$nextToken) {

            throw new Exception("No waiting patients in the queue.");

        }

        // Change waiting status to called
        $updateStmt = $conn->prepare("
            UPDATE tokens
            SET status = 'called'
            WHERE id = ? AND status = 'waiting'
        ");

        $updateStmt->execute([$nextToken["id"]]);

        $conn->commit();

        $action_message =
            "Token Q" .
            str_pad($nextToken["token_number"], 3, "0", STR_PAD_LEFT) .
            " has been called successfully!";

    } catch (Throwable $e) {

        if ($conn->inTransaction()) {
            $conn->rollBack();
        }

        error_log($e->getMessage());
        $action_message = $e->getMessage();
    }
}

// Process Mark Completed action
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["complete_token"])) {

    try {

        // Verify CSRF token
        if (
            !isset($_POST["csrf_token"]) ||
            !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
        ) {
            throw new Exception("Invalid security token. Please refresh.");
        }

        $token_id = (int) $_POST["complete_token"];

        // Complete only a currently called token from today
        $stmt = $conn->prepare("
            UPDATE tokens
            SET status = 'completed'
            WHERE id = ?
            AND token_date = CURDATE()
            AND status = 'called'
        ");

        $stmt->execute([$token_id]);

        if ($stmt->rowCount() > 0) {
            $action_message = "Patient treatment completed successfully!";
        } else {
            $action_message = "Token could not be completed.";
        }

    } catch (Throwable $e) {

        error_log($e->getMessage());
        $action_message = "Something went wrong. Please try again.";

    }
}

// Process Cancel Token action
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["cancel_token"])) {

    try {
        // Verify CSRF security token
        if (
            !isset($_POST["csrf_token"]) ||
            !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
        ) {
            throw new Exception("Invalid security token.");
        }

        $token_id = (int) $_POST["cancel_token"];

        // Cancel only today's waiting tokens
        $stmt = $conn->prepare("
            UPDATE tokens
            SET status = 'cancelled'
            WHERE id = ?
              AND token_date = CURDATE()
              AND status = 'waiting'
        ");

        $stmt->execute([$token_id]);

        if ($stmt->rowCount() > 0) {
            $action_message = "Token cancelled successfully!";
        } else {
            $action_message = "Only waiting tokens can be cancelled.";
        }

    } catch (Throwable $e) {
        error_log($e->getMessage());
        $action_message = "Something went wrong. Please try again.";
    }
}

// Get today's patient queue
$sql = "
    SELECT
        tokens.id,
        tokens.token_number,
        tokens.created_at,
        tokens.status,
        users.name AS patient_name
    FROM tokens
    INNER JOIN users ON tokens.user_id = users.id
    WHERE tokens.token_date = CURDATE()
    ORDER BY tokens.token_number ASC
";

$stmt = $conn->prepare($sql);
$stmt->execute();
$tokens = $stmt->fetchAll();

// Count queue statuses
$countSql = "
    SELECT
        COUNT(*) AS total,
        SUM(status = 'waiting') AS waiting,
        SUM(status = 'called') AS called,
        SUM(status = 'completed') AS completed,
        SUM(status = 'cancelled') AS cancelled
    FROM tokens
    WHERE token_date = CURDATE()
";

$countStmt = $conn->prepare($countSql);
$countStmt->execute();
$counts = $countStmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>QueueLess Lite - Admin Dashboard</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

    <header class="admin-welcome">

        <span class="admin-label">ADMIN CONTROL PANEL</span>

        <h1>QueueLess Lite</h1>

        <h2>Admin Dashboard</h2>

        <p>
            Welcome,
            <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!
        </p>

    </header>

    <section>

        <div class="admin-section-heading">
            <h2>Today's Queue Summary</h2>
            <p>Overview of today's patient activity.</p>
        </div>

        <div class="summary-grid admin-summary">

            <div class="summary-card">
                <h3>Total Tokens</h3>
                <p><?php echo $counts["total"]; ?></p>
            </div>

            <div class="summary-card">
                <h3>Waiting</h3>
                <p><?php echo $counts["waiting"] ?? 0; ?></p>
            </div>

            <div class="summary-card">
                <h3>Called</h3>
                <p><?php echo $counts["called"] ?? 0; ?></p>
            </div>

            <div class="summary-card">
                <h3>Completed</h3>
                <p><?php echo $counts["completed"] ?? 0; ?></p>
            </div>

            <div class="summary-card">
                <h3>Cancelled</h3>
                <p><?php echo $counts["cancelled"] ?? 0; ?></p>
            </div>

        </div>

    </section>

    <section class="admin-queue">

        <div class="admin-queue-heading">

            <div>
                <h2>Today's Patient Queue</h2>
                <p>Manage and monitor patient tokens.</p>
            </div>

        </div>

        <?php if ($action_message !== ""): ?>

            <p class="message admin-message">
                <?php echo htmlspecialchars($action_message); ?>
            </p>

        <?php endif; ?>

        <form method="POST" class="admin-call-form">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>"
            >

            <button
                type="submit"
                name="call_next"
                class="admin-call-button"
            >
                Call Next Patient
            </button>

        </form>

        <div class="table-wrapper">

            <table>

                <tr>
                    <th>Token</th>
                    <th>Patient Name</th>
                    <th>Booking Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                <?php if (count($tokens) > 0): ?>

                    <?php foreach ($tokens as $token): ?>

                    <tr>

                        <td>
                            Q<?php echo str_pad(
                                $token["token_number"],
                                3,
                                "0",
                                STR_PAD_LEFT
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($token["patient_name"]); ?>
                        </td>

                        <td>
                            <?php echo date(
                                "h:i A",
                                strtotime($token["created_at"])
                            ); ?>
                        </td>

                        <td>
                            <span class="status status-<?php echo htmlspecialchars($token["status"]); ?>">
                                <?php echo ucfirst($token["status"]); ?>
                            </span>
                        </td>

                        <td>

                            <?php if ($token["status"] === "called"): ?>

                                <form method="POST" class="admin-action-form">

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>"
                                    >

                                    <button
                                        type="submit"
                                        name="complete_token"
                                        value="<?php echo (int) $token["id"]; ?>"
                                        class="admin-complete-button"
                                    >
                                        Mark Completed
                                    </button>

                                </form>

                            <?php elseif ($token["status"] === "waiting"): ?>

                                <form
                                    method="POST"
                                    class="admin-action-form"
                                    onsubmit="return confirm('Are you sure you want to cancel this token?');"
                                >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>"
                                    >

                                    <button
                                        type="submit"
                                        name="cancel_token"
                                        value="<?php echo (int) $token["id"]; ?>"
                                        class="admin-cancel-button"
                                    >
                                        Cancel Token
                                    </button>

                                </form>

                            <?php else: ?>

                                -

                            <?php endif; ?>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5">No tokens booked today.</td>
                    </tr>

                <?php endif; ?>

            </table>

        </div>

        <div class="admin-links">

            <a href="dashboard.php">Refresh Queue</a>

            <a href="../logout.php">Logout</a>

        </div>

    </section>

</div>

</body>
</html>