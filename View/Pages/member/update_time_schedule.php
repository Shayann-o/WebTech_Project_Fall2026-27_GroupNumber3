<?php
session_start();

require_once __DIR__ . "/../../../Model/member/db.php";

if (
	!isset($_SESSION["logged_in"]) ||
	$_SESSION["logged_in"] !== true ||
	!isset($_SESSION["member_id"])
) {
	header("Location: Login.php");
	exit();
}

$db = new Database();

// Live account status check
if (!$db->isMemberActive($_SESSION["member_id"])) {
	session_unset();
	session_destroy();
	header("Location: Login.php");
	exit();
}
$MemberID = $_SESSION["member_id"];

$Schedule = $db->getMemberSchedule($MemberID);
$SavedDays = $Schedule ? $db->getMemberScheduleDays((int) $Schedule["id"]) : [];

$Errors = $_SESSION["schedule_errors"] ?? [];
$Old = $_SESSION["schedule_old"] ?? [];
$Message = $_SESSION["schedule_message"] ?? "";
$MessageType = $_SESSION["schedule_message_type"] ?? "";

unset($_SESSION["schedule_errors"]);
unset($_SESSION["schedule_old"]);
unset($_SESSION["schedule_message"]);
unset($_SESSION["schedule_message_type"]);

$ClassDaysValue = $Old["class_days"] ?? ($Schedule["class_days"] ?? "");
$ClassTimeValue = $Old["class_time"] ?? ($Schedule["class_time"] ?? "");
$ClubDaysValue = $Old["club_days"] ?? $SavedDays;
$AvailableTimeValue = $Old["available_time"] ?? ($Schedule["available_time"] ?? "");

if (isset($Old["part_time_job"])) {
	$PartTimeJobValue = $Old["part_time_job"];
} elseif ($Schedule) {
	$PartTimeJobValue = $Schedule["has_part_time_job"] ? "Yes" : "No";
} else {
	$PartTimeJobValue = "";
}

$JobDetailsValue = $Old["job_details"] ?? ($Schedule["job_details"] ?? "");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Upload Time Schedule</title>

    <link rel="stylesheet" href="../../Design/member/member.css">

    <script src="../../js/pages/member/update_schedule.js"></script>
</head>

