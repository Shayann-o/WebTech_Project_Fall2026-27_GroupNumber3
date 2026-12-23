<?php
session_start();

require_once __DIR__ . "/../../Model/treasurer/db.php";

$db = new Database();

// Live account status check
if (!$db->isTreasurerActive($_SESSION["treasurer_id"])) {
	session_unset();
	session_destroy();
	header("Location: ../../View/Pages/treasurer/login.php");
	exit();
}

// Check login
if (
	!isset($_SESSION["logged_in"]) ||
	$_SESSION["logged_in"] !== true ||
	!isset($_SESSION["treasurer_id"])
) {
	header("Location: ../../View/Pages/treasurer/login.php");
	exit();
}

$ClubID = $_SESSION["club_id"];
$TreasurerID = $_SESSION["treasurer_id"];

// Validate budget title
function validateBudgetTitle($Title)
{
	if (empty(trim($Title))) {
		return "Budget title is required.";
	}

	if (strlen(trim($Title)) > 150) {
		return "Budget title cannot exceed 150 characters.";
	}

	return "";
}

// Validate total budget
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

// Validate budget period
function validateBudgetPeriod($Period)
{
	$ValidPeriods = ["Monthly", "Semester", "Annual", "Custom"];

	if (!in_array($Period, $ValidPeriods, true)) {
		return "Please select a valid budget period.";
	}

	return "";
}

// Validate date format
function validateDate($Date)
{
	$DateObject = DateTime::createFromFormat("!Y-m-d", $Date);

	return $DateObject && $DateObject->format("Y-m-d") === $Date;
}

// Validate allocation category
function validateAllocationCategory($Category)
{
	$ValidCategories = [
		"Events",
		"Workshops",
		"Equipment",
		"Marketing",
		"Other",
	];

	if (!in_array($Category, $ValidCategories, true)) {
		return "Please select a valid category.";
	}

	return "";
}

// Validate allocation amount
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

// Identify which form was submitted
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
	// SAVE BUDGET
	if ($_POST["action"] === "save_budget") {
		$Title = trim($_POST["BudgetTitle"] ?? "");
		$Amount = trim($_POST["TotalBudget"] ?? "");
		$Period = $_POST["BudgetPeriod"] ?? "";
		$StartDate = $_POST["StartDate"] ?? "";
		$EndDate = $_POST["EndDate"] ?? "";
		$Description = trim($_POST["BudgetDescription"] ?? "");

		// Validate fields
		$BudgetTitleError = validateBudgetTitle($Title);
		$BudgetError = validateTotalBudget($Amount);
		$PeriodError = validateBudgetPeriod($Period);

		$StartDateError = "";
		$EndDateError = "";

		if (empty($StartDate)) {
			$StartDateError = "Start date is required.";
		} elseif (!validateDate($StartDate)) {
			$StartDateError = "Please enter a valid start date.";
		}

		if (empty($EndDate)) {
			$EndDateError = "End date is required.";
		} elseif (!validateDate($EndDate)) {
			$EndDateError = "Please enter a valid end date.";
		}

		if (
			empty($StartDateError) &&
			empty($EndDateError) &&
			$EndDate < $StartDate
		) {
			$EndDateError = "End date cannot be before start date.";
		}

		// Check if validation failed
		if (
			!empty($BudgetTitleError) ||
			!empty($BudgetError) ||
			!empty($PeriodError) ||
			!empty($StartDateError) ||
			!empty($EndDateError)
		) {
			$_SESSION["BudgetTitleError"] = $BudgetTitleError;
			$_SESSION["BudgetError"] = $BudgetError;
			$_SESSION["PeriodError"] = $PeriodError;
			$_SESSION["StartDateError"] = $StartDateError;
			$_SESSION["EndDateError"] = $EndDateError;

			header("Location: ../../View/Pages/treasurer/budget.php");
			exit();
		}

		// Save budget
		try {
			$Data = [
				"club_id" => $ClubID,
				"title" => $Title,
				"total_amount" => $Amount,
				"period" => $Period,
				"start_date" => $StartDate,
				"end_date" => $EndDate,
				"description" => $Description,
				"created_by" => $TreasurerID,
			];

			$db->saveBudget($Data);

			$_SESSION["budget_message"] = "Budget saved successfully!";
		} catch (Exception $e) {
			$_SESSION["BudgetError"] =
				"Unable to save the budget. Please try again.";
		}

		header("Location: ../../View/Pages/treasurer/budget.php");
		exit();
	}

	// ALLOCATE FUNDS
	elseif ($_POST["action"] === "allocate_budget") {
		$Category = $_POST["AllocationCategory"] ?? "";
		$Amount = trim($_POST["AllocationAmount"] ?? "");
		$Description = trim($_POST["AllocationDescription"] ?? "");

		// Validate fields
		$CategoryError = validateAllocationCategory($Category);
		$AmountError = validateAllocationAmount($Amount);

		// Get current active budget
		$Budget = $db->getActiveBudget($ClubID);

		if (!$Budget) {
			$AmountError = "There is no active budget to allocate funds from.";
		}

		// Check available funds
		if ($Budget && empty($AmountError)) {
			$AllocatedFunds = $db->getAllocatedFunds($Budget["id"]);
			$UnallocatedFunds = $Budget["total_amount"] - $AllocatedFunds;

			if ($Amount > $UnallocatedFunds) {
				$AmountError =
					"Insufficient unallocated funds. Available amount: ৳ " .
					number_format($UnallocatedFunds, 2);
			}
		}

		// Check if validation failed
		if (!empty($CategoryError) || !empty($AmountError)) {
			$_SESSION["CategoryError"] = $CategoryError;
			$_SESSION["AmountError"] = $AmountError;

			header("Location: ../../View/Pages/treasurer/budget.php");
			exit();
		}

		// Save allocation
		try {
			$Data = [
				"budget_id" => $Budget["id"],
				"category" => $Category,
				"allocated_amount" => $Amount,
				"description" => $Description,
			];

			$db->saveAllocation($Data);

			$_SESSION["allocation_message"] = "Funds allocated successfully!";
		} catch (Exception $e) {
			$_SESSION["AmountError"] =
				"Unable to allocate funds. Please try again.";
		}

		header("Location: ../../View/Pages/treasurer/budget.php");
		exit();
	}
}

// Invalid request
else {
	header("Location: ../../View/Pages/treasurer/budget.php");
	exit();
}


?>
