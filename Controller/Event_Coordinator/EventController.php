
<?php
require_once __DIR__ . "/../../Model/Event_Coordinator/db.php";

session_start();

$EventNameError = "";
$EventTypeError = "";
$EventDateError = "";
$EventTimeError = "";
$VenueError = "";
$ParticipantLimitError = "";
$Message = "";

if(empty($_SESSION["logged_in"]))
{
    header("Location: ../../View/Pages/event_coordinator/login.html");
    exit();
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $EventName = trim($_POST["event_name"] ?? "");
    $EventType = trim($_POST["event_type"] ?? "");
    $EventDate = trim($_POST["event_date"] ?? "");
    $EventTime = trim($_POST["event_time"] ?? "");
    $Venue = trim($_POST["venue"] ?? "");
    $ParticipantLimit = trim($_POST["participant_limit"] ?? "");
    $GuestDetails = trim($_POST["guest_details"] ?? "");
    $Description = trim($_POST["description"] ?? "");

    if($EventName == "")
    {
        $EventNameError = "Event Name Is Required";
    }

    if(!in_array($EventType, ["Workshop", "Seminar", "Competition", "Cultural", "Sports", "Other"]))
    {
        $EventTypeError = "Select a Valid Event Type";
    }

    if($EventDate == "" || strtotime($EventDate) === false)
    {
        $EventDateError = "Event Date Is Required";
    }
    else if($EventDate < date("Y-m-d"))
    {
        $EventDateError = "Event Date Cannot Be in the Past";
    }

    if($EventTime == "")
    {
        $EventTimeError = "Event Time Is Required";
    }

    if($Venue == "")
    {
        $VenueError = "Venue Is Required";
    }

    if($ParticipantLimit == "" ||
       filter_var($ParticipantLimit, FILTER_VALIDATE_INT) === false ||
       $ParticipantLimit < 1)
    {
        $ParticipantLimitError = "Enter a Valid Participant Limit";
    }

    if($EventNameError == "" &&
       $EventTypeError == "" &&
       $EventDateError == "" &&
       $EventTimeError == "" &&
       $VenueError == "" &&
       $ParticipantLimitError == "")
    {
        $db = new Database();

        if($db->createEvent(
            $_SESSION["coordinator_id"],
            $EventName,
            $EventType,
            $EventDate,
            $EventTime,
            $Venue,
            $ParticipantLimit,
            $GuestDetails,
            $Description
        ))
        {
            header("Location: ../../View/Pages/event_coordinator/dashboard.html");
            exit();
        }
        else
        {
            $Message = "Event Creation Failed";
        }
    }
}
?>
