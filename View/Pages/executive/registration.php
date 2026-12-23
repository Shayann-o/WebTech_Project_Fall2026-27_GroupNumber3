<?php
include "../../../Controller/executive/registrationController.php";
$clubs = $db->getClubs();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClubKit - Executive Registration</title>
    <link rel="stylesheet" href="../../Design/executive/registration.css">
</head>
<body>

    <div class="Container">
        <div class="box">

            <div class="header">
                <div class="logo">ClubKit</div>
                <span class="badge">Executive Portal</span>
                <h1>Executive Registration</h1>
                <p>Register your account as a university club executive</p>
            </div>

            <form method="POST" action="" onsubmit="return validate_registration();">

                <fieldset class="form-fieldset">
                    <legend>Personal Information</legend>

                    <div class="form-group">
                        <label for="fullName">Full Name:</label>
                        <input type="text" id="fullName" name="fullName" placeholder="Enter your full name" value="<?php echo htmlspecialchars($FullName); ?>">
                        <p id="nameError" class="error"><?php echo htmlspecialchars($NameError); ?></p>
                    </div>

                    <div class="form-group">
                        <label for="studentId">Student ID:</label>
                        <input type="text" id="studentId" name="studentId" placeholder="e.g. 24-12345-1" value="<?php echo htmlspecialchars($StudentID); ?>" onblur="checkStudentIdAjax();">
                        <p id="idError" class="error"><?php echo htmlspecialchars($StudentIDError); ?></p>
                    </div>

                    <div class="form-group">
                        <label for="clubMemberId">Club Member ID (Optional):</label>
                        <input type="text" id="clubMemberId" name="clubMemberId" placeholder="e.g. CM-1002 (optional)" value="<?php echo htmlspecialchars($ClubMemberID); ?>" onblur="checkMemberIdAjax();">
                        <p id="memberIdError" class="error"><?php echo htmlspecialchars($MemberIDError); ?></p>
                    </div>

                    <div class="form-group">
                        <label for="email">University Email:</label>
                        <input type="email" id="email" name="email" placeholder="name@aiub.edu" value="<?php echo htmlspecialchars($Email); ?>" onblur="checkEmailAjax();">
                        <p id="emailError" class="error"><?php echo htmlspecialchars($EmailError); ?></p>
                    </div>

                    <div class="form-group">
                        <label for="phone">Contact Number:</label>
                        <input type="tel" id="phone" name="phone" placeholder="01XXXXXXXXX" value="<?php echo htmlspecialchars($Phone); ?>">
                        <p id="phoneError" class="error"><?php echo htmlspecialchars($PhoneError); ?></p>
                    </div>
                </fieldset>

                <fieldset class="form-fieldset">
                    <legend>Academic Information</legend>

                    <div class="form-group">
                        <label for="department">Department:</label>
                        <select id="department" name="department">
                            <option value="">-- Select Department --</option>
                            <option value="CSE" <?= strtoupper($Department) === "CSE" ? "selected" : "" ?>>Computer Science and Engineering</option>
                            <option value="EEE" <?= strtoupper($Department) === "EEE" ? "selected" : "" ?>>Electrical and Electronic Engineering</option>
                            <option value="BBA" <?= strtoupper($Department) === "BBA" ? "selected" : "" ?>>Business Administration</option>
                            <option value="English" <?= strtoupper($Department) === "ENGLISH" ? "selected" : "" ?>>English</option>
                            <option value="Other" <?= strtoupper($Department) === "OTHER" ? "selected" : "" ?>>Other</option>
                        </select>
                        <p id="deptError" class="error"><?php echo htmlspecialchars($DepartmentError); ?></p>
                    </div>

                    <div class="form-group">
                        <label for="semester">Current Semester (1 - 12):</label>
                        <input type="number" id="semester" name="semester" min="1" max="12" placeholder="Enter semester (1 to 12)" value="<?php echo htmlspecialchars($Semester); ?>">
                        <p id="semesterError" class="error"><?php echo htmlspecialchars($SemesterError); ?></p>
                    </div>
                </fieldset>

                <fieldset class="form-fieldset">
                    <legend>Club Executive Application</legend>

                    <div class="form-group">
                        <label for="club">Applying For Club:</label>
                        <select id="club" name="club">
                            <option value="">-- Choose Your Club --</option>
                            <?php foreach ($clubs as $clubRow): ?>
                                <option
                                    value="<?= htmlspecialchars($clubRow["club_name"]) ?>"
                                    <?= $Club === $clubRow["club_name"] ? "selected" : "" ?>>
                                    <?= htmlspecialchars($clubRow["club_name"]) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p id="clubError" class="error"><?php echo htmlspecialchars($ClubError); ?></p>
                    </div>

                    <div class="form-group">
                        <label for="currentRole">Current Position in Club:</label>
                        <select id="currentRole" name="currentRole">
                            <option value="">-- Select Current Position --</option>
                            <option value="member" <?= $CurrentRole === "member" ? "selected" : "" ?>>General Member</option>
                            <option value="volunteer" <?= $CurrentRole === "volunteer" ? "selected" : "" ?>>Volunteer</option>
                            <option value="executive" <?= $CurrentRole === "executive" ? "selected" : "" ?>>Executive</option>
                            <option value="other" <?= $CurrentRole === "other" ? "selected" : "" ?>>Other</option>
                        </select>
                        <p id="roleError" class="error"><?php echo htmlspecialchars($CurrentRoleError); ?></p>
                    </div>

                    <div class="form-group">
                        <label for="applyingRole">Applying For Executive Position:</label>
                        <select id="applyingRole" name="applyingRole">
                            <option value="">-- Select Target Executive Role --</option>
                            <option value="president" <?= $ApplyingRole === "president" ? "selected" : "" ?>>President</option>
                            <option value="vice-president" <?= $ApplyingRole === "vice-president" ? "selected" : "" ?>>Vice President</option>
                            <option value="secretary" <?= $ApplyingRole === "secretary" ? "selected" : "" ?>>General Secretary</option>
                            <option value="treasurer" <?= $ApplyingRole === "treasurer" ? "selected" : "" ?>>Treasurer</option>
                            <option value="executive" <?= $ApplyingRole === "executive" ? "selected" : "" ?>>Executive Member</option>
                        </select>
                        <p id="applyingRoleError" class="error"><?php echo htmlspecialchars($ApplyingRoleError); ?></p>
                    </div>

                    <div class="form-group">
                        <label for="statement">Application Statement (Why you want to be executive):</label>
                        <textarea id="statement" name="statement" rows="4" placeholder="Write a brief statement about your vision and motivation..."><?php echo htmlspecialchars($Statement); ?></textarea>
                        <p id="statementError" class="error"><?php echo htmlspecialchars($StatementError); ?></p>
                    </div>
                </fieldset>

                <fieldset class="form-fieldset">
                    <legend>Account Credentials</legend>

                    <div class="form-group">
                        <label for="password">Create Password:</label>
                        <input type="password" id="password" name="password" placeholder="8+ chars, upper, lower, number, symbol">
                        <p id="passError" class="error"><?php echo htmlspecialchars($PasswordError); ?></p>
                    </div>

                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password:</label>
                        <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Re-enter your password">
                        <p id="confirmPassError" class="error"><?php echo htmlspecialchars($ConfirmPasswordError); ?></p>
                    </div>
                </fieldset>

                <div class="form-options">
                    <div class="remember-me">
                        <input type="checkbox" id="terms" name="terms" value="yes" <?= $Terms ? "checked" : "" ?>>
                        <label for="terms">I confirm that I am an authorized club member applying for executive office.</label>
                    </div>
                    <p id="termsError" class="error" style="clear: both;"><?php echo htmlspecialchars($TermsError); ?></p>
                </div>

                <?php if ($Message !== ""): ?>
                    <p id="RegistrationMessage" style="text-align: center; font-weight: bold; margin-bottom: 12px; color: <?= strpos($Message, "successfully") !== false ? "green" : "red" ?>;">
                        <?php echo htmlspecialchars($Message); ?>
                    </p>
                <?php endif; ?>

                <div class="form-actions">
                    <input type="submit" value="Register Account" class="btn-primary">
                    <input type="reset" value="Clear Form" class="btn-secondary">
                </div>

            </form>

            <div class="footer">
                <p>
                    Already have an account?
                    <a href="login.php">Sign In</a>
                    |
                    <a href="../../../index.html">Home</a>
                </p>
            </div>

        </div>
    </div>

    <script src="../../js/pages/executive/registration.js"></script>
</body>
</html>