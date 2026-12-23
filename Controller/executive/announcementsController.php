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

$ExecutiveID = (int) $_SESSION["executive_id"];
$ClubName = $_SESSION["club_name"] ?? "";

$ValidAudiences = [
    "All Members",
    "Volunteers Only",
    "Senior Members (President, VP, GS)",
];

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $Audience = trim($_POST["noticeAudience"] ?? "");
    $Title = trim($_POST["noticeTitle"] ?? "");
    $Body = trim($_POST["noticeBody"] ?? "");

    if (!in_array($Audience, $ValidAudiences, true)) {
        $_SESSION["announcement_message"] = "Please select who will receive this notice.";
        $_SESSION["announcement_message_type"] = "error";
    } elseif ($Title === "") {
        $_SESSION["announcement_message"] = "Please enter a notice title.";
        $_SESSION["announcement_message_type"] = "error";
    } elseif (strlen($Title) > 150) {
        $_SESSION["announcement_message"] = "Notice title must be 150 characters or fewer.";
        $_SESSION["announcement_message_type"] = "error";
    } elseif ($Body === "") {
        $_SESSION["announcement_message"] = "Please enter the message body.";
        $_SESSION["announcement_message_type"] = "error";
    } else {
        $data = [
            "executive_id" => $ExecutiveID,
            "audience" => $Audience,
            "title" => $Title,
            "body" => $Body,
        ];

        if ($db->saveAnnouncement($data)) {
            $_SESSION["announcement_message"] = "Announcement sent successfully!";
            $_SESSION["announcement_message_type"] = "success";
        } else {
            $_SESSION["announcement_message"] = "Failed to send announcement.";
            $_SESSION["announcement_message_type"] = "error";
        }
    }

    header("Location: ../../pages/executive/announcements.php");
    exit();
}

$Message = $_SESSION["announcement_message"] ?? "";
$MessageType = $_SESSION["announcement_message_type"] ?? "success";
unset($_SESSION["announcement_message"], $_SESSION["announcement_message_type"]);

$announcements = $db->getAnnouncements($ClubName);
?>