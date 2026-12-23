<?php
require_once __DIR__ . "/../../Model/member/db.php";

session_start();

$db = new Database();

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

function validatePassword($Password)
{
	if ($Password == "") {
		return "Password Is Required";
	}

	return "";
}

$Email = "";
$Password = "";

$EmailError = "";
$PasswordError = "";

$Message = "";
$Remember = false;

if (isset($_COOKIE["remember_member"])) {
	$Email = $_COOKIE["remember_member"];
	$Remember = true;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
	
	$Email = trim($_POST["MemberEmail"] ?? "");
	$Password = $_POST["MemberPassword"] ?? "";

	$Remember = isset($_POST["RememberMe"]);

	$EmailError = validateEmail($Email);
	$PasswordError = validatePassword($Password);

	if ($EmailError == "" && $PasswordError == "") {

		$Member = $db->getMemberByEmail($Email);

		if ($Member && password_verify($Password, $Member["password_hash"])) {
			if ($Member["account_status"] === "Pending") {
				$Message = "Your account is pending approval. Please wait for an Executive to activate your account.";
			} 
            elseif ($Member["account_status"] === "Deactivated") {
				$Message = "ur account is not active";
			} 
            else {

				session_unset();
				session_regenerate_id(true);

				$_SESSION["logged_in"] = true;
				$_SESSION["member_id"] = $Member["id"];
				$_SESSION["email"] = $Member["email"];
				$_SESSION["name"] = $Member["full_name"];
				$_SESSION["club_id"] = $Member["club_id"];
				$_SESSION["club_name"] = $Member["club_name"] ?? "";

				if ($Remember) {
					setcookie(
						"remember_member",
						$Email,
						time() + 86400 * 3,
						"/",
						"",
						false,
						true,
					);
				} else {
					setcookie("remember_member", $Email, time() - 86400, "/");
				}

				header("Location: member_dashboard.php");
				exit();
			}
		} else {
			$Message = "Incorrect Email or Password";
		}
	}
}

?>
