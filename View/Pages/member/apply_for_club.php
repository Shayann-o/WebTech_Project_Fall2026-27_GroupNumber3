```php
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
$Clubs = $db->getClubs();
$Applications = $db->getMemberApplications($MemberID);

$Errors = $_SESSION["application_errors"] ?? [];
$Old = $_SESSION["application_old"] ?? [];
$Message = $_SESSION["application_message"] ?? "";
$MessageType = $_SESSION["application_message_type"] ?? "";

unset($_SESSION["application_errors"]);
unset($_SESSION["application_old"]);
unset($_SESSION["application_message"]);
unset($_SESSION["application_message_type"]);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Apply For Club</title>

    <link rel="stylesheet" href="../../Design/member/member.css">

    <script src="../../js/pages/member/apply_club.js"></script>
</head>

<body>

    <div class="register-container">

        <div class="register-header">
            <h1>Apply For Club</h1>
            <p>Choose your preferred club and submit your application</p>
        </div>

        <form action="../../../Controller/member/ClubApplicationController.php" method="POST">

            <fieldset>

                <legend>Club Information</legend>

                <div class="club-info">

                    <h3>Available Club Information</h3>

                    <p>
                        <b>Programming Club:</b>
                        Focuses on programming, coding competitions,
                        software development and problem-solving.
                    </p>

                    <p>
                        <b>Robotics Club:</b>
                        Focuses on robotics, electronics,
                        automation and technical projects.
                    </p>

                    <p>
                        <b>Business Club:</b>
                        Organizes business competitions,
                        entrepreneurship activities and workshops.
                    </p>

                    <p>
                        <b>Cultural Club:</b>
                        Organizes cultural events, celebrations,
                        music, dance and other creative activities.
                    </p>

                    <p>
                        <b>Photography Club:</b>
                        Focuses on photography, photo editing,
                        creative projects and exhibitions.
                    </p>

                    <p>
                        <b>Debate Club:</b>
                        Organizes debates, public speaking
                        competitions and discussion sessions.
                    </p>

                    <h3>General Requirements</h3>

                    <p>
                        Students should be interested in club activities,
                        willing to participate in events and maintain
                        commitment to their responsibilities.
                    </p>

                </div>

            </fieldset>

            <br>

            <fieldset class="application-form">

                <legend>Informations Required to Apply in Club</legend>

                <div class="form-group">

                    <label for="club">Select Club</label>

                    <select id="club" name="club" onchange="CheckClub()">

                        <option value="">Select a Club</option>

                        <?php foreach ($Clubs as $club): ?>

                            <option
                                value="<?= $club["id"] ?>"
                                <?= (string) ($Old["club"] ?? "") === (string) $club["id"] ? "selected" : "" ?>>

                                <?= htmlspecialchars($club["club_name"]) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                    <p id="ClubError" class="error-message">
                        <?= htmlspecialchars($Errors["ClubError"] ?? "") ?>
                    </p>

                    <p id="ClubAvailability" class="error-message"></p>

                </div>

                <div class="form-group">

                    <label for="skills">Skills / Areas of Interest</label>

                    <input
                        type="text"
                        id="skills"
                        name="skills"
                        placeholder="Write about your skills and interests"
                        value="<?= htmlspecialchars($Old["skills"] ?? "") ?>">

                    <p id="SkillsError" class="error-message">
                        <?= htmlspecialchars($Errors["SkillsError"] ?? "") ?>
                    </p>

                </div>

                <div class="form-group">

                    <label for="position">Select Your Preferred Position</label>

                    <select id="position" name="position">

                        <option value="">Select Position</option>

                        <?php foreach (["General Member", "Executive Member", "Volunteer", "Team Leader"] as $Pos): ?>

                            <option
                                value="<?= $Pos ?>"
                                <?= ($Old["position"] ?? "") === $Pos ? "selected" : "" ?>>

                                <?= $Pos ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                    <p id="PositionError" class="error-message">
                        <?= htmlspecialchars($Errors["PositionError"] ?? "") ?>
                    </p>

                </div>

                <div class="form-group">

                    <label for="otherClubs">
                        Are You a Member of Any Other Clubs?
                    </label>

                    <textarea
                        id="otherClubs"
                        name="otherClubs"
                        placeholder="Mention the club name(s), or write No"><?= htmlspecialchars($Old["otherClubs"] ?? "") ?></textarea>

                    <p id="OtherClubsError" class="error-message">
                        <?= htmlspecialchars($Errors["OtherClubsError"] ?? "") ?>
                    </p>

                </div>

                <div class="form-group">

                    <label for="experience">Previous Experience (If Any)</label>

                    <textarea
                        id="experience"
                        name="experience"
                        placeholder="Describe your previous experience, activities or achievements"><?= htmlspecialchars($Old["experience"] ?? "") ?></textarea>

                </div>

            </fieldset>

            <br>

            <div class="terms">

                <input
                    type="checkbox"
                    id="terms"
                    name="terms"
                    value="1"
                    <?= !empty($Old["terms"]) ? "checked" : "" ?>>

                <label for="terms">
                    I agree to follow the club rules and regulations
                    and fulfill the responsibilities of my selected position.
                </label>

            </div>

            <p id="TermsError" class="error-message">
                <?= htmlspecialchars($Errors["TermsError"] ?? "") ?>
            </p>

            <?php if ($Message != ""): ?>

                <p style="text-align: center; font-weight: bold; color: <?= $MessageType === "success" ? "green" : "red" ?>;">
                    <?= htmlspecialchars($Message) ?>
                </p>

            <?php endif; ?>

            <br>

            <button type="submit">Submit Application</button>

        </form>

        <?php if (count($Applications) > 0): ?>

            <div style="padding: 0 25px 25px;">

                <fieldset class="application-form">

                    <legend>Your Submitted Applications</legend>

                    <div class="club-info">

                        <?php foreach ($Applications as $App): ?>

                            <p>
                                <b><?= htmlspecialchars($App["club_name"]) ?></b>
                                — <?= htmlspecialchars($App["preferred_position"]) ?>
                                (Status: <b><?= htmlspecialchars($App["status"]) ?></b>)
                            </p>

                        <?php endforeach; ?>

                    </div>

                </fieldset>

            </div>

        <?php endif; ?>

        <p class="bottom-text">
            <a href="member_dashboard.php">Back to Dashboard</a>
        </p>

    </div>

</body>

</html>
