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

$events = $db->getEvents($_SESSION["coordinator_id"]);
$CoordinatorName = $_SESSION["coordinator_name"] ?? ($_SESSION["name"] ?? "");
$ClubName = $_SESSION["club_name"] ?? "";

$Errors = $_SESSION["coord_event_errors"] ?? [];
$Old = $_SESSION["coord_event_old"] ?? [];
$Message = $_SESSION["coord_event_message"] ?? "";
$MessageType = $_SESSION["coord_event_message_type"] ?? "";

unset($_SESSION["coord_event_errors"]);
unset($_SESSION["coord_event_old"]);
unset($_SESSION["coord_event_message"]);
unset($_SESSION["coord_event_message_type"]);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Club Events | ClubKit</title>

    <link rel="stylesheet" href="../../Design/event-Co/Estyle.css">

</head>

<body class="dashboard-body">

    <div class="dashboard-layout">

        <!-- Sidebar -->

        <aside class="sidebar">

            <div class="sidebar-logo">

                <h2>ClubKit</h2>

                <p>Event Coordinator</p>
                <?php if ($ClubName !== ""): ?>
                    <p style="margin-top: 4px; font-weight: bold; color: #d97706;"><?= htmlspecialchars($ClubName) ?></p>
                <?php endif; ?>

            </div>

            <div class="sidebar-div">

                <a href="dashboard.php" class="active">
                    Create Club Events
                </a>

                <a href="report.php">
                    Generate Reports
                </a>

                <a href="update_schedule.php">
                    Update Event Schedules
                </a>

                <a href="volunteer_assignment.php">
                    Assign Volunteers
                </a>

            </div>

            <div class="sidebar-bottom">

                <a href="../../../Controller/Event_Coordinator/LogoutController.php">
                    Log Out
                </a>

            </div>

        </aside>

        <!-- Main Dashboard -->

        <main class="dashboard-main">

            <div class="dashboard-header">

                <h1>Create Club Events</h1>

                <p>
                    Welcome, <?= htmlspecialchars($CoordinatorName) ?>! Organize and create new events for <?= htmlspecialchars($ClubName) ?>.
                </p>

            </div>

            <!-- Create Event Form -->

            <div class="dashboard-section">

                <div class="section-heading">

                    <h2>Event Information</h2>

                    <p>
                        Provide the necessary details to organize a new event.
                    </p>

                </div>

                <form
                    id="create-event-form"
                    class="dashboard-form"
                    action="../../../Controller/Event_Coordinator/EventController.php"
                    method="POST"
                >

                    <div class="form-group">

                        <label for="event-name">
                            Event Name
                        </label>

                        <input
                            type="text"
                            id="event-name"
                            name="event_name"
                            placeholder="Enter event name"
                            value="<?= htmlspecialchars($Old["event_name"] ?? "") ?>"
                        >
                        <p class="error-message"><?= htmlspecialchars($Errors["EventNameError"] ?? "") ?></p>

                        <label for="event-type">
                            Event Type
                        </label>

                        <select
                            id="event-type"
                            name="event_type"
                        >

                            <option value="">
                                Select event type
                            </option>

                            <option value="Workshop" <?= ($Old["event_type"] ?? "") === "Workshop" ? "selected" : "" ?>>
                                Workshop
                            </option>

                            <option value="Seminar" <?= ($Old["event_type"] ?? "") === "Seminar" ? "selected" : "" ?>>
                                Seminar
                            </option>

                            <option value="Competition" <?= ($Old["event_type"] ?? "") === "Competition" ? "selected" : "" ?>>
                                Competition
                            </option>

                            <option value="Cultural" <?= ($Old["event_type"] ?? "") === "Cultural" ? "selected" : "" ?>>
                                Cultural Program
                            </option>

                            <option value="Sports" <?= ($Old["event_type"] ?? "") === "Sports" ? "selected" : "" ?>>
                                Sports
                            </option>

                            <option value="Other" <?= ($Old["event_type"] ?? "") === "Other" ? "selected" : "" ?>>
                                Other
                            </option>

                        </select>
                        <p class="error-message"><?= htmlspecialchars($Errors["EventTypeError"] ?? "") ?></p>

                        <label for="event-date">
                            Event Date
                        </label>

                        <input
                            type="date"
                            id="event-date"
                            name="event_date"
                            value="<?= htmlspecialchars($Old["event_date"] ?? "") ?>"
                        >
                        <p class="error-message"><?= htmlspecialchars($Errors["EventDateError"] ?? "") ?></p>

                        <label for="event-time">
                            Event Time
                        </label>

                        <input
                            type="time"
                            id="event-time"
                            name="event_time"
                            value="<?= htmlspecialchars($Old["event_time"] ?? "") ?>"
                        >
                        <p class="error-message"><?= htmlspecialchars($Errors["EventTimeError"] ?? "") ?></p>

                        <label for="event-venue">
                            Venue
                        </label>

                        <input
                            type="text"
                            id="event-venue"
                            name="venue"
                            placeholder="Enter event venue"
                            value="<?= htmlspecialchars($Old["venue"] ?? "") ?>"
                        >
                        <p class="error-message"><?= htmlspecialchars($Errors["VenueError"] ?? "") ?></p>

                        <label for="participant-limit">
                            Participant Limit
                        </label>

                        <input
                            type="number"
                            id="participant-limit"
                            name="participant_limit"
                            placeholder="Maximum participants"
                            min="1"
                            value="<?= htmlspecialchars($Old["participant_limit"] ?? "") ?>"
                        >
                        <p class="error-message"><?= htmlspecialchars($Errors["ParticipantLimitError"] ?? "") ?></p>

                        <label for="guest-details">
                            Guest Information
                        </label>

                        <input
                            type="text"
                            id="guest-details"
                            name="guest_details"
                            placeholder="Enter guest names or designations"
                            value="<?= htmlspecialchars($Old["guest_details"] ?? "") ?>"
                        >

                        <label for="event-description" style="margin-top: 12px;">
                            Event Description
                        </label>

                        <textarea
                            id="event-description"
                            name="description"
                            rows="4"
                            placeholder="Describe your event..."
                        ><?= htmlspecialchars($Old["description"] ?? "") ?></textarea>

                    </div>

                    <?php if ($Message != ""): ?>
                        <p style="font-weight: bold; color: <?= $MessageType === "success" ? "green" : "#b45309" ?>;">
                            <?= htmlspecialchars($Message) ?>
                        </p>
                    <?php endif; ?>

                    <button
                        type="submit"
                        class="dashboard-btn"
                    >
                        Create Event
                    </button>

                </form>

            </div>

            <!-- Events Display Section -->

            <div class="dashboard-section">

                <div class="section-heading">

                    <h2>Ongoing Events</h2>

                    <p>
                        View the events that are currently taking place.
                    </p>

                </div>

                <fieldset class="event-fieldset">

                    <legend>Current Events</legend>

                    <?php if (empty($events)): ?>

                        <p>
                            No events have been created yet.
                        </p>

                    <?php else: ?>

                        <?php foreach ($events as $event): ?>

                            <div class="ongoing-event">

                                <h3>
                                    <?php echo htmlspecialchars($event["event_name"]); ?>
                                </h3>

                                <p>
                                    <b>Type:</b>
                                    <?php echo htmlspecialchars($event["event_type"]); ?>
                                </p>

                                <p>
                                    <b>Date:</b>
                                    <?php echo date("d F Y", strtotime($event["event_date"])); ?>
                                </p>

                                <p>
                                    <b>Time:</b>
                                    <?php echo date("h:i A", strtotime($event["event_time"])); ?>
                                </p>

                                <p>
                                    <b>Venue:</b>
                                    <?php echo htmlspecialchars($event["venue"]); ?>
                                </p>

                                <p>
                                    <b>Participant Limit:</b>
                                    <?php echo htmlspecialchars($event["participant_limit"]); ?>
                                </p>

                                <p>
                                    <b>Guest Information:</b>
                                    <?php echo htmlspecialchars(
                                    	!empty($event["guest_details"])
                                    		? $event["guest_details"]
                                    		: "Not specified",
                                    ); ?>
                                </p>

                                <p>
                                    <b>Description:</b>
                                    <?php echo htmlspecialchars(
                                    	!empty($event["description"])
                                    		? $event["description"]
                                    		: "No description provided",
                                    ); ?>
                                </p>

                                <p>
                                    <b>Status:</b>
                                    <?php if (($event["status"] ?? "") === "Cancelled") {
                                    	echo "Cancelled";
                                    } elseif ($event["event_date"] == date("Y-m-d")) {
                                    	echo "Today";
                                    } elseif ($event["event_date"] > date("Y-m-d")) {
                                    	echo "Upcoming";
                                    } else {
                                    	echo "Completed";
                                    } ?>
                                </p>

                            </div>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </fieldset>

            </div>

        </main>

    </div>

</body>

</html>
