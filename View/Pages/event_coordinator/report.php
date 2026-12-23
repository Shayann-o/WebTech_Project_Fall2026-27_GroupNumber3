<?php
session_start();

require_once __DIR__ . "/../../../Model/Event_Coordinator/db.php";

if (
	!isset($_SESSION["logged_in"]) ||
	$_SESSION["logged_in"] !== true ||
	!isset($_SESSION["coordinator_id"])
) {
	header("Location: login.php");
	exit();
}

$db = new Database();

// Live account status check
if (!$db->isCoordinatorActive($_SESSION["coordinator_id"])) {
	session_unset();
	session_destroy();
	header("Location: login.php");
	exit();
}

$events = $db->getEvents($_SESSION["coordinator_id"]);
$expenses = $db->getExpenses($_SESSION["coordinator_id"]);
$ClubName = $_SESSION["club_name"] ?? "";

$Errors = $_SESSION["coord_expense_errors"] ?? [];
$Old = $_SESSION["coord_expense_old"] ?? [];
$Message = $_SESSION["coord_expense_message"] ?? "";
$MessageType = $_SESSION["coord_expense_message_type"] ?? "";

unset($_SESSION["coord_expense_errors"]);
unset($_SESSION["coord_expense_old"]);
unset($_SESSION["coord_expense_message"]);
unset($_SESSION["coord_expense_message_type"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Expense Reports | ClubKit</title>

    <link rel="stylesheet" href="../../Design/event-Co/Estyle.css">
</head>

<body class="dashboard-body">

    <div class="dashboard-layout">

        <aside class="sidebar">

            <div class="sidebar-logo">
                <h2>ClubKit</h2>
                <p>Event Coordinator</p>
                <?php if ($ClubName !== ""): ?>
                    <p style="margin-top: 4px; font-weight: bold; color: #d97706;"><?= htmlspecialchars($ClubName) ?></p>
                <?php endif; ?>
            </div>

            <div class="sidebar-div">
                <a href="dashboard.php">Create Club Events</a>
                <a href="report.php" class="active">Generate Reports</a>
                <a href="update_schedule.php">Update Event Schedules</a>
                <a href="volunteer_assignment.php">Assign Volunteers</a>
            </div>

            <div class="sidebar-bottom">
                <a href="../../../Controller/Event_Coordinator/LogoutController.php">Log Out</a>
            </div>

        </aside>

        <main class="dashboard-main">

            <div class="dashboard-header">
                <h1>Submit Event Expense Reports</h1>
                <p>Record and submit your club event expenses.</p>
            </div>

            <section class="dashboard-section">

                <div class="section-heading">
                    <h2>Expense Information</h2>
                    <p>Provide the details of your event expenses.</p>
                </div>

                <form id="expense-form"
                      class="dashboard-form"
                      action="../../../Controller/Event_Coordinator/ExpenseController.php"
                      method="POST">

                    <div class="form-group">

                        <label for="event_id">Select Event</label>

                        <select id="event_id" name="event_id">
                            <option value="">Select an event</option>
                            <?php foreach ($events as $ev): ?>
                                <option
                                    value="<?= $ev["id"] ?>"
                                    <?= (string) ($Old["event_id"] ?? "") === (string) $ev["id"] ? "selected" : "" ?>>
                                    <?= htmlspecialchars($ev["event_name"]) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="error-message"><?= htmlspecialchars($Errors["EventError"] ?? "") ?></p>

                        <label for="expense-category">Expense Category</label>

                        <select id="expense-category" name="category">
                            <option value="">Select category</option>
                            <option value="Venue" <?= ($Old["category"] ?? "") === "Venue" ? "selected" : "" ?>>Venue</option>
                            <option value="Food" <?= ($Old["category"] ?? "") === "Food" ? "selected" : "" ?>>Food and Refreshments</option>
                            <option value="Transportation" <?= ($Old["category"] ?? "") === "Transportation" ? "selected" : "" ?>>Transportation</option>
                            <option value="Decoration" <?= ($Old["category"] ?? "") === "Decoration" ? "selected" : "" ?>>Decoration</option>
                            <option value="Equipment" <?= ($Old["category"] ?? "") === "Equipment" ? "selected" : "" ?>>Equipment</option>
                            <option value="Other" <?= ($Old["category"] ?? "") === "Other" ? "selected" : "" ?>>Other</option>
                        </select>
                        <p class="error-message"><?= htmlspecialchars($Errors["CategoryError"] ?? "") ?></p>

                        <label for="expense-amount">Expense Amount (৳)</label>

                        <input type="number"
                               id="expense-amount"
                               name="amount"
                               placeholder="Enter amount"
                               min="0.01"
                               step="0.01"
                               value="<?= htmlspecialchars($Old["amount"] ?? "") ?>">
                        <p class="error-message"><?= htmlspecialchars($Errors["AmountError"] ?? "") ?></p>

                        <label for="expense-date">Expense Date</label>

                        <input type="date"
                               id="expense-date"
                               name="expense_date"
                               value="<?= htmlspecialchars($Old["expense_date"] ?? "") ?>">
                        <p class="error-message"><?= htmlspecialchars($Errors["DateError"] ?? "") ?></p>

                        <label for="expense-description">Expense Description</label>

                        <textarea id="expense-description"
                                  name="description"
                                  rows="4"
                                  placeholder="Explain the expense..."><?= htmlspecialchars($Old["description"] ?? "") ?></textarea>
                        <p class="error-message"><?= htmlspecialchars($Errors["DescriptionError"] ?? "") ?></p>

                        <label for="receipt-reference">
                            Receipt / Invoice Reference
                        </label>

                        <input type="text"
                               id="receipt-reference"
                               name="receipt_reference"
                               placeholder="Enter receipt or invoice number"
                               value="<?= htmlspecialchars($Old["receipt_reference"] ?? "") ?>">

                    </div>

                    <?php if ($Message != ""): ?>
                        <p style="font-weight: bold; color: <?= $MessageType === "success" ? "green" : "#b45309" ?>;">
                            <?= htmlspecialchars($Message) ?>
                        </p>
                    <?php endif; ?>

                    <button type="submit" class="dashboard-btn">
                        Submit Expense Report
                    </button>

                </form>

            </section>

            <section class="dashboard-section">

                <div class="section-heading">
                    <h2>Submitted Expense Reports</h2>
                    <p>Review previously recorded event expenses.</p>
                </div>

                <fieldset class="event-fieldset">
                    <legend>Expense History</legend>

                    <?php if (empty($expenses)): ?>
                        <p>No expense reports submitted yet.</p>
                    <?php else: ?>
                        <?php foreach ($expenses as $exp): ?>
                            <div class="ongoing-event">
                                <h3><?= htmlspecialchars($exp["event_name"]) ?> — ৳ <?= number_format($exp["amount"], 2) ?></h3>
                                <p><b>Category:</b> <?= htmlspecialchars($exp["category"]) ?></p>
                                <p><b>Expense Date:</b> <?= htmlspecialchars(date("d F Y", strtotime($exp["expense_date"]))) ?></p>
                                <p><b>Description:</b> <?= htmlspecialchars($exp["description"]) ?></p>
                                <?php if (!empty($exp["receipt_reference"])): ?>
                                    <p><b>Receipt Reference:</b> <?= htmlspecialchars($exp["receipt_reference"]) ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </fieldset>

            </section>

        </main>

    </div>

</body>
</html>
