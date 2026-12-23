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
	header("Location: ../../View/Pages/member/apply_for_club.php");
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

function validateClubSelection($ClubID, $db)
{
	if ($ClubID == "") {
		return "Please Select a Club";
	}

	if (!ctype_digit((string) $ClubID) || !$db->clubExists((int) $ClubID)) {
		return "Select a Valid Club";
	}

	return "";
}

function validateSkills($Skills)
{
	if ($Skills == "") {
		return "Please Enter Your Skills or Areas of Interest";
	}

	if (strlen($Skills) > 500) {
		return "Skills Cannot Exceed 500 Characters";
	}

	return "";
}

function validatePreferredPosition($Position)
{
	$ValidPositions = [
		"General Member",
		"Executive Member",
		"Volunteer",
		"Team Leader",
	];

	if ($Position == "") {
		return "Please Select Your Preferred Position";
	}

	if (!in_array($Position, $ValidPositions, true)) {
		return "Select a Valid Position";
	}

	return "";
}

function validateOtherClubs($OtherClubs)
{
	if ($OtherClubs == "") {
		return "Please Mention Your Other Club Membership or Write No";
	}

	return "";
}

function validateTerms($Terms)
{
	if (!$Terms) {
		return "Please Agree to the Terms and Conditions";
	}

	return "";
}

// Collect Form Data

$ClubID = trim($_POST["club"] ?? "");
$Skills = trim($_POST["skills"] ?? "");
$Position = trim($_POST["position"] ?? "");
$OtherClubs = trim($_POST["otherClubs"] ?? "");
$Experience = trim($_POST["experience"] ?? "");
$Terms = isset($_POST["terms"]);

// Validate Form Data

$ClubError = validateClubSelection($ClubID, $db);
$SkillsError = validateSkills($Skills);
$PositionError = validatePreferredPosition($Position);
$OtherClubsError = validateOtherClubs($OtherClubs);
$TermsError = validateTerms($Terms);

if ($ClubError == "" && $db->applicationExists($MemberID, (int) $ClubID)) {
	$ClubError = "You Have Already Applied to This Club";
}

if (
	$ClubError != "" ||
	$SkillsError != "" ||
	$PositionError != "" ||
	$OtherClubsError != "" ||
	$TermsError != ""
) {
	$_SESSION["application_errors"] = [
		"ClubError" => $ClubError,
		"SkillsError" => $SkillsError,
		"PositionError" => $PositionError,
		"OtherClubsError" => $OtherClubsError,
		"TermsError" => $TermsError,
	];

	$_SESSION["application_old"] = [
		"club" => $ClubID,
		"skills" => $Skills,
		"position" => $Position,
		"otherClubs" => $OtherClubs,
		"experience" => $Experience,
		"terms" => $Terms,
	];
} else {
	$Data = [
		"member_id" => $MemberID,
		"club_id" => (int) $ClubID,
		"skills" => $Skills,
		"preferred_position" => $Position,
		"other_clubs" => $OtherClubs,
		"previous_experience" => $Experience,
	];

	if ($db->saveClubApplication($Data)) {
		$_SESSION["application_message"] = "Club Application Submitted Successfully!";
		$_SESSION["application_message_type"] = "success";
	} else {
		$_SESSION["application_message"] = "Club Application Submission Failed!";
		$_SESSION["application_message_type"] = "error";
	}
}

header("Location: ../../View/Pages/member/apply_for_club.php");
exit();

?>
