<?php
require_once __DIR__ . "/../../Model/executive/db.php";

$db = new Database();


if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {

    if (isset($_POST["checkEmail"])) {
        $email = trim($_POST["checkEmail"]);
        if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "invalid";
        } elseif ($db->emailExists($email)) {
            echo "taken";
        } else {
            echo "available";
        }
        exit();
    }

    if (isset($_POST["checkStudentId"])) {
        $studentId = trim($_POST["checkStudentId"]);
        $pattern = '/^(?:[01]\d|2[0-6])-\d{5}-[1-3]$/';
        if ($studentId === "" || !preg_match($pattern, $studentId)) {
            echo "invalid";
        } elseif ($db->studentIdExists($studentId)) {
            echo "taken";
        } else {
            echo "available";
        }
        exit();
    }

    if (isset($_POST["checkMemberId"])) {
        $memberId = trim($_POST["checkMemberId"]);
        if ($memberId === "") {
            echo "empty";
        } elseif (!preg_match("/^[a-zA-Z0-9-]{3,30}$/", $memberId)) {
            echo "invalid";
        } elseif (!$db->clubMembershipExists($memberId)) {
            echo "not_found";
        } elseif ($db->clubMemberIdTaken($memberId)) {
            echo "taken";
        } else {
            echo "available";
        }
        exit();
    }
}


function validateName($Name)
{
    if ($Name === "") {
        return "Please enter your full name.";
    }
    if (!preg_match("/^[a-zA-Z. ]{3,100}$/", $Name)) {
        return "Name must be 3-100 letters (spaces and dots allowed).";
    }
    return "";
}

function validateStudentID($StudentID)
{
    $pattern = '/^(?:[01]\d|2[0-6])-\d{5}-[1-3]$/';
    if ($StudentID === "") {
        return "Please enter your student ID.";
    }
    if (!preg_match($pattern, $StudentID)) {
        return "Enter a valid Student ID (Eg. 24-12345-1).";
    }
    return "";
}

function validateClubMemberID($ClubMemberID)
{
    // Optional field: only validate format if user entered something
    if ($ClubMemberID !== "" && !preg_match("/^[a-zA-Z0-9-]{3,30}$/", $ClubMemberID)) {
        return "Enter a valid Club Member ID (Eg. CM-1002).";
    }
    return "";
}

function validateEmail($Email)
{
    if ($Email === "") {
        return "Please enter your university email.";
    }
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        return "Please enter a valid email format.";
    }
    return "";
}

function validatePhone($Phone)
{
    $pattern = '/^(?:\+?88)?01[3-9]\d{8}$/';
    if ($Phone === "") {
        return "Please enter your contact number.";
    }
    if (!preg_match($pattern, $Phone)) {
        return "Enter a valid 11-digit contact number.";
    }
    return "";
}

function validateDepartment($Department)
{
    $ValidDepartments = ["CSE", "EEE", "BBA", "ENGLISH", "OTHER"];
    if ($Department === "") {
        return "Please select your department.";
    }
    if (!in_array(strtoupper($Department), $ValidDepartments, true)) {
        return "Select a valid department.";
    }
    return "";
}

function validateSemester($Semester)
{
    if ($Semester === "" || !ctype_digit((string)$Semester)) {
        return "Please enter a valid semester between 1 and 12.";
    }
    $SemInt = (int)$Semester;
    if ($SemInt < 1 || $SemInt > 12) {
        return "Please enter a valid semester between 1 and 12.";
    }
    return "";
}

function validateClub($Club, $db)
{
    if ($Club === "") {
        return "Please choose a club to apply for.";
    }
    if (!$db->clubNameExists($Club)) {
        return "Please select a valid club.";
    }
    return "";
}

function validateCurrentRole($Role)
{
    $ValidRoles = ["member", "volunteer", "executive", "other"];
    if ($Role === "") {
        return "Please select your current position.";
    }
    if (!in_array($Role, $ValidRoles, true)) {
        return "Select a valid current position.";
    }
    return "";
}

function validateApplyingRole($Role)
{
    $ValidRoles = ["president", "vice-president", "secretary", "treasurer", "executive"];
    if ($Role === "") {
        return "Please select your target executive role.";
    }
    if (!in_array($Role, $ValidRoles, true)) {
        return "Select a valid target executive role.";
    }
    return "";
}

function validateStatement($Statement)
{
    if ($Statement === "") {
        return "Please provide an application statement.";
    }
    if (strlen($Statement) < 20) {
        return "Statement must be at least 20 characters long.";
    }
    return "";
}

function validatePassword($Password)
{
    $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^a-zA-Z\d]).{8,}$/';
    if ($Password === "") {
        return "Please create a password.";
    }
    if (!preg_match($pattern, $Password)) {
        return "Password needs 8+ chars with upper, lower, number, and special char.";
    }
    return "";
}

