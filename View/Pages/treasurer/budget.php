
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

// Fetch the latest active budget
$Budget = $db->getActiveBudget($ClubID);

$TotalBudget = 0;
$AllocatedFunds = 0;
$UnallocatedFunds = 0;
$Allocations = [];

if ($Budget) {
	$TotalBudget = $Budget["total_amount"];

	// Fetch allocated funds
	$AllocatedFunds = $db->getAllocatedFunds($Budget["id"]);

	// Calculate unallocated funds
	$UnallocatedFunds = $TotalBudget - $AllocatedFunds;

	// Fetch existing allocations
	$Allocations = $db->getBudgetAllocations($Budget["id"]);
}

// Budget validation errors
$BudgetTitleError = $_SESSION["BudgetTitleError"] ?? "";
$BudgetError = $_SESSION["BudgetError"] ?? "";
$PeriodError = $_SESSION["PeriodError"] ?? "";
$StartDateError = $_SESSION["StartDateError"] ?? "";
$EndDateError = $_SESSION["EndDateError"] ?? "";

// Allocation validation errors
$CategoryError = $_SESSION["CategoryError"] ?? "";
$AmountError = $_SESSION["AmountError"] ?? "";

// Get messages for respective forms
$BudgetMessage = $_SESSION["budget_message"] ?? "";
$AllocationMessage = $_SESSION["allocation_message"] ?? "";
$BudgetMessageType = $_SESSION["budget_message_type"] ?? "";
$AllocationMessageType = $_SESSION["allocation_message_type"] ?? "";

// Clear messages after retrieving them
unset($_SESSION["BudgetTitleError"]);
unset($_SESSION["BudgetError"]);
unset($_SESSION["PeriodError"]);
unset($_SESSION["StartDateError"]);
unset($_SESSION["EndDateError"]);
unset($_SESSION["CategoryError"]);
unset($_SESSION["AmountError"]);
unset($_SESSION["budget_message"]);
unset($_SESSION["allocation_message"]);
unset($_SESSION["budget_message_type"]);
unset($_SESSION["allocation_message_type"]);
?>

<!doctype html>
<html lang="en-US">

<head>
    <meta charset="UTF-8" />
    <title>Budget Management</title>

    <link rel="stylesheet" href="../../Design/style.css" />
    <script src="../../js/pages/treasurer/budget.js"></script>
</head>

