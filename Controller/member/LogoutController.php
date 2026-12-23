<?php
session_start();
session_unset();
session_destroy();

if (ini_get("session.use_cookies")) {
	setcookie(session_name(), "", time() - 86400, "/");
}

header("Location: ../../View/Pages/member/Login.php");
exit();

?>
