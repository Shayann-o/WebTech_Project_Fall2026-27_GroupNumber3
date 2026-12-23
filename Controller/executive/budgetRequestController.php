<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../Model/executive/db.php";


if (
    !isset($_SESSION["loged_in"]) ||
    $_SESSION["loged_in"] !== true ||
    !isset($_SESSION["executive_id"])
) {
    header("Location: ../../pages/executive/login.php");
    exit();
}

$db = new Database();


if (!$db->isExecutiveActive((int) $_SESSION["executive_id"])) {
    session_unset();
    session_destroy();
    header("Location: ../../pages/executive/login.php");
    exit();
}

if (($_SERVER["REQUEST_METHOD"] ?? "") !== "POST") {
    header("Location: ../../pages/executive/budget_request.php");
    exit();
}

$ExecutiveID = (int) $_SESSION["executive_id"];
$ClubID = (int) ($_SESSION["club_id"] ?? 0);


function validateRequestTitle($Title)
{
    if ($Title === "") {
        return "Request title is required.";
    }
    if (strlen($Title) > 150) {
        return "Request title cannot exceed 150 characters.";
    }
    return "";
}

function validateRequestCategory($Category)
{
    $ValidCategories = [
        "Events",
        "Workshops",
        "Equipment",
        "Marketing",
        "Operations",
        "Other",
    ];

    if ($Category === "") {
        return "Please select a category.";
    }
    if (!in_array($Category, $ValidCategories, true)) {
        return "Please select a valid category.";
    }
    return "";
}

function validateRequestedAmount($Amount)
{
    if ($Amount === "" || !is_numeric($Amount) || (float) $Amount <= 0) {
        return "Please enter a valid requested amount.";
    }
    if ((float) $Amount > 9999999999.99) {
        return "Requested amount is too large.";
    }
    return "";
}

function validateRequestDescription($Description)
{
    if ($Description === "") {
        return "Description or justification is required.";
    }
    return "";
}


$Title = trim($_POST["title"] ?? "");
$Category = trim($_POST["category"] ?? "");
$Amount = trim($_POST["requested_amount"] ?? "");
$Description = trim($_POST["description"] ?? "");


$TitleError = validateRequestTitle($Title);
$CategoryError = validateRequestCategory($Category);
$AmountError = validateRequestedAmount($Amount);
$DescriptionError = validateRequestDescription($Description);

if (
    $TitleError !== "" ||
    $CategoryError !== "" ||
    $AmountError !== "" ||
    $DescriptionError !== ""
) {
    $_SESSION["exec_budget_errors"] = [
        "TitleError" => $TitleError,
        "CategoryError" => $CategoryError,
        "AmountError" => $AmountError,
        "DescriptionError" => $DescriptionError,
    ];

    $_SESSION["exec_budget_old"] = [
        "title" => $Title,
        "category" => $Category,
        "requested_amount" => $Amount,
        "description" => $Description,
    ];
} else {
    $Data = [
        "requester_id" => $ExecutiveID,
        "club_id" => $ClubID,
        "title" => $Title,
        "category" => $Category,
        "requested_amount" => (float) $Amount,
        "description" => $Description,
    ];

    if ($db->saveExecutiveBudgetRequest($Data)) {
        $_SESSION["exec_budget_message"] = "Budget request submitted successfully!";
        $_SESSION["exec_budget_message_type"] = "success";
    } else {
        $_SESSION["exec_budget_message"] = "Failed to submit budget request. Please try again.";
        $_SESSION["exec_budget_message_type"] = "error";
    }
}

header("Location: ../../pages/executive/budget_request.php");
exit();
?>