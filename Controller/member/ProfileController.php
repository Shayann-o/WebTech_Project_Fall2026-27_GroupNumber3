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
	header("Location: ../../View/Pages/member/update_profile.php");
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

function validateStudentID($StudentID)
{
	$pattern = '/^(?:[01]\d|2[0-6])-\d{5}-[1-3]$/';
	if ($StudentID == "") {
		return "Please enter your student ID.";
	}
	if (!preg_match($pattern, $StudentID)) {
		return "Enter a valid Student ID (Eg. 22-12345-1).";
	}

	return "";
}

function validateName($Name)
{
	if ($Name == "") {
		return "Please enter your full name.";
	}
	if (!preg_match("/^[a-zA-Z. ]{3,50}$/", $Name)) {
		return "Name must be 3-50 letters (spaces and dots allowed).";
	}

	return "";
}

function validateEmail($Email)
{
	if ($Email == "") {
		return "Please enter your university email.";
	}
	if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
		return "Please enter a valid email address.";
	}

	return "";
}

function validatePhone($Phone)
{
	$pattern = '/^(?:\+?88)?01[3-9]\d{8}$/';
	if ($Phone == "") {
		return "Please enter your phone number.";
	}
	if (!preg_match($pattern, $Phone)) {
		return "Please enter a valid Bangladeshi phone number.";
	}

	return "";
}

function validateDepartment($Department)
{
	$ValidDepartments = ["CSE", "EEE", "BBA", "English", "Other"];
	if ($Department == "") {
		return "Please select your department.";
	}
	if (!in_array($Department, $ValidDepartments, true)) {
		return "Please select a valid department.";
	}

	return "";
}

function validateSemester($Semester)
{
	if ($Semester == "") {
		return "Please select your semester.";
	}

	return "";
}

function validateClub($ClubID, $db)
{
	if ($ClubID == "") {
		return "Please select your club.";
	}
	if (!ctype_digit((string) $ClubID) || !$db->clubExists((int) $ClubID)) {
		return "Please select a valid club.";
	}

	return "";
}

function validateInterest($Interest)
{
	if ($Interest == "") {
		return "Please enter your areas of interest.";
	}

	return "";
}

// Collect Form Data

$StudentID = trim($_POST["student-id"] ?? "");
$Name = trim($_POST["name"] ?? "");
$Email = trim($_POST["email"] ?? "");
$Phone = trim($_POST["phone"] ?? "");
$Department = trim($_POST["department"] ?? "");
$Semester = trim($_POST["semester"] ?? "");
$ClubID = trim($_POST["club"] ?? "");
$Interest = trim($_POST["interest"] ?? "");

// Validate Form Data

$StudentIDError = validateStudentID($StudentID);
$NameError = validateName($Name);
$EmailError = validateEmail($Email);
$PhoneError = validatePhone($Phone);
$DepartmentError = validateDepartment($Department);
$SemesterError = validateSemester($Semester);
$ClubError = validateClub($ClubID, $db);
$InterestError = validateInterest($Interest);

if ($EmailError == "" && $db->emailExistsForOther($Email, $MemberID)) {
	$EmailError = "Email is already registered to another member.";
}

if ($StudentIDError == "" && $db->studentIdExistsForOther($StudentID, $MemberID)) {
	$StudentIDError = "Student ID is already registered to another member.";
}

if (
	$StudentIDError != "" ||
	$NameError != "" ||
	$EmailError != "" ||
	$PhoneError != "" ||
	$DepartmentError != "" ||
	$SemesterError != "" ||
	$ClubError != "" ||
	$InterestError != ""
) {
	$_SESSION["profile_errors"] = [
		"StudentIDError" => $StudentIDError,
		"NameError" => $NameError,
		"EmailError" => $EmailError,
		"PhoneError" => $PhoneError,
		"DepartmentError" => $DepartmentError,
		"SemesterError" => $SemesterError,
		"ClubError" => $ClubError,
		"InterestError" => $InterestError,
	];

	$_SESSION["profile_old"] = [
		"student_id" => $StudentID,
		"full_name" => $Name,
		"email" => $Email,
		"phone" => $Phone,
		"department" => $Department,
		"semester" => $Semester,
		"club_id" => $ClubID,
		"areas_of_interest" => $Interest,
	];
} else {
	$Data = [
		"student_id" => $StudentID,
		"full_name" => $Name,
		"email" => $Email,
		"phone" => $Phone,
		"department" => $Department,
		"semester" => $Semester,
		"club_id" => (int) $ClubID,
		"areas_of_interest" => $Interest,
	];

	if ($db->updateMemberProfile($MemberID, $Data)) {
		$_SESSION["name"] = $Name;
		$_SESSION["email"] = $Email;
		$_SESSION["club_id"] = (int) $ClubID;
		$_SESSION["club_name"] = $db->getClubNameById((int) $ClubID);

		$_SESSION["profile_message"] = "Your profile has been successfully updated!";
		$_SESSION["profile_message_type"] = "success";
	} else {
		$_SESSION["profile_message"] = "Profile update failed. Please try again.";
		$_SESSION["profile_message_type"] = "error";
	}
}

header("Location: ../../View/Pages/member/update_profile.php");
exit();

?>
