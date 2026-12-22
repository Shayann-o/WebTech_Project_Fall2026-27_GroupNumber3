
<?php
require_once __DIR__ . "/../../Model/Event_Coordinator/db.php";

session_start();

function validateEmail($Email)
{
    if($Email == "")
    {
        return "Email Is Required";
    }

    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "Enter a Valid Email Address";
    }

    return "";
}

function validatePassword($Password)
{
    if($Password == "")
    {
        return "Password Is Required";
    }

    if(strlen($Password) < 8)
    {
        return "Password Must be at least 8 characters";
    }

    return "";
}

$Email = "";
$Password = "";

$EmailError = "";
$PasswordError = "";
$Message = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Email = trim($_POST["email"] ?? "");
    $Password = $_POST["password"] ?? "";

    $EmailError = validateEmail($Email);
    $PasswordError = validatePassword($Password);

    if($EmailError == "" && $PasswordError == "")
    {
        $db = new Database();

        $Coordinator = $db->loginCoordinator($Email, $Password);

        if($Coordinator)
        {
            session_regenerate_id(true);

            $_SESSION["logged_in"] = true;
            $_SESSION["coordinator_id"] = $Coordinator["id"];
            $_SESSION["coordinator_name"] = $Coordinator["full_name"];
            $_SESSION["club_name"] = $Coordinator["club_name"];

            header("Location: ../../View/Pages/event_coordinator/dashboard.php");
            exit();
        }
        else
        {
            $Message = "Login Not Okay";
        }
    }
}
?>
