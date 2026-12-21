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

    <title>Expense Reports | ClubKit</title>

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
                <a href="report.php" class="active">Generate Reports</a>
                <a href="update_schedule.php">Update Event Schedules</a>
                <a href="volunteer_assignment.php">Assign Volunteers</a>
            </div>

            <div class="sidebar-bottom">
                <a href="../../../Controller/Event_Coordinator/LogoutController.php">Log Out</a>
            </div>

        </aside>

        <main class="dashboard-main">

            <div class="dashboard-header">
                <h1>Submit Event Expense Reports</h1>
                <p>Record and submit your club event expenses.</p>
            </div>

            <section class="dashboard-section">

                <div class="section-heading">
                    <h2>Expense Information</h2>
                    <p>Provide the details of your event expenses.</p>
                </div>

                <form id="expense-form"
                      class="dashboard-form"
                      action="../../../Controller/Event_Coordinator/ExpenseController.php"
                      method="POST">

                    <div class="form-group">

                        <label for="expense-event">Select Event</label>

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

                        <label for="expense-category">Expense Category</label>

                        <select id="expense-category" name="category" required>
                            <option value="">Select category</option>
                            <option value="Venue">Venue</option>
                            <option value="Food">Food and Refreshments</option>
                            <option value="Transportation">Transportation</option>
                            <option value="Decoration">Decoration</option>
                            <option value="Equipment">Equipment</option>
                            <option value="Other">Other</option>
                        </select>

                        <label for="expense-amount">Expense Amount (৳)</label>

                        <input type="number"
                               id="expense-amount"
                               name="amount"
                               placeholder="Enter amount"
                               min="0.01"
                               step="0.01"
                               required>

                        <label for="expense-date">Expense Date</label>

                        <input type="date"
                               id="expense-date"
                               name="expense_date"
                               required>

                        <label for="expense-description">Expense Description</label>

                        <textarea id="expense-description"
                                  name="description"
                                  rows="4"
                                  placeholder="Explain the expense..."
                                  required></textarea>

                        <label for="receipt-reference">
                            Receipt / Invoice Reference
                        </label>

                        <input type="text"
                               id="receipt-reference"
                               name="receipt_reference"
                               placeholder="Enter receipt or invoice number">

                    </div>

                    <button type="submit" class="dashboard-btn">
                        Submit Expense Report
                    </button>

                </form>

            </section>

        </main>

    </div>

</body>
</html>
