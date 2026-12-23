
<?php

require_once __DIR__ . "/../../Model/member/db.php";

$db = new Database();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["checkEmail"]))
{
    $Email = trim($_POST["Email"] ?? "");

    if ($Email == "")
    {
        echo "";
    }
    else if (!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        echo "Please Enter A Valid Email";
    }
    else if ($db->userExists($Email))
    {
        echo "Email Already Registered";
    }
    else
    {
        echo "Email Available";
    }
}

?>
