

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

// Logged-in Treasurer information
$ClubID = $_SESSION["club_id"];
$Name = $_SESSION["name"];
$ClubName = $_SESSION["club_name"];

// Fetch transactions
$ShowAll = isset($_GET["all"]) && $_GET["all"] == "1";

if ($ShowAll) {
	$Transactions = $db->getTransactions($ClubID);
} else {
	$Transactions = $db->getTransactions($ClubID, 6);
}

// Retrieve validation errors
$Errors = $_SESSION["transaction_errors"] ?? [];

// Retrieve success/error message
$Message = $_SESSION["transaction_message"] ?? "";
$MessageType = $_SESSION["transaction_message_type"] ?? "";

// Clear session data after retrieving
unset($_SESSION["transaction_errors"]);
unset($_SESSION["transaction_message"]);
unset($_SESSION["transaction_message_type"]);
?>

<!doctype html>
<html lang="en-US">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Transaction Management</title>

    <link rel="stylesheet" href="../../Design/style.css" />
    <script src="../../js/pages/treasurer/transactions.js"></script>
</head>

<body>

    <div class="treasurer-login-header">
        <h1>Club<span style="color: #db2777">Kit</span></h1>
        <h3>Transaction Management</h3>
    </div>

    <div class="topnav">
        <a href="./dashboard.php">Home</a>
        <a href="./budget.php">Budget</a>
        <a href="./budget_requests.php">Budget Requests</a>
        <a href="./transactions.php" class="active">Transactions</a>
        <a href="../../../Controller/treasurer/LogoutController.php">Logout</a>
    </div>

    <!-- Record New Transaction -->
    <h3 class="dashboard-heading">Record New Transaction</h3>

    <form
        action="../../../Controller/treasurer/TransactionController.php"
        method="POST"
    >

        <fieldset class="transaction-fieldset">

            <legend>Transaction Information</legend>

            <table class="input-table">

                <!-- Transaction Type -->
                <tr>
                    <td>
                        <label for="TransactionType">
                            Transaction Type:
                        </label>
                    </td>

                    <td>
                        <select
                            id="TransactionType"
                            name="TransactionType"
                        >
                            <option value="">Select Transaction Type</option>
                            <option value="Income">Income</option>
                            <option value="Expense">Expense</option>
                        </select>

                        <p id="TransactionTypeError">
                            <?= htmlspecialchars(
                            	$Errors["TransactionType"] ?? "",
                            ) ?>
                        </p>
                    </td>
                </tr>

                <!-- Transaction Category -->
                <tr>
                    <td>
                        <label for="TransactionCategory">
                            Category:
                        </label>
                    </td>

                    <td>
                        <select
                            id="TransactionCategory"
                            name="TransactionCategory"
                        >
                            <option value="">Select Category</option>

                            <?php
                            $Categories = [
                            	"Membership Fee",
                            	"Event Registration",
                            	"Sponsorship",
                            	"Donation",
                            	"Event Expenses",
                            	"Equipment",
                            	"Transportation",
                            	"Other",
                            ];

                            foreach ($Categories as $Category): ?>

                                <option value="<?= htmlspecialchars(
                                	$Category,
                                ) ?>">
                                    <?= htmlspecialchars($Category) ?>
                                </option>

                            <?php endforeach;
                            ?>

                        </select>

                        <p id="TransactionCategoryError">
                            <?= htmlspecialchars(
                            	$Errors["TransactionCategory"] ?? "",
                            ) ?>
                        </p>
                    </td>
                </tr>

                <!-- Transaction Amount -->
                <tr>
                    <td>
                        <label for="TransactionAmount">
                            Amount (৳):
                        </label>
                    </td>

                    <td>
                        <input
                            type="number"
                            id="TransactionAmount"
                            name="TransactionAmount"
                            min="0.01"
                            step="0.01"
                            placeholder="Enter transaction amount"
                        />

                        <p id="TransactionAmountError">
                            <?= htmlspecialchars(
                            	$Errors["TransactionAmount"] ?? "",
                            ) ?>
                        </p>
                    </td>
                </tr>

                <!-- Transaction Date -->
                <tr>
                    <td>
                        <label for="TransactionDate">
                            Transaction Date:
                        </label>
                    </td>

                    <td>
                        <input
                            type="date"
                            id="TransactionDate"
                            name="TransactionDate"
                        />

                        <p id="TransactionDateError">
                            <?= htmlspecialchars(
                            	$Errors["TransactionDate"] ?? "",
                            ) ?>
                        </p>
                    </td>
                </tr>

                <!-- Transaction Description -->
                <tr>
                    <td>
                        <label for="TransactionDescription">
                            Description:
                        </label>
                    </td>

                    <td>
                        <textarea
                            id="TransactionDescription"
                            name="TransactionDescription"
                            rows="3"
                            placeholder="Enter transaction details"
                        ></textarea>
                    </td>
                </tr>

                <!-- Transaction Reference -->
                <tr>
                    <td>
                        <label for="TransactionReference">
                            Reference / Receipt No.:
                        </label>
                    </td>

                    <td>
                        <input
                            type="text"
                            id="TransactionReference"
                            name="TransactionReference"
                            maxlength="100"
                            placeholder="Enter reference number (optional)"
                        />

                        <p id="TransactionReferenceError">
                            <?= htmlspecialchars(
                            	$Errors["TransactionReference"] ?? "",
                            ) ?>
                        </p>
                    </td>
                </tr>

            </table>

        </fieldset>


        <!-- Success/Error Message -->
        <?php if ($Message != ""): ?>

            <p style="
                text-align: center;
                color: <?= $MessageType == "success" ? "green" : "red" ?>;
            ">
                <?= htmlspecialchars($Message) ?>
            </p>

        <?php endif; ?>
        <br />

        <input
            type="submit"
            class="transaction-submit"
            value="Record Transaction"
        />

        <input
            type="reset"
            class="treasurer-reset"
            value="Reset"
        />

    </form>

    <!-- Transaction History -->
    <h3 class="dashboard-heading">Transaction History</h3>

    <fieldset class="transaction-fieldset">

        <legend>
            <?= $ShowAll ? "All Transactions" : "Recent Transactions" ?>
        </legend>

        <table class="data-table">

            <tr>
                <th>Date</th>
                <th>Description</th>
                <th>Type</th>
                <th>Amount</th>
            </tr>

            <?php if (count($Transactions) > 0): ?>

                <?php foreach ($Transactions as $Transaction): ?>

                    <tr>
                        <td>
                            <?= date(
                            	"d-m-Y",
                            	strtotime($Transaction["transaction_date"]),
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                            	$Transaction["description"] ?:
                            	$Transaction["category"],
                            ) ?>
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
                    <td colspan="4">
                        No transactions found.
                    </td>
                </tr>

            <?php endif; ?>

        </table>

        <div class="transaction-view-all">

            <?php if (!$ShowAll && count($Transactions) > 0): ?>

                <a href="./transactions.php?all=1">
                    View All Transactions →
                </a>

            <?php elseif ($ShowAll): ?>

                <a href="./transactions.php">
                    View Recent Transactions →
                </a>

            <?php endif; ?>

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
