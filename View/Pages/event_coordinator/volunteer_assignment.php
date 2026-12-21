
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

    <title>Volunteer Assignment | ClubKit</title>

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
                        <select id="assignment-event" name="event_id" required>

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

                        <label for="assignment-volunteer">
                            Select Volunteer
                        </label>

                        <select id="assignment-volunteer"
                                name="volunteer_id"
                                required>

                            <option value="">Select a volunteer</option>
                            <option value="1">Rahim Ahmed</option>
                            <option value="2">Nusrat Jahan</option>
                            <option value="3">Tanvir Hasan</option>

                        </select>

                        <label for="assignment-date">Assignment Date</label>

                        <input type="date"
                               id="assignment-date"
                               name="assignment_date"
                               required>

                        <label for="volunteer-task">
                            Assigned Responsibility
                        </label>

                        <select id="volunteer-task"
                                name="responsibility"
                                required>

                            <option value="">Select responsibility</option>
                            <option value="Registration Desk">
                                Registration Desk
                            </option>
                            <option value="Guest Assistance">
                                Guest Assistance
                            </option>
                            <option value="Event Setup">
                                Event Setup
                            </option>
                            <option value="Technical Support">
                                Technical Support
                            </option>
                            <option value="Crowd Management">
                                Crowd Management
                            </option>

                        </select>

                        <label for="assignment-notes">
                            Additional Instructions
                        </label>

                        <textarea id="assignment-notes"
                                  name="notes"
                                  rows="4"
                                  placeholder="Enter additional instructions for the volunteer..."></textarea>

                    </div>

                    <button type="submit" class="dashboard-btn">
                        Assign Volunteer
                    </button>

                </form>

            </section>

            <section class="dashboard-section">

                <div class="section-heading">
                    <h2>Available Volunteers</h2>
                    <p>View the volunteers currently available for assignment.</p>
                </div>

                <fieldset class="event-fieldset">

                    <legend>Volunteer List</legend>

                    <div class="volunteer-list">

                        <div class="ongoing-event volunteer-card">
                            <h3>Rahim Ahmed</h3>
                            <p><strong>Student ID:</strong> 23-XXXXX-1</p>
                            <p><strong>Skills:</strong> Event Management, Registration</p>
                            <p><strong>Phone:</strong> 017XXXXXXXX</p>
                            <span class="availability-status">Available</span>
                        </div>

                        <div class="ongoing-event volunteer-card">
                            <h3>Nusrat Jahan</h3>
                            <p><strong>Student ID:</strong> 23-XXXXX-2</p>
                            <p><strong>Skills:</strong> Guest Assistance, Communication</p>
                            <p><strong>Phone:</strong> 018XXXXXXXX</p>
                            <span class="availability-status">Available</span>
                        </div>

                        <div class="ongoing-event volunteer-card">
                            <h3>Tanvir Hasan</h3>
                            <p><strong>Student ID:</strong> 23-XXXXX-3</p>
                            <p><strong>Skills:</strong> Technical Support, Event Setup</p>
                            <p><strong>Phone:</strong> 019XXXXXXXX</p>
                            <span class="availability-status">Available</span>
                        </div>

                    </div>

                </fieldset>

            </section>

        </main>

    </div>

</body>
</html>
