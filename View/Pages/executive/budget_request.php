<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../../Model/executive/db.php";

// Check login (matches loginController.php)
if (
    !isset($_SESSION["loged_in"]) ||
    $_SESSION["loged_in"] !== true ||
    !isset($_SESSION["executive_id"])
) {
    header("Location: login.php");
    exit();
}

$db = new Database();

// Live account status check
if (!$db->isExecutiveActive((int) $_SESSION["executive_id"])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

$ClubID = (int) ($_SESSION["club_id"] ?? 0);
$ClubName = $_SESSION["club_name"] ?? "";
$Requests = $db->getExecutiveBudgetRequests($ClubID);

$Errors = $_SESSION["exec_budget_errors"] ?? [];
$Old = $_SESSION["exec_budget_old"] ?? [];
$Message = $_SESSION["exec_budget_message"] ?? "";
$MessageType = $_SESSION["exec_budget_message_type"] ?? "";

unset(
    $_SESSION["exec_budget_errors"],
    $_SESSION["exec_budget_old"],
    $_SESSION["exec_budget_message"],
    $_SESSION["exec_budget_message_type"]
);

function getBudgetStatusClass($status)
{
    if ($status === "Approved") {
        return "audience-tag audience-leadership";
    } elseif ($status === "Pending") {
        return "audience-tag audience-volunteers";
    }
    return "audience-tag audience-all";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClubKit - Budget Request</title>
    <link rel="stylesheet" href="../../Design/executive/announcements.css">
</head>
<body>

    <div class="navbar">
        <div class="nav-brand">
            <span class="logo">ClubKit</span>
            <span class="badge"><?= htmlspecialchars($ClubName) ?> | Executive Portal</span>
        </div>
        <div class="nav-links">
            <a href="dashboard.php" class="nav-item">Dashboard</a>
            <a href="members.php" class="nav-item">Members</a>
            <a href="announcements.php" class="nav-item">Announcements</a>
            <a href="budget_request.php" class="nav-item active">Budget Request</a>
        </div>
        <div class="nav-user">
            <a href="../../../Controller/executive/logoutController.php" class="nav-logout">Sign Out</a>
        </div>
    </div>

    <div class="announcements-container">

        <div class="box">
            <div class="section-header">
                <div>
                    <h2>Submit Club Budget Request</h2>
                    <p class="section-desc">Request general club funds from the Treasurer (not tied to a specific event)</p>
                </div>
            </div>

            <form action="../../../Controller/executive/budgetRequestController.php" method="POST">
                <fieldset class="form-fieldset">
                    <legend>Budget Request Details</legend>

                    <div class="form-group">
                        <label for="title">Request Title:</label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            placeholder="e.g. Lab Equipment Upgrade"
                            maxlength="150"
                            value="<?= htmlspecialchars($Old["title"] ?? "") ?>">
                        <p class="error"><?= htmlspecialchars($Errors["TitleError"] ?? "") ?></p>
                    </div>

                    <div class="form-row">
                        <div class="form-group flex-1">
                            <label for="category">Category:</label>
                            <select id="category" name="category">
                                <option value="">-- Select Category --</option>
                                <?php foreach ([
                                    "Events",
                                    "Workshops",
                                    "Equipment",
                                    "Marketing",
                                    "Operations",
                                    "Other",
                                ] as $CatOpt): ?>
                                    <option value="<?= $CatOpt ?>" <?= ($Old["category"] ?? "") === $CatOpt ? "selected" : "" ?>>
                                        <?= $CatOpt ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="error"><?= htmlspecialchars($Errors["CategoryError"] ?? "") ?></p>
                        </div>

                        <div class="form-group flex-1">
                            <label for="requested_amount">Requested Amount (৳):</label>
                            <input
                                type="number"
                                id="requested_amount"
                                name="requested_amount"
                                min="0.01"
                                step="0.01"
                                placeholder="Enter requested amount"
                                value="<?= htmlspecialchars($Old["requested_amount"] ?? "") ?>"
                                style="padding: 8px 12px; border: 1px solid rgb(203, 213, 225); border-radius: 4px; font-size: 13px;">
                            <p class="error"><?= htmlspecialchars($Errors["AmountError"] ?? "") ?></p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Description / Justification:</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            placeholder="Explain why the club needs this budget..."><?= htmlspecialchars($Old["description"] ?? "") ?></textarea>
                        <p class="error"><?= htmlspecialchars($Errors["DescriptionError"] ?? "") ?></p>
                    </div>

                    <?php if ($Message !== ""): ?>
                        <p style="font-weight: bold; color: <?= $MessageType === "success" ? "green" : "rgb(220, 38, 38)" ?>;">
                            <?= htmlspecialchars($Message) ?>
                        </p>
                    <?php endif; ?>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Submit Request</button>
                        <button type="reset" class="btn-secondary">Clear</button>
                    </div>
                </fieldset>
            </form>
        </div>

        <div class="box history-box" style="margin-top: 25px;">
            <div class="section-header">
                <h2>Submitted Budget Requests</h2>
                <span class="badge-count"><?= count($Requests) ?> Total</span>
            </div>

            <div class="history-list">
                <?php if (count($Requests) > 0): ?>
                    <?php foreach ($Requests as $Req): ?>
                        <div class="history-card">
                            <div class="card-top">
                                <span class="<?= getBudgetStatusClass($Req["status"]) ?>">
                                    <?= htmlspecialchars($Req["status"]) ?>
                                </span>
                                <span class="audience-tag audience-all">
                                    <?= htmlspecialchars($Req["category"]) ?>
                                </span>
                                <span class="send-date">
                                    <?= htmlspecialchars(date("M d, Y - h:i A", strtotime($Req["created_at"]))) ?>
                                </span>
                            </div>
                            <h3><?= htmlspecialchars($Req["title"]) ?> — ৳ <?= number_format($Req["requested_amount"], 2) ?></h3>
                            <p><?= nl2br(htmlspecialchars($Req["description"])) ?></p>
                            <?php if ($Req["status"] !== "Pending"): ?>
                                <p style="margin-top: 8px; font-size: 12px; color: rgb(100, 116, 139);">
                                    <?php if ($Req["status"] === "Approved" && $Req["approved_amount"] !== null): ?>
                                        <strong>Approved Amount:</strong> ৳ <?= number_format($Req["approved_amount"], 2) ?> |
                                    <?php endif; ?>
                                    <strong>Reviewed By:</strong> <?= htmlspecialchars($Req["reviewer_name"] ?? "Treasurer") ?>
                                    <?php if (!empty($Req["reviewed_at"])): ?>
                                        on <?= htmlspecialchars(date("M d, Y - h:i A", strtotime($Req["reviewed_at"]))) ?>
                                    <?php endif; ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: rgb(100, 116, 139);">No executive budget requests submitted yet.</p>
                <?php endif; ?>
            </div>
        </div>

    </div>

</body>
</html>