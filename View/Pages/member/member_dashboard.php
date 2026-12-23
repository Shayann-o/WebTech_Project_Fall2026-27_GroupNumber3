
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

if (!$db->isMemberActive($_SESSION["member_id"])) {
    session_unset();
    session_destroy();
    header("Location: Login.php");
    exit();
}

$MemberID = $_SESSION["member_id"];
$Name = $_SESSION["name"];
$ClubName = $_SESSION["club_name"] ?? "";
$Memberships = $db->getMemberMemberships($MemberID);
?>

<!doctype html>
<html>
    <head>
        <meta charset="UTF-8" />
        <title>Club Member Dashboard</title>
        <link rel="stylesheet" href="../../Design/member/member.css" />
    </head>

    <body>
        <div class="dashboard-container">

            <div class="dashboard-header">
                <h1>Member Dashboard</h1>

                <p>
                    Welcome, <?= htmlspecialchars($Name) ?>!
                    <?= $ClubName !== "" ? " (" . htmlspecialchars($ClubName) . ")" : "" ?>
                </p>

                <?php
                if (!empty($Memberships)) {
                    echo "<p style='margin-top: 8px; font-size: 14px;'>";
                    echo "Club Member ID: <b>" . htmlspecialchars($Memberships[0]["club_member_id"]) . "</b>";
                    echo " | Role: " . htmlspecialchars($Memberships[0]["current_role"]);
                    echo "</p>";
                }
                ?>

            </div>

            <div class="dashboard-content">

                <div class="dashboard-card">
                    <h2>Apply For Club</h2>
                    <p>
                        Explore different clubs and submit your membership
                        application.
                    </p>
                    <a href="apply_for_club.php">Apply Now</a>
                </div>

                <div class="dashboard-card">
                    <h2>Update Profile</h2>
                    <p>
                        View and update your personal and academic information.
                    </p>
                    <a href="update_profile.php">Update Profile</a>
                </div>

                <div class="dashboard-card">
                    <h2>Upload Time Schedule</h2>
                    <p>Provide your class days and available class times.</p>
                    <a href="update_time_schedule.php">Upload Schedule</a>
                </div>

                <div class="dashboard-card">
                    <h2>Event Feedback</h2>
                    <p>
                        Share your opinions and suggestions after attending an
                        event.
                    </p>
                    <a href="event_feedback.php" class="dashboard-button">
                        Give Feedback
                    </a>
                </div>

            </div>

            <div class="dashboard-footer">
                <a href="../../../Controller/member/LogoutController.php">Logout</a>
            </div>

        </div>
    </body>
</html>