<body>

    <div class="login-container">

        <div class="login-header">
            <h1>Upload Time Schedule</h1>
            <p>Provide your class schedule and availability</p>
        </div>

        <form action="../../../Controller/member/ScheduleController.php" method="POST">

            <fieldset class="application-form">
                <legend>Class Schedule Information</legend>

                <label for="class-days">Alternate Class Days</label>

                <select id="class-days" name="class-days">
                    <option value="">Select Class Days</option>
                    <option value="Saturday-Monday-Wednesday" <?= $ClassDaysValue === "Saturday-Monday-Wednesday" ? "selected" : "" ?>>Saturday - Monday - Wednesday</option>
                    <option value="Sunday-Tuesday-Thursday" <?= $ClassDaysValue === "Sunday-Tuesday-Thursday" ? "selected" : "" ?>>Sunday - Tuesday - Thursday</option>
                    <option value="Friday-Saturday" <?= $ClassDaysValue === "Friday-Saturday" ? "selected" : "" ?>>Friday - Saturday</option>
                </select>

                <p id="ClassDaysError" class="error-message"><?= htmlspecialchars($Errors["ClassDaysError"] ?? "") ?></p>

                <br><br>

                <label for="class-time">Class Time</label>

                <select id="class-time" name="class-time">
                    <option value="">Select Class Time</option>
                    <?php foreach ([
                    	"8:00 AM - 9:30 AM",
                    	"9:45 AM - 11:15 AM",
                    	"11:30 AM - 1:00 PM",
                    	"1:15 PM - 2:45 PM",
                    	"3:00 PM - 4:30 PM",
                    	"4:45 PM - 6:15 PM",
                    ] as $TimeOpt): ?>
                        <option value="<?= $TimeOpt ?>" <?= $ClassTimeValue === $TimeOpt ? "selected" : "" ?>><?= $TimeOpt ?></option>
                    <?php endforeach; ?>
                </select>

                <p id="ClassTimeError" class="error-message"><?= htmlspecialchars($Errors["ClassTimeError"] ?? "") ?></p>

            </fieldset>

            <br>

            <fieldset class="application-form">
                <legend>Club Availability</legend>

                <label>Available Club Days</label>

                <div class="club-days-options">

                    <?php
                    $WeekDays = [
                    	"saturday" => "Saturday",
                    	"sunday" => "Sunday",
                    	"monday" => "Monday",
                    	"tuesday" => "Tuesday",
                    	"wednesday" => "Wednesday",
                    	"thursday" => "Thursday",
                    	"friday" => "Friday",
                    ];
                    foreach ($WeekDays as $DayId => $DayName): ?>
                        <div>
                            <input
                                type="checkbox"
                                id="<?= $DayId ?>"
                                name="club-days[]"
                                value="<?= $DayName ?>"
                                <?= in_array($DayName, $ClubDaysValue, true) ? "checked" : "" ?>>
                            <label for="<?= $DayId ?>"><?= $DayName ?></label>
                        </div>
                    <?php endforeach;
                    ?>

                </div>

                <p id="ClubDaysError" class="error-message"><?= htmlspecialchars($Errors["ClubDaysError"] ?? "") ?></p>

                <br><br>

                <label for="available-time">Available Time</label>

                <select id="available-time" name="available-time">
                    <option value="">Select Available Time</option>
                    <option value="8:00 AM - 10:00 AM" <?= $AvailableTimeValue === "8:00 AM - 10:00 AM" ? "selected" : "" ?>>8:00 AM - 10:00 AM</option>
                    <option value="10:00 AM - 12:00 PM" <?= $AvailableTimeValue === "10:00 AM - 12:00 PM" ? "selected" : "" ?>>10:00 AM - 12:00 PM</option>
                    <option value="12:00 PM - 2:00 PM" <?= $AvailableTimeValue === "12:00 PM - 2:00 PM" ? "selected" : "" ?>>12:00 PM - 2:00 PM</option>
                    <option value="2:00 PM - 4:00 PM" <?= $AvailableTimeValue === "2:00 PM - 4:00 PM" ? "selected" : "" ?>>2:00 PM - 4:00 PM</option>
                    <option value="4:00 PM - 6:00 PM" <?= $AvailableTimeValue === "4:00 PM - 6:00 PM" ? "selected" : "" ?>>4:00 PM - 6:00 PM</option>
                    <option value="Flexible" <?= $AvailableTimeValue === "Flexible" ? "selected" : "" ?>>Flexible / Any Time</option>
                </select>

                <p id="AvailableTimeError" class="error-message"><?= htmlspecialchars($Errors["AvailableTimeError"] ?? "") ?></p>

            </fieldset>

            <br>

            <fieldset class="application-form">
                <legend>Part-time Job Information</legend>

                <label for="part-time-job">
                    Do You Currently Have a Part-time Job?
                </label>

                <select id="part-time-job" name="part-time-job">
                    <option value="">Select an Option</option>
                    <option value="Yes" <?= $PartTimeJobValue === "Yes" ? "selected" : "" ?>>Yes</option>
                    <option value="No" <?= $PartTimeJobValue === "No" ? "selected" : "" ?>>No</option>
                </select>

                <p id="PartTimeJobError" class="error-message"><?= htmlspecialchars($Errors["PartTimeJobError"] ?? "") ?></p>

                <br><br>

                <label for="job-details">
                    Job Details (If Any)
                </label>

                <textarea
                    id="job-details"
                    name="job-details"
                    placeholder="Mention your job and working hours, if applicable"><?= htmlspecialchars($JobDetailsValue) ?></textarea>

                <p id="JobDetailsError" class="error-message"><?= htmlspecialchars($Errors["JobDetailsError"] ?? "") ?></p>

            </fieldset>

            <?php if ($Message != ""): ?>
                <p style="text-align: center; font-weight: bold; color: <?= $MessageType === "success" ? "green" : "red" ?>;">
                    <?= htmlspecialchars($Message) ?>
                </p>
            <?php endif; ?>

            <br>

            <button type="submit" class="Submit_button">
                Upload Schedule
            </button>

            <button type="reset">Reset</button>

        </form>

        <p class="bottom-text">
            <a href="member_dashboard.php">Back to Dashboard</a>
        </p>

    </div>

</body>
</html>
