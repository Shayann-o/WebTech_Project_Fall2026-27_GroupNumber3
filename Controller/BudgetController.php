

<?php
session_start();
require_once __DIR__ . "/../Model/treasurer/db.php";

$db = new Database();

// Check login
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
	header("Location: ../View/Pages/treasurer/login.php");
	exit();
}

// Get logged-in Treasurer information
$ClubID = $_SESSION["club_id"];
$TreasurerID = $_SESSION["treasurer_id"];

// Redirect destination
$BudgetPage = "../View/Pages/treasurer/budget.php";

// Validation functions

function validateBudgetTitle($Title)
{
	if (empty(trim($Title))) {
		return "Budget title is required.";
	}

	if (strlen($Title) > 150) {
		return "Budget title cannot exceed 150 characters.";
	}

	return "";
}

function validateTotalBudget($Amount)
{
	if ($Amount === "" || !is_numeric($Amount)) {
		return "Please enter a valid budget amount.";
	}

	if ($Amount <= 0) {
		return "Budget amount must be greater than zero.";
	}

	return "";
}

function validateBudgetPeriod($Period)
{
	$AllowedPeriods = ["Monthly", "Semester", "Annual", "Custom"];

	if (!in_array($Period, $AllowedPeriods, true)) {
		return "Please select a valid budget period.";
	}

	return "";
}

function validateBudgetDates($StartDate, $EndDate)
{
	if (empty($StartDate) || empty($EndDate)) {
		return "Both start and end dates are required.";
	}

	$Start = DateTime::createFromFormat("!Y-m-d", $StartDate);
	$End = DateTime::createFromFormat("!Y-m-d", $EndDate);

	if (
		!$Start ||
		$Start->format("Y-m-d") !== $StartDate ||
		!$End ||
		$End->format("Y-m-d") !== $EndDate
	) {
		return "Please enter valid dates.";
	}

	if ($End < $Start) {
		return "End date cannot be before start date.";
	}

	return "";
}

function validateAllocationCategory($Category)
{
	$AllowedCategories = [
		"Events",
		"Workshops",
		"Equipment",
		"Marketing",
		"Other",
	];

	if (!in_array($Category, $AllowedCategories, true)) {
		return "Please select a valid category.";
	}

	return "";
}

function validateAllocationAmount($Amount)
{
	if ($Amount === "" || !is_numeric($Amount)) {
		return "Please enter a valid allocation amount.";
	}

	if ($Amount <= 0) {
		return "Allocation amount must be greater than zero.";
	}

	return "";
}

// Process form submissions

if ($_SERVER["REQUEST_METHOD"] === "POST") {
	$Action = $_POST["action"] ?? "";

	// Save Budget
	if ($Action === "save_budget") {
		$BudgetTitle = trim($_POST["BudgetTitle"] ?? "");
		$TotalBudget = $_POST["TotalBudget"] ?? "";
		$BudgetPeriod = $_POST["BudgetPeriod"] ?? "";
		$StartDate = $_POST["StartDate"] ?? "";
		$EndDate = $_POST["EndDate"] ?? "";
		$BudgetDescription = trim($_POST["BudgetDescription"] ?? "");

		// Validate inputs
		$TitleError = validateBudgetTitle($BudgetTitle);
		$BudgetError = validateTotalBudget($TotalBudget);
		$PeriodError = validateBudgetPeriod($BudgetPeriod);
		$DateError = validateBudgetDates($StartDate, $EndDate);

		if (
			$TitleError === "" &&
			$BudgetError === "" &&
			$PeriodError === "" &&
			$DateError === ""
		) {
			try {
				$Data = [
					"club_id" => $ClubID,
					"title" => $BudgetTitle,
					"total_amount" => $TotalBudget,
					"period" => $BudgetPeriod,
					"start_date" => $StartDate,
					"end_date" => $EndDate,
					"description" => $BudgetDescription,
					"created_by" => $TreasurerID,
				];

				$db->saveBudget($Data);

				$_SESSION["budget_message"] = "Budget saved successfully!";
				$_SESSION["budget_message_type"] = "success";
			} catch (mysqli_sql_exception $e) {
				$_SESSION["budget_message"] =
					"Unable to save the budget. Please try again.";
				$_SESSION["budget_message_type"] = "error";
			}
		} else {
			$_SESSION["budget_message"] =
				$TitleError ?: ($BudgetError ?: ($PeriodError ?: $DateError));

			$_SESSION["budget_message_type"] = "error";
		}
	}

	// Allocate Funds
	elseif ($Action === "allocate_budget") {
		$AllocationCategory = $_POST["AllocationCategory"] ?? "";
		$AllocationAmount = $_POST["AllocationAmount"] ?? "";
		$AllocationDescription = trim($_POST["AllocationDescription"] ?? "");

		// Validate inputs
		$CategoryError = validateAllocationCategory($AllocationCategory);
		$AmountError = validateAllocationAmount($AllocationAmount);

		if ($CategoryError === "" && $AmountError === "") {
			try {
				// Find the latest active budget for this club
				$Budget = $db->getActiveBudget($ClubID);

				if (!$Budget) {
					$_SESSION["budget_message"] =
						"Please create a budget before allocating funds.";

					$_SESSION["budget_message_type"] = "error";
				} else {
					// Calculate remaining budget
					$AllocatedFunds = $db->getAllocatedFunds($Budget["id"]);

					$UnallocatedFunds =
						$Budget["total_amount"] - $AllocatedFunds;

					if ($AllocationAmount > $UnallocatedFunds) {
						$_SESSION["budget_message"] =
							"Insufficient unallocated funds. Available amount: ৳ " .
							number_format($UnallocatedFunds, 2);

						$_SESSION["budget_message_type"] = "error";
					} else {
						$Data = [
							"budget_id" => $Budget["id"],
							"category" => $AllocationCategory,
							"description" => $AllocationDescription,
							"allocated_amount" => $AllocationAmount,
						];

						$db->saveAllocation($Data);

						$_SESSION["budget_message"] =
							"Funds allocated successfully!";

						$_SESSION["budget_message_type"] = "success";
					}
				}
			} catch (mysqli_sql_exception $e) {
				$_SESSION["budget_message"] =
					"Unable to allocate funds. Please try again.";

				$_SESSION["budget_message_type"] = "error";
			}
		} else {
			$_SESSION["budget_message"] = $CategoryError ?: $AmountError;

			$_SESSION["budget_message_type"] = "error";
		}
	} else {
		$_SESSION["budget_message"] = "Invalid request.";
		$_SESSION["budget_message_type"] = "error";
	}

	header("Location: " . $BudgetPage);
	exit();
}

// Reject requests that are not POST
header("Location: " . $BudgetPage);
exit();


?>
