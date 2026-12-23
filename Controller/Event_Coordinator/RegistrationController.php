
<?php
require_once __DIR__ . "/../../Model/Event_Coordinator/db.php";

$db = new Database();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["checkEmail"])) {
	$CheckEmail = trim($_POST["email"] ?? "");
	if ($CheckEmail === "") {
		echo "";
	} elseif (!filter_var($CheckEmail, FILTER_VALIDATE_EMAIL)) {
		echo "Please enter a valid email address.";
	} elseif ($db->emailExists($CheckEmail)) {
		echo "Email already exists.";
	} else {
		echo "Email is available.";
	}
	exit();
}
function validateName($Name)
{
    if ($Name == "")
    {
        return "Name Is Required";
    }

    if (!preg_match("/^[a-zA-Z. ]{3,50}$/", $Name))
    {
        return "Name Must be 3-50 letters (Space and dot allowed)";
    }

    return "";
}

function validateStudentID($StudentID)
{
    $Pattern = '/^(?:[01]\d|2[0-6])-\d{5}-[1-3]$/';

    if ($StudentID == "")
    {
        return "Student ID Is Required";
    }

    if (!preg_match($Pattern, $StudentID))
    {
        return "Enter a Valid Student ID (Eg. 22-12345-1)";
    }

    return "";
}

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

function validatePhone($Phone)
{
    $Pattern = '/^(?:\+?88)?01[3-9]\d{8}$/';

    if ($Phone == "")
    {
        return "Phone Is Required";
    }

    if (!preg_match($Pattern, $Phone))
    {
        return "Enter a Valid Phone Number";
    }

    return "";
}

function validateClubName($ClubName, $db)
{
    if ($ClubName == "")
    {
        return "Club Name Is Required";
    }

    if (!$db->clubNameExists($ClubName))
    {
        return "Select a Valid Club";
    }

    return "";
}

function validatePassword($Password)
{
    if ($Password == "")
    {
        return "Password Is Required";
    }

    if (strlen($Password) < 8)
    {
        return "Password Must be at least 8 characters";
    }

    return "";
}

function validateConfirmPassword($Password, $ConfirmPassword)
{
    if ($ConfirmPassword == "")
    {
        return "Confirm Password Is Required";
    }

    if ($Password != $ConfirmPassword)
    {
        return "Passwords Do Not Match";
    }

    return "";
}

$Name = "";
$StudentID = "";
$Email = "";
$Phone = "";
$Department = "";
$ClubName = "";
$Position = "";
$Password = "";
$ConfirmPassword = "";

$NameError = "";
$StudentIDError = "";
$EmailError = "";
$PhoneError = "";
$DepartmentError = "";
$ClubNameError = "";
$PositionError = "";
$PasswordError = "";
$ConfirmPasswordError = "";
$Message = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Name = trim($_POST["fullname"] ?? "");
    $StudentID = trim($_POST["student_id"] ?? "");
    $Email = trim($_POST["email"] ?? "");
    $Phone = trim($_POST["phone"] ?? "");
    $Department = trim($_POST["department"] ?? "");
    $ClubName = trim($_POST["club_name"] ?? "");
    $Position = trim($_POST["position"] ?? "");
    $Password = $_POST["password"] ?? "";
    $ConfirmPassword = $_POST["confirm_password"] ?? "";

    $NameError = validateName($Name);
    $StudentIDError = validateStudentID($StudentID);
    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $ClubNameError = validateClubName($ClubName, $db);
    $PasswordError = validatePassword($Password);
    $ConfirmPasswordError = validateConfirmPassword(
        $Password,
        $ConfirmPassword
    );

    if ($Department == "")
    {
        $DepartmentError = "Department Is Required";
    }

    if ($Position == "")
    {
        $PositionError = "Position Is Required";
    }

    if (
        $NameError == "" &&
        $StudentIDError == "" &&
        $EmailError == "" &&
        $PhoneError == "" &&
        $DepartmentError == "" &&
        $ClubNameError == "" &&
        $PositionError == "" &&
        $PasswordError == "" &&
        $ConfirmPasswordError == ""
    )
    {
        if ($db->emailExists($Email))
        {
            $EmailError = "Email Already Registered";
        }
        elseif ($db->studentIdExists($StudentID))
        {
            $StudentIDError = "Student ID Already Registered";
        }
        else
        {
            if (
                $db->createCoordinator(
                    $Name,
                    $StudentID,
                    $Email,
                    $Phone,
                    $Department,
                    $ClubName,
                    $Position,
                    $Password
                )
            )
            {
                $Message = "Registration Successful! Your account is pending Executive activation.";

                $Name = "";
                $StudentID = "";
                $Email = "";
                $Phone = "";
                $Department = "";
                $ClubName = "";
                $Position = "";
            }
            else
            {
                $Message = "Registration Failed!";
            }
        }
    }
}
?>
