<?php
session_start();

require_once __DIR__ . "/../../Model/member/db.php";

// Check login
if (
	!isset($_SESSION["logged_in"]) ||
	$_SESSION["logged_in"] !== true ||
	!isset($_SESSION["member_id"])
) {
	header("Location: ../../View/Pages/member/Login.php");
	exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
	header("Location: ../../View/Pages/member/event_feedback.php");
	exit();
}

$db = new Database();

// Live account status check
if (!$db->isMemberActive($_SESSION["member_id"])) {
	session_unset();
	session_destroy();
	header("Location: ../../View/Pages/member/Login.php");
	exit();
}
$MemberID = $_SESSION["member_id"];

function validateEvent($EventID, $db)
{
	if ($EventID == "") {
		return "Please select an event.";
	}

	if (!ctype_digit((string) $EventID) || !$db->eventExists((int) $EventID)) {
		return "Please select a valid event.";
	}

	return "";
}

function validateRating($Rating, $Label)
{
	if ($Rating == "") {
		return "Please select " . $Label . ".";
	}

	if (!in_array((string) $Rating, ["1", "2", "3", "4", "5"], true)) {
		return "Rating must be between 1 and 5.";
	}

	return "";
}

function validateSuggestions($Suggestions)
{
	if ($Suggestions == "") {
		return "Please provide your suggestions for improvement.";
	}

	return "";
}

function validateAttendAgain($AttendAgain)
{
	if ($AttendAgain == "") {
		return "Please select whether you would attend again.";
	}

	if (!in_array($AttendAgain, ["Yes", "No", "Maybe"], true)) {
		return "Select a valid option.";
	}

	return "";
}

// Collect Form Data

$EventID = trim($_POST["event_id"] ?? "");
$Experience = trim($_POST["experience"] ?? "");
$Organization = trim($_POST["organization"] ?? "");
$Suggestions = trim($_POST["suggestions"] ?? "");
$AttendAgain = trim($_POST["attendAgain"] ?? "");

// Validate Form Data

$EventNameError = validateEvent($EventID, $db);
$ExperienceError = validateRating($Experience, "your overall experience rating");
$OrganizationError = validateRating($Organization, "the event organization rating");
$SuggestionsError = validateSuggestions($Suggestions);
$AttendAgainError = validateAttendAgain($AttendAgain);

if ($EventNameError == "" && $db->feedbackExists($MemberID, (int) $EventID)) {
	$EventNameError = "You have already submitted feedback for this event.";
}

if (
	$EventNameError != "" ||
	$ExperienceError != "" ||
	$OrganizationError != "" ||
	$SuggestionsError != "" ||
	$AttendAgainError != ""
) {
	$_SESSION["feedback_errors"] = [
		"EventNameError" => $EventNameError,
		"ExperienceError" => $ExperienceError,
		"OrganizationError" => $OrganizationError,
		"SuggestionsError" => $SuggestionsError,
		"AttendAgainError" => $AttendAgainError,
	];

	$_SESSION["feedback_old"] = [
		"event_id" => $EventID,
		"experience" => $Experience,
		"organization" => $Organization,
		"suggestions" => $Suggestions,
		"attendAgain" => $AttendAgain,
	];
} else {
	$Data = [
		"member_id" => $MemberID,
		"event_id" => (int) $EventID,
		"experience_rating" => (int) $Experience,
		"organization_rating" => (int) $Organization,
		"suggestions" => $Suggestions,
		"attend_again" => $AttendAgain,
	];

	if ($db->saveEventFeedback($Data)) {
		$_SESSION["feedback_message"] = "Your feedback has been submitted successfully!";
		$_SESSION["feedback_message_type"] = "success";
	} else {
		$_SESSION["feedback_message"] = "Failed to submit feedback. Please try again.";
		$_SESSION["feedback_message_type"] = "error";
	}
}

header("Location: ../../View/Pages/member/event_feedback.php");
exit();

?>
