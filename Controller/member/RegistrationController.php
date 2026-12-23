<?php
require_once __DIR__ . "/../../Model/member/db.php";

$db = new Database();

// Validate Club
function validateClub($ClubID, $db)
{
	if ($ClubID == "") {
		return "Please Select a Club";
	}

	if (!ctype_digit((string) $ClubID) || !$db->clubExists((int) $ClubID)) {
		return "Select a Valid Club";
	}

	return "";
}

// Validate Name
function validateName($Name)
{
	if ($Name == "") {
		return "Full Name Is Required";
	}

	if (!preg_match("/^[a-zA-Z. ]{3,50}$/", $Name)) {
		return "Name Must be 3-50 letters (Space and dot allowed)";
	}

	return "";
}

// Validate Student ID
function validateStudentID($StudentID)
{
	$pattern = '/^(?:[01]\d|2[0-6])-\d{5}-[1-3]$/';
	if ($StudentID == "") {
		return "Student ID Is Required";
	}
	if (!preg_match($pattern, $StudentID)) {
		return "Enter a Valid Student ID (Eg. 22-12345-1)";
	}

	return "";
}

// Validate Email
function validateEmail($Email)
{
	if ($Email == "") {
		return "Email Is Required";
	}

	if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
		return "Enter a Valid Email Address";
	}

	return "";
}

// Validate Phone
function validatePhone($Phone)
{
	$pattern = '/^(?:\+?88)?01[3-9]\d{8}$/';
	if ($Phone == "") {
		return "Phone Number Is Required";
	}

	if (!preg_match($pattern, $Phone)) {
		return "Enter a Valid 11-Digit Phone Number";
	}

	return "";
}

// Validate Department
function validateDepartment($Department)
{
	$ValidDepartments = ["CSE", "EEE", "BBA", "English", "Other"];

	if ($Department == "") {
		return "Please Select Your Department";
	}

	if (!in_array($Department, $ValidDepartments, true)) {
		return "Select a Valid Department";
	}

	return "";
}

// Validate Semester
function validateSemester($Semester)
{
	if ($Semester == "") {
		return "Semester Is Required";
	}

	if (strlen($Semester) > 30) {
		return "Semester Cannot Exceed 30 Characters";
	}

	return "";
}

// Validate Areas of Interest
function validateInterest($Interest)
{
	if ($Interest == "") {
		return "Areas of Interest Is Required";
	}

	return "";
}

// Validate Reason for Joining
function validateReason($Reason)
{
	if ($Reason == "") {
		return "Reason for Joining Is Required";
	}

	return "";
}

// Validate Password
function validatePassword($Password)
{
	if ($Password == "") {
		return "Password Is Required";
	}

	if (strlen($Password) < 8) {
		return "Password Must be at least 8 characters";
	}

	return "";
}

// Validate Confirm Password
function validateConfirmPassword($Password, $ConfirmPassword)
{
	if ($ConfirmPassword == "") {
		return "Please Confirm Your Password";
	}

	if ($Password != $ConfirmPassword) {
		return "Passwords Do Not Match";
	}

	return "";
}

// Initialize Variables

$ClubID = "";
$FullName = "";
$StudentID = "";
$Email = "";
$Phone = "";
$Department = "";
$Semester = "";
$Interest = "";
$Reason = "";
$Password = "";
$ConfirmPassword = "";

$ClubNameError = "";
$NameError = "";
$StudentIDError = "";
$RegisterEmailError = "";
$PhoneError = "";
$DepartmentError = "";
$SemesterError = "";
$InterestError = "";
$ReasonError = "";
$PasswordError = "";
$ConfirmPasswordError = "";

$Message = "";

// Form Submission

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
	// Collect Form Data

	$ClubID = trim($_POST["ClubID"] ?? "");
	$FullName = trim($_POST["FullName"] ?? "");
	$StudentID = trim($_POST["StudentID"] ?? "");
	$Email = trim($_POST["Email"] ?? "");
	$Phone = trim($_POST["Phone"] ?? "");
	$Department = trim($_POST["Department"] ?? "");
	$Semester = trim($_POST["Semester"] ?? "");
	$Interest = trim($_POST["Interest"] ?? "");
	$Reason = trim($_POST["Reason"] ?? "");
	$Password = $_POST["Password"] ?? "";
	$ConfirmPassword = $_POST["ConfirmPassword"] ?? "";

	// Validate Form Data

	$ClubNameError = validateClub($ClubID, $db);
	$NameError = validateName($FullName);
	$StudentIDError = validateStudentID($StudentID);
	$RegisterEmailError = validateEmail($Email);
	$PhoneError = validatePhone($Phone);
	$DepartmentError = validateDepartment($Department);
	$SemesterError = validateSemester($Semester);
	$InterestError = validateInterest($Interest);
	$ReasonError = validateReason($Reason);
	$PasswordError = validatePassword($Password);
	$ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);

	// Check All Validation Errors

	if (
		$ClubNameError == "" &&
		$NameError == "" &&
		$StudentIDError == "" &&
		$RegisterEmailError == "" &&
		$PhoneError == "" &&
		$DepartmentError == "" &&
		$SemesterError == "" &&
		$InterestError == "" &&
		$ReasonError == "" &&
		$PasswordError == "" &&
		$ConfirmPasswordError == ""
	) {
		if ($db->userExists($Email)) {
			$RegisterEmailError = "Email Already Registered";
		} elseif ($db->studentIdExists($StudentID)) {
			$StudentIDError = "Student ID Already Registered";
		} else {
			$data = [
				"full_name" => $FullName,
				"student_id" => $StudentID,
				"email" => $Email,
				"phone" => $Phone,
				"department" => $Department,
				"semester" => $Semester,
				"club_id" => (int) $ClubID,
				"areas_of_interest" => $Interest,
				"registration_reason" => $Reason,
				"password" => $Password,
			];

			if ($db->registerMember($data)) {
				$Message = "Registration Successful! Your account is pending Executive activation.";
				$ClubID = "";
				$FullName = "";
				$StudentID = "";
				$Email = "";
				$Phone = "";
				$Department = "";
				$Semester = "";
				$Interest = "";
				$Reason = "";
			} else {
				$Message = "Registration Failed!";
			}
		}
	}
}

?>
