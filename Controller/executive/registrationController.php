<?php
session_start();
require_once __DIR__ . "/../../Model/executive/db.php";

function validateFullName($fullName)
{
    if ($fullName == "") {
        return "Full Name is required";
    }
    if (!preg_match("/^[a-zA-Z. ]{3,50}$/", $fullName)) {
        return "Name must be 3-50 letters (space and dot allowed)";
    }
    return "";
}

function validateStudentId($studentId)
{
    if ($studentId == "") {
        return "Student ID is required";
    }
    return "";
}

function validateClubMemberId($clubMemberId)
{
    if ($clubMemberId == "") {
        return "Club Member ID is required";
    }
    return "";
}

function validateEmail($email)
{
    if ($email == "") {
        return "Email is required";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Enter a valid email address";
    }
    return "";
}

function validatePhone($phone)
{
    $pattern = '/^(?:\+?88)?01[3-9]\d{8}$/';
    if ($phone == "") {
        return "Phone is required";
    }
    if (!preg_match($pattern, $phone)) {
        return "Enter a valid phone number";
    }
    return "";
}

function validateSelect($value, $label)
{
    if ($value == "") {
        return $label . " is required";
    }
    return "";
}

function validateSemester($semester)
{
    if ($semester == "") {
        return "Semester is required";
    }
    if (!is_numeric($semester) || $semester < 1 || $semester > 12) {
        return "Semester must be between 1 and 12";
    }
    return "";
}

function validateStatement($statement)
{
    if ($statement == "") {
        return "Application statement is required";
    }
    if (strlen($statement) < 20) {
        return "Statement must be at least 20 characters";
    }
    return "";
}

function validatePassword($password)
{
    if ($password == "") {
        return "Password is required";
    }
    if (strlen($password) < 8) {
        return "Password must be at least 8 characters";
    }
    
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $password)) {
        return "Must include uppercase, lowercase, number, and special character";
    }
    return "";
}

function validateConfirmPassword($password, $confirmPassword)
{
    if ($confirmPassword == "") {
        return "Please confirm your password";
    }
    if ($password !== $confirmPassword) {
        return "Passwords do not match";
    }
    return "";
}

function validateTerms($terms)
{
    if ($terms != "yes") {
        return "You must confirm that you are an authorized club member";
    }
    return "";
}


$fullName = "";
$studentId = "";
$clubMemberId = "";
$email = "";
$phone = "";
$department = "";
$semester = "";
$club = "";
$currentRole = "";
$applyingRole = "";
$statement = "";
$password = "";
$confirmPassword = "";
$terms = "";


$nameError = "";
$idError = "";
$memberIdError = "";
$emailError = "";
$phoneError = "";
$deptError = "";
$semesterError = "";
$clubError = "";
$roleError = "";
$applyingRoleError = "";
$statementError = "";
$passError = "";
$confirmPassError = "";
$termsError = "";

$successMsg = "";


if (isset($_POST["checkStudentId"])) {
    $studentId = trim($_POST["studentId"] ?? "");
    $idError = validateStudentId($studentId);
    if ($idError == "") {
        $db = new Database();
        if ($db->userExist($studentId, "", "")) {
            $idError = "Student ID Already Exist";
        }
    }
    echo $idError == "" ? "<span class='success'>Student ID Available</span>" : $idError;
    exit();
}


if (isset($_POST["checkMemberId"])) {
    $clubMemberId = trim($_POST["clubMemberId"] ?? "");
    $memberIdError = validateClubMemberId($clubMemberId);
    if ($memberIdError == "") {
        $db = new Database();
        if ($db->userExist("", $clubMemberId, "")) {
            $memberIdError = "Club Member ID Already Exist";
        }
    }
    echo $memberIdError == "" ? "<span class='success'>Club Member ID Available</span>" : $memberIdError;
    exit();
}


if (isset($_POST["checkEmail"])) {
    $email = trim($_POST["email"] ?? "");
    $emailError = validateEmail($email);
    if ($emailError == "") {
        $db = new Database();
        if ($db->userExist("", "", $email)) {
            $emailError = "Email Already Exist";
        }
    }
    echo $emailError == "" ? "<span class='success'>Email Available</span>" : $emailError;
    exit();
}


if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $fullName        = trim($_POST["fullName"] ?? "");
    $studentId       = trim($_POST["studentId"] ?? "");
    $clubMemberId    = trim($_POST["clubMemberId"] ?? "");
    $email           = trim($_POST["email"] ?? "");
    $phone           = trim($_POST["phone"] ?? "");
    $department      = trim($_POST["department"] ?? "");
    $semester        = trim($_POST["semester"] ?? "");
    $club            = trim($_POST["club"] ?? "");
    $currentRole     = trim($_POST["currentRole"] ?? "");
    $applyingRole    = trim($_POST["applyingRole"] ?? "");
    $statement       = trim($_POST["statement"] ?? "");
    $password        = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";
    $terms           = $_POST["terms"] ?? "";

    $nameError         = validateFullName($fullName);
    $idError           = validateStudentId($studentId);
    $memberIdError     = validateClubMemberId($clubMemberId);
    $emailError        = validateEmail($email);
    $phoneError        = validatePhone($phone);
    $deptError         = validateSelect($department, "Department");
    $semesterError     = validateSemester($semester);
    $clubError         = validateSelect($club, "Club");
    $roleError         = validateSelect($currentRole, "Current position");
    $applyingRoleError = validateSelect($applyingRole, "Executive position");
    $statementError    = validateStatement($statement);
    $passError         = validatePassword($password);
    $confirmPassError  = validateConfirmPassword($password, $confirmPassword);
    $termsError        = validateTerms($terms);

    if (
        $nameError == "" && $idError == "" && $memberIdError == "" &&
        $emailError == "" && $phoneError == "" && $deptError == "" &&
        $semesterError == "" && $clubError == "" && $roleError == "" &&
        $applyingRoleError == "" && $statementError == "" &&
        $passError == "" && $confirmPassError == "" && $termsError == ""
    ) {
        $db = new Database();

        if ($db->userExist($studentId, "", "")) {
            $idError = "Student ID already exists";
        } elseif ($db->userExist("", $clubMemberId, "")) {
            $memberIdError = "Club Member ID already exists";
        } elseif ($db->userExist("", "", $email)) {
            $emailError = "Email already exists";
        } elseif ($db->createUser($fullName, $studentId, $clubMemberId, $email, $phone, $department, (int)$semester, $club, $currentRole, $applyingRole, $statement, $password)) {
            $_SESSION["executive_name"]  = $fullName;
            $_SESSION["executive_email"] = $email;
            setcookie("executive_user", $fullName, time() + 3600, "/");

            echo "<script>
                alert('Registration submitted successfully!');
                window.location.href = 'login.php';
            </script>";
            exit();
        } else {
            $emailError = "Registration failed. Please try again.";
        }
    }
}
?>