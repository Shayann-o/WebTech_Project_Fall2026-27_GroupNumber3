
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
    header("Location: ../../View/Pages/event_coordinator/volunteer_assignment.php");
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

$EventID = trim($_POST["event_id"] ?? "");
$VolunteerID = trim($_POST["volunteer_id"] ?? "");
$AssignmentDate = trim($_POST["assignment_date"] ?? "");
$Responsibility = trim($_POST["responsibility"] ?? "");
$Notes = trim($_POST["notes"] ?? "");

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

function validateVolunteerID($VolunteerID)
{
    if ($VolunteerID == "")
    {
        return "Volunteer Is Required";
    }

    if (filter_var($VolunteerID, FILTER_VALIDATE_INT) === false)
    {
        return "Enter a Valid Volunteer";
    }

    return "";
}

function validateAssignmentDate($AssignmentDate)
{
    if ($AssignmentDate == "")
    {
        return "Assignment Date Is Required";
    }

    $DateObject = DateTime::createFromFormat("!Y-m-d", $AssignmentDate);

    if (!$DateObject || $DateObject->format("Y-m-d") !== $AssignmentDate)
    {
        return "Enter a Valid Assignment Date";
    }

    return "";
}

function validateResponsibility($Responsibility)
{
    $ValidResponsibilities = [
        "Registration Desk",
        "Guest Assistance",
        "Event Setup",
        "Technical Support",
        "Crowd Management"
    ];

    if (!in_array($Responsibility, $ValidResponsibilities, true))
    {
        return "Select a Valid Responsibility";
    }

    return "";
}

$EventError = validateEventID($EventID);
$VolunteerError = validateVolunteerID($VolunteerID);
$DateError = validateAssignmentDate($AssignmentDate);
$ResponsibilityError = validateResponsibility($Responsibility);

if (
    $EventError != "" ||
    $VolunteerError != "" ||
    $DateError != "" ||
    $ResponsibilityError != ""
)
{
    $_SESSION["coord_volunteer_errors"] = [
        "EventError" => $EventError,
        "VolunteerError" => $VolunteerError,
        "DateError" => $DateError,
        "ResponsibilityError" => $ResponsibilityError
    ];

    $_SESSION["coord_volunteer_old"] = [
        "event_id" => $EventID,
        "volunteer_id" => $VolunteerID,
        "assignment_date" => $AssignmentDate,
        "responsibility" => $Responsibility,
        "notes" => $Notes
    ];
}
else
{
    if (
        $db->assignVolunteer(
            $_SESSION["coordinator_id"],
            (int) $EventID,
            (int) $VolunteerID,
            $AssignmentDate,
            $Responsibility,
            $Notes
        )
    )
    {
        $_SESSION["coord_volunteer_message"] = "Volunteer Assigned Successfully!";
        $_SESSION["coord_volunteer_message_type"] = "success";
    }
    else
    {
        $_SESSION["coord_volunteer_message"] = "Volunteer Assignment Failed!";
        $_SESSION["coord_volunteer_message_type"] = "error";
    }
}

header("Location: ../../View/Pages/event_coordinator/volunteer_assignment.php");
exit();
?>
