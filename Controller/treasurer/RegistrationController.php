
<?php
require_once __DIR__ . "/../../Model/treasurer/db.php";

$db = new Database();

// AJAX Email Availability Check
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["checkEmail"])) {
	$CheckEmail = trim($_POST["email"] ?? "");
	if ($CheckEmail === "") {
		echo "";
	} elseif (!filter_var($CheckEmail, FILTER_VALIDATE_EMAIL)) {
		echo "Please enter a valid email address.";
	} elseif ($db->userExists($CheckEmail)) {
		echo "Email already exists.";
	} else {
		echo "Email is available.";
	}
	exit();
}

// Validate Student ID
function validateStudentID($StudentID)
{
	$pattern = '/^(?:[01]\d|2[0-6])-\d{5}-[1-3]$/';
	if ($StudentID == "") {
		return "Student ID Is Required";
	}
	if (!preg_match($pattern, $StudentID)) {
		return "Enter a Valid Student ID (Eg. 21-12345-1)";
	}

	return "";
}

// Validate Member ID
function validateMemberID($MemberID)
{
	if ($MemberID != "" && !preg_match("/^[a-zA-Z0-9-]{3,20}$/", $MemberID)) {
		return "Enter a Valid Club Member ID";
	}

	return "";
}

// Validate Name
function validateName($Name)
{
	if ($Name == "") {
		return "Name Is Required";
	}

	if (!preg_match("/^[a-zA-Z. ]{3,50}$/", $Name)) {
		return "Name Must be 3-50 letters (Space and dot allowed)";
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

// Validate Club
function validateClub($ClubID, $db)
{
	if ($ClubID == "") {
		return "Please Select a Club";
	}

	if (!$db->clubExists($ClubID)) {
		return "Select a Valid Club";
	}

	return "";
}

// Validate Current Position
function validatePosition($Position)
{
	if ($Position == "") {
		return "Please Select Your Current Position";
	}

	$positions = ["Member", "Executive", "Other"];

	if (!in_array($Position, $positions, true)) {
		return "Select a Valid Position";
	}

	return "";
}

// Validate Application Statement
function validateStatement($Statement)
{
	if ($Statement == "") {
		return "Application Statement Is Required";
	}

	if (strlen($Statement) < 20) {
		return "Statement Must be at least 20 characters";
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

$StudentID = "";
$MemberID = "";
$Name = "";
$Email = "";
$ClubID = "";
$Position = "";
$ApplyingFor = "Treasurer";
$Experience = "";
$Statement = "";
$Password = "";
$ConfirmPassword = "";

$StudentIDError = "";
$MemberIDError = "";
$NameError = "";
$EmailError = "";
$ClubError = "";
$PositionError = "";
$StatementError = "";
$PasswordError = "";
$ConfirmPasswordError = "";

$Message = "";

// Form Submission

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
	// Collect Form Data

	$StudentID = trim($_POST["StudentID"] ?? "");
	$MemberID = trim($_POST["MemberID"] ?? "");
	$Name = trim($_POST["ApplicantName"] ?? "");
	$Email = trim($_POST["ApplicantEmail"] ?? "");
	$ClubID = trim($_POST["ClubID"] ?? "");
	$Position = trim($_POST["CurrentPosition"] ?? "");
	$Experience = trim($_POST["Experience"] ?? "");
	$Statement = trim($_POST["Statement"] ?? "");
	$Password = $_POST["Password"] ?? "";
	$ConfirmPassword = $_POST["ConfirmPassword"] ?? "";

	// Validate Form Data

	$StudentIDError = validateStudentID($StudentID);
	$MemberIDError = validateMemberID($MemberID);
	$NameError = validateName($Name);
	$EmailError = validateEmail($Email);
	$ClubError = validateClub($ClubID, $db);
	$PositionError = validatePosition($Position);
	$StatementError = validateStatement($Statement);
	$PasswordError = validatePassword($Password);

	$ConfirmPasswordError = validateConfirmPassword(
		$Password,
		$ConfirmPassword,
	);

	// Check All Validation Errors

	if (
		$StudentIDError == "" &&
		$MemberIDError == "" &&
		$NameError == "" &&
		$EmailError == "" &&
		$ClubError == "" &&
		$PositionError == "" &&
		$StatementError == "" &&
		$PasswordError == "" &&
		$ConfirmPasswordError == ""
	) {
		// Check Whether Email Already Exists

		if ($db->userExists($Email)) {
			$EmailError = "Email Already Registered";
		} elseif ($MemberID != "" && !$db->clubMemberExists($MemberID)) {
			$MemberIDError = "Club Member ID Not Found";
		} else {
			// Prepare Registration Data

			$data = [
				"student_id" => $StudentID,
				"member_id" => $MemberID,
				"name" => $Name,
				"email" => $Email,
				"club_id" => $ClubID,
				"current_position" => $Position,
				"experience" => $Experience,
				"statement" => $Statement,
				"password" => $Password,
			];

			// Insert Registration Data

			if ($db->registerTreasurer($data)) {
				$Message =
					"Registration Successful! Your account is pending Executive activation.";
			} else {
				$Message = "Registration Failed!";
			}
		}
	}
}


?>
