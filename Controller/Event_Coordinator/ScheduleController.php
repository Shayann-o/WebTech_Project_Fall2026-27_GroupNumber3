
<?php
require_once __DIR__ . "/../../Model/Event_Coordinator/db.php";

session_start();

$EventError = "";
$DateError = "";
$TimeError = "";
$VenueError = "";
$ReasonError = "";
$Message = "";

if(empty($_SESSION["logged_in"]))
{
    header("Location: ../../View/Pages/event_coordinator/login.html");
    exit();
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $EventID = trim($_POST["event_id"] ?? "");
    $NewDate = trim($_POST["new_date"] ?? "");
    $NewTime = trim($_POST["new_time"] ?? "");
    $NewVenue = trim($_POST["new_venue"] ?? "");
    $Reason = trim($_POST["reason"] ?? "");

    if($EventID == "" ||
       filter_var($EventID, FILTER_VALIDATE_INT) === false)
    {
        $EventError = "Event Is Required";
    }

    if($NewDate == "" || strtotime($NewDate) === false)
    {
        $DateError = "New Date Is Required";
    }

    if($NewTime == "")
    {
        $TimeError = "New Time Is Required";
    }

    if($NewVenue == "")
    {
        $VenueError = "New Venue Is Required";
    }

    if($Reason == "")
    {
        $ReasonError = "Reason Is Required";
    }

    if($EventError == "" &&
       $DateError == "" &&
       $TimeError == "" &&
       $VenueError == "" &&
       $ReasonError == "")
    {
        $db = new Database();

        if($db->updateEventSchedule(
            $_SESSION["coordinator_id"],
            $EventID,
            $NewDate,
            $NewTime,
            $NewVenue,
            $Reason
        ))
        {
            header("Location: ../../View/Pages/event_coordinator/update_schedule.html");
            exit();
        }
        else
        {
            $Message = "Schedule Update Failed";
        }
    }
}
?>
