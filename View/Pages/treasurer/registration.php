

<?php
include "../../../Controller/treasurer/RegistrationController.php";
require_once __DIR__ . "/../../../Model/treasurer/db.php";

$db = new Database();
$clubs = $db->getClubs();
?>

<!doctype html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8" />
        <title>Treasurer Registration</title>
        <link rel="stylesheet" href="../../Design/style.css" />
        <script src="../../js/pages/treasurer/registration.js"></script>
    </head>

    <body>
        <div class="treasurer-login-header">
            <h1>Club<span style="color: #db2777">Kit</span></h1>
            <h3>Treasurer Registration</h3>
        </div>

        <div class="topnav">
            <a href="../../../index.html">Home</a>
            <a href="./login.php">Login</a>
            <a href="./registration.php" class="active">Registration</a>
        </div>

        <p id="demotext"></p>

        <form method="POST" action="">
            <fieldset class="registration-fieldset">
                <legend>Applicant Information</legend>

                <table>
                    <tr>
                        <td>
                            <label for="StudentID">Student ID:</label>
                        </td>
                        <td>
                            <input
                                type="text"
                                id="StudentID"
                                name="StudentID"
                                placeholder="Enter your student ID"
                                value="<?php echo htmlspecialchars(
                                	$StudentID,
                                ); ?>"
                            />
                            <p id="StudentIDError"><?php echo $StudentIDError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="MemberID">Club Member ID:</label>
                        </td>
                        <td>
                            <input
                                type="text"
                                id="MemberID"
                                name="MemberID"
                                placeholder="Enter your club member ID (optional)"
                                value="<?php echo htmlspecialchars(
                                	$MemberID,
                                ); ?>"
                            />
                            <p id="MemberIDError"><?php echo $MemberIDError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="ApplicantName">Full Name:</label>
                        </td>
                        <td>
                            <input
                                type="text"
                                id="ApplicantName"
                                name="ApplicantName"
                                placeholder="Enter your full name"
                                value="<?php echo htmlspecialchars($Name); ?>"
                            />
                            <p id="NameError"><?php echo $NameError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="ApplicantEmail">University Email:</label>
                        </td>
                        <td>
                            <input
                                type="email"
                                id="ApplicantEmail"
                                name="ApplicantEmail"
                                placeholder="Enter your university email"
                                oninput="checkTreasurerEmail()"
                                value="<?php echo htmlspecialchars($Email); ?>"
                            />
                            <p id="EmailError"><?php echo $EmailError; ?></p>
                            <p id="emailResponse" style="font-size: 13px; margin-top: 4px;"></p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="ClubName">Applying Club:</label>
                        </td>
                        <td>
                            <select name="ClubID" id="ClubID" required>
                                <option value="">Select a Club</option>

                                <?php foreach ($clubs as $club): ?>
                                    <option
                                        value="<?= htmlspecialchars(
                                        	$club["id"],
                                        ) ?>"
                                        <?= $ClubID == $club["id"]
                                        	? "selected"
                                        	: "" ?>
                                    >
                                        <?= htmlspecialchars(
                                        	$club["club_name"],
                                        ) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                            <p id="ClubError"><?php echo $ClubError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="CurrentPosition">Current Club Position:</label>
                        </td>
                        <td>
                            <select id="CurrentPosition" name="CurrentPosition">
                                <option value="">Select Position</option>

                                <option
                                    value="Member"
                                    <?= $Position == "Member"
                                    	? "selected"
                                    	: "" ?>
                                >
                                    General Member
                                </option>

                                <option
                                    value="Executive"
                                    <?= $Position == "Executive"
                                    	? "selected"
                                    	: "" ?>
                                >
                                    Club Executive
                                </option>

                                <option
                                    value="Other"
                                    <?= $Position == "Other"
                                    	? "selected"
                                    	: "" ?>
                                >
                                    Other
                                </option>
                            </select>
                            <p id="PositionError"><?php echo $PositionError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="ApplyingFor">Applying For:</label>
                        </td>
                        <td>
                            <input
                                type="text"
                                id="ApplyingFor"
                                name="ApplyingFor"
                                value="Treasurer"
                                readonly
                            />
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset class="registration-fieldset">
                <legend>Application Details</legend>

                <table>
                    <tr>
                        <td>
                            <label for="Experience">Previous Experience:</label>
                        </td>
                        <td>
                            <textarea
                                id="Experience"
                                name="Experience"
                                rows="4"
                                placeholder="Describe your previous experience"
                            ><?php echo htmlspecialchars(
                            	$Experience,
                            ); ?></textarea>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="Statement">Application Statement:</label>
                        </td>
                        <td>
                            <textarea
                                id="Statement"
                                name="Statement"
                                rows="5"
                                placeholder="Why do you want to become the Treasurer?"
                            ><?php echo htmlspecialchars(
                            	$Statement,
                            ); ?></textarea>
                            <p id="StatementError"><?php echo $StatementError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="Password">Password:</label>
                        </td>
                        <td>
                            <input
                                type="password"
                                id="Password"
                                name="Password"
                                placeholder="Enter your password"
                            />
                            <p id="PasswordError"><?php echo $PasswordError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="ConfirmPassword">Confirm Password:</label>
                        </td>
                        <td>
                            <input
                                type="password"
                                id="ConfirmPassword"
                                name="ConfirmPassword"
                                placeholder="Confirm your password"
                            />
                            <p id="ConfirmPasswordError"><?php echo $ConfirmPasswordError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <br />

            <input type="submit" id="reg-submit" value="Submit Application" />
            <input type="reset" id="reg-reset" value="Clear" />
        </form>

        <p id="RegistrationMessage"><?php echo $Message; ?></p>

        <div class="footer">
            <p>
                &copy; 2026 ClubKit. Connecting Students Through Clubs &
                Activities. All Rights Reserved.
            </p>
        </div>
    </body>
</html>
