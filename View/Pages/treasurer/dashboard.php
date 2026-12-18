

<?php
session_start();

require_once __DIR__ . "/../../../Model/treasurer/db.php";

// Check whether the Treasurer is logged in
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
	header("Location: login.php");
	exit();
}

$db = new Database();

// Get logged-in Treasurer information
$Name = $_SESSION["name"];
$ClubID = $_SESSION["club_id"];
$ClubName = $_SESSION["club_name"];

// Fetch dashboard information
$TotalBudget = $db->getTotalBudget($ClubID);
$TotalExpenses = $db->getTotalExpenses($ClubID);
$RemainingBalance = $TotalBudget - $TotalExpenses;
$PendingRequests = $db->getPendingRequests($ClubID);

$RecentTransactions = $db->getRecentTransactions($ClubID);
$PendingReports = $db->getPendingReports($ClubID);
?>

<!doctype html>
<html lang="en-US">

<head>
    <meta charset="UTF-8" />
    <title>Treasurer Dashboard</title>
    <link rel="stylesheet" href="../../Design/style.css" />
</head>

<body>

    <div class="treasurer-login-header">
        <h1>Club<span style="color: #db2775">Kit</span></h1>
        <h3>Treasurer Dashboard</h3>
    </div>

    <div class="topnav">
        <a href="./dashboard.php" class="active">Home</a>
        <a href="./budget.php">Budget</a>
        <a href="./transactions.php">Transactions</a>
        <a href="./reports.php">Reports</a>
        <a href="../../../Controller/treasurer/LogoutController.php">Logout</a>
    </div>

    <div class="dashboard-welcome">
        <h2>Welcome, <?= htmlspecialchars($Name) ?>!</h2>
        <p><?= htmlspecialchars($ClubName) ?> | Treasurer</p>
    </div>

    <!-- Financial Summary -->
    <h3 class="dashboard-heading">Financial Summary</h3>

    <div class="dashboard-summary">

        <div class="summary-box">
            <h4>Total Budget</h4>
            <p>৳ <?= number_format($TotalBudget, 2) ?></p>
        </div>

        <div class="summary-box">
            <h4>Total Expenses</h4>
            <p>৳ <?= number_format($TotalExpenses, 2) ?></p>
        </div>

        <div class="summary-box">
            <h4>Remaining Balance</h4>
            <p>৳ <?= number_format($RemainingBalance, 2) ?></p>
        </div>

        <div class="summary-box">
            <h4>Pending Requests</h4>
            <p><?= $PendingRequests ?></p>
        </div>

    </div>

    <!-- Quick Links -->
    <h3 class="dashboard-heading">Quick Actions</h3>

    <div class="dashboard-actions">
        <a href="./budget.php">Manage Budget</a>
        <a href="./transactions.php">Record Transaction</a>
        <a href="./reports.php">Submit Financial Report</a>
    </div>

    <!-- Recent Transactions -->
    <fieldset class="dashboard-fieldset">
        <legend>Recent Transactions</legend>

        <table>
            <tr>
                <th>Date</th>
                <th>Description</th>
                <th>Type</th>
                <th>Amount</th>
            </tr>

            <?php if (count($RecentTransactions) > 0): ?>

                <?php foreach ($RecentTransactions as $Transaction): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars(
                            	date(
                            		"d-m-Y",
                            		strtotime($Transaction["transaction_date"]),
                            	),
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($Transaction["description"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                            	$Transaction["transaction_type"],
                            ) ?>
                        </td>

                        <td>
                            ৳ <?= number_format($Transaction["amount"], 2) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="4">No transactions found.</td>
                </tr>

            <?php endif; ?>

        </table>
    </fieldset>

    <br />

    <!-- Pending Financial Tasks -->
    <fieldset class="dashboard-fieldset">
        <legend>Pending Financial Tasks</legend>

        <table>
            <tr>
                <th>Task</th>
                <th>Related Activity</th>
                <th>Status</th>
            </tr>

            <?php if (count($PendingReports) > 0): ?>

                <?php foreach ($PendingReports as $Report): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($Report["title"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($Report["report_type"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($Report["priority"]) ?>
                            Priority - Pending
                        </td>
                    </tr>
                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="3">No pending financial tasks.</td>
                </tr>

            <?php endif; ?>

        </table>
    </fieldset>

    <div class="footer">
        <p>
            &copy; 2026 ClubKit. Connecting Students Through Clubs &
            Activities. All Rights Reserved.
        </p>
    </div>

</body>
</html>
