
<?php
require_once __DIR__ . "/../../Model/Event_Coordinator/db.php";

session_start();

$db = new Database();

function validateEmail($Email)
{
    if ($Email == "")
    {
        return "Email Is Required";
    }

    if (!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "Enter a Valid Email Address";
    }

    return "";
}

function validatePassword($Password)
{
    if ($Password == "")
    {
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

if (isset($_COOKIE["remember_coordinator"]))
{
    $Email = $_COOKIE["remember_coordinator"];
    $Remember = true;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Email = trim($_POST["email"] ?? "");
    $Password = $_POST["password"] ?? "";

    if (isset($_POST["remember"]))
    {
        $Remember = true;
    }
    else
    {
        $Remember = false;
    }

    $EmailError = validateEmail($Email);
    $PasswordError = validatePassword($Password);

    if ($EmailError == "" && $PasswordError == "")
    {
        $Coordinator = $db->loginCoordinator($Email, $Password);

        if ($Coordinator)
        {
            if ($Coordinator["account_status"] === "Pending")
            {
                $Message = "Your account is pending approval. Please wait for an Executive to activate your account.";
            }
            elseif ($Coordinator["account_status"] === "Deactivated")
            {
                $Message = "Your account is not active";
            }
            else
            {
                session_unset();
                session_regenerate_id(true);

                $_SESSION["logged_in"] = true;
                $_SESSION["coordinator_id"] = $Coordinator["id"];
                $_SESSION["coordinator_name"] = $Coordinator["full_name"];
                $_SESSION["name"] = $Coordinator["full_name"];
                $_SESSION["email"] = $Coordinator["email"];
                $_SESSION["club_id"] = $Coordinator["club_id"];
                $_SESSION["club_name"] = $Coordinator["club_name"];

                if ($Remember == true)
                {
                    setcookie(
                        "remember_coordinator",
                        $Email,
                        time() + 86400 * 3,
                        "/",
                        "",
                        false,
                        true
                    );
                }
                else
                {
                    setcookie(
                        "remember_coordinator",
                        $Email,
                        time() - 86400,
                        "/"
                    );
                }

                header("Location: dashboard.php");
                exit();
            }
        }
        else
        {
            $Message = "Incorrect Email or Password";
        }
    }
}
?>
