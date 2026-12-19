
<?php
require_once __DIR__ . "/../../Model/Event_Coordinator/db.php";

session_start();

$EventError = "";
$CategoryError = "";
$AmountError = "";
$DateError = "";
$DescriptionError = "";
$Message = "";

if(empty($_SESSION["logged_in"]))
{
    header("Location: ../../View/Pages/event_coordinator/login.html");
    exit();
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $EventID = trim($_POST["event_id"] ?? "");
    $Category = trim($_POST["category"] ?? "");
    $Amount = trim($_POST["amount"] ?? "");
    $ExpenseDate = trim($_POST["expense_date"] ?? "");
    $Description = trim($_POST["description"] ?? "");
    $ReceiptReference = trim($_POST["receipt_reference"] ?? "");

    if($EventID == "" ||
       filter_var($EventID, FILTER_VALIDATE_INT) === false)
    {
        $EventError = "Event Is Required";
    }

    if(!in_array($Category, ["Venue", "Food", "Transportation", "Decoration", "Equipment", "Other"]))
    {
        $CategoryError = "Select a Valid Category";
    }

    if($Amount == "" || !is_numeric($Amount) || $Amount <= 0)
    {
        $AmountError = "Enter a Valid Amount";
    }

    if($ExpenseDate == "" || strtotime($ExpenseDate) === false)
    {
        $DateError = "Expense Date Is Required";
    }

    if($Description == "")
    {
        $DescriptionError = "Description Is Required";
    }

    if($EventError == "" &&
       $CategoryError == "" &&
       $AmountError == "" &&
       $DateError == "" &&
       $DescriptionError == "")
    {
        $db = new Database();

        if($db->createExpense(
            $_SESSION["coordinator_id"],
            $EventID,
            $Category,
            $Amount,
            $ExpenseDate,
            $Description,
            $ReceiptReference
        ))
        {
            header("Location: ../../View/Pages/event_coordinator/report.html");
            exit();
        }
        else
        {
            $Message = "Expense Report Failed";
        }
    }
}
?>
