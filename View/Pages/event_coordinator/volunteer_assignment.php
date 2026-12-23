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
$volunteers = $db->getVolunteers();
$assignments = $db->getVolunteerAssignments($_SESSION["coordinator_id"]);
$ClubName = $_SESSION["club_name"] ?? "";

$Errors = $_SESSION["coord_volunteer_errors"] ?? [];
$Old = $_SESSION["coord_volunteer_old"] ?? [];
$Message = $_SESSION["coord_volunteer_message"] ?? "";
$MessageType = $_SESSION["coord_volunteer_message_type"] ?? "";

unset($_SESSION["coord_volunteer_errors"]);
unset($_SESSION["coord_volunteer_old"]);
unset($_SESSION["coord_volunteer_message"]);
unset($_SESSION["coord_volunteer_message_type"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Volunteer Assignment | ClubKit</title>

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
                <a href="update_schedule.php">Update Event Schedules</a>
                <a href="volunteer_assignment.php" class="active">
                    Assign Volunteers
                </a>
            </div>

            <div class="sidebar-bottom">
                <a href="../../../Controller/Event_Coordinator/LogoutController.php">Log Out</a>
            </div>

        </aside>

        <main class="dashboard-main">

            <div class="dashboard-header">
                <h1>Volunteer Assignment</h1>
                <p>Assign available volunteers to your upcoming club events.</p>
            </div>

            <section class="dashboard-section">

                <div class="section-heading">
                    <h2>Assignment Information</h2>
                    <p>Provide the details to assign a volunteer.</p>
                </div>

                <form class="dashboard-form"
                      action="../../../Controller/Event_Coordinator/VolunteerController.php"
                      method="POST">

                    <div class="form-group">

                        <label for="assignment-event">Select Event</label>
                        <select id="assignment-event" name="event_id">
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

                        <label for="assignment-volunteer">
                            Select Volunteer
                        </label>

                        <select id="assignment-volunteer"
                                name="volunteer_id">
                            <option value="">Select a volunteer</option>
                            <?php foreach ($volunteers as $vol): ?>
                                <option
                                    value="<?= $vol["id"] ?>"
                                    <?= (string) ($Old["volunteer_id"] ?? "") === (string) $vol["id"] ? "selected" : "" ?>>
                                    <?= htmlspecialchars($vol["full_name"]) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="error-message"><?= htmlspecialchars($Errors["VolunteerError"] ?? "") ?></p>

                        <label for="assignment-date">Assignment Date</label>

                        <input type="date"
                               id="assignment-date"
                               name="assignment_date"
                               value="<?= htmlspecialchars($Old["assignment_date"] ?? "") ?>">
                        <p class="error-message"><?= htmlspecialchars($Errors["DateError"] ?? "") ?></p>

                        <label for="volunteer-task">
                            Assigned Responsibility
                        </label>

                        <select id="volunteer-task"
                                name="responsibility">

                            <option value="">Select responsibility</option>
                            <?php foreach ([
                            	"Registration Desk",
                            	"Guest Assistance",
                            	"Event Setup",
                            	"Technical Support",
                            	"Crowd Management",
                            ] as $Resp): ?>
                                <option value="<?= $Resp ?>" <?= ($Old["responsibility"] ?? "") === $Resp ? "selected" : "" ?>>
                                    <?= $Resp ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                        <p class="error-message"><?= htmlspecialchars($Errors["ResponsibilityError"] ?? "") ?></p>

                        <label for="assignment-notes">
                            Additional Instructions
                        </label>

                        <textarea id="assignment-notes"
                                  name="notes"
                                  rows="4"
                                  placeholder="Enter additional instructions for the volunteer..."><?= htmlspecialchars($Old["notes"] ?? "") ?></textarea>

                    </div>

                    <?php if ($Message != ""): ?>
                        <p style="font-weight: bold; color: <?= $MessageType === "success" ? "green" : "#b45309" ?>;">
                            <?= htmlspecialchars($Message) ?>
                        </p>
                    <?php endif; ?>

                    <button type="submit" class="dashboard-btn">
                        Assign Volunteer
                    </button>

                </form>

            </section>

            <section class="dashboard-section">

                <div class="section-heading">
                    <h2>Assigned Volunteers</h2>
                    <p>Current volunteer assignments for your events.</p>
                </div>

                <fieldset class="event-fieldset">
                    <legend>Current Assignments</legend>

                    <?php if (empty($assignments)): ?>
                        <p>No volunteers have been assigned yet.</p>
                    <?php else: ?>
                        <div class="volunteer-list">
                            <?php foreach ($assignments as $asg): ?>
                                <div class="ongoing-event volunteer-card">
                                    <h3><?= htmlspecialchars($asg["volunteer_name"]) ?> — <?= htmlspecialchars($asg["event_name"]) ?></h3>
                                    <p><strong>Responsibility:</strong> <?= htmlspecialchars($asg["responsibility"]) ?></p>
                                    <p><strong>Assignment Date:</strong> <?= htmlspecialchars(date("d F Y", strtotime($asg["assignment_date"]))) ?></p>
                                    <?php if (!empty($asg["notes"])): ?>
                                        <p><strong>Instructions:</strong> <?= htmlspecialchars($asg["notes"]) ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </fieldset>

            </section>

            <section class="dashboard-section">

                <div class="section-heading">
                    <h2>Available Volunteers</h2>
                    <p>View the volunteers currently available for assignment.</p>
                </div>

                <fieldset class="event-fieldset">

                    <legend>Volunteer List</legend>

                    <div class="volunteer-list">
                        <?php if (empty($volunteers)): ?>
                            <p>No available volunteers found.</p>
                        <?php else: ?>
                            <?php foreach ($volunteers as $vol): ?>
                                <div class="ongoing-event volunteer-card">
                                    <h3><?= htmlspecialchars($vol["full_name"]) ?></h3>
                                    <p><strong>Student ID:</strong> <?= htmlspecialchars($vol["student_id"]) ?></p>
                                    <p><strong>Skills:</strong> <?= htmlspecialchars($vol["skills"] ?? "") ?></p>
                                    <p><strong>Phone:</strong> <?= htmlspecialchars($vol["phone"] ?? "") ?></p>
                                    <span class="availability-status">Available</span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                </fieldset>

            </section>

        </main>

    </div>

</body>
</html>
