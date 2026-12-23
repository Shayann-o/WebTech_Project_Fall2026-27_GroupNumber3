<?php
session_start();

require_once __DIR__ . "/../../../Model/Event_Coordinator/db.php";

if (
	!isset($_SESSION["logged_in"]) ||
	$_SESSION["logged_in"] !== true ||
	!isset($_SESSION["coordinator_id"])
) {
	header("Location: login.php");
	exit();
}

$db = new Database();

// Live account status check
if (!$db->isCoordinatorActive($_SESSION["coordinator_id"])) {
	session_unset();
	session_destroy();
	header("Location: login.php");
	exit();
}

$events = $db->getEvents($_SESSION["coordinator_id"]);
$changes = $db->getScheduleChanges($_SESSION["coordinator_id"]);
$ClubName = $_SESSION["club_name"] ?? "";

$Errors = $_SESSION["coord_schedule_errors"] ?? [];
$Old = $_SESSION["coord_schedule_old"] ?? [];
$Message = $_SESSION["coord_schedule_message"] ?? "";
$MessageType = $_SESSION["coord_schedule_message_type"] ?? "";

unset($_SESSION["coord_schedule_errors"]);
unset($_SESSION["coord_schedule_old"]);
unset($_SESSION["coord_schedule_message"]);
unset($_SESSION["coord_schedule_message_type"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Update Event Schedule | ClubKit</title>

    <link rel="stylesheet" href="../../Design/event-Co/Estyle.css">
</head>

<body class="dashboard-body">

    <div class="dashboard-layout">

        <aside class="sidebar">

            <div class="sidebar-logo">
                <h2>ClubKit</h2>
                <p>Event Coordinator</p>
                <?php if ($ClubName !== ""): ?>
                    <p style="margin-top: 4px; font-weight: bold; color: #d97706;"><?= htmlspecialchars($ClubName) ?></p>
                <?php endif; ?>
            </div>

            <div class="sidebar-div">
                <a href="dashboard.php">Create Club Events</a>
                <a href="report.php">Generate Reports</a>
                <a href="update_schedule.php" class="active">
                    Update Event Schedules
                </a>
                <a href="volunteer_assignment.php">Assign Volunteers</a>
            </div>

            <div class="sidebar-bottom">
                <a href="../../../Controller/Event_Coordinator/LogoutController.php">Log Out</a>
            </div>

        </aside>

        <main class="dashboard-main">

            <div class="dashboard-header">
                <h1>Update Event Schedules</h1>
                <p>Modify the date, time, and venue of upcoming events.</p>
            </div>

            <section class="dashboard-section">

                <div class="section-heading">
                    <h2>Schedule Information</h2>
                    <p>Provide the updated information for your event.</p>
                </div>

                <form id="schedule-form"
                      class="dashboard-form"
                      action="../../../Controller/Event_Coordinator/ScheduleController.php"
                      method="POST">

                    <div class="form-group">

                        <label for="event_id">Select Event</label>

                        <select id="event_id" name="event_id">
                            <option value="">Select an event</option>
                            <?php foreach ($events as $ev): ?>
                                <option
                                    value="<?= $ev["id"] ?>"
                                    <?= (string) ($Old["event_id"] ?? "") === (string) $ev["id"] ? "selected" : "" ?>>
                                    <?= htmlspecialchars($ev["event_name"]) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="error-message"><?= htmlspecialchars($Errors["EventError"] ?? "") ?></p>

                        <label for="new-date">New Event Date</label>

                        <input type="date"
                               id="new-date"
                               name="new_date"
                               value="<?= htmlspecialchars($Old["new_date"] ?? "") ?>">
                        <p class="error-message"><?= htmlspecialchars($Errors["DateError"] ?? "") ?></p>

                        <label for="new-time">New Event Time</label>

                        <input type="time"
                               id="new-time"
                               name="new_time"
                               value="<?= htmlspecialchars($Old["new_time"] ?? "") ?>">
                        <p class="error-message"><?= htmlspecialchars($Errors["TimeError"] ?? "") ?></p>

                        <label for="new-venue">New Venue</label>

                        <input type="text"
                               id="new-venue"
                               name="new_venue"
                               placeholder="Enter new venue"
                               value="<?= htmlspecialchars($Old["new_venue"] ?? "") ?>">
                        <p class="error-message"><?= htmlspecialchars($Errors["VenueError"] ?? "") ?></p>

                        <label for="schedule-reason">
                            Reason for Schedule Change
                        </label>

                        <textarea id="schedule-reason"
                                  name="reason"
                                  rows="4"
                                  placeholder="Explain why the schedule is changing..."><?= htmlspecialchars($Old["reason"] ?? "") ?></textarea>
                        <p class="error-message"><?= htmlspecialchars($Errors["ReasonError"] ?? "") ?></p>

                    </div>

                    <?php if ($Message != ""): ?>
                        <p style="font-weight: bold; color: <?= $MessageType === "success" ? "green" : "#b45309" ?>;">
                            <?= htmlspecialchars($Message) ?>
                        </p>
                    <?php endif; ?>

                    <button type="submit" class="dashboard-btn">
                        Update Schedule
                    </button>

                </form>

            </section>

            <section class="dashboard-section">

                <div class="section-heading">
                    <h2>Recent Schedule Changes</h2>
                    <p>History of updated event dates, times, and venues.</p>
                </div>

                <fieldset class="event-fieldset">
                    <legend>Schedule Change Log</legend>

                    <?php if (empty($changes)): ?>
                        <p>No schedule changes recorded yet.</p>
                    <?php else: ?>
                        <?php foreach ($changes as $chg): ?>
                            <div class="ongoing-event">
                                <h3><?= htmlspecialchars($chg["event_name"]) ?></h3>
                                <p><b>New Date:</b> <?= htmlspecialchars(date("d F Y", strtotime($chg["new_date"]))) ?></p>
                                <p><b>New Time:</b> <?= htmlspecialchars(date("h:i A", strtotime($chg["new_time"]))) ?></p>
                                <p><b>New Venue:</b> <?= htmlspecialchars($chg["new_venue"]) ?></p>
                                <p><b>Reason:</b> <?= htmlspecialchars($chg["reason"]) ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </fieldset>

            </section>

        </main>

    </div>

</body>
</html>
