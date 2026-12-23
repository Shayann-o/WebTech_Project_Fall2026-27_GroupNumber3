<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

if (ini_get("session.use_cookies")) {
	setcookie(session_name(), "", time() - 86400, "/");
}

// Redirect to Member Login Page
header("Location: ../../View/Pages/member/Login.php");
exit();

?>
