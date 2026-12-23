
<?php
session_start();

require_once __DIR__ . "/../../Model/member/db.php";

if (
    !isset($_SESSION["logged_in"]) ||
    $_SESSION["logged_in"] !== true ||
    !isset($_SESSION["member_id"])
) {
    header("Location: ../../View/Pages/member/Login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../View/Pages/member/update_time_schedule.php");
    exit();
}

$db = new Database();

if (!$db->isMemberActive($_SESSION["member_id"])) {
    session_unset();
    session_destroy();
    header("Location: ../../View/Pages/member/Login.php");
    exit();
}

$MemberID = $_SESSION["member_id"];

function validateClassDays($ClassDays)
{
    $ValidClassDays = [
        "Saturday-Monday-Wednesday",
        "Sunday-Tuesday-Thursday",
        "Friday-Saturday",
    ];

    if ($ClassDays == "") {
        return "Please select your alternate class days.";
    }

    if (!in_array($ClassDays, $ValidClassDays, true)) {
        return "Select valid class days.";
    }

    return "";
}

function validateClassTime($ClassTime)
{
    $ValidClassTimes = [
        "8:00 AM - 9:30 AM",
        "9:45 AM - 11:15 AM",
        "11:30 AM - 1:00 PM",
        "1:15 PM - 2:45 PM",
        "3:00 PM - 4:30 PM",
        "4:45 PM - 6:15 PM",
    ];

    if ($ClassTime == "") {
        return "Please select your class time.";
    }

    if (!in_array($ClassTime, $ValidClassTimes, true)) {
        return "Select a valid class time.";
    }

    return "";
}

function validateClubDays($ClubDays)
{
    $ValidDays = [
        "Saturday",
        "Sunday",
        "Monday",
        "Tuesday",
        "Wednesday",
        "Thursday",
        "Friday",
    ];

    if (count($ClubDays) == 0) {
        return "Please select at least one available club day.";
    }

    foreach ($ClubDays as $day) {
        if (!in_array($day, $ValidDays, true)) {
            return "Invalid club day selected.";
        }
    }

    return "";
}

function validateAvailableTime($AvailableTime)
{
    $ValidAvailableTimes = [
        "8:00 AM - 10:00 AM",
        "10:00 AM - 12:00 PM",
        "12:00 PM - 2:00 PM",
        "2:00 PM - 4:00 PM",
        "4:00 PM - 6:00 PM",
        "Flexible",
    ];

    if ($AvailableTime == "") {
        return "Please select your available time.";
    }

    if (!in_array($AvailableTime, $ValidAvailableTimes, true)) {
        return "Select a valid available time.";
    }

    return "";
}

function validatePartTimeJob($PartTimeJob)
{
    if ($PartTimeJob == "") {
        return "Please select whether you have a part-time job.";
    }

    if (!in_array($PartTimeJob, ["Yes", "No"], true)) {
        return "Select a valid option.";
    }

    return "";
}


$ClassDays = trim($_POST["class-days"] ?? "");
$ClassTime = trim($_POST["class-time"] ?? "");
$ClubDays = $_POST["club-days"] ?? [];
$AvailableTime = trim($_POST["available-time"] ?? "");
$PartTimeJob = trim($_POST["part-time-job"] ?? "");
$JobDetails = trim($_POST["job-details"] ?? "");


$ClassDaysError = validateClassDays($ClassDays);
$ClassTimeError = validateClassTime($ClassTime);
$ClubDaysError = validateClubDays($ClubDays);
$AvailableTimeError = validateAvailableTime($AvailableTime);
$PartTimeJobError = validatePartTimeJob($PartTimeJob);
$JobDetailsError = "";

if ($PartTimeJob === "Yes" && $JobDetails === "") {
    $JobDetailsError = "Please provide your part-time job details.";
}


if (
    $ClassDaysError != "" ||
    $ClassTimeError != "" ||
    $ClubDaysError != "" ||
    $AvailableTimeError != "" ||
    $PartTimeJobError != "" ||
    $JobDetailsError != ""
) {
    $_SESSION["schedule_errors"] = [
        "ClassDaysError" => $ClassDaysError,
        "ClassTimeError" => $ClassTimeError,
        "ClubDaysError" => $ClubDaysError,
        "AvailableTimeError" => $AvailableTimeError,
        "PartTimeJobError" => $PartTimeJobError,
        "JobDetailsError" => $JobDetailsError,
    ];

    $_SESSION["schedule_old"] = [
        "class_days" => $ClassDays,
        "class_time" => $ClassTime,
        "club_days" => $ClubDays,
        "available_time" => $AvailableTime,
        "part_time_job" => $PartTimeJob,
        "job_details" => $JobDetails,
    ];
}
else
{
    $Data = [
        "class_days" => $ClassDays,
        "class_time" => $ClassTime,
        "available_time" => $AvailableTime,
        "has_part_time_job" => $PartTimeJob === "Yes",
        "job_details" => $PartTimeJob === "Yes" ? $JobDetails : "",
    ];

    if ($db->saveMemberSchedule($MemberID, $Data, $ClubDays)) {
        $_SESSION["schedule_message"] = "Your schedule has been successfully submitted!";
        $_SESSION["schedule_message_type"] = "success";
    }
    else {
        $_SESSION["schedule_message"] = "Failed to save schedule. Please try again.";
        $_SESSION["schedule_message_type"] = "error";
    }
}

header("Location: ../../View/Pages/member/update_time_schedule.php");
exit();

?>
