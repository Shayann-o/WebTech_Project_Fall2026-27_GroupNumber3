<?php
include __DIR__ . "/../../Controller/executive/registrationController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClubKit - Executive Registration</title>
    <link rel="stylesheet" href="../../css/executive/registration.css">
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

       

            <form method="post" action="" onsubmit="return validate_registration()">

                <fieldset class="form-fieldset">
                    <legend>Personal Information</legend>

                    <div class="form-group">
                        <label for="fullName">Full Name:</label>
                        <input type="text" id="fullName" name="fullName" placeholder="Enter your full name" value="<?php echo htmlspecialchars($fullName); ?>">
                        <p id="nameError" class="error"><?php echo $nameError; ?></p>
                    </div>

                    <div class="form-group">
                        <label for="studentId">Student ID:</label>
                        <input type="text" id="studentId" name="studentId" placeholder="e.g. 2X-XXXXX-X" value="<?php echo htmlspecialchars($studentId); ?>" onblur="checkStudentId()">
                        <p id="idError" class="error"><?php echo $idError; ?></p>
                    </div>

                    <div class="form-group">
                        <label for="clubMemberId">Club Member ID:</label>
                        <input type="text" id="clubMemberId" name="clubMemberId" placeholder="e.g. CM-1024" value="<?php echo htmlspecialchars($clubMemberId); ?>" onblur="checkMemberId()">
                        <p id="memberIdError" class="error"><?php echo $memberIdError; ?></p>
                    </div>

                    <div class="form-group">
                        <label for="email">University Email:</label>
                        <input type="email" id="email" name="email" placeholder="name@aiub.edu" value="<?php echo htmlspecialchars($email); ?>" onblur="checkEmail()">
                        <p id="emailError" class="error"><?php echo $emailError; ?></p>
                    </div>

                    <div class="form-group">
                        <label for="phone">Contact Number:</label>
                        <input type="tel" id="phone" name="phone" placeholder="Enter your contact number" value="<?php echo htmlspecialchars($phone); ?>">
                        <p id="phoneError" class="error"><?php echo $phoneError; ?></p>
                    </div>
                </fieldset>

                <fieldset class="form-fieldset">
                    <legend>Academic Information</legend>

                    <div class="form-group">
                        <label for="department">Department:</label>
                        <select id="department" name="department">
                            <option value="">-- Select Department --</option>
                            <option value="cse" <?php echo ($department == "cse") ? "selected" : ""; ?>>Computer Science and Engineering</option>
                            <option value="eee" <?php echo ($department == "eee") ? "selected" : ""; ?>>Electrical and Electronic Engineering</option>
                            <option value="bba" <?php echo ($department == "bba") ? "selected" : ""; ?>>Business Administration</option>
                            <option value="english" <?php echo ($department == "english") ? "selected" : ""; ?>>English</option>
                            <option value="other" <?php echo ($department == "other") ? "selected" : ""; ?>>Other</option>
                        </select>
                        <p id="deptError" class="error"><?php echo $deptError; ?></p>
                    </div>

                    <div class="form-group">
                        <label for="semester">Current Semester (1 - 12):</label>
                        <input type="number" id="semester" name="semester" min="1" max="12" placeholder="Enter semester (1 to 12)" value="<?php echo htmlspecialchars($semester); ?>">
                        <p id="semesterError" class="error"><?php echo $semesterError; ?></p>
                    </div>
                </fieldset>

                <fieldset class="form-fieldset">
                    <legend>Club Executive Application</legend>

                    <div class="form-group">
                        <label for="club">Applying For Club:</label>
                        <select id="club" name="club">
                            <option value="">-- Choose Your Club --</option>
                            <option value="programming" <?php echo ($club == "programming") ? "selected" : ""; ?>>Programming Club</option>
                            <option value="robotics" <?php echo ($club == "robotics") ? "selected" : ""; ?>>Robotics Club</option>
                            <option value="photography" <?php echo ($club == "photography") ? "selected" : ""; ?>>Photography Club</option>
                            <option value="debating" <?php echo ($club == "debating") ? "selected" : ""; ?>>Debating Society</option>
                        </select>
                        <p id="clubError" class="error"><?php echo $clubError; ?></p>
                    </div>

                    <div class="form-group">
                        <label for="currentRole">Current Position in Club:</label>
                        <select id="currentRole" name="currentRole">
                            <option value="">-- Select Current Position --</option>
                            <option value="member" <?php echo ($currentRole == "member") ? "selected" : ""; ?>>General Member</option>
                            <option value="volunteer" <?php echo ($currentRole == "volunteer") ? "selected" : ""; ?>>Volunteer</option>
                            <option value="executive" <?php echo ($currentRole == "executive") ? "selected" : ""; ?>>Executive</option>
                            <option value="other" <?php echo ($currentRole == "other") ? "selected" : ""; ?>>Other</option>
                        </select>
                        <p id="roleError" class="error"><?php echo $roleError; ?></p>
                    </div>

                    <div class="form-group">
                        <label for="applyingRole">Applying For Executive Position:</label>
                        <select id="applyingRole" name="applyingRole">
                            <option value="">-- Select Target Executive Role --</option>
                            <option value="president" <?php echo ($applyingRole == "president") ? "selected" : ""; ?>>President</option>
                            <option value="vice-president" <?php echo ($applyingRole == "vice-president") ? "selected" : ""; ?>>Vice President</option>
                            <option value="secretary" <?php echo ($applyingRole == "secretary") ? "selected" : ""; ?>>General Secretary</option>
                            <option value="treasurer" <?php echo ($applyingRole == "treasurer") ? "selected" : ""; ?>>Treasurer</option>
                            <option value="executive" <?php echo ($applyingRole == "executive") ? "selected" : ""; ?>>Executive Member</option>
                        </select>
                        <p id="applyingRoleError" class="error"><?php echo $applyingRoleError; ?></p>
                    </div>

                    <div class="form-group">
                        <label for="statement">Application Statement (Why you want to be executive):</label>
                        <textarea id="statement" name="statement" rows="4" placeholder="Write a brief statement about your vision and motivation..."><?php echo htmlspecialchars($statement); ?></textarea>
                        <p id="statementError" class="error"><?php echo $statementError; ?></p>
                    </div>
                </fieldset>

                <fieldset class="form-fieldset">
                    <legend>Account Credentials</legend>

                    <div class="form-group">
                        <label for="password">Create Password:</label>
                        <input type="password" id="password" name="password" placeholder="Min 8 chars: A-Z, a-z, 0-9, symbol">
                        <p id="passError" class="error"><?php echo $passError; ?></p>
                    </div>

                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password:</label>
                        <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Re-enter your password">
                        <p id="confirmPassError" class="error"><?php echo $confirmPassError; ?></p>
                    </div>
                </fieldset>

                <div class="form-options">
                    <div class="remember-me">
                        <input type="checkbox" id="terms" name="terms" value="yes" <?php echo ($terms == "yes") ? "checked" : ""; ?>>
                        <label for="terms">I confirm that I am an authorized club member applying for executive office.</label>
                    </div>
                    <p id="termsError" class="error" style="clear: both;"><?php echo $termsError; ?></p>
                </div>

                <div class="form-actions">
                    <input type="submit" value="Register Account" class="btn-primary">
                    <input type="reset" value="Clear Form" class="btn-secondary">
                </div>

            </form>

            <div class="footer">
                <p>
                    Already have an account?
                    <a href="login.html">Sign In</a>
                </p>
            </div>

        </div>

    </div>
   <script src="../../js/pages/executive/registration.js"></script>
</body>
</html>