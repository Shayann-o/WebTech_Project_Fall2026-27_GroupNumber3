
<?php
require_once __DIR__ . "/../../../Model/Event_Coordinator/db.php";

session_start();

if(empty($_SESSION["logged_in"]))
{
    header("Location: login.php");
    exit();
}

$db = new Database();

$events = $db->getEvents($_SESSION["coordinator_id"]);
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

                        <label for="schedule-event">Select Event</label>

                        

                    <select id="event_id" name="event_id" required>

                        <option value="">Select an event</option>

                        <?php

                        $i = 0;

                        while($i < count($events))
                        {
                        echo "<option value='" . $events[$i]["id"] . "'>";

                        echo htmlspecialchars($events[$i]["event_name"]);

                        echo "</option>";

                        $i++;
                        }

                        ?>

                    </select>

                        <label for="new-date">New Event Date</label>

                        <input type="date"
                               id="new-date"
                               name="new_date"
                               required>

                        <label for="new-time">New Event Time</label>

                        <input type="time"
                               id="new-time"
                               name="new_time"
                               required>

                        <label for="new-venue">New Venue</label>

                        <input type="text"
                               id="new-venue"
                               name="new_venue"
                               placeholder="Enter new venue"
                               required>

                        <label for="schedule-reason">
                            Reason for Schedule Change
                        </label>

                        <textarea id="schedule-reason"
                                  name="reason"
                                  rows="4"
                                  placeholder="Explain why the schedule is changing..."
                                  required></textarea>

                    </div>

                    <button type="submit" class="dashboard-btn">
                        Update Schedule
                    </button>

                </form>

            </section>

        </main>

    </div>

</body>
</html>
