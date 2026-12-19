
<?php
session_start();

if(empty($_SESSION["logged_in"]))
{
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Club Events | ClubKit</title>

    <link rel="stylesheet" href="../../css/event-Co/Estyle.css">
</head>

<body class="dashboard-body">

    <div class="dashboard-layout">

        <aside class="sidebar">

            <div class="sidebar-logo">
                <h2>ClubKit</h2>
                <p>Event Coordinator</p>
            </div>

            <div class="sidebar-div">
                <a href="dashboard.php" class="active">Create Club Events</a>
                <a href="report.php">Generate Reports</a>
                <a href="update_schedule.php">Update Event Schedules</a>
                <a href="volunteer_assignment.php">Assign Volunteers</a>
            </div>

            <div class="sidebar-bottom">
                <a href="../../../Controller/Event_Coordinator/LogoutController.php">Log Out</a>
            </div>

        </aside>

        <main class="dashboard-main">

            <div class="dashboard-header">
                <h1>Create Club Events</h1>
                <p>Organize and create new events for your club.</p>
            </div>

            <div class="dashboard-section">

                <div class="section-heading">
                    <h2>Event Information</h2>
                    <p>Provide the necessary details to organize a new event.</p>
                </div>

                <form id="create-event-form"
                      class="dashboard-form"
                      action="../../../Controller/Event_Coordinator/EventController.php"
                      method="POST">

                    <div class="form-group">

                        <label for="event-name">Event Name</label>
                        <input type="text"
                               id="event-name"
                               name="event_name"
                               placeholder="Enter event name"
                               required>

                        <label for="event-type">Event Type</label>
                        <select id="event-type" name="event_type" required>
                            <option value="">Select event type</option>
                            <option value="Workshop">Workshop</option>
                            <option value="Seminar">Seminar</option>
                            <option value="Competition">Competition</option>
                            <option value="Cultural">Cultural Program</option>
                            <option value="Sports">Sports</option>
                            <option value="Other">Other</option>
                        </select>

                        <label for="event-date">Event Date</label>
                        <input type="date"
                               id="event-date"
                               name="event_date"
                               required>

                        <label for="event-time">Event Time</label>
                        <input type="time"
                               id="event-time"
                               name="event_time"
                               required>

                        <label for="event-venue">Venue</label>
                        <input type="text"
                               id="event-venue"
                               name="venue"
                               placeholder="Enter event venue"
                               required>

                        <label for="participant-limit">Participant Limit</label>
                        <input type="number"
                               id="participant-limit"
                               name="participant_limit"
                               placeholder="Maximum participants"
                               min="1"
                               required>

                        <label for="guest-details">Guest Information</label>
                        <input type="text"
                               id="guest-details"
                               name="guest_details"
                               placeholder="Enter guest names or designations">

                        <label for="event-description">Event Description</label>
                        <textarea id="event-description"
                                  name="description"
                                  rows="4"
                                  placeholder="Describe your event..."></textarea>

                    </div>

                    <button type="submit" class="dashboard-btn">
                        Create Event
                    </button>

                </form>

            </div>

            <div class="section-heading">
                <h2>Ongoing Events</h2>
                <p>View the events that are currently taking place.</p>
            </div>

            <fieldset class="event-fieldset">

                <legend>Current Events</legend>

                <div class="ongoing-event">
                    <h3>Web Development Workshop</h3>
                    <p><b>Date:</b> 13 November 2026</p>
                    <p><b>Time:</b> 10:00 AM - 4:00 PM</p>
                    <p><b>Venue:</b> Computer Lab 2</p>
                    <p><b>Status:</b> Ongoing</p>
                </div>

                <div class="ongoing-event">
                    <h3>Programming Competition</h3>
                    <p><b>Date:</b> 13 November 2026</p>
                    <p><b>Time:</b> 2:00 PM - 6:00 PM</p>
                    <p><b>Venue:</b> Auditorium</p>
                    <p><b>Status:</b> Ongoing</p>
                </div>

                <div class="ongoing-event">
                    <h3>AI and Machine Learning Seminar</h3>
                    <p><b>Date:</b> 13 November 2026</p>
                    <p><b>Time:</b> 9:00 PM - 11:00 PM</p>
                    <p><b>Venue:</b> Seminar Room 1</p>
                    <p><b>Status:</b> Ongoing</p>
                </div>

            </fieldset>
            <a href="../../../Controller/Event_Coordinator/LogoutController.php">
    Log Out
</a>
        </main>

    </div>

</body>
</html>
