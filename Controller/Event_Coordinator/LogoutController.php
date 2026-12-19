
<?php

session_start();

session_unset();

session_destroy();

header("Location: ../../View/Pages/event_coordinator/login.php");

exit();

?>
