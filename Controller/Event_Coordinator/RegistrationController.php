
<?php
require_once __DIR__ . "/../../Model/Event_Coordinator/db.php";

function validateName($Name)
{
    if($Name == "")
    {
        return "Name Is Required";
    }

    if(!preg_match("/^[a-zA-Z. ]{3,50}$/", $Name))
    {
        return "Name Must be 3-50 letters";
    }

    return "";
}

function validateStudentID($StudentID)
{
    if($StudentID == "")
    {
        return "Student ID Is Required";
    }

    if(!preg_match("/^[a-zA-Z0-9-]{4,20}$/", $StudentID))
    {
        return "Enter a Valid Student ID";
    }

    return "";
}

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

function validatePhone($Phone)
{
    $pattern = '/^(?:\+?88)?01[3-9]\d{8}$/';

    if($Phone == "")
    {
        return "Phone Is Required";
    }

    if(!preg_match($pattern, $Phone))
    {
        return "Enter a Valid Phone Number";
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

    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password))
    {
        return "Please Follow the Password Rules";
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

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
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
    $PasswordError = validatePassword($Password);

    if($Department == "")
    {
        $DepartmentError = "Department Is Required";
    }

    if($ClubName == "")
    {
        $ClubNameError = "Club Name Is Required";
    }

    if($Position == "")
    {
        $PositionError = "Position Is Required";
    }

    if($ConfirmPassword == "")
    {
        $ConfirmPasswordError = "Confirm Password Is Required";
    }
    else if($Password != $ConfirmPassword)
    {
        $ConfirmPasswordError = "Password Does Not Match";
    }

    if($NameError == "" &&
       $StudentIDError == "" &&
       $EmailError == "" &&
       $PhoneError == "" &&
       $DepartmentError == "" &&
       $ClubNameError == "" &&
       $PositionError == "" &&
       $PasswordError == "" &&
       $ConfirmPasswordError == "")
    {
        $db = new Database();

        if($db->coordinatorExists($Email, $StudentID))
        {
            $EmailError = "Email or Student ID Already Exist";
        }
        else if($db->createCoordinator(
            $Name,
            $StudentID,
            $Email,
            $Phone,
            $Department,
            $ClubName,
            $Position,
            $Password
        ))
        {
            header("Location: ../../View/Pages/event_coordinator/login.php");
            exit();
        }
        else
        {
            $Message = "Registration Failed";
        }
    }
}
?>
