<?php
session_start();

require_once __DIR__ . "/../../Model/treasurer/db.php";

// Check login
if (
	!isset($_SESSION["logged_in"]) ||
	$_SESSION["logged_in"] !== true ||
	!isset($_SESSION["treasurer_id"])
) {
	header("Location: ../../View/Pages/treasurer/login.php");
	exit();
}

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
	header("Location: ../../View/Pages/treasurer/transactions.php");
	exit();
}

$db = new Database();

// Live account status check
if (!$db->isTreasurerActive($_SESSION["treasurer_id"])) {
	session_unset();
	session_destroy();
	header("Location: ../../View/Pages/treasurer/login.php");
	exit();
}

$ClubID = $_SESSION["club_id"];
$TreasurerID = $_SESSION["treasurer_id"];

// Validation Functions

function validateTransactionType($type)
{
	if ($type == "") {
		return "Transaction Type Is Required";
	}

	if (!in_array($type, ["Income", "Expense"], true)) {
		return "Select a Valid Transaction Type";
	}

	return "";
}

function validateTransactionCategory($category)
{
	if ($category == "") {
		return "Transaction Category Is Required";
	}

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

	if (!in_array($category, $Categories, true)) {
		return "Select a Valid Transaction Category";
	}

	return "";
}

function validateTransactionAmount($amount)
{
	if ($amount == "") {
		return "Transaction Amount Is Required";
	}

	if (!is_numeric($amount) || $amount <= 0 || $amount > 9999999999.99) {
		return "Enter a Valid Transaction Amount";
	}

	return "";
}

function validateTransactionDate($date)
{
	if ($date == "") {
		return "Transaction Date Is Required";
	}

	$DateObject = DateTime::createFromFormat("!Y-m-d", $date);

	if (!$DateObject || $DateObject->format("Y-m-d") !== $date) {
		return "Enter a Valid Transaction Date";
	}

	return "";
}

function validateTransactionReference($reference)
{
	if (strlen($reference) > 100) {
		return "Reference Number Cannot Exceed 100 Characters";
	}

	return "";
}

// Collect Form Data

$TransactionType = trim($_POST["TransactionType"] ?? "");
$TransactionCategory = trim($_POST["TransactionCategory"] ?? "");
$TransactionAmount = trim($_POST["TransactionAmount"] ?? "");
$TransactionDate = trim($_POST["TransactionDate"] ?? "");
$TransactionDescription = trim($_POST["TransactionDescription"] ?? "");
$TransactionReference = trim($_POST["TransactionReference"] ?? "");

// Validate Form Data

$TransactionTypeError = validateTransactionType($TransactionType);

$TransactionCategoryError = validateTransactionCategory($TransactionCategory);

$TransactionAmountError = validateTransactionAmount($TransactionAmount);

$TransactionDateError = validateTransactionDate($TransactionDate);

$TransactionReferenceError = validateTransactionReference(
	$TransactionReference,
);

// Check All Validation Errors

if (
	$TransactionTypeError != "" ||
	$TransactionCategoryError != "" ||
	$TransactionAmountError != "" ||
	$TransactionDateError != "" ||
	$TransactionReferenceError != ""
) {
	// Store Validation Errors

	$_SESSION["transaction_errors"] = [
		"TransactionType" => $TransactionTypeError,
		"TransactionCategory" => $TransactionCategoryError,
		"TransactionAmount" => $TransactionAmountError,
		"TransactionDate" => $TransactionDateError,
		"TransactionReference" => $TransactionReferenceError,
	];
} else {
	// Prepare Transaction Data

	$Data = [
		"club_id" => $ClubID,
		"recorded_by" => $TreasurerID,
		"transaction_type" => $TransactionType,
		"category" => $TransactionCategory,
		"amount" => $TransactionAmount,
		"transaction_date" => $TransactionDate,
		"description" => $TransactionDescription,
		"reference_no" => $TransactionReference,
	];

	// Insert Transaction Data

	try {
		if ($db->saveTransaction($Data)) {
			$_SESSION["transaction_message"] =
				"Transaction Recorded Successfully!";

			$_SESSION["transaction_message_type"] = "success";
		} else {
			$_SESSION["transaction_message"] = "Transaction Recording Failed!";

			$_SESSION["transaction_message_type"] = "error";
		}
	} catch (mysqli_sql_exception $e) {
		error_log($e->getMessage());

		$_SESSION["transaction_message"] =
			"Database Error! Transaction Could Not Be Recorded.";

		$_SESSION["transaction_message_type"] = "error";
	}
}

// Redirect Back

header("Location: ../../View/Pages/treasurer/transactions.php");
exit();


?>
