<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../Model/executive/db.php";

$db = new Database();


if (isset($_SESSION["loged_in"]) && $_SESSION["loged_in"] === true) {
    header("Location: dashboard.php");
    exit();
}

$Identifier = $_COOKIE["remember_user"] ?? "";
$Remember = isset($_COOKIE["remember_user"]);
$IdentifierError = "";
$PasswordError = "";
$Message = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $Identifier = trim($_POST["identifier"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember"]);

    if ($Identifier === "") {
        $IdentifierError = "Please enter your email or student ID.";
    }

    if ($Password === "") {
        $PasswordError = "Please enter your password.";
    }

    if ($IdentifierError === "" && $PasswordError === "") {
        $executive = $db->getExecutiveByIdentifier($Identifier);

        if ($executive && password_verify($Password, $executive["password"])) {
            if ($executive["account_status"] !== "Active") {
                $Message = "Your account is " . $executive["account_status"] . ". Wait for Executive activation.";
            } else {
                session_regenerate_id(true);

                $_SESSION["loged_in"]             = true;
                $_SESSION["executive_id"]         = $executive["id"];
                $_SESSION["executive_name"]       = $executive["fullName"];
                $_SESSION["executive_student_id"] = $executive["studentId"];
                $_SESSION["executive_email"]      = $executive["email"];
                $_SESSION["club_id"]              = $executive["club_id"];
                $_SESSION["club_name"]            = $executive["club"];
                $_SESSION["executive_role"]       = $executive["applyingRole"];

                if ($Remember) {
                    setcookie("remember_user", $Identifier, time() + (86400 * 30), "/");
                } else {
                    setcookie("remember_user", "", time() - 3600, "/");
                }

                header("Location: dashboard.php");
                exit();
            }
        } else {
            $Message = "Invalid Email/Student ID or password.";
        }
    }
}
?>