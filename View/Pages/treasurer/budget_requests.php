<?php
session_start();

require_once __DIR__ . "/../../../Model/treasurer/db.php";

// Check login
if (
	!isset($_SESSION["logged_in"]) ||
	$_SESSION["logged_in"] !== true ||
	!isset($_SESSION["treasurer_id"])
) {
	header("Location: login.php");
	exit();
}

$db = new Database();

// Live account status check
if (!$db->isTreasurerActive($_SESSION["treasurer_id"])) {
	session_unset();
	session_destroy();
	header("Location: login.php");
	exit();
}

$ClubID = (int) $_SESSION["club_id"];
$Name = $_SESSION["name"];
$ClubName = $_SESSION["club_name"];

$Filter = $_GET["status"] ?? "All";
$ValidFilters = ["All", "Pending", "Approved", "Rejected"];
if (!in_array($Filter, $ValidFilters, true)) {
	$Filter = "All";
}

$Requests = $db->getBudgetRequestsByClub($ClubID, $Filter);

$Message = $_SESSION["budget_req_message"] ?? "";
$MessageType = $_SESSION["budget_req_message_type"] ?? "";
unset($_SESSION["budget_req_message"]);
unset($_SESSION["budget_req_message_type"]);
?>
<!doctype html>
<html lang="en-US">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Budget Requests</title>

    <link rel="stylesheet" href="../../Design/style.css" />
</head>

<body>

    <div class="treasurer-login-header">
        <h1>Club<span style="color: #db2775">Kit</span></h1>
        <h3>Budget Request Management</h3>
    </div>

    <div class="topnav">
        <a href="./dashboard.php">Home</a>
        <a href="./budget.php">Budget</a>
        <a href="./budget_requests.php" class="active">Budget Requests</a>
        <a href="./transactions.php">Transactions</a>
        <a href="../../../Controller/treasurer/LogoutController.php">Logout</a>
    </div>

    <div class="dashboard-welcome">
        <h2>Budget Requests — <?= htmlspecialchars($ClubName) ?></h2>
        <p>Review requests submitted by Event Coordinators and Club Executives of your club.</p>
    </div>

    <div class="dashboard-actions" style="margin-bottom: 18px;">
        <?php foreach ($ValidFilters as $StatusOpt): ?>
            <a
                href="./budget_requests.php?status=<?= urlencode($StatusOpt) ?>"
                style="<?= $Filter === $StatusOpt ? "background-color: #db2775; color: #ffffff;" : "" ?>"
            >
                <?= htmlspecialchars($StatusOpt) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if ($Message != ""): ?>
        <p style="text-align: center; font-weight: bold; color: <?= $MessageType === "success" ? "green" : "red" ?>;">
            <?= htmlspecialchars($Message) ?>
        </p>
    <?php endif; ?>

    <fieldset class="dashboard-fieldset">
        <legend><?= htmlspecialchars($Filter) ?> Budget Requests</legend>

        <div style="overflow-x: auto;">
            <table>
                <tr>
                    <th>Request Title</th>
                    <th>Requester</th>
                    <th>Role</th>
                    <th>Club</th>
                    <th>Category</th>
                    <th>Requested Amount</th>
                    <th>Description</th>
                    <th>Request Date</th>
                    <th>Status</th>
                    <th>Action / Decision</th>
                </tr>

                <?php if (count($Requests) > 0): ?>
                    <?php foreach ($Requests as $Req): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($Req["title"]) ?></strong>
                                <?php if ($Req["event_id"] !== null): ?>
                                    <br><small>Event: <?= htmlspecialchars($Req["event_name"] ?? "Deleted Event") ?> (<?= htmlspecialchars($Req["event_status"] ?? "N/A") ?>)</small>
                                <?php else: ?>
                                    <br><small>General Club Request</small>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($Req["requester_name"] ?? "N/A") ?></td>
                            <td><?= htmlspecialchars($Req["requester_role"]) ?></td>
                            <td><?= htmlspecialchars($Req["club_name"]) ?></td>
                            <td><?= htmlspecialchars($Req["category"]) ?></td>
                            <td>৳ <?= number_format($Req["requested_amount"], 2) ?></td>
                            <td><?= htmlspecialchars($Req["description"]) ?></td>
                            <td><?= htmlspecialchars(date("d-m-Y", strtotime($Req["created_at"]))) ?></td>
                            <td>
                                <strong><?= htmlspecialchars($Req["status"]) ?></strong>
                            </td>
                            <td>
                                <?php if ($Req["status"] === "Pending"): ?>
                                    <form
                                        action="../../../Controller/treasurer/BudgetRequestController.php"
                                        method="POST"
                                        style="margin-bottom: 6px;"
                                    >
                                        <input type="hidden" name="request_id" value="<?= (int) $Req["id"] ?>" />
                                        <input type="hidden" name="decision" value="Approved" />
                                        <input
                                            type="number"
                                            name="approved_amount"
                                            min="0.01"
                                            step="0.01"
                                            value="<?= htmlspecialchars($Req["requested_amount"]) ?>"
                                            style="width: 110px; margin-bottom: 4px;"
                                            required
                                        />
                                        <br />
                                        <input type="submit" class="treasurer-submit" value="Approve" style="padding: 5px 10px;" />
                                    </form>
                                    <form
                                        action="../../../Controller/treasurer/BudgetRequestController.php"
                                        method="POST"
                                    >
                                        <input type="hidden" name="request_id" value="<?= (int) $Req["id"] ?>" />
                                        <input type="hidden" name="decision" value="Rejected" />
                                        <input type="submit" class="treasurer-reset" value="Reject" style="padding: 5px 10px;" />
                                    </form>
                                <?php else: ?>
                                    <?php if ($Req["status"] === "Approved" && $Req["approved_amount"] !== null): ?>
                                        Approved: ৳ <?= number_format($Req["approved_amount"], 2) ?><br />
                                    <?php endif; ?>
                                    <small>
                                        By: <?= htmlspecialchars($Req["reviewer_name"] ?? "Treasurer") ?><br />
                                        <?php if (!empty($Req["reviewed_at"])): ?>
                                            <?= htmlspecialchars(date("d-m-Y h:i A", strtotime($Req["reviewed_at"]))) ?>
                                        <?php endif; ?>
                                    </small>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10">No budget requests found for your club.</td>
                    </tr>
                <?php endif; ?>

            </table>
        </div>
    </fieldset>

    <div class="footer">
        <p>
            &copy; 2026 ClubKit. Connecting Students Through Clubs &
            Activities. All Rights Reserved.
        </p>
    </div>

</body>
</html>
