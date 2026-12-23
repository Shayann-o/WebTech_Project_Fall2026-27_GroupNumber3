
<?php
include "../../../Controller/member/RegistrationController.php";
$clubs = $db->getClubs();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Club Member Registration</title>
    <link rel="stylesheet" href="../../Design/member/member.css">
    <script src="../../js/pages/member/registration.js"></script>
</head>
<body>

    <div class="register-container">

        <div class="register-header">
            <h1>Join Our Club</h1>
            <p>Fill in the information to become a club member</p>
        </div>

        <form method="POST" action="">

            <div class="form-row">

                <div class="form-group">
                    <label for="club-name">Club Name</label>
                    <select id="club-name" name="ClubID">
                        <option value="">Select a Club</option>
                        <?php foreach ($clubs as $club): ?>
                            <option
                                value="<?= $club["id"] ?>"
                                <?= (string) $ClubID === (string) $club["id"] ? "selected" : "" ?>>
                                <?= htmlspecialchars($club["club_name"]) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <p id="ClubNameError" class="error-message"><?php echo htmlspecialchars($ClubNameError); ?></p>
                </div>

                <div class="form-group">
                    <label for="full-name">Full Name</label>
                    <input type="text" id="full-name" name="FullName"
                           placeholder="Enter your full name"
                           value="<?php echo htmlspecialchars($FullName); ?>">
                    <p id="NameError" class="error-message"><?php echo htmlspecialchars($NameError); ?></p>
                </div>

            </div>

            <div class="form-row">

                <div class="form-group">
                    <label for="student-id">Student ID</label>
                    <input type="text" id="student-id" name="StudentID"
                           placeholder="Enter student ID (e.g. 22-12345-1)"
                           value="<?php echo htmlspecialchars($StudentID); ?>"
                           onblur="CheckStudentID()">

                    <p id="StudentIDError" class="error-message"><?php echo htmlspecialchars($StudentIDError); ?></p>
                    <p id="StudentIDResponse" class="error-message"></p>
                </div>

                <div class="form-group">
                    <label for="register-email">University Email</label>
                    <input type="text" id="register-email" name="Email"
                           placeholder="Enter your university email"
                           value="<?php echo htmlspecialchars($Email); ?>"
                           onblur="CheckEmail()">

                    <p id="RegisterEmailError" class="error-message"><?php echo htmlspecialchars($RegisterEmailError); ?></p>
                    <p id="EmailResponse" class="error-message"></p>
                </div>

            </div>

            <div class="form-row">

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="Phone"
                           placeholder="Enter phone number"
                           value="<?php echo htmlspecialchars($Phone); ?>">
                    <p id="PhoneError" class="error-message"><?php echo htmlspecialchars($PhoneError); ?></p>
                </div>

                <div class="form-group">
                    <label for="department">Department</label>
                    <select id="department" name="Department">
                        <option value="">Select Department</option>
                        <?php foreach (["CSE", "EEE", "BBA", "English", "Other"] as $Dept): ?>
                            <option value="<?= $Dept ?>" <?= $Department === $Dept ? "selected" : "" ?>>
                                <?= $Dept ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <p id="DepartmentError" class="error-message"><?php echo htmlspecialchars($DepartmentError); ?></p>
                </div>

            </div>

            <div class="form-row">

                <div class="form-group">
                    <label for="semester">Semester</label>
                    <input type="text" id="semester" name="Semester"
                           placeholder="Enter your semester (e.g. 5th Semester)"
                           value="<?php echo htmlspecialchars($Semester); ?>">
                    <p id="SemesterError" class="error-message"><?php echo htmlspecialchars($SemesterError); ?></p>
                </div>

                <div class="form-group">
                    <label for="interest">Areas of Interest</label>
                    <input type="text" id="interest" name="Interest"
                           placeholder="Enter your areas of interest"
                           value="<?php echo htmlspecialchars($Interest); ?>">
                    <p id="InterestError" class="error-message"><?php echo htmlspecialchars($InterestError); ?></p>
                </div>

            </div>

            <div class="form-group">
                <label for="reason">Reason for Joining</label>
                <textarea id="reason" name="Reason"
                          placeholder="Why do you want to join this club?"><?php echo htmlspecialchars($Reason); ?></textarea>
                <p id="ReasonError" class="error-message"><?php echo htmlspecialchars($ReasonError); ?></p>
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="Password"
                           placeholder="Enter password (min 8 characters)">
                    <p id="PasswordError" class="error-message"><?php echo htmlspecialchars($PasswordError); ?></p>
                </div>

                <div class="form-group">
                    <label for="confirm-password">Confirm Password</label>
                    <input type="password" id="confirm-password" name="ConfirmPassword"
                           placeholder="Confirm your password">
                    <p id="ConfirmPasswordError" class="error-message"><?php echo htmlspecialchars($ConfirmPasswordError); ?></p>
                </div>

            </div>

            <?php if ($Message != ""): ?>
                <p id="RegistrationMessage" style="text-align: center; font-weight: bold; color: <?= strpos($Message, "Successful") !== false ? "green" : "red" ?>;">
                    <?php echo htmlspecialchars($Message); ?>
                </p>
            <?php endif; ?>

            <button type="submit">Register Now</button>

        </form>

        <p class="bottom-text">
            Already have an account?
            <a href="Login.php">Login Here</a>
            |
            <a href="../../../index.html">Home</a>
        </p>

    </div>

</body>
</html>
