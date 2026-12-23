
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
    header("Location: ../../View/Pages/event_coordinator/update_schedule.php");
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

function validateNewDate($NewDate)
{
    $DateObject = DateTime::createFromFormat("!Y-m-d", $NewDate);

    if (
        $NewDate == "" ||
        !$DateObject ||
        $DateObject->format("Y-m-d") != $NewDate
    )
    {
        return "New Date Is Required";
    }

    return "";
}

function validateNewTime($NewTime)
{
    if ($NewTime == "")
    {
        return "New Time Is Required";
    }

    return "";
}

function validateNewVenue($NewVenue)
{
    if ($NewVenue == "")
    {
        return "New Venue Is Required";
    }

    return "";
}

function validateReason($Reason)
{
    if ($Reason == "")
    {
        return "Reason Is Required";
    }

    return "";
}


// Get Form Data

$EventID = trim($_POST["event_id"] ?? "");
$NewDate = trim($_POST["new_date"] ?? "");
$NewTime = trim($_POST["new_time"] ?? "");
$NewVenue = trim($_POST["new_venue"] ?? "");
$Reason = trim($_POST["reason"] ?? "");


// Error Variables

$EventError = validateEventID($EventID);
$DateError = validateNewDate($NewDate);
$TimeError = validateNewTime($NewTime);
$VenueError = validateNewVenue($NewVenue);
$ReasonError = validateReason($Reason);


// Check Errors

if (
    $EventError != "" ||
    $DateError != "" ||
    $TimeError != "" ||
    $VenueError != "" ||
    $ReasonError != ""
)
{
    $_SESSION["coord_schedule_errors"] = [
        "EventError" => $EventError,
        "DateError" => $DateError,
        "TimeError" => $TimeError,
        "VenueError" => $VenueError,
        "ReasonError" => $ReasonError
    ];

    $_SESSION["coord_schedule_old"] = [
        "event_id" => $EventID,
        "new_date" => $NewDate,
        "new_time" => $NewTime,
        "new_venue" => $NewVenue,
        "reason" => $Reason
    ];
}
else
{
    if (
        $db->updateEventSchedule(
            $_SESSION["coordinator_id"],
            (int)$EventID,
            $NewDate,
            $NewTime,
            $NewVenue,
            $Reason
        )
    )
    {
        $_SESSION["coord_schedule_message"] =
            "Event Schedule Updated Successfully!";

        $_SESSION["coord_schedule_message_type"] = "success";
    }
    else
    {
        $_SESSION["coord_schedule_message"] =
            "Schedule Update Failed!";

        $_SESSION["coord_schedule_message_type"] = "error";
    }
}

header("Location: ../../View/Pages/event_coordinator/update_schedule.php");
exit();

?>
