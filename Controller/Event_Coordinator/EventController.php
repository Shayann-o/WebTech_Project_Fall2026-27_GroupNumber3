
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

$db = new Database();

if (!$db->isCoordinatorActive($_SESSION["coordinator_id"]))
{
    session_unset();
    session_destroy();

    header("Location: ../../View/Pages/event_coordinator/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST")
{
    header("Location: ../../View/Pages/event_coordinator/dashboard.php");
    exit();
}


// Validation Functions

function validateEventName($EventName)
{
    if ($EventName == "")
    {
        return "Event Name Is Required";
    }

    return "";
}

function validateEventType($EventType)
{
    $ValidTypes = [
        "Workshop",
        "Seminar",
        "Competition",
        "Cultural",
        "Sports",
        "Other"
    ];

    if (!in_array($EventType, $ValidTypes))
    {
        return "Select a Valid Event Type";
    }

    return "";
}

function validateEventDate($EventDate)
{
    $DateObject = DateTime::createFromFormat("!Y-m-d", $EventDate);

    if (
        $EventDate == "" ||
        !$DateObject ||
        $DateObject->format("Y-m-d") != $EventDate
    )
    {
        return "Event Date Is Required";
    }

    if ($EventDate < date("Y-m-d"))
    {
        return "Event Date Cannot Be in the Past";
    }

    return "";
}

function validateEventTime($EventTime)
{
    if ($EventTime == "")
    {
        return "Event Time Is Required";
    }

    return "";
}

function validateVenue($Venue)
{
    if ($Venue == "")
    {
        return "Venue Is Required";
    }

    return "";
}

function validateParticipantLimit($ParticipantLimit)
{
    if (
        $ParticipantLimit == "" ||
        filter_var($ParticipantLimit, FILTER_VALIDATE_INT) === false ||
        $ParticipantLimit < 1
    )
    {
        return "Enter a Valid Participant Limit";
    }

    return "";
}

function validateRequestedAmount($Amount)
{
    if ($Amount == "")
    {
        return "Requested Budget Amount Is Required";
    }

    if (!is_numeric($Amount) || $Amount <= 0)
    {
        return "Enter a Valid Requested Budget Amount";
    }

    if ($Amount > 9999999999.99)
    {
        return "Requested Amount Is Too Large";
    }

    return "";
}

function validateBudgetDescription($Description)
{
    if ($Description == "")
    {
        return "Budget Justification Is Required";
    }

    return "";
}


// Get Form Data

$EventName = trim($_POST["event_name"] ?? "");
$EventType = trim($_POST["event_type"] ?? "");
$EventDate = trim($_POST["event_date"] ?? "");
$EventTime = trim($_POST["event_time"] ?? "");
$Venue = trim($_POST["venue"] ?? "");
$ParticipantLimit = trim($_POST["participant_limit"] ?? "");
$GuestDetails = trim($_POST["guest_details"] ?? "");
$Description = trim($_POST["description"] ?? "");

$RequestBudget = isset($_POST["request_budget"]);

$RequestedAmount = trim($_POST["requested_amount"] ?? "");
$BudgetDescription = trim($_POST["budget_description"] ?? "");


// Error Variables

$EventNameError = validateEventName($EventName);
$EventTypeError = validateEventType($EventType);
$EventDateError = validateEventDate($EventDate);
$EventTimeError = validateEventTime($EventTime);
$VenueError = validateVenue($Venue);
$ParticipantLimitError = validateParticipantLimit($ParticipantLimit);

$RequestedAmountError = "";
$BudgetDescriptionError = "";

if ($RequestBudget)
{
    $RequestedAmountError = validateRequestedAmount($RequestedAmount);
    $BudgetDescriptionError = validateBudgetDescription($BudgetDescription);
}


// Check Errors

if (
    $EventNameError != "" ||
    $EventTypeError != "" ||
    $EventDateError != "" ||
    $EventTimeError != "" ||
    $VenueError != "" ||
    $ParticipantLimitError != "" ||
    $RequestedAmountError != "" ||
    $BudgetDescriptionError != ""
)
{
    $_SESSION["coord_event_errors"] = [
        "EventNameError" => $EventNameError,
        "EventTypeError" => $EventTypeError,
        "EventDateError" => $EventDateError,
        "EventTimeError" => $EventTimeError,
        "VenueError" => $VenueError,
        "ParticipantLimitError" => $ParticipantLimitError,
        "RequestedAmountError" => $RequestedAmountError,
        "BudgetDescriptionError" => $BudgetDescriptionError
    ];

    $_SESSION["coord_event_old"] = [
        "event_name" => $EventName,
        "event_type" => $EventType,
        "event_date" => $EventDate,
        "event_time" => $EventTime,
        "venue" => $Venue,
        "participant_limit" => $ParticipantLimit,
        "guest_details" => $GuestDetails,
        "description" => $Description,
        "request_budget" => $RequestBudget,
        "requested_amount" => $RequestedAmount,
        "budget_description" => $BudgetDescription
    ];
}
else
{
    if ($RequestBudget)
    {
        $ClubID = (int)($_SESSION["club_id"] ?? 0);

        if ($ClubID > 0)
        {
            if (
                $db->createEventWithBudgetRequest(
                    (int)$_SESSION["coordinator_id"],
                    $ClubID,
                    $EventName,
                    $EventType,
                    $EventDate,
                    $EventTime,
                    $Venue,
                    (int)$ParticipantLimit,
                    $GuestDetails,
                    $Description,
                    (float)$RequestedAmount,
                    $BudgetDescription
                )
            )
            {
                $_SESSION["coord_event_message"] =
                    "Event created with Pending Approval status and budget request submitted to Treasurer!";

                $_SESSION["coord_event_message_type"] = "success";
            }
            else
            {
                $_SESSION["coord_event_message"] =
                    "Event and budget request could not be saved. Please try again.";

                $_SESSION["coord_event_message_type"] = "error";
            }
        }
        else
        {
            $_SESSION["coord_event_message"] =
                "Club ID Not Found";

            $_SESSION["coord_event_message_type"] = "error";
        }
    }
    else
    {
        if (
            $db->createEvent(
                (int)$_SESSION["coordinator_id"],
                $EventName,
                $EventType,
                $EventDate,
                $EventTime,
                $Venue,
                (int)$ParticipantLimit,
                $GuestDetails,
                $Description
            )
        )
        {
            $_SESSION["coord_event_message"] =
                "Event Created Successfully!";

            $_SESSION["coord_event_message_type"] = "success";
        }
        else
        {
            $_SESSION["coord_event_message"] =
                "Event Creation Failed!";

            $_SESSION["coord_event_message_type"] = "error";
        }
    }
}

header("Location: ../../View/Pages/event_coordinator/dashboard.php");
exit();

?>
