<?php
require_once __DIR__ . "/../../Model/treasurer/db.php";

session_start();

$db = new Database();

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

// Validate Password
function validatePassword($Password)
{
	if ($Password == "") {
		return "Password Is Required";
	}

	return "";
}

// Initialize Variables

$Email = "";
$Password = "";

$EmailError = "";
$PasswordError = "";

$Message = "";
$Remember = false;

// Check Remember Me Cookie

if (isset($_COOKIE["remember_user"])) {
	$Email = $_COOKIE["remember_user"];
	$Remember = true;
}

// Form Submission

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
	// Collect Form Data

	$Email = trim($_POST["TreasurerEmail"] ?? "");
	$Password = $_POST["TreasurerPassword"] ?? "";

	$Remember = isset($_POST["RememberMe"]);

	// Validate Form Data

	$EmailError = validateEmail($Email);
	$PasswordError = validatePassword($Password);

	// Check Validation

	if ($EmailError == "" && $PasswordError == "") {
		// Find Treasurer in Database

		$Treasurer = $db->getTreasurerByEmail($Email);

		// Verify Email and Password

		if ($Treasurer && password_verify($Password, $Treasurer["password"])) {
			if ($Treasurer["account_status"] === "Pending") {
				$Message = "Your account is pending approval. Please wait for an Executive to activate your account.";
			} elseif ($Treasurer["account_status"] === "Deactivated") {
				$Message = "ur account is not active";
			} else {
				// Start User Session

				session_unset();
				session_regenerate_id(true);

				$_SESSION["logged_in"] = true;
				$_SESSION["email"] = $Treasurer["email"];
				$_SESSION["name"] = $Treasurer["name"];
				$_SESSION["club_id"] = $Treasurer["club_id"];
				$_SESSION["club_name"] = $Treasurer["club_name"];
				$_SESSION["treasurer_id"] = $Treasurer["id"];

				// Remember Me Cookie

				if ($Remember) {
					setcookie(
						"remember_user",
						$Email,
						time() + 86400 * 3,
						"/",
						"",
						false,
						true,
					);
				} else {
					setcookie("remember_user", "$Email", time() - 86400, "/");
				}

				// Redirect After Successful Login

				header("Location: dashboard.php");
				exit();
			}
		} else {
			$Message = "Incorrect Email or Password";
		}
	}
}

?>
