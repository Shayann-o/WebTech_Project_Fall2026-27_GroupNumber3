
<?php
session_start();

require_once __DIR__ . "/../../Model/Event_Coordinator/db.php";

if (
    !isset($_SESSION["logged_in"]) ||
    $_SESSION["logged_in"] !== true ||
    !isset($_SESSION["coordinator_id"])
)
{
    header("Location: ../../View/Pages/event_coordinator/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST")
{
    header("Location: ../../View/Pages/event_coordinator/report.php");
    exit();
}

$db = new Database();

if (!$db->isCoordinatorActive($_SESSION["coordinator_id"]))
{
    session_unset();
    session_destroy();

    header("Location: ../../View/Pages/event_coordinator/login.php");
    exit();
}


// Validation Functions

function validateEventID($EventID)
{
    if ($EventID == "")
    {
        return "Event Is Required";
    }

    if (filter_var($EventID, FILTER_VALIDATE_INT) === false)
    {
        return "Enter a Valid Event";
    }

    return "";
}

function validateCategory($Category)
{
    $ValidCategories = [
        "Venue",
        "Food",
        "Transportation",
        "Decoration",
        "Equipment",
        "Other"
    ];

    if (!in_array($Category, $ValidCategories, true))
    {
        return "Select a Valid Category";
    }

    return "";
}

function validateAmount($Amount)
{
    if ($Amount == "")
    {
        return "Amount Is Required";
    }

    if (!is_numeric($Amount) || $Amount <= 0)
    {
        return "Enter a Valid Amount";
    }

    return "";
}

function validateExpenseDate($ExpenseDate)
{
    $DateObject = DateTime::createFromFormat("!Y-m-d", $ExpenseDate);

    if (
        $ExpenseDate == "" ||
        !$DateObject ||
        $DateObject->format("Y-m-d") != $ExpenseDate
    )
    {
        return "Expense Date Is Required";
    }

    return "";
}

function validateDescription($Description)
{
    if ($Description == "")
    {
        return "Description Is Required";
    }

    return "";
}


// Get Form Data

$EventID = trim($_POST["event_id"] ?? "");
$Category = trim($_POST["category"] ?? "");
$Amount = trim($_POST["amount"] ?? "");
$ExpenseDate = trim($_POST["expense_date"] ?? "");
$Description = trim($_POST["description"] ?? "");
$ReceiptReference = trim($_POST["receipt_reference"] ?? "");


// Error Variables

$EventError = validateEventID($EventID);
$CategoryError = validateCategory($Category);
$AmountError = validateAmount($Amount);
$DateError = validateExpenseDate($ExpenseDate);
$DescriptionError = validateDescription($Description);


// Check Errors

if (
    $EventError != "" ||
    $CategoryError != "" ||
    $AmountError != "" ||
    $DateError != "" ||
    $DescriptionError != ""
)
{
    $_SESSION["coord_expense_errors"] = [
        "EventError" => $EventError,
        "CategoryError" => $CategoryError,
        "AmountError" => $AmountError,
        "DateError" => $DateError,
        "DescriptionError" => $DescriptionError
    ];

    $_SESSION["coord_expense_old"] = [
        "event_id" => $EventID,
        "category" => $Category,
        "amount" => $Amount,
        "expense_date" => $ExpenseDate,
        "description" => $Description,
        "receipt_reference" => $ReceiptReference
    ];
}
else
{
    if (
        $db->createExpense(
            $_SESSION["coordinator_id"],
            (int)$EventID,
            $Category,
            $Amount,
            $ExpenseDate,
            $Description,
            $ReceiptReference
        )
    )
    {
        $_SESSION["coord_expense_message"] =
            "Expense Report Submitted Successfully!";

        $_SESSION["coord_expense_message_type"] = "success";
    }
    else
    {
        $_SESSION["coord_expense_message"] =
            "Expense Report Submission Failed!";

        $_SESSION["coord_expense_message_type"] = "error";
    }
}

header("Location: ../../View/Pages/event_coordinator/report.php");
exit();

?>