<body>

    <!-- Header -->
    <div class="treasurer-login-header">
        <h1>Club<span style="color: #db2775">Kit</span></h1>
        <h3>Budget Management</h3>
    </div>

    <!-- Navigation -->
    <div class="topnav">
        <a href="./dashboard.php">Home</a>
        <a href="./budget.php" class="active">Budget</a>
        <a href="./budget_requests.php">Budget Requests</a>
        <a href="./transactions.php">Transactions</a>
        <a href="../../../Controller/treasurer/LogoutController.php">Logout</a>
    </div>

    <!-- Current Budget -->
    <h3 class="budget-heading">Current Budget Overview</h3>

    <div class="budget-summary">

        <div class="summary-box">
            <h4>Total Budget</h4>
            <p>৳ <?= number_format($TotalBudget, 2) ?></p>
        </div>

        <div class="summary-box">
            <h4>Allocated Funds</h4>
            <p>৳ <?= number_format($AllocatedFunds, 2) ?></p>
        </div>

        <div class="summary-box">
            <h4>Unallocated Funds</h4>
            <p>৳ <?= number_format($UnallocatedFunds, 2) ?></p>
        </div>

    </div>

    <!-- Existing Allocations -->
    <fieldset class="budget-fieldset">
        <legend>Existing Budget Allocations</legend>

        <table class="budget-table">

            <tr>
                <th>Category</th>
                <th>Description</th>
                <th>Allocated Amount</th>
            </tr>

            <?php if (count($Allocations) > 0): ?>

                <?php foreach ($Allocations as $Allocation): ?>

                    <tr>
                        <td>
                            <?= htmlspecialchars($Allocation["category"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                            	$Allocation["description"] ?? "",
                            ) ?>
                        </td>

                        <td>
                            ৳ <?= number_format(
                            	$Allocation["allocated_amount"],
                            	2,
                            ) ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="3">
                        No budget allocations found.
                    </td>
                </tr>

            <?php endif; ?>

        </table>
    </fieldset>


    <!-- Set Budget -->
    <h3 class="budget-heading">Set Club Budget</h3>

    <form
        action="../../../Controller/treasurer/BudgetController.php"
        method="POST"
    >

        <input type="hidden" name="action" value="save_budget">

        <fieldset class="budget-fieldset">
            <legend>Budget Information</legend>

            <table class="input-table">

                <tr>
                    <td>
                        <label for="BudgetTitle">Budget Title:</label>
                    </td>

                    <td>
                        <input
                            type="text"
                            id="BudgetTitle"
                            name="BudgetTitle"
                            placeholder="Enter budget title"
                            maxlength="150"
                        />

                        <p id="Error">
                            <?= htmlspecialchars($BudgetTitleError) ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="TotalBudget">Total Budget:</label>
                    </td>

                    <td>
                        <input
                            type="number"
                            id="TotalBudget"
                            name="TotalBudget"
                            placeholder="Enter total budget"
                        />

                        <p id="Error">
                            <?= htmlspecialchars($BudgetError) ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="BudgetPeriod">Budget Period:</label>
                    </td>

                    <td>
                        <select
                            id="BudgetPeriod"
                            name="BudgetPeriod"
                        >
                            <option value="">Select period</option>
                            <option value="Monthly">Monthly</option>
                            <option value="Semester">Semester</option>
                            <option value="Annual">Annual</option>
                            <option value="Custom">Custom</option>
                        </select>

                        <p id="Error">
                            <?= htmlspecialchars($PeriodError) ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="StartDate">Start Date:</label>
                    </td>

                    <td>
                        <input
                            type="date"
                            id="StartDate"
                            name="StartDate"
                        />

                        <p id="Error">
                            <?= htmlspecialchars($StartDateError) ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="EndDate">End Date:</label>
                    </td>

                    <td>
                        <input
                            type="date"
                            id="EndDate"
                            name="EndDate"
                        />

                        <p id="Error">
                            <?= htmlspecialchars($EndDateError) ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="BudgetDescription">
                            Description:
                        </label>
                    </td>

                    <td>
                        <textarea
                            id="BudgetDescription"
                            name="BudgetDescription"
                            rows="4"
                            placeholder="Describe the budget..."
                        ></textarea>
                    </td>
                </tr>

            </table>
        </fieldset>

        <br />

        <input
            type="submit"
            id="saveBudgetSubmit"
            class="treasurer-submit"
            value="Save Budget"
        />

        <input
            type="reset"
            id="resetBudget"
            class="treasurer-reset"
            value="Clear"
        />

    </form>

    <!-- Budget Success or Failure Message -->
    <?php if (!empty($BudgetMessage)): ?>
        <p class="budget-message" style="color: <?php echo $BudgetMessageType ===
        "success"
        	? "red"
        	: "green"; ?>">
            <?= htmlspecialchars($BudgetMessage) ?>
        </p>
    <?php endif; ?>


    <!-- Allocate Budget -->
    <h3 class="budget-heading">Allocate Funds</h3>

    <form
        action="../../../Controller/treasurer/BudgetController.php"
        method="POST"
    >

        <input type="hidden" name="action" value="allocate_budget">

        <fieldset class="budget-fieldset">
            <legend>Fund Allocation</legend>

            <table class="input-table">

                <tr>
                    <td>
                        <label for="AllocationCategory">
                            Category:
                        </label>
                    </td>

                    <td>
                        <select
                            id="AllocationCategory"
                            name="AllocationCategory"
                        >
                            <option value="">Select category</option>
                            <option value="Events">Events</option>
                            <option value="Workshops">Workshops</option>
                            <option value="Equipment">Equipment</option>
                            <option value="Marketing">Marketing</option>
                            <option value="Other">Other</option>
                        </select>

                        <p id="Error">
                            <?= htmlspecialchars($CategoryError) ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="AllocationAmount">
                            Amount:
                        </label>
                    </td>

                    <td>
                        <input
                            type="number"
                            id="AllocationAmount"
                            name="AllocationAmount"
                            placeholder="Enter amount"
                        />

                        <p id="Error">
                            <?= htmlspecialchars($AmountError) ?>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="AllocationDescription">
                            Description:
                        </label>
                    </td>

                    <td>
                        <textarea
                            id="AllocationDescription"
                            name="AllocationDescription"
                            rows="3"
                            placeholder="Explain the allocation..."
                        ></textarea>
                    </td>
                </tr>

            </table>
        </fieldset>

        <br />

        <input
            type="submit"
            id="allocateSubmit"
            class="treasurer-submit"
            value="Allocate Funds"
        />

        <input
            type="reset"
            id="resetAllocation"
            class="treasurer-reset"
            value="Clear"
        />

    </form>

    <!-- Allocation Success or Failure Message -->
    <?php if (!empty($AllocationMessage)): ?>
        <p class="budget-message" style="color: <?php echo $AllocationMessageType ===
        "success"
        	? "red"
        	: "green"; ?>">
            <?= htmlspecialchars($AllocationMessage) ?>
        </p>
    <?php endif; ?>


    <!-- Footer -->
    <div class="footer">
        <p>
            &copy; 2026 ClubKit. Connecting Students Through Clubs &
            Activities. All Rights Reserved.
        </p>
    </div>

</body>
</html>
