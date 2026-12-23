<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

if (ini_get("session.use_cookies")) {
	setcookie(session_name(), "", time() - 86400, "/");
}

// Redirect to Treasurer Login Page
header("Location: ../../View/Pages/treasurer/login.php");
exit();

?>
