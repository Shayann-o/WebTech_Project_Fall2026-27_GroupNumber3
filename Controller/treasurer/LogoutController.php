

<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Redirect to Treasurer Login Page
header("Location: ../../View/Pages/treasurer/login.php");
exit();

?>
