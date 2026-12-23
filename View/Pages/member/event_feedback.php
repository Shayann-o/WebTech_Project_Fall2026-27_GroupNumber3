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
$Events = $db->getEvents();

$Errors = $_SESSION["feedback_errors"] ?? [];
$Old = $_SESSION["feedback_old"] ?? [];
$Message = $_SESSION["feedback_message"] ?? "";
$MessageType = $_SESSION["feedback_message_type"] ?? "";

unset($_SESSION["feedback_errors"]);
unset($_SESSION["feedback_old"]);
unset($_SESSION["feedback_message"]);
unset($_SESSION["feedback_message_type"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Event Feedback Form</title>

    <link rel="stylesheet" href="../../Design/member/member.css">

    <script src="../../js/pages/member/event_feedback.js"></script>
</head>

<body>

    <div class="register-container">

        <div class="register-header">
            <h2>Event Feedback Form</h2>
            <p>Share your experience and help us improve future events!</p>
        </div>

        <form action="../../../Controller/member/FeedbackController.php" method="POST">

            <div class="form-group" id="a-group">
                <label for="eventName">Event Name</label>

                <select id="eventName" name="event_id">
                    <option value="">Select an Event</option>
                    <?php foreach ($Events as $Event): ?>
                        <option
                            value="<?= $Event["id"] ?>"
                            <?= (string) ($Old["event_id"] ?? "") === (string) $Event["id"] ? "selected" : "" ?>>
                            <?= htmlspecialchars($Event["event_name"]) ?> (<?= htmlspecialchars($Event["event_date"]) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>

                <span class="error-message" id="eventName-error"><?= htmlspecialchars($Errors["EventNameError"] ?? "") ?></span>
            </div>


            <div class="form-group" id="a-group">
                <label>Overall Experience Rating</label>

                <div class="terms">

                    <label><input type="radio" name="experience" value="1" <?= ($Old["experience"] ?? "") === "1" ? "checked" : "" ?>> 1 - Poor</label>

                    <label><input type="radio" name="experience" value="2" <?= ($Old["experience"] ?? "") === "2" ? "checked" : "" ?>> 2 - Fair</label>

                    <label><input type="radio" name="experience" value="3" <?= ($Old["experience"] ?? "") === "3" ? "checked" : "" ?>> 3 - Good</label>

                    <label><input type="radio" name="experience" value="4" <?= ($Old["experience"] ?? "") === "4" ? "checked" : "" ?>> 4 - Very Good</label>

                    <label><input type="radio" name="experience" value="5" <?= ($Old["experience"] ?? "") === "5" ? "checked" : "" ?>> 5 - Excellent</label>

                </div>

                <span class="error-message" id="experience-error"><?= htmlspecialchars($Errors["ExperienceError"] ?? "") ?></span>
            </div>


            <div class="form-group" id="a-group">
                <label>Event Organization Rating</label>

                <div class="terms">

                    <label><input type="radio" name="organization" value="1" <?= ($Old["organization"] ?? "") === "1" ? "checked" : "" ?>> 1 - Poor</label>

                    <label><input type="radio" name="organization" value="2" <?= ($Old["organization"] ?? "") === "2" ? "checked" : "" ?>> 2 - Fair</label>

                    <label><input type="radio" name="organization" value="3" <?= ($Old["organization"] ?? "") === "3" ? "checked" : "" ?>> 3 - Good</label>

                    <label><input type="radio" name="organization" value="4" <?= ($Old["organization"] ?? "") === "4" ? "checked" : "" ?>> 4 - Very Good</label>

                    <label><input type="radio" name="organization" value="5" <?= ($Old["organization"] ?? "") === "5" ? "checked" : "" ?>> 5 - Excellent</label>

                </div>

                <span class="error-message" id="organization-error"><?= htmlspecialchars($Errors["OrganizationError"] ?? "") ?></span>
            </div>


            <div class="form-group" id="a-group">
                <label for="suggestions">Suggestions for Improvement</label>

                <textarea id="suggestions" name="suggestions" rows="5" placeholder="Share your suggestions here..."><?= htmlspecialchars($Old["suggestions"] ?? "") ?></textarea>

                <span class="error-message" id="suggestions-error"><?= htmlspecialchars($Errors["SuggestionsError"] ?? "") ?></span>
            </div>


            <div class="form-group" id="a-group">
                <label>Would You Attend Again?</label>

                <div class="terms">

                    <label>
                        <input type="radio" name="attendAgain" value="Yes" <?= ($Old["attendAgain"] ?? "") === "Yes" ? "checked" : "" ?>>
                        Yes
                    </label>

                    <label>
                        <input type="radio" name="attendAgain" value="No" <?= ($Old["attendAgain"] ?? "") === "No" ? "checked" : "" ?>>
                        No
                    </label>

                    <label>
                        <input type="radio" name="attendAgain" value="Maybe" <?= ($Old["attendAgain"] ?? "") === "Maybe" ? "checked" : "" ?>>
                        Maybe
                    </label>

                </div>

                <span class="error-message" id="attendAgain-error"><?= htmlspecialchars($Errors["AttendAgainError"] ?? "") ?></span>
            </div>

            <?php if ($Message != ""): ?>
                <p style="text-align: center; font-weight: bold; color: <?= $MessageType === "success" ? "green" : "red" ?>;">
                    <?= htmlspecialchars($Message) ?>
                </p>
            <?php endif; ?>

            <button type="submit">Submit Feedback</button>

            <p class="bottom-text">
                <a href="member_dashboard.php">Back to Dashboard</a>
            </p>

        </form>

    </div>

</body>
</html>
