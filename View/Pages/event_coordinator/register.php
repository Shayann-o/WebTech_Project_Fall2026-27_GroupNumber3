<?php
include "../../../Controller/Event_Coordinator/RegistrationController.php";
$clubs = $db->getClubs();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Coordinator Registration | ClubKit</title>
    <link rel="stylesheet" href="../../Design/event-Co/Estyle.css">
    <script src="../../js/pages/event_coordinator/signup.js"></script>
</head>

<body>

    <div class="auth-container">

        <div class="logo">
            <h2>ClubKit</h2>
            <p>Event Coordinator Portal</p>
        </div>

        <div class="form-content">

            <h2>Event Coordinator Registration</h2>
            <p class="subtitle">Register to manage your club events.</p>

            <form id="register-form"
                  action=""
                  method="POST">

                <div class="form-group">

                    <label for="fullname">Full Name</label>
                    <input type="text"
                           id="fullname"
                           name="fullname"
                           placeholder="Enter your full name"
                           value="<?php echo htmlspecialchars($Name); ?>">
                    <p id="NameError" class="error-message"><?php echo htmlspecialchars($NameError); ?></p>

                    <label for="student-id">Student ID</label>
                    <input type="text"
                           id="student-id"
                           name="student_id"
                           placeholder="Enter your student ID exp. XX-XXXXX-X"
                           value="<?php echo htmlspecialchars($StudentID); ?>">
                    <p id="StudentError" class="error-message"><?php echo htmlspecialchars($StudentIDError); ?></p>

                    <label for="university-email">University Email</label>
                    <input type="email"
                           id="university-email"
                           name="email"
                           placeholder="Enter your university email"
                           value="<?php echo htmlspecialchars($Email); ?>"
                           oninput="checkCoordinatorEmail()">
                    <p id="EmailError" class="error-message"><?php echo htmlspecialchars($EmailError); ?></p>
                    <p id="emailResponse" style="font-size: 13px; margin-top: 4px;"></p>

                    <label for="department">Department</label>
                    <select id="department" name="department">
                        <option value="">Select your department</option>
                        <?php foreach (["CSE", "EEE", "COE", "BBA", "Architecture", "Other"] as $Dept): ?>
                            <option value="<?= $Dept ?>" <?= $Department === $Dept ? "selected" : "" ?>><?= $Dept ?></option>
                        <?php endforeach; ?>
                    </select>
                    <p id="DepartmentError" class="error-message"><?php echo htmlspecialchars($DepartmentError); ?></p>

                    <label for="phone">Phone Number</label>
                    <input type="tel"
                           id="phone"
                           name="phone"
                           placeholder="Enter your phone number"
                           value="<?php echo htmlspecialchars($Phone); ?>">
                    <p id="PhoneError" class="error-message"><?php echo htmlspecialchars($PhoneError); ?></p>

                    <label for="club-name">Club Name</label>
                    <select id="club-name" name="club_name">
                        <option value="">Select your club</option>
                        <?php foreach ($clubs as $clubRow): ?>
                            <option
                                value="<?= htmlspecialchars($clubRow["club_name"]) ?>"
                                <?= $ClubName === $clubRow["club_name"] ? "selected" : "" ?>>
                                <?= htmlspecialchars($clubRow["club_name"]) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <p id="ClubError" class="error-message"><?php echo htmlspecialchars($ClubNameError); ?></p>

                    <label for="position">Position / Designation</label>
                    <input type="text"
                           id="position"
                           name="position"
                           placeholder="e.g. Event Coordinator"
                           value="<?php echo htmlspecialchars($Position); ?>">
                    <p id="PositionError" class="error-message"><?php echo htmlspecialchars($PositionError); ?></p>

                    <label for="reg-password">Password</label>
                    <input type="password"
                           id="reg-password"
                           name="password"
                           placeholder="Create a password">
                    <p id="PasswordError" class="error-message"><?php echo htmlspecialchars($PasswordError); ?></p>

                    <label for="confirm-password">Confirm Password</label>
                    <input type="password"
                           id="confirm-password"
                           name="confirm_password"
                           placeholder="Confirm your password">
                    <p id="ConfirmPasswordError" class="error-message"><?php echo htmlspecialchars($ConfirmPasswordError); ?></p>

                </div>

                <?php if ($Message != ""): ?>
                    <p style="text-align: center; font-weight: bold; color: <?= strpos($Message, "Successful") !== false ? "green" : "#b45309" ?>;">
                        <?php echo htmlspecialchars($Message); ?>
                    </p>
                <?php endif; ?>

                <div class="button-group">

                    <button type="reset" class="clear-btn">
                        Clear Form
                    </button>

                    <button type="submit" class="submit-btn">
                        Create Account
                    </button>

                </div>

            </form>

            <p class="switch-text">
                Already have an account?
                <a href="login.php">Sign in here</a>
                |
                <a href="../../../index.html">Home</a>
            </p>

        </div>

    </div>

</body>
</html>
