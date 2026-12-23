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

$db = new Database();

// Live account status check
if (!$db->isTreasurerActive($_SESSION["treasurer_id"])) {
	session_unset();
	session_destroy();
	header("Location: ../../View/Pages/treasurer/login.php");
	exit();
}

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
	header("Location: ../../View/Pages/treasurer/budget_requests.php");
	exit();
}

$ClubID = (int) $_SESSION["club_id"];
$TreasurerID = (int) $_SESSION["treasurer_id"];

// Validation Functions
function validateRequestId($RequestID)
{
	if ($RequestID == "" || !ctype_digit((string) $RequestID) || (int) $RequestID <= 0) {
		return "Invalid budget request ID.";
	}

	return "";
}

function validateDecision($Decision)
{
	if (!in_array($Decision, ["Approved", "Rejected"], true)) {
		return "Invalid review decision.";
	}

	return "";
}

function validateApprovedAmount($Amount, $Decision)
{
	if ($Decision !== "Approved") {
		return "";
	}

	if ($Amount === "" || !is_numeric($Amount) || (float) $Amount <= 0) {
		return "Please enter a valid approved amount greater than zero.";
	}

	if ((float) $Amount > 9999999999.99) {
		return "Approved amount is too large.";
	}

	return "";
}

// Collect Form Data
$RequestID = trim($_POST["request_id"] ?? "");
$Decision = trim($_POST["decision"] ?? "");
$ApprovedAmount = trim($_POST["approved_amount"] ?? "");

// Validate Form Data
$RequestIDError = validateRequestId($RequestID);
$DecisionError = validateDecision($Decision);
$ApprovedAmountError = validateApprovedAmount($ApprovedAmount, $Decision);

if (
	$RequestIDError != "" ||
	$DecisionError != "" ||
	$ApprovedAmountError != ""
) {
	$_SESSION["budget_req_message"] = trim(
		$RequestIDError . " " . $DecisionError . " " . $ApprovedAmountError,
	);
	$_SESSION["budget_req_message_type"] = "error";
} else {
	$AmountParam = $Decision === "Approved" ? (float) $ApprovedAmount : null;

	if (
		$db->reviewBudgetRequest(
			(int) $RequestID,
			$ClubID,
			$TreasurerID,
			$Decision,
			$AmountParam,
		)
	) {
		if ($Decision === "Approved") {
			$_SESSION["budget_req_message"] = "Budget request approved successfully!";
		} else {
			$_SESSION["budget_req_message"] = "Budget request rejected.";
		}
		$_SESSION["budget_req_message_type"] = "success";
	} else {
		$_SESSION["budget_req_message"] = "Unable to process request. It may already be reviewed or belong to another club.";
		$_SESSION["budget_req_message_type"] = "error";
	}
}

header("Location: ../../View/Pages/treasurer/budget_requests.php");
exit();
?>
