
<?php
require_once __DIR__ . "/../../Model/Event_Coordinator/db.php";

session_start();

$EventError = "";
$VolunteerError = "";
$DateError = "";
$ResponsibilityError = "";
$Message = "";

if(empty($_SESSION["logged_in"]))
{
    header("Location: ../../View/Pages/event_coordinator/login.html");
    exit();
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $EventID = trim($_POST["event_id"] ?? "");
    $VolunteerID = trim($_POST["volunteer_id"] ?? "");
    $AssignmentDate = trim($_POST["assignment_date"] ?? "");
    $Responsibility = trim($_POST["responsibility"] ?? "");
    $Notes = trim($_POST["notes"] ?? "");

    if($EventID == "" ||
       filter_var($EventID, FILTER_VALIDATE_INT) === false)
    {
        $EventError = "Event Is Required";
    }

    if($VolunteerID == "" ||
       filter_var($VolunteerID, FILTER_VALIDATE_INT) === false)
    {
        $VolunteerError = "Volunteer Is Required";
    }

    if($AssignmentDate == "" || strtotime($AssignmentDate) === false)
    {
        $DateError = "Assignment Date Is Required";
    }

    if(!in_array($Responsibility, [
        "Registration Desk",
        "Guest Assistance",
        "Event Setup",
        "Technical Support",
        "Crowd Management"
    ]))
    {
        $ResponsibilityError = "Select a Valid Responsibility";
    }

    if($EventError == "" &&
       $VolunteerError == "" &&
       $DateError == "" &&
       $ResponsibilityError == "")
    {
        $db = new Database();

        if($db->assignVolunteer(
            $_SESSION["coordinator_id"],
            $EventID,
            $VolunteerID,
            $AssignmentDate,
            $Responsibility,
            $Notes
        ))
        {
            header("Location: ../../View/Pages/event_coordinator/volunteer_assignment.html");
            exit();
        }
        else
        {
            $Message = "Volunteer Assignment Failed";
        }
    }
}
?>