function validateConfirmPassword($Password, $ConfirmPassword)
{
    if ($ConfirmPassword === "") {
        return "Please confirm your password.";
    }
    if ($Password !== $ConfirmPassword) {
        return "Passwords do not match.";
    }
    return "";
}

function validateTerms($Terms)
{
    if (!$Terms) {
        return "You must confirm authorization before submitting.";
    }
    return "";
}


$FullName = "";
$StudentID = "";
$ClubMemberID = "";
$Email = "";
$Phone = "";
$Department = "";
$Semester = "";
$Club = "";
$CurrentRole = "";
$ApplyingRole = "";
$Statement = "";
$Password = "";
$ConfirmPassword = "";
$Terms = false;

$NameError = "";
$StudentIDError = "";
$MemberIDError = "";
$EmailError = "";
$PhoneError = "";
$DepartmentError = "";
$SemesterError = "";
$ClubError = "";
$CurrentRoleError = "";
$ApplyingRoleError = "";
$StatementError = "";
$PasswordError = "";
$ConfirmPasswordError = "";
$TermsError = "";

$Message = "";


if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $FullName = trim($_POST["fullName"] ?? "");
    $StudentID = trim($_POST["studentId"] ?? "");
    $ClubMemberID = trim($_POST["clubMemberId"] ?? "");
    $Email = trim($_POST["email"] ?? "");
    $Phone = trim($_POST["phone"] ?? "");
    $Department = trim($_POST["department"] ?? "");
    $Semester = trim($_POST["semester"] ?? "");
    $Club = trim($_POST["club"] ?? "");
    $CurrentRole = trim($_POST["currentRole"] ?? "");
    $ApplyingRole = trim($_POST["applyingRole"] ?? "");
    $Statement = trim($_POST["statement"] ?? "");
    $Password = $_POST["password"] ?? "";
    $ConfirmPassword = $_POST["confirmPassword"] ?? "";
    $Terms = isset($_POST["terms"]);

    $NameError = validateName($FullName);
    $StudentIDError = validateStudentID($StudentID);
    $MemberIDError = validateClubMemberID($ClubMemberID);
    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $DepartmentError = validateDepartment($Department);
    $SemesterError = validateSemester($Semester);
    $ClubError = validateClub($Club, $db);
    $CurrentRoleError = validateCurrentRole($CurrentRole);
    $ApplyingRoleError = validateApplyingRole($ApplyingRole);
    $StatementError = validateStatement($Statement);
    $PasswordError = validatePassword($Password);
    $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);
    $TermsError = validateTerms($Terms);

    if (
        $NameError === "" &&
        $StudentIDError === "" &&
        $MemberIDError === "" &&
        $EmailError === "" &&
        $PhoneError === "" &&
        $DepartmentError === "" &&
        $SemesterError === "" &&
        $ClubError === "" &&
        $CurrentRoleError === "" &&
        $ApplyingRoleError === "" &&
        $StatementError === "" &&
        $PasswordError === "" &&
        $ConfirmPasswordError === "" &&
        $TermsError === ""
    ) {
        if ($db->emailExists($Email)) {
            $EmailError = "Email is already registered.";
        } elseif ($db->studentIdExists($StudentID)) {
            $StudentIDError = "Student ID is already registered.";
        } elseif ($ClubMemberID !== "" && !$db->clubMembershipExists($ClubMemberID)) {
            $MemberIDError = "Club Member ID not found. Register as a club member first (Eg. CM-1002).";
        } elseif ($ClubMemberID !== "" && $db->clubMemberIdTaken($ClubMemberID)) {
            $MemberIDError = "This Club Member ID is already registered as an executive.";
        } else {
            $data = [
                "fullName" => $FullName,
                "studentId" => $StudentID,
                "clubMemberId" => $ClubMemberID !== "" ? $ClubMemberID : null,
                "email" => $Email,
                "phone" => $Phone,
                "department" => strtoupper($Department),
                "semester" => (int)$Semester,
                "club" => $Club,
                "currentRole" => $CurrentRole,
                "applyingRole" => $ApplyingRole,
                "statement" => $Statement,
                "password" => $Password,
            ];

            if ($db->registerExecutive($data)) {
                $Message = "Executive registration submitted successfully! Your account is pending activation.";
                $FullName = "";
                $StudentID = "";
                $ClubMemberID = "";
                $Email = "";
                $Phone = "";
                $Department = "";
                $Semester = "";
                $Club = "";
                $CurrentRole = "";
                $ApplyingRole = "";
                $Statement = "";
                $Terms = false;
            } else {
                $Message = "Executive registration failed!";
            }
        }
    }
}
?>